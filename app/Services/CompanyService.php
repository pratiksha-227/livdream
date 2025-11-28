<?php

namespace App\Services;

use App\Models\Company;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CompanyService
{
    /**
     * Create a new company
     */
    public function createCompany(array $data)
    {
        return DB::transaction(function () use ($data) {
            // Create the company
            $company = Company::create([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'address' => $data['address'] ?? null,
                'phone' => $data['phone'] ?? null,
                'email' => $data['email'] ?? null,
                'website' => $data['website'] ?? null,
                'user_id' => auth()->id(),
            ]);

            // Handle company logo if provided
            if (isset($data['logo'])) {
                $this->handleCompanyLogo($company, $data['logo']);
            }

            return $company;
        });
    }

    /**
     * Update an existing company
     */
    public function updateCompany(Company $company, array $data)
    {
        return DB::transaction(function () use ($company, $data) {
            // Update the company
            $company->update([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'address' => $data['address'] ?? null,
                'phone' => $data['phone'] ?? null,
                'email' => $data['email'] ?? null,
                'website' => $data['website'] ?? null,
            ]);

            // Handle company logo if provided
            if (isset($data['logo'])) {
                $this->handleCompanyLogo($company, $data['logo']);
            }

            return $company;
        });
    }

    /**
     * Delete a company and its related data
     */
    public function deleteCompany(Company $company)
    {
        return DB::transaction(function () use ($company) {
            // Delete company logo from storage if exists
            if ($company->logo && Storage::exists('public/' . $company->logo)) {
                Storage::delete('public/' . $company->logo);
            }
            
            // Delete the company
            $company->delete();
        });
    }

    /**
     * Handle company logo upload
     */
    private function handleCompanyLogo(Company $company, $logo)
    {
        // Delete old logo if exists
        if ($company->logo && Storage::exists('public/' . $company->logo)) {
            Storage::delete('public/' . $company->logo);
        }

        // Store new logo
        $logoPath = $logo->store('company-logos', 'public');
        $company->update(['logo' => $logoPath]);
    }
} 