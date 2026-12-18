<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'brand_id' => [
                'nullable',
                'integer',
                Rule::exists('brands', 'id'),
                Rule::exists('brand_category', 'brand_id')
                    ->where(fn ($query) => $query->where('category_id', $this->input('category_id'))),
            ],
            'model' => ['nullable', 'string', 'max:255'],
            'cost_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'warranty_period' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'images' => ['nullable', 'array'],
            'images.*.image_url' => ['nullable', 'url', 'max:2048'],
            'images.*.image_type' => ['nullable', Rule::in(['main', 'gallery', 'thumbnail'])],
            'images.*.display_order' => ['nullable', 'integer', 'min:0'],
            'specifications' => ['nullable', 'array'],
            'specifications.*.name' => ['nullable', 'required_with:specifications.*.value', 'string', 'max:255'],
            'specifications.*.value' => ['nullable', 'required_with:specifications.*.name', 'string'],
            'sku' => ['required', 'string', 'max:100', 'unique:product_skus,sku'],
            'barcode' => ['nullable', 'string', 'max:100', 'unique:product_skus,barcode'],
            'sku_status' => ['required', Rule::in(['active', 'inactive'])],
        ];
    }

    public function messages(): array
    {
        return [
            'brand_id.exists' => 'The selected brand must be associated with the selected category.',
        ];
    }
}
