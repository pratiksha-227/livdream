<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'company_id' => 'required|exists:companies,id',
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'product_code' => 'required|string|unique:products,product_code,' . ($this->product ? $this->product->id : 'NULL') . ',id',
            'gst' => 'required|numeric',
            'warranty_duration' => 'nullable|integer',
            'warranty_type' => 'required|in:days,months,years',
            'adhesive_id' => 'required|exists:adhesives,id',
            'estimate_delivery_duration' => 'nullable|date',
            'estimate_delivery_type' => 'required|in:days,months',
            'unit' => 'required|string',
        ];

        // Add validation rules for product images if they are being uploaded
        if ($this->hasFile('product_image')) {
            $rules['product_image.*'] = 'image|max:10240'; // 10MB max
            $rules['pdf_name.*'] = 'nullable|string|max:255';
            $rules['product_color.*'] = 'nullable|string|max:255';
            $rules['product_code.*'] = 'nullable|string|max:255';
            $rules['purchase_cost.*'] = 'nullable|numeric';
            $rules['selling_price.*'] = 'nullable|numeric';
            $rules['discount_price.*'] = 'nullable|numeric';
            $rules['stock_available.*'] = 'nullable|boolean';
        }

        // Add validation rules for product sizes
        if ($this->has('length') || $this->has('width') || $this->has('thickness')) {
            $rules['length.*'] = 'nullable|numeric';
            $rules['width.*'] = 'nullable|numeric';
            $rules['thickness.*'] = 'nullable|numeric';
        }

        // Add validation rules for custom parameters
        if ($this->has('custom_keys')) {
            $rules['custom_keys.*'] = 'nullable|string|max:255';
            $rules['custom_values.*'] = 'nullable|string|max:255';
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'company_id.required' => 'Please select a company',
            'company_id.exists' => 'The selected company is invalid',
            'category_id.required' => 'Please select a category',
            'category_id.exists' => 'The selected category is invalid',
            'name.required' => 'Product name is required',
            'product_code.required' => 'Product code is required',
            'product_code.unique' => 'This product code is already in use',
            'gst.required' => 'GST percentage is required',
            'gst.numeric' => 'GST must be a number',
            'warranty_type.required' => 'Warranty type is required',
            'warranty_type.in' => 'Invalid warranty type selected',
            'adhesive_id.required' => 'Please select an adhesive',
            'adhesive_id.exists' => 'The selected adhesive is invalid',
         
            'unit.required' => 'Unit is required',
            'product_image.*.image' => 'The file must be an image',
            'product_image.*.max' => 'The image size must not exceed 10MB',
        ];
    }
} 