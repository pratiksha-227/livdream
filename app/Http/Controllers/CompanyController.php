<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Contact;
use App\Models\Godown;
use App\Models\Relation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Zone;
use App\Models\ProductCategory;
use Illuminate\Support\Facades\Validator;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $query = Company::with(['relation', 'contacts']);
    
        // Multi-zone filter
        if ($request->filled('zone_ids')) {
            $query->whereIn('zone', (array)$request->zone_ids);
        }
    
        // Multi-service type filter
        if ($request->filled('service_types')) {
            $query->whereIn('type', (array)$request->service_types);
        }
    
        // Status filter
        if ($request->filled('status')) {
            $statuses = [];
            foreach ($request->status as $status) {
                if ($status === 'active') $statuses[] = 1;
                if ($status === 'inactive') $statuses[] = 0;
            }
            if ($statuses) {
                $query->whereIn('is_active', $statuses);
            }
        }
    
        // Search by name, type, city, or sales executive
        if ($request->filled('company_name')) {
            $search = $request->company_name;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('type', 'like', "%$search%")
                  ->orWhere('city', 'like', "%$search%")
                  ->orWhereHas('contacts', function($q2) use ($search) {
                      $q2->where('type', 'Sales Executive')
                         ->where('name', 'like', "%$search%");
                  });
            });
        }
    
        $companies = $query->paginate(10);
        $zones = \App\Models\Zone::all();
        $serviceTypes = Company::distinct()->pluck('type');
    
        if ($request->ajax()) {
            $html = view('companies.partials.table', compact('companies'))->render();
            $pagination = view('companies.partials.pagination', compact('companies'))->render();
            return response()->json(['html' => $html, 'pagination' => $pagination]);
        }
    
        return view('companies.index', compact('companies', 'zones', 'serviceTypes'));
    }
    public function create()
    {
        $companyTypes = ['Manufacturer', 'Distributor', 'Retailer', 'Wholesaler'];
        $categories = ProductCategory::orderBy('name')->get();
        $zones = Zone::pluck('zones', 'id');
        $relations = Relation::pluck('name', 'id'); // returns [id => name]

        return view('companies.create', compact('companyTypes', 'categories', 'zones', 'relations'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'relation_id' => 'nullable|exists:relations,id',
            'product_categories' => 'required|string',
            'zone' => 'required|exists:zones,id',
            'address' => 'required|string',
            'gst' => 'required|string',
            'city' => 'required|string',
            'pincode' => 'required|string',
            'godown_address.*' => 'nullable|string',
            'godown_city.*' => 'nullable|string',
            'godown_pincode.*' => 'nullable|string',
            'sales_executive_name' => 'nullable|string',
            'sales_executive_phone.*' => 'nullable|string',
            'sales_executive_email' => 'nullable|email',
            'channel_partner_name' => 'nullable|string',
            'channel_partner_phone.*' => 'nullable|string',
            'channel_partner_email' => 'nullable|email',
            'sales_rep_name' => 'nullable|string',
            'sales_rep_phone.*' => 'nullable|string',
            'sales_rep_email' => 'nullable|email',
            'dealer_name' => 'nullable|string',
            'dealer_phone.*' => 'nullable|string',
            'dealer_email' => 'nullable|email',
            'distributor_name' => 'nullable|string',
            'distributor_phone.*' => 'nullable|string',
            'distributor_email' => 'nullable|email',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            // Convert product categories string to JSON array
            $categoryIds = array_filter(explode(',', $request->input('product_categories')));
            $jsonCategories = json_encode($categoryIds);

            $company = Company::create([
                'name' => $request->input('name'),
                'type' => $request->input('type'),
                'relation_id' => $request->input('relation_id'),
                'product_category' => $jsonCategories, // Save as JSON
                'zone' => $request->input('zone'),
                'address' => $request->input('address'),
                'gst' => $request->input('gst'),
                'city' => $request->input('city'),
                'pincode' => $request->input('pincode'),
                'user_id' => auth()->id(),
                'is_active' => true
            ]);
            Log::info('Company created', ['company_id' => $company->id]);

            // Create godowns
            if ($request->filled('godown_address')) {
                foreach ($request->godown_address as $index => $address) {
                    if (!empty($address)) {
                        $company->godowns()->create([
                            'address' => $address,
                            'city' => $request->godown_city[$index] ?? null,
                            'pincode' => $request->godown_pincode[$index] ?? null,
                        ]);
                    }
                }
            }

            // Prepare and save contacts
            $contactRoles = [
                'Sales Executive' => [
                    'name' => $request->sales_executive_name ?? '',
                    'phones' => $request->sales_executive_phone ?? [],
                    'email' => $request->sales_executive_email ?? '',
                ],
                'Channel Partner' => [
                    'name' => $request->channel_partner_name ?? '',
                    'phones' => $request->channel_partner_phone ?? [],
                    'email' => $request->channel_partner_email ?? '',
                ],
                'Sales Representative' => [
                    'name' => $request->sales_rep_name ?? '',
                    'phones' => $request->sales_rep_phone ?? [],
                    'email' => $request->sales_rep_email ?? '',
                ],
                'Dealer' => [
                    'name' => $request->dealer_name ?? '',
                    'phones' => $request->dealer_phone ?? [],
                    'email' => $request->dealer_email ?? '',
                ],
                'Distributor' => [
                    'name' => $request->distributor_name ?? '',
                    'phones' => $request->distributor_phone ?? [],
                    'email' => $request->distributor_email ?? '',
                ],
            ];

            foreach ($contactRoles as $role => $data) {
                if ($data['name'] || $data['email'] || !empty(array_filter($data['phones']))) {
                    Contact::create([
                        'company_id' => $company->id,
                        'type' => $role,
                        'name' => $data['name'],
                        'phone' => json_encode(array_filter($data['phones'])), // Remove empty entries
                        'email' => $data['email'],
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('companies.index')->with('success', 'Company created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Company creation failed: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to create company. Please try again.')
                ->withInput();
        }
    }

    public function show($id)
    {
        $company = Company::with('godowns', 'contacts')->findOrFail($id);

        $salesExecutive = $company->contacts->where('type', 'Sales Executive')->first();
        $channelPartner = $company->contacts->where('type', 'Channel Partner')->first();
        $salesRep = $company->contacts->where('type', 'Sales Representative')->first();
        $dealer = $company->contacts->where('type', 'Dealer')->first();
        $distributor = $company->contacts->where('type', 'Distributor')->first();

        // Pass the same variables as edit view
        $companyTypes = ['Supplier', 'Distributor', 'Manufacturer', 'Retailer'];
        $relations = Relation::pluck('name', 'id');
        $categories = ProductCategory::orderBy('name')->get();
        $zones = Zone::pluck('zones', 'id');

        // Convert product_category JSON to array for display
        $selectedCategories = [];
        if ($company->product_category) {
            $categoryIds = is_array($company->product_category) ? $company->product_category : json_decode($company->product_category, true);
            if ($categoryIds) {
                $selectedCategories = ProductCategory::whereIn('id', $categoryIds)->pluck('name')->toArray();
            }
        }

        return view('companies.show', compact(
            'company',
            'salesExecutive',
            'channelPartner',
            'salesRep',
            'dealer',
            'distributor',
            'companyTypes',
            'relations',
            'categories',
            'zones',
            'selectedCategories'
        ));
    }

    public function edit($id)
    {
        $company = Company::with(['godowns', 'contacts'])->findOrFail($id);

        $salesExecutive = $company->contacts->where('type', 'Sales Executive')->first();
        $channelPartner = $company->contacts->where('type', 'Channel Partner')->first();
        $salesRep = $company->contacts->where('type', 'Sales Representative')->first();
        $dealer = $company->contacts->where('type', 'Dealer')->first();
        $distributor = $company->contacts->where('type', 'Distributor')->first();

        $companyTypes = ['Manufacturer', 'Distributor', 'Retailer', 'Wholesaler'];
        $relations = Relation::pluck('name', 'id');
        $categories = ProductCategory::orderBy('name')->get();
        $zones = Zone::select('id', 'zones')->get();

        // Convert product_category JSON to array for form
        $selectedCategoryIds = [];
        if ($company->product_category) {
            $selectedCategoryIds = is_array($company->product_category) ? $company->product_category : json_decode($company->product_category, true);
        }

        return view('companies.edit', compact(
            'company', 
            'companyTypes', 
            'relations', 
            'categories', 
            'zones', 
            'salesExecutive', 
            'channelPartner', 
            'salesRep',
            'dealer',
            'distributor',
            'selectedCategoryIds'
        ));
    }

    public function update(Request $request, $id)
    {
        Log::info('▶️ Received update request for company', ['company_id' => $id, 'data' => $request->all()]);

        // Validate input
        Log::info('🔎 Validating request data...');
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'relation_id' => 'required|exists:relations,id',
            'product_categories' => 'required|string',
            'zone' => 'required|exists:zones,id',
            'address' => 'required|string',
            'gst' => 'required|string',
            'city' => 'required|string',
            'pincode' => 'required|string',

            'godown_address.*' => 'nullable|string',
            'godown_city.*' => 'nullable|string',
            'godown_pincode.*' => 'nullable|string',

            'sales_executive_name' => 'nullable|string',
            'sales_executive_phone' => 'nullable',
            'sales_executive_email' => 'nullable|email',

            'channel_partner_name' => 'nullable|string',
            'channel_partner_phone' => 'nullable',
            'channel_partner_email' => 'nullable|email',

            'sales_rep_name' => 'nullable|string',
            'sales_rep_phone' => 'nullable',
            'sales_rep_email' => 'nullable|email',

            'dealer_name' => 'nullable|string',
            'dealer_phone' => 'nullable',
            'dealer_email' => 'nullable|email',

            'distributor_name' => 'nullable|string',
            'distributor_phone' => 'nullable',
            'distributor_email' => 'nullable|email',
        ]);

        try {
            Log::info('🧩 Validation successful. Beginning DB transaction.');
            DB::beginTransaction();

            // Find company
            $company = Company::with(['godowns', 'contacts'])->findOrFail($id);
            Log::info('🏢 Company found', ['company' => $company->toArray()]);

            // Convert product categories string to JSON array
            $categoryIds = array_filter(explode(',', $request->input('product_categories')));
            $jsonCategories = json_encode($categoryIds);

            // Update main company info
            $company->update([
                'name' => $validated['name'],
                'type' => $validated['type'],
                'relation_id' => $validated['relation_id'],
                'product_category' => $jsonCategories, // Save as JSON
                'zone' => $validated['zone'],
                'address' => $validated['address'],
                'gst' => $validated['gst'],
                'city' => $validated['city'],
                'pincode' => $validated['pincode'],
            ]);
            Log::info('✅ Company details updated successfully.');

            // Delete existing godowns
            $company->godowns()->delete();
            Log::info('🧹 Existing godowns deleted.');

            // Recreate godowns
            $godownAddresses = $request->godown_address ?? [];
            foreach ($godownAddresses as $index => $address) {
                if (!empty($address)) {
                    $godown = $company->godowns()->create([
                        'address' => $address,
                        'city' => $request->godown_city[$index] ?? '',
                        'pincode' => $request->godown_pincode[$index] ?? '',
                    ]);
                    Log::info('🏬 Godown created', ['godown' => $godown->toArray()]);
                } else {
                    Log::info("⚠️ Skipped empty godown at index {$index}");
                }
            }

            // Delete existing contacts
            $company->contacts()->delete();
            Log::info('🧹 Existing contacts deleted.');

            // Define contacts to recreate
            $contacts = [
                [
                    'type' => 'Sales Executive',
                    'name' => $request->sales_executive_name,
                    'phone' => $request->sales_executive_phone,
                    'email' => $request->sales_executive_email,
                ],
                [
                    'type' => 'Channel Partner',
                    'name' => $request->channel_partner_name,
                    'phone' => $request->channel_partner_phone,
                    'email' => $request->channel_partner_email,
                ],
                [
                    'type' => 'Sales Representative',
                    'name' => $request->sales_rep_name,
                    'phone' => $request->sales_rep_phone,
                    'email' => $request->sales_rep_email,
                ],
                [
                    'type' => 'Dealer',
                    'name' => $request->dealer_name,
                    'phone' => $request->dealer_phone,
                    'email' => $request->dealer_email,
                ],
                [
                    'type' => 'Distributor',
                    'name' => $request->distributor_name,
                    'phone' => $request->distributor_phone,
                    'email' => $request->distributor_email,
                ],
            ];

            foreach ($contacts as $contact) {
                if (!empty($contact['name'])) {
                    $phones = is_array($contact['phone']) 
                        ? json_encode(array_filter($contact['phone'])) 
                        : json_encode([$contact['phone']]);

                    $newContact = $company->contacts()->create([
                        'type' => $contact['type'],
                        'name' => $contact['name'],
                        'phone' => $phones,
                        'email' => $contact['email'],
                    ]);
                    Log::info("📇 Contact created ({$contact['type']})", ['contact' => $newContact->toArray()]);
                } else {
                    Log::info("⚠️ Skipped contact for type: {$contact['type']} (name empty)");
                }
            }

            DB::commit();
            Log::info('✅ Company update transaction committed successfully.');
            return redirect()->route('companies.index')->with('success', 'Company updated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('❌ Company update failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->withInput()->with('error', 'Failed to update company.');
        }
    }

    public function destroy($id)
    {
        $company = Company::with('godowns', 'contacts')->findOrFail($id);

        try {
            DB::beginTransaction();

            // Soft delete related godowns and contacts
            $company->godowns()->delete();
            $company->contacts()->delete();

            // Soft delete company
            $company->delete();

            DB::commit();

            return redirect()->route('companies.index')->with('success', 'Company deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Company delete error: ' . $e->getMessage());
            return redirect()->route('companies.index')->with('error', 'Failed to delete company.');
        }
    }
}
