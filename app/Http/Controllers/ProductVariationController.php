<?php

namespace App\Http\Controllers;

use App\Models\ProductVariation;
use App\Models\ProductVariationZonePrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductVariationController extends Controller
{
    /**
     * Update the specified variation.
     */
    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();
            
            $variation = ProductVariation::findOrFail($id);
            
            // Update basic variation fields
            $variation->update([
                'variation_type' => $request->variation_type,
                'variation_value' => $request->variation_value,
                'variation_price' => $request->variation_price ?? 0,
            ]);
            
            // Handle image upload if provided
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($variation->image_path && Storage::exists('public/' . $variation->image_path)) {
                    Storage::delete('public/' . $variation->image_path);
                }
                
                $imagePath = $request->file('image')->store('product-variations', 'public');
                $variation->update(['image_path' => $imagePath]);
            }
            
            // Handle zone pricing
            if ($request->has('zone_prices')) {
                $zonePrices = json_decode($request->zone_prices, true);
                
                // Delete existing zone prices
                $variation->zonePrices()->delete();
                
                // Create new zone prices
                foreach ($zonePrices as $zoneId => $price) {
                    if ($price && $price !== '') {
                        ProductVariationZonePrice::create([
                            'product_variation_id' => $variation->id,
                            'zone_id' => $zoneId,
                            'price' => $price,
                        ]);
                    }
                }
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Variation updated successfully',
                'variation' => $variation->load('zonePrices.zone')
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Error updating variation: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Remove the specified variation.
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            
            $variation = ProductVariation::findOrFail($id);
            
            // Delete associated zone prices
            $variation->zonePrices()->delete();
            
            // Delete image if exists
            if ($variation->image_path && Storage::exists('public/' . $variation->image_path)) {
                Storage::delete('public/' . $variation->image_path);
            }
            
            // Delete the variation
            $variation->delete();
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Variation deleted successfully'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Error deleting variation: ' . $e->getMessage()
            ], 500);
        }
    }
}
