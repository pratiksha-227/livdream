<?php

namespace App\Http\Controllers;

use App\Models\Adhesive;
use App\Models\Category;
use App\Models\Company;
use App\Models\ProductDetail;
use App\Models\Productimg;
use App\Models\ProductSample;
use App\Models\Zone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\ProductVariation;
use App\Models\ProductVariationZonePrice;
use App\Models\ProductZonePrice;
use App\Models\ApplicationArea;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = ProductDetail::with(['company', 'category', 'images', 'sampleImages', 'zonePrices.zone']);

        // Filtering
        if ($request->filled('company_ids')) {
            $query->whereIn('company_id', $request->input('company_ids', []));
        }
        if ($request->filled('zone_ids')) {
            $query->whereHas('zonePrices', function($q) use ($request) {
                $q->whereIn('zone_id', $request->input('zone_ids', []));
            });
        }
        if ($request->filled('price_min') || $request->filled('price_max')) {
            $query->whereHas('images', function($q) use ($request) {
                if ($request->filled('price_min')) {
                    $q->where('selling_price', '>=', $request->input('price_min'));
                }
                if ($request->filled('price_max')) {
                    $q->where('selling_price', '<=', $request->input('price_max'));
                }
            });
        }
        if ($request->filled('discount_min') || $request->filled('discount_max')) {
            $query->whereHas('images', function($q) use ($request) {
                if ($request->filled('discount_min')) {
                    $q->where('discount_price', '>=', $request->input('discount_min'));
                }
                if ($request->filled('discount_max')) {
                    $q->where('discount_price', '<=', $request->input('discount_max'));
                }
            });
        }

        $products = $query->paginate(10);
        $companies = \App\Models\Company::select('id', 'name')->get();
        $zones = \App\Models\Zone::select('id', 'zones')->get();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('products.partials.product_table', compact('products'))->render(),
                'pagination' => view('products.partials.pagination', compact('products'))->render(),
            ]);
        }

        return view('products.index', compact('products', 'companies', 'zones'));
    }

    public function create()
    {
        $companies = Company::select('id', 'name')->get();
        $categories = Category::select('id', 'name')->get();
        $adhesives = Adhesive::all();
        $zones = Zone::select('id', 'zones')->get();
        $application_areas = \App\Models\ApplicationArea::all();

        return view('products.create', compact('companies', 'categories', 'adhesives', 'zones', 'application_areas'));
    }

    public function store(Request $request)
    {
        try {
            Log::info('Product store request:', $request->all());
            Log::info('is_ecommerce value:', [
                'has' => $request->has('is_ecommerce'),
                'value' => $request->is_ecommerce,
                'input' => $request->input('is_ecommerce')
            ]);
            
            // Add validation rules
            $isEcommerce = $request->has('is_ecommerce') && ($request->is_ecommerce == '1' || $request->is_ecommerce === true || $request->is_ecommerce === 1);
            
            Log::info('$isEcommerce computed value:', ['isEcommerce' => $isEcommerce]);
            
            // Skip validation for converted file uploads (base64 to File)
            // We'll validate them manually after extraction
            $validationRules = [
                'company_id' => 'required|exists:companies,id',
                'category_id' => $isEcommerce ? 'nullable|exists:categories,id' : 'required|exists:categories,id',
                'name' => 'required|string|max:255',
                'pdf_name' => 'nullable|string|max:255',
                'product_code' => 'nullable|string|max:255',
                'length' => 'nullable|numeric|min:0',
                'width' => 'nullable|numeric|min:0',
                'thickness' => 'nullable|numeric|min:0',
                'unit' => 'nullable|string|max:10',
                'gst_percentage' => 'nullable|numeric|min:0',
                'warranty_period' => 'nullable|integer|min:0',
                'warranty_type' => 'nullable|string|in:months,years',
                'purchase_cost' => 'nullable|numeric|min:0',
                'selling_price' => 'nullable|numeric|min:0',
                'discount_price' => 'nullable|numeric|min:0',
                'stock_available' => 'nullable|boolean',
                'out_of_stock' => 'nullable|boolean',
                'back_order' => 'nullable|boolean',
                'is_ecommerce' => 'nullable|boolean',
                'product_description' => 'nullable|string',
                'adhesive_id' => 'nullable|array',
                'adhesive_id.*' => 'exists:adhesives,id',
                // Skip strict image validation for files converted from base64
                // 'product_image' => 'nullable|image|max:10240',
                // 'sample_images.*' => 'image|max:10240',
                // 'variations.*.image' => 'nullable|file|mimes:jpeg,jpg,png,gif,webp|max:10240',
                'param_names' => 'nullable|array',
                'param_values' => 'nullable|array',
                'zones' => 'nullable|array',
                'zones.*.enabled' => 'nullable|boolean',
                'zones.*.price' => 'nullable|numeric|min:0',
                'application_area_ids' => 'nullable|array',
                'application_area_ids.*' => 'exists:application_areas,id',
                'variations' => 'nullable|array',
                'variations.*.name' => 'required|string|max:255',
                'variations.*.value' => 'required|string|max:255',
                'variations.*.price' => 'nullable|numeric|min:0',
                'variations.*.zone_prices' => 'nullable|array',
                'variations.*.zone_prices.*' => 'nullable|numeric|min:0',
            ];
            
            $validator = \Validator::make($request->all(), $validationRules);
            
            if ($validator->fails()) {
                Log::error('Validation failed:', ['errors' => $validator->errors()->toArray()]);
                return response()->json([
                    'success' => false, 
                    'message' => 'Validation failed', 
                    'errors' => $validator->errors()
                ], 422);
            }
            
            Log::info('Validation passed successfully');
            
            // Manual file size validation (since we skipped strict image validation)
            if ($request->hasFile('product_image')) {
                $file = $request->file('product_image');
                if ($file->getSize() > 10240 * 1024) { // 10MB
                    return response()->json([
                        'success' => false, 
                        'message' => 'Product image file is too large (max 10MB)'
                    ], 422);
                }
            }
            
            DB::beginTransaction();
            try {
                // 1. Create ProductDetail
                // $isEcommerce already defined above for validation
                
                Log::info('About to create ProductDetail with data:', [
                'company_id' => $request->company_id,
                'category_id' => $isEcommerce ? null : $request->category_id,
                'is_ecommerce' => $isEcommerce ? 1 : 0,
                'product_description' => $isEcommerce && $request->filled('product_description') ? $request->product_description : null,
            ]);
            
            $productDetail = ProductDetail::create([
                'company_id' => $request->company_id,
                'category_id' => $isEcommerce ? null : $request->category_id,
                'name' => $request->name,
                'pdf_name' => $request->pdf_name,
                'product_code' => $request->product_code,
                'application_area' => $isEcommerce ? null : json_encode($request->application_area_ids ?? []),
                'length' => $isEcommerce ? null : $request->length,
                'width' => $isEcommerce ? null : $request->width,
                'thickness' => $isEcommerce ? null : $request->thickness,
                'unit' => $isEcommerce ? null : $request->unit,
                'gst_percentage' => $request->gst_percentage,
                'warranty_period' => $request->warranty_period,
                'warranty_type' => $request->warranty_type,
                'purchase_code' => $request->purchase_code,
                'purchase_cost' => $request->purchase_cost,
                'selling_code' => $request->selling_code,
                'selling_price' => $request->selling_price,
                'display_code' => $request->display_code,
                'display_cost' => $request->display_cost,
                'discount_price' => $request->discount_price,
                'stock_available' => $request->has('stock_available'),
                'out_of_stock' => $request->has('out_of_stock'),
                'back_order' => $request->has('back_order'),
                'is_ecommerce' => $isEcommerce ? 1 : 0,
                'product_description' => $isEcommerce && $request->filled('product_description') ? $request->product_description : null,
                'adhesive_id' => $isEcommerce ? null : json_encode($request->adhesive_id ?? []),
                'other_parameters' => $isEcommerce ? null : $this->processOtherParameters($request)
            ]);
            
            Log::info('Product created:', [
                'id' => $productDetail->id,
                'is_ecommerce' => $productDetail->is_ecommerce,
                'product_description' => $productDetail->product_description,
                'category_id' => $productDetail->category_id
            ]);

            // 2. Product Image
            $mainProductImage = null;
            Log::info('Checking for product image:', [
                'hasFile' => $request->hasFile('product_image'),
                'files' => $request->allFiles()
            ]);
            
            if ($request->hasFile('product_image')) {
                $imagePath = $request->file('product_image')->store('products', 'public');
                Log::info('Product image uploaded:', ['path' => $imagePath]);
                
                $mainProductImage = Productimg::create([
                    'productdetail_id' => $productDetail->id,
                    'image_path' => $imagePath
                ]);
                
                Log::info('Product image saved to database:', [
                    'image_id' => $mainProductImage->id,
                    'productdetail_id' => $productDetail->id,
                    'image_path' => $imagePath
                ]);
            } else {
                Log::warning('No product image file found in request');
            }

            // 3. Sample Images
            if ($request->hasFile('sample_images')) {
                Log::info('Sample images received:', ['count' => count($request->file('sample_images'))]);
                foreach ($request->file('sample_images') as $sampleImage) {
                    Log::info('Sample image name:', ['name' => $sampleImage->getClientOriginalName()]);
                    $imagePath = $sampleImage->store('samples', 'public');
                    ProductSample::create([
                        'productdetail_id' => $productDetail->id,
                        'product_img_id' => $mainProductImage ? $mainProductImage->id : null,
                        'image_path' => $imagePath
                    ]);
                }
            }

                        // 4. Variations
            // 4. Variations with Zone Prices
            if ($request->has('variations')) {
                Log::info('Processing variations:', $request->variations);
                Log::info('Raw variations data:', $request->all());
                foreach ($request->variations as $variation) {
                    if (empty($variation['name']) || empty($variation['value'])) {
                        Log::info('Skipping incomplete variation:', $variation);
                        continue; // Skip incomplete
                    }
                
                    $variationType = $variation['name'] ?? $variation['type'];
                
                    $variationData = [
                        'productdetail_id' => $productDetail->id,
                        'variation_type' => $variationType,
                        'variation_value' => $variation['value'],
                        'variation_price' => $variation['price'] ?? 0,
                    ];
                
                    Log::info('Creating variation with data:', $variationData);
                
                    if (!empty($variation['image']) && $variation['image'] instanceof \Illuminate\Http\UploadedFile) {
                        $variationData['image_path'] = $variation['image']->store('variations', 'public');
                    }
                
                    $createdVariation = ProductVariation::create($variationData);
                    Log::info('Created variation:', $createdVariation->toArray());
                    
                    // Save zone prices if present
                    if (!empty($variation['zone_prices'])) {
                        Log::info('Processing zone prices for variation:', $variation['zone_prices']);
                        Log::info('Zone prices keys:', array_keys($variation['zone_prices']));
                        
                        // Filter out zones that are not selected (null or empty values)
                        $selectedZones = array_filter($variation['zone_prices'], function($price) {
                            return $price !== null && $price !== '';
                        });
                        
                        Log::info('Only processing SELECTED zones for variation:', array_keys($selectedZones));
                        
                        foreach ($selectedZones as $zoneId => $zonePrice) {
                            // Simple logic: 
                            // If '1.0' is sent (meaning no price entered), multiply by variation_price
                            // Otherwise, use the exact value entered
                            $finalZonePrice = null;
                            $calculation = '';
                            
                            if ($zonePrice == 1.0 || $zonePrice == '1.0' || $zonePrice == '1') {
                                // '1.0' means no price was entered, use variation_price × 1
                                $baseVariationPrice = $variation['price'] ?? $createdVariation->variation_price ?? 0;
                                $finalZonePrice = (float)$baseVariationPrice * 1.0;
                                $calculation = 'auto (1.0 × variation_price)';
                            } else {
                                // Use the exact entered value
                                $finalZonePrice = $zonePrice;
                                $calculation = 'manual (entered value: ' . $zonePrice . ')';
                            }

                            $zonePriceData = [
                                'product_variation_id' => $createdVariation->id,
                                'zone_id' => $zoneId,
                                'price' => $finalZonePrice,
                            ];
                            Log::info('Creating variation zone price for SELECTED zone:', array_merge($zonePriceData, [
                                'input_price' => $zonePrice,
                                'variation_price' => $variation['price'] ?? $createdVariation->variation_price,
                                'calculation' => $calculation
                            ]));
                            ProductVariationZonePrice::create($zonePriceData);
                        }
                        
                        Log::info('Finished processing SELECTED zones for variation. Total zones processed:', ['count' => count($selectedZones)]);
                    }
                }
                
            }
                

            // 5. Zone Prices
            if ($request->has('zones')) {
                Log::info('Processing product zone prices:', ['zones' => $request->zones]);
                
                foreach ($request->zones as $zoneId => $zoneData) {
                    // ONLY process zones that are explicitly enabled (checkbox checked)
                    $isEnabled = !empty($zoneData['enabled']) && $zoneData['enabled'] == '1';
                    
                    Log::info("Zone $zoneId status:", [
                        'enabled_flag' => $zoneData['enabled'] ?? null,
                        'price' => $zoneData['price'] ?? null,
                        'isEnabled' => $isEnabled
                    ]);
                    
                    if ($isEnabled) {
                        // Check if a custom price was entered
                        $hasCustomPrice = isset($zoneData['price']) && 
                                        $zoneData['price'] !== '' && 
                                        $zoneData['price'] !== null && 
                                        $zoneData['price'] != '1.0' && 
                                        $zoneData['price'] != 1.0 && 
                                        $zoneData['price'] != '1';
                        
                        if ($hasCustomPrice) {
                            // Custom price entered, use it
                            $zonePrice = $zoneData['price'];
                            $calculation = 'manual (entered value: ' . $zoneData['price'] . ')';
                        } else {
                            // No custom price (empty or 1.0), multiply by selling_price
                            $zonePrice = $request->selling_price * 1.0;
                            $calculation = 'auto (1.0 × selling_price = ' . $request->selling_price . ')';
                        }
                        
                        $created = ProductZonePrice::create([
                            'product_detail_id' => $productDetail->id,
                            'zone_id' => $zoneId,
                            'selling_price' => $zonePrice
                        ]);
                        
                        Log::info("Product zone price saved:", [
                            'id' => $created->id,
                            'zone_id' => $zoneId,
                            'enabled' => $zoneData['enabled'],
                            'input_price' => $zoneData['price'] ?? 'not provided',
                            'product_selling_price' => $request->selling_price,
                            'final_price' => $zonePrice,
                            'calculation' => $calculation
                        ]);
                    } else {
                        Log::info("Skipping zone $zoneId - not explicitly enabled");
                    }
                }
            } else {
                Log::info('No zones data in request');
            }

            DB::commit();
            Log::info('Product created successfully, returning success response');
            return response()->json(['success' => true, 'message' => 'Product created successfully', 'id' => $productDetail->id]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Product creation failed:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            return response()->json([
                'success' => false, 
                'message' => 'Failed to create product', 
                'error' => $e->getMessage()
            ], 500);
        }
        } catch (\Exception $outerException) {
            Log::error('Outer exception caught (validation or other):', [
                'error' => $outerException->getMessage(),
                'trace' => $outerException->getTraceAsString(),
                'file' => $outerException->getFile(),
                'line' => $outerException->getLine()
            ]);
            return response()->json([
                'success' => false, 
                'message' => 'Server error occurred', 
                'error' => $outerException->getMessage()
            ], 500);
        }
    }

    private function processOtherParameters(Request $request)
    {
        $otherParameters = [];
        if ($request->has('param_names') && $request->has('param_values')) {
            $paramNames = $request->param_names;
            $paramValues = $request->param_values;
            for ($i = 0; $i < count($paramNames); $i++) {
                if (!empty($paramNames[$i]) && !empty($paramValues[$i])) {
                    $otherParameters[$paramNames[$i]] = $paramValues[$i];
                }
            }
        }
        return $otherParameters;
    }

    public function storeProductForm(Request $request)
    {
        $request->validate([
            'productdetail_id' => 'required|exists:productdetails,id',
            'product_image' => 'nullable|image|max:10240', // Added validation for the image
            'pdf_name' => 'required|string|max:255',
            'product_code' => 'nullable|string|max:50',
            'product_color' => 'nullable|string|max:50',
            'purchase_cost' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'stock_available' => 'nullable|boolean',
            'low_stock' => 'nullable|boolean',
            'back_order' => 'nullable|boolean',
            'application_area_ids' => 'nullable|array',
            'application_area_ids.*' => 'exists:application_areas,id',
        ]);

        try {
            $imagePath = null;
            if ($request->hasFile('product_image')) {
                $imagePath = $request->file('product_image')->store('products', 'public');
            }

            $productImage = Productimg::create([
                'productdetail_id' => $request->productdetail_id,
                'image_path' => $imagePath, // Save the image path
                'pdf_name' => $request->pdf_name,
                'product_code' => $request->product_code,
                'product_color' => $request->product_color,
                'purchase_cost' => $request->purchase_cost,
                'selling_price' => $request->selling_price,
                'discount_price' => $request->discount_price,
                'stock_available' => $request->boolean('stock_available'),
                'low_stock' => $request->boolean('low_stock'),
                'back_order' => $request->boolean('back_order'),
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Product form details saved successfully',
                'product_image' => $productImage
            ]);
        } catch (\Exception $e) {
            Log::error('Product form details creation error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error saving product form details: ' . $e->getMessage()
            ], 500);
        }
    }

    public function storeProductImage(Request $request)
    {
        $request->validate([
            'productdetail_id' => 'required|exists:productdetails,id',
            'product_image' => 'required|image|max:10240', // 10MB max
        ]);

        try {
            $productImagePath = $request->file('product_image')->store('products', 'public');
            
            $productImage = Productimg::where('productdetail_id', $request->productdetail_id)
                ->update(['image_path' => $productImagePath]);

            return response()->json([
                'success' => true,
                'message' => 'Product image saved successfully',
                'product_image' => $productImage
            ]);
        } catch (\Exception $e) {
            Log::error('Product image upload error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error uploading product image: ' . $e->getMessage()
            ], 500);
        }
    }

    public function storeSampleImages(Request $request)
    {
        $request->validate([
            'product_image_id' => 'required|exists:productimgs,id',
            'productdetail_id' => 'required|exists:productdetails,id',
            'sample_images.*' => 'required|image|max:10240', // 10MB max per image
        ]);

        try {
            DB::beginTransaction();

            $uploadedImages = [];
            
            if ($request->hasFile('sample_images')) {
                foreach ($request->file('sample_images') as $image) {
                    $path = $image->store('products/samples', 'public');
                    $sampleImage = ProductSample::create([
                        'productdetail_id' => $request->product_detail_id,
                        'product_img_id' => $request->product_image_id,
                        'image_path' => $path
                    ]);
                    $uploadedImages[] = $sampleImage;
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Sample images uploaded successfully',
                'sample_images' => $uploadedImages
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Sample images upload error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error uploading sample images: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        $product = ProductDetail::with(['company', 'category', 'images', 'sampleImages', 'zonePrices.zone'])
            ->findOrFail($id);
        
        $selectedAdhesives = [];
        if (isset($product->adhesive_id)) {
            if (is_array($product->adhesive_id)) {
                if (count($product->adhesive_id) === 1 && is_string($product->adhesive_id[0]) && str_contains($product->adhesive_id[0], ',')) {
                    $selectedAdhesives = array_map('trim', explode(',', $product->adhesive_id[0]));
                } else {
                    $selectedAdhesives = $product->adhesive_id;
                }
            } elseif (is_string($product->adhesive_id) && $product->adhesive_id !== '') {
                $selectedAdhesives = array_map('trim', explode(',', $product->adhesive_id));
            }
        }
        $adhesives = Adhesive::whereIn('id', $selectedAdhesives)->get();
        
        $application_areas = ApplicationArea::all();
        
        return view('products.show', compact('product', 'adhesives', 'application_areas'));
    }

    public function edit($id)
    {
        $product = ProductDetail::with(['images', 'sampleImages', 'zonePrices', 'variations.zonePrices.zone'])->findOrFail($id);
        $companies = Company::select('id', 'name')->get();
        $categories = Category::select('id', 'name')->get();
        $adhesives = Adhesive::select('id', 'name')->get();
        $zones = Zone::select('id', 'zones')->get();
        $application_areas = ApplicationArea::all();

        // Get selected adhesives
        $selectedAdhesives = $product->adhesive_id ?? [];

        return view('products.edit', compact(
            'product',
            'companies',
            'categories',
            'adhesives',
            'selectedAdhesives',
            'zones',
            'application_areas'
        ));
    }

    public function update(Request $request, $id)
    {
        Log::info('Product update request received:', [
            'id' => $id,
            'request_data' => $request->all(),
            'files' => $request->hasFile('product_image') ? 'Has product image' : 'No product image',
            'sample_images' => $request->hasFile('sample_images') ? count($request->file('sample_images')) : 0
        ]);

        $request->validate([
            'company_id' => 'required|exists:companies,id',
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'pdf_name' => 'nullable|string|max:255',
            'product_code' => 'nullable|string|max:255',
            'length' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'thickness' => 'nullable|numeric|min:0',
            'unit' => 'nullable|string|max:10',
            'gst_percentage' => 'nullable|numeric|min:0',
            'warranty_period' => 'nullable|integer|min:0',
            'warranty_type' => 'nullable|string|in:months,years',
            'purchase_cost' => 'nullable|numeric|min:0',
            'selling_price' => 'nullable|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'stock_available' => 'nullable|boolean',
            'out_of_stock' => 'nullable|boolean',
            'back_order' => 'nullable|boolean',
            'is_ecommerce' => 'nullable|boolean',
            'product_description' => 'nullable|string',
            'adhesive_id' => 'nullable|array',
            'adhesive_id.*' => 'exists:adhesives,id',
            'product_image' => 'nullable|image|max:10240', // 10MB max
            'sample_images' => 'nullable|array',
            'sample_images.*' => 'image|max:10240',
            'param_names' => 'nullable|array',
            'param_values' => 'nullable|array',
            'zones' => 'nullable|array',
            'zones.*.enabled' => 'boolean',
            'zones.*.price' => 'nullable|numeric|min:0',
            'application_area_ids' => 'nullable|array',
            'application_area_ids.*' => 'exists:application_areas,id',
        ]);

        try {
            DB::beginTransaction();
            
            $product = ProductDetail::findOrFail($id);
            Log::info('Found product:', ['product_id' => $product->id, 'current_data' => $product->toArray()]);
            
            // Prepare the data for update
            $isEcommerce = $request->boolean('is_ecommerce');
            
            $data = [
                'company_id' => $request->company_id,
                'category_id' => $isEcommerce ? null : $request->category_id,
                'name' => $request->name,
                'pdf_name' => $request->pdf_name,
                'product_code' => $request->product_code,
                'length' => $isEcommerce ? null : $request->length,
                'width' => $isEcommerce ? null : $request->width,
                'thickness' => $isEcommerce ? null : $request->thickness,
                'unit' => $isEcommerce ? null : $request->unit,
                'gst_percentage' => $request->gst_percentage,
                'warranty_period' => $request->warranty_period,
                'warranty_type' => $request->warranty_type,
                'purchase_cost' => $request->purchase_cost,
                'selling_price' => $request->selling_price,
                'discount_price' => $request->discount_price,
                'stock_available' => $request->boolean('stock_available'),
                'out_of_stock' => $request->boolean('out_of_stock'),
                'back_order' => $request->boolean('back_order'),
                'is_ecommerce' => $isEcommerce,
                'product_description' => $isEcommerce && $request->filled('product_description') ? $request->product_description : null,
                'purchase_code' => $request->purchase_code,
                'selling_code' => $request->selling_code,
                'display_code' => $request->display_code,
                'display_cost' => $request->display_cost,
            ];

            // Handle application_area_ids - only update if provided and not e-commerce
            if ($isEcommerce) {
                $data['application_area'] = null;
                Log::info('Application area set to null for e-commerce product');
            } elseif ($request->has('application_area_ids') && is_array($request->application_area_ids)) {
                $data['application_area'] = json_encode($request->application_area_ids);
                Log::info('Application area updated:', ['application_area' => $request->application_area_ids]);
            }

            Log::info('Data to update:', $data);

            // Handle adhesive_id - only update if provided and not e-commerce
            if ($isEcommerce) {
                $data['adhesive_id'] = null;
                Log::info('Adhesive IDs set to null for e-commerce product');
            } elseif ($request->has('adhesive_id') && is_array($request->adhesive_id) && !empty($request->adhesive_id)) {
                $data['adhesive_id'] = json_encode($request->adhesive_id);
                Log::info('Adhesive IDs updated:', ['adhesive_id' => $request->adhesive_id]);
            } elseif ($request->has('adhesive_id') && empty($request->adhesive_id)) {
                // If adhesive_id is explicitly empty, set it to empty array
                $data['adhesive_id'] = json_encode([]);
                Log::info('Adhesive IDs cleared');
            }
            // If adhesive_id is not provided in request, keep existing value
            
            // Handle custom parameters (param_names and param_values from form)
            if ($isEcommerce) {
                $data['other_parameters'] = null;
                Log::info('Custom parameters set to null for e-commerce product');
            } elseif ($request->has('param_names') && $request->has('param_values')) {
                $customParams = [];
                $paramNames = $request->param_names;
                $paramValues = $request->param_values;
                
                for ($i = 0; $i < count($paramNames); $i++) {
                    if (!empty($paramNames[$i]) && isset($paramValues[$i]) && !empty($paramValues[$i])) {
                        $customParams[] = [
                            'name' => $paramNames[$i],
                            'value' => $paramValues[$i]
                        ];
                    }
                }
                $data['other_parameters'] = $customParams;
                Log::info('Custom parameters processed:', ['other_parameters' => $customParams]);
            }
            
            // Update product
            Log::info('Updating product with data:', $data);
            $product->update($data);
            Log::info('Product updated successfully');

            // Handle product image upload
            if ($request->hasFile('product_image')) {
                Log::info('Processing product image upload');
                // Delete old image if exists
                $existingImage = $product->images()->first();
                if ($existingImage && $existingImage->image_path) {
                    Storage::disk('public')->delete($existingImage->image_path);
                    Log::info('Deleted old image:', ['path' => $existingImage->image_path]);
                }
                
                // Store new image
                $imagePath = $request->file('product_image')->store('products', 'public');
                Log::info('Stored new image:', ['path' => $imagePath]);
                
                if ($existingImage) {
                    // Update existing image record
                    $existingImage->update(['image_path' => $imagePath]);
                    Log::info('Updated existing image record');
                } else {
                    // Create new image record
                    Productimg::create([
                        'productdetail_id' => $product->id,
                        'image_path' => $imagePath
                    ]);
                    Log::info('Created new image record');
                }
            }

            // Handle sample images upload
            if ($request->hasFile('sample_images')) {
                Log::info('Processing sample images upload:', ['count' => count($request->file('sample_images'))]);
                foreach ($request->file('sample_images') as $sampleImage) {
                    $imagePath = $sampleImage->store('samples', 'public');
                    ProductSample::create([
                        'productdetail_id' => $product->id,
                        'image_path' => $imagePath
                    ]);
                    Log::info('Created sample image:', ['path' => $imagePath]);
                }
            }

            // Handle new variations (from the newVariations array in JavaScript)
            if ($request->has('new_variations')) {
                Log::info('Processing new variations:', ['count' => count($request->new_variations)]);
                foreach ($request->new_variations as $index => $incoming) {
                    $newVariationData = [
                        'productdetail_id' => $product->id,
                        'variation_type' => $incoming['name'] ?? null,
                        'variation_value' => $incoming['value'] ?? null,
                        'image_path' => null,
                        'variation_price' => $incoming['price'] ?? null,
                        // Persist raw zone_prices JSON in the variations table if present
                        'zone_prices' => $incoming['zone_prices'] ?? null,
                    ];

                    // Store image file if provided (Laravel keeps files under request->file())
                    $file = $request->file("new_variations.$index.image");
                    if ($file instanceof \Illuminate\Http\UploadedFile) {
                        $newVariationData['image_path'] = $file->store('variations', 'public');
                    }

                    $createdVariation = ProductVariation::create($newVariationData);
                    Log::info('Created new variation', [
                        'variation_id' => $createdVariation->id,
                        'productdetail_id' => $createdVariation->productdetail_id,
                        'variation_type' => $createdVariation->variation_type,
                        'variation_value' => $createdVariation->variation_value,
                        'variation_price' => $createdVariation->variation_price,
                        'zone_prices' => $createdVariation->zone_prices,
                    ]);

                    // Create variation zone price rows if zone_prices were submitted
                    if (isset($incoming['zone_prices']) && is_array($incoming['zone_prices'])) {
                        foreach ($incoming['zone_prices'] as $zoneId => $rawPrice) {
                            if ($rawPrice === '' || $rawPrice === null) {
                                continue;
                            }
                            $price = (float) $rawPrice;
                            if ($price > 0) {
                                $pvzp = ProductVariationZonePrice::create([
                                    'product_variation_id' => $createdVariation->id,
                                    'zone_id' => (int) $zoneId,
                                    'price' => $price,
                                ]);
                                Log::info('Created ProductVariationZonePrice', $pvzp->toArray());
                            }
                        }
                    }
                }
            }

            // Handle zone prices
            if ($request->has('zones')) {
                Log::info('Processing zone prices:', ['zones' => $request->zones]);
                // Delete existing zone prices
                DB::table('product_zone_prices')->where('product_detail_id', $product->id)->delete();

                // Insert new zone prices
                foreach ($request->zones as $zoneId => $zoneData) {
                    if (isset($zoneData['enabled']) && $zoneData['enabled']) {
                        // If price is 1.0, use selling_price * 1.0; else use entered price
                        if (isset($zoneData['price']) && $zoneData['price'] !== '' && $zoneData['price'] !== null) {
                            if ($zoneData['price'] == 1.0 || $zoneData['price'] == '1.0' || $zoneData['price'] == '1') {
                                $zonePrice = $request->selling_price * 1.0;
                            } else {
                                $zonePrice = $zoneData['price'];
                            }
                        } else {
                            $zonePrice = $request->selling_price * 1.0;
                        }
                        DB::table('product_zone_prices')->insert([
                            'product_detail_id' => $product->id,
                            'zone_id' => $zoneId,
                            'selling_price' => $zonePrice,
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);
                        Log::info('Created zone price:', [
                            'zone_id' => $zoneId,
                            'price' => $zoneData['price'] ?? null,
                            'selling_price' => $request->selling_price,
                            'final_price' => $zonePrice,
                            'calculation' => (isset($zoneData['price']) && ($zoneData['price'] == 1.0 || $zoneData['price'] == '1.0' || $zoneData['price'] == '1')) ? 'auto (1.0 × selling_price)' : 'manual'
                        ]);
                    }
                }
            } else {
                // If no zones data is provided, delete all zone prices
                DB::table('product_zone_prices')->where('product_detail_id', $product->id)->delete();
                Log::info('Deleted all zone prices for product');
            }
            
            DB::commit();
            Log::info('Product update completed successfully');
            return redirect()->back()->with('success', 'Product updated successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Product update error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);
            return redirect()->back()->with('error', 'Error updating product: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            
            // Find the product with all its relationships
            $product = ProductDetail::with(['images', 'sampleImages'])->findOrFail($id);
            
            Log::info('Starting deletion of product ID: ' . $id);
            
            // Delete associated images from storage
            foreach ($product->images as $image) {
                if ($image->image_path) {
                    Log::info('Deleting image from storage: ' . $image->image_path);
                    Storage::disk('public')->delete($image->image_path);
                }
            }
            
            foreach ($product->sampleImages as $sample) {
                if ($sample->image_path) {
                    Log::info('Deleting sample image from storage: ' . $sample->image_path);
                    Storage::disk('public')->delete($sample->image_path);
                }
            }
            
            // Delete related records first
            Log::info('Deleting related records for product ID: ' . $id);
            $product->images()->delete();
            $product->sampleImages()->delete();
            
            // Delete the product
            Log::info('Deleting main product record ID: ' . $id);
            $product->delete();
            
            DB::commit();
            Log::info('Successfully deleted product ID: ' . $id);
            
            return response()->json([
                'success' => true,
                'message' => 'Product and all associated data deleted successfully',
                'redirect' => false
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Product deletion error for ID ' . $id . ': ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Error deleting product: ' . $e->getMessage()
            ], 500);
        }
    }

    public function removeProductImage($id)
    {
        try {
            DB::beginTransaction();
            
            $image = Productimg::findOrFail($id);
            
            // Delete the file from storage
            if ($image->image_path) {
                Storage::disk('public')->delete($image->image_path);
            }
            
            // Delete the database record
            $image->delete();
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Product image deleted successfully'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Product image deletion error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error deleting product image: ' . $e->getMessage()
            ], 500);
        }
    }

    public function removeSampleImage($id)
    {
        try {
            DB::beginTransaction();
            
            $sampleImage = ProductSample::findOrFail($id);
            
            // Delete the file from storage
            if ($sampleImage->image_path) {
                Storage::disk('public')->delete($sampleImage->image_path);
            }
            
            // Delete the database record
            $sampleImage->delete();
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Sample image deleted successfully'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Sample image deletion error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error deleting sample image: ' . $e->getMessage()
            ], 500);
        }
    }

    public function editProductImage($id, $product_id)
    {
        $productImage = Productimg::with('productDetail')->findOrFail($id);
        $product = ProductDetail::findOrFail($product_id);
        
        return view('products.edit-image', compact('productImage', 'product'));
    }

    public function getProductImage($id)
    {
        try {
            $productImage = Productimg::findOrFail($id);
            
            // Get the full URL for the image
            $imageUrl = $productImage->image_path ? asset('storage/' . $productImage->image_path) : null;
            
            return response()->json([
                'success' => true,
                'product_image' => [
                    'id' => $productImage->id,
                    'pdf_name' => $productImage->pdf_name,
                    'product_code' => $productImage->product_code,
                    'product_color' => $productImage->product_color,
                    'purchase_cost' => $productImage->purchase_cost,
                    'selling_price' => $productImage->selling_price,
                    'discount_price' => $productImage->discount_price,
                    'stock_available' => $productImage->stock_available,
                    'image_path' => $productImage->image_path,
                    'image_url' => $imageUrl
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching product image: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error fetching product image: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateProductImage(Request $request, $id)
    {
        $request->validate([
            'pdf_name' => 'required|string|max:255',
            'product_code' => 'nullable|string|max:50',
            'product_color' => 'nullable|string|max:50',
            'purchase_cost' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'stock_available' => 'required|boolean',
            'product_image' => 'nullable|image|max:10240', // 10MB max
        ]);

        try {
            DB::beginTransaction();
            
            $productImage = Productimg::findOrFail($id);
            
            // Update image if new one is uploaded
            if ($request->hasFile('product_image')) {
                // Delete old image
                if ($productImage->image_path) {
                    Storage::disk('public')->delete($productImage->image_path);
                }
                // Store new image
                $imagePath = $request->file('product_image')->store('products', 'public');
                $productImage->image_path = $imagePath;
            }

            // Update other fields
            $productImage->pdf_name = $request->pdf_name;
            $productImage->product_code = $request->product_code;
            $productImage->product_color = $request->product_color;
            $productImage->purchase_cost = $request->purchase_cost;
            $productImage->selling_price = $request->selling_price;
            $productImage->discount_price = $request->discount_price;
            $productImage->stock_available = $request->stock_available;
            $productImage->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Product image updated successfully',
                'product_image' => $productImage
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Product image update error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error updating product image: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getSampleImage($id)
    {
        try {
            $sampleImage = ProductSample::findOrFail($id);
            
            return response()->json([
                'success' => true,
                'sample_image' => [
                    'id' => $sampleImage->id,
                    'image_path' => $sampleImage->image_path
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching sample image: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error fetching sample image: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateSampleImage(Request $request, $id)
    {
        $request->validate([
            'sample_image' => 'required|image|max:10240', // 10MB max
        ]);

        try {
            $sampleImage = ProductSample::findOrFail($id);
            
            // Delete old image if exists
            if ($sampleImage->image_path) {
                Storage::disk('public')->delete($sampleImage->image_path);
            }

            // Store new image
            $path = $request->file('sample_image')->store('products/samples', 'public');
            
            // Update record
            $sampleImage->update([
                'image_path' => $path
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Sample image updated successfully',
                'sample_image' => [
                    'id' => $sampleImage->id,
                    'image_path' => $sampleImage->image_path
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Error updating sample image: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error updating sample image: ' . $e->getMessage()
            ], 500);
        }
    }

    public function addSampleImage(Request $request)
    {
        try {
            $request->validate([
                'product_id' => 'required|exists:productdetails,id',
                'sample_image' => 'required|image|max:10240', // 10MB max
            ]);

            DB::beginTransaction();

            if ($request->hasFile('sample_image')) {
                // Get the main product image ID
                $mainProductImage = Productimg::where('product_detail_id', $request->product_id)
                    ->latest()
                    ->first();

                if (!$mainProductImage) {
                    throw new \Exception('Please save the main product image first before adding sample images');
                }

                $imagePath = $request->file('sample_image')->store('products/samples', 'public');
                
                $sampleImage = ProductSample::create([
                    'productdetail_id' => $request->product_id,
                    'product_img_id' => $mainProductImage ? $mainProductImage->id : null,
                    'image_path' => $imagePath
                ]);

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Sample image added successfully',
                    'sample_image' => [
                        'id' => $sampleImage->id,
                        'image_path' => $sampleImage->image_path,
                        'image_url' => asset('storage/' . $sampleImage->image_path)
                    ]
                ]);
            }

            throw new \Exception('No image file provided');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error adding sample image: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error adding sample image: ' . $e->getMessage()
            ], 500);
        }
    }

    public function bulkDelete(Request $request)
    {
        try {
            $request->validate([
                'ids' => 'required|array',
                'ids.*' => 'exists:productdetails,id'
            ]);

            if (empty($request->ids)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please select at least one product to delete'
                ], 400);
            }

            DB::beginTransaction();

            $products = ProductDetail::with(['images', 'sampleImages'])
                ->whereIn('id', $request->ids)
                ->get();

            if ($products->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No products found to delete'
                ], 404);
            }

            foreach ($products as $product) {
                // Delete associated images from storage
                foreach ($product->images as $image) {
                    if ($image->image_path) {
                        Storage::disk('public')->delete($image->image_path);
                    }
                }
                
                foreach ($product->sampleImages as $sample) {
                    if ($sample->image_path) {
                        Storage::disk('public')->delete($sample->image_path);
                    }
                }
                
                // Delete related records first
                $product->images()->delete();
                $product->sampleImages()->delete();
                
                // Delete the product
                $product->delete();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => count($request->ids) . ' products deleted successfully',
                'redirect' => false
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Bulk product deletion error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Error deleting products: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getImages($id)
    {
        try {
            $images = Productimg::where('productdetail_id', $id)->get();
            return response()->json([
                'success' => true,
                'images' => $images
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching product images: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error fetching product images: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getSampleImages($id)
    {
        $product = ProductDetail::findOrFail($id);
        $sampleImages = $product->sampleImages;
        
        return response()->json([
            'success' => true,
            'images' => $sampleImages
        ]);
    }
   
    

    public function updateVariation(Request $request, $id)
    {
        $request->validate([
            'variation_type' => 'required|string|max:255',
            'variation_value' => 'required|string|max:255',
            'image' => 'nullable|image|max:10240', // 10MB max
        ]);

        try {
            DB::beginTransaction();
            
            $variation = ProductVariation::findOrFail($id);
            
            // Update basic fields
            $variation->variation_type = $request->variation_type;
            $variation->variation_value = $request->variation_value;
            
            // Handle image upload if provided
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($variation->image_path) {
                    Storage::disk('public')->delete($variation->image_path);
                }
                
                // Store new image
                $imagePath = $request->file('image')->store('variations', 'public');
                $variation->image_path = $imagePath;
            }
            
            $variation->save();
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Variation updated successfully',
                'variation' => $variation
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Variation update error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Error updating variation: ' . $e->getMessage()
            ], 500);
        }
    }

    public function deleteVariation($id)
    {
        $variation = ProductVariation::findOrFail($id);
        $variation->delete();
        return response()->json(['success' => true]);
    }

    // Debug method to check adhesives in database
    public function debugAdhesives()
    {
        $allAdhesives = Adhesive::select('id', 'name')->get();
        $adhesiveIds = $allAdhesives->pluck('id')->toArray();
        
        return response()->json([
            'total_adhesives' => $allAdhesives->count(),
            'adhesive_ids' => $adhesiveIds,
            'adhesives' => $allAdhesives->toArray(),
            'message' => 'Check if ID 7 exists in the adhesives table'
        ]);
    }

    public function getVariationImage($id, $color)
    {
        try {
            $variation = ProductVariation::where('productdetail_id', $id)
                ->where('variation_type', 'color')
                ->where('variation_value', $color)
                ->first();
            
            if ($variation && $variation->image_path) {
                return response()->json([
                    'success' => true,
                    'image_path' => asset('storage/' . $variation->image_path),
                    'color' => $color
                ]);
            } else {
                // Return default product image if no variation image found
                $product = ProductDetail::findOrFail($id);
                $defaultImage = $product->images->first();
                
                if ($defaultImage && $defaultImage->image_path) {
                    return response()->json([
                        'success' => true,
                        'image_path' => asset('storage/' . $defaultImage->image_path),
                        'color' => $color,
                        'is_default' => true
                    ]);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'No image found for this color variation',
                        'image_path' => asset('images/default.png')
                    ]);
                }
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching variation image',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updateClearancePrice(Request $request, $productId)
    {
        $request->validate([
            'clearance_price' => 'required|numeric|min:0',
        ]);

        // Since productdetails is your product table, use the ID directly
        $productDetail = ProductDetail::find($productId);

        if (!$productDetail) {
            return response()->json(['success' => false, 'message' => 'Product not found.'], 404);
        }

        $productDetail->clearance_price = $request->clearance_price;
        $productDetail->save();

        return response()->json(['success' => true, 'message' => 'Clearance price updated successfully.']);
    }

    public function updateVariationPricing(Request $request, $id)
    {
        $request->validate([
            'variation_id' => 'required|exists:product_variations,id',
            'base_price' => 'required|numeric|min:0',
            'zone_prices' => 'required|json'
        ]);

        try {
            DB::beginTransaction();
            
            $variation = ProductVariation::findOrFail($id);
            $zonePrices = json_decode($request->zone_prices, true);
            
            // Update variation base price
            $variation->update([
                'variation_price' => $request->base_price
            ]);
            
            // Update or create zone prices
            foreach ($zonePrices as $zoneId => $price) {
                if ($price > 0) {
                    ProductVariationZonePrice::updateOrCreate(
                        [
                            'product_variation_id' => $variation->id,
                            'zone_id' => $zoneId
                        ],
                        [
                            'price' => $price
                        ]
                    );
                } else {
                    // Remove zone price if price is 0 or negative
                    ProductVariationZonePrice::where([
                        'product_variation_id' => $variation->id,
                        'zone_id' => $zoneId
                    ])->delete();
                }
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Variation pricing updated successfully',
                'variation' => $variation->fresh(['zonePrices.zone'])
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating variation pricing:', [
                'variation_id' => $id,
                'error' => $e->getMessage(),
                'request_data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error updating variation pricing: ' . $e->getMessage()
            ], 500);
        }
    }
}