<?php

namespace Modules\ProductManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ItemMasterRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'sku' => 'nullable|string|max:100',
            'itemcodeId' => 'nullable|string|max:100',
            'item_code' => 'nullable|string|max:100',
            'item_ref_code' => 'nullable|string|max:100',
            'itemName_en' => 'required_without:name_en|nullable|string|max:255',
            'name_en' => 'required_without:itemName_en|nullable|string|max:255',
            'itemName_ar' => 'required_without:name_ar|nullable|string|max:255',
            'name_ar' => 'required_without:itemName_ar|nullable|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'sub_category_id' => 'nullable|exists:sub_categories,id',
            'child_category_id' => 'nullable|exists:child_categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'brand' => 'nullable',
            'size' => 'nullable',
            'size.*' => 'nullable',
            'colors' => 'nullable',
            'colors.*' => 'nullable',
            'color' => 'nullable',
            'color.*' => 'nullable',
            'variants' => 'nullable',
            'variants.*' => 'nullable',
            'variants.*.size_id' => 'nullable|integer',
            'variants.*.color_id' => 'nullable|integer',
            'variants.*.sku' => 'nullable|string|max:100',
            'variants.*.cost_price' => 'nullable|numeric|min:0',
            'variants.*.selling_price' => 'nullable|numeric|min:0',
            'variants.*.min_retail_price' => 'nullable|numeric|min:0',
            'variants.*.offer_price' => 'nullable|numeric|min:0',
            'variants.*.barcode' => 'nullable|string|max:100',
            'variants.*.status' => 'nullable',
            'cost_price' => 'nullable|numeric|min:0',
            'selling_price' => 'nullable|numeric|min:0',
            'offer_price' => 'nullable|numeric|min:0',
            'itemMinRetailPrice' => 'nullable|numeric|min:0',
            'min_retail_price' => 'nullable|numeric|min:0',
            'itemProfitLevel' => 'nullable|string|max:50',
            'profit_level' => 'nullable|string|max:50',
            'itemMinimunQty' => 'nullable|integer|min:0',
            'itenMinimunQty' => 'nullable|integer|min:0',
            'min_qty' => 'nullable|integer|min:0',
            'itemReorderQty' => 'nullable|integer|min:0',
            'reorder_qty' => 'nullable|integer|min:0',
            'itemMaximunQty' => 'nullable|integer|min:0',
            'max_qty' => 'nullable|integer|min:0',
            'itemDescription' => 'required_without:description_en|nullable|string',
            'description_en' => 'required_without:itemDescription|nullable|string',
            'itemDescriptionAr' => 'required_without:description_ar|nullable|string',
            'description_ar' => 'required_without:itemDescriptionAr|nullable|string',
            'itemNote' => 'nullable|string',
            'note' => 'nullable|string',
            'itemTests' => 'nullable|string|max:255',
            'tests' => 'nullable|string|max:255',
            'itemSample' => 'nullable|string|max:255',
            'sample' => 'nullable|string|max:255',
            'itemResults' => 'nullable|string|max:255',
            'results' => 'nullable|string|max:255',
            'offer_product_status' => 'nullable',
            'best_selling_status' => 'nullable',
            'featured_product' => 'nullable',
            'new_arrival_product' => 'nullable',
            'trending_product' => 'nullable',
            'top_selling_product' => 'nullable',
            'value_from_start_date' => 'nullable|date',
            'offer_start_date' => 'nullable|date',
            'value_from_end_date' => 'nullable|date',
            'offer_end_date' => 'nullable|date',
            'master_image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'sub_images' => 'nullable|array',
            'sub_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'color_cover_images' => 'nullable|array',
            'color_cover_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'color_sub_images' => 'nullable|array',
            'color_sub_images.*' => 'nullable|array|max:10',
            'color_sub_images.*.*' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'color_images' => 'nullable|array',
            'color_images.*' => 'nullable|array|max:10',
            'color_images.*.*' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'color_primary' => 'nullable|array',
            'weight' => 'nullable|numeric|min:0',
            'length' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'height' => 'nullable|numeric|min:0',
            'is_return_eligible' => 'nullable',
            'return_period_days' => 'nullable|integer|min:0|max:365',
            'is_exchange_available' => 'nullable',
            'is_free_shipping' => 'nullable',
            'seo_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'slug' => 'nullable|string|max:191',
            'search_keywords' => 'nullable|string|max:500',
            'attributes' => 'nullable|array',
            'attributes.*' => 'nullable',
        ];
    }

    /**
     * Get the custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'itemName_en.required_without' => 'Title (English) is required.',
            'name_en.required_without' => 'Title (English) is required.',
            'itemName_ar.required_without' => 'Title (Arabic) is required.',
            'name_ar.required_without' => 'Title (Arabic) is required.',
            'itemDescription.required_without' => 'Description (English) is required.',
            'description_en.required_without' => 'Description (English) is required.',
            'itemDescriptionAr.required_without' => 'Description (Arabic) is required.',
            'description_ar.required_without' => 'Description (Arabic) is required.',
            'category_id.exists' => 'Selected Category is invalid.',
            'sub_category_id.exists' => 'Selected Sub Category is invalid.',
            'child_category_id.exists' => 'Selected Child Category is invalid.',
            'master_image.image' => 'The master image must be an image file.',
            'master_image.max' => 'The master image may not be greater than 2MB.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $costPrice = $this->input('cost_price');
            $sellingPrice = $this->input('selling_price');

            if ($costPrice !== null && $costPrice !== '' && is_numeric($costPrice) && (float) $costPrice > 0) {
                if ($sellingPrice === null || $sellingPrice === '' || ! is_numeric($sellingPrice)) {
                    $validator->errors()->add('selling_price', 'Selling price is required and must be greater than or equal to cost price.');
                } elseif ((float) $sellingPrice < (float) $costPrice) {
                    $validator->errors()->add('selling_price', 'Selling price cannot be less than cost price ('.number_format((float) $costPrice, 2).').');
                }
            } elseif ($sellingPrice !== null && $sellingPrice !== '' && is_numeric($sellingPrice) && $costPrice !== null && $costPrice !== '' && is_numeric($costPrice)) {
                if ((float) $sellingPrice < (float) $costPrice) {
                    $validator->errors()->add('selling_price', 'Selling price cannot be less than cost price ('.number_format((float) $costPrice, 2).').');
                }
            }

            $variants = $this->input('variants');
            if (is_string($variants)) {
                $variants = json_decode($variants, true) ?: [];
            }
            if (is_array($variants)) {
                foreach ($variants as $idx => $v) {
                    if (! is_array($v)) {
                        continue;
                    }
                    $vCost = isset($v['cost_price']) && $v['cost_price'] !== '' && is_numeric($v['cost_price']) ? (float) $v['cost_price'] : null;
                    $vSell = isset($v['selling_price']) && $v['selling_price'] !== '' && is_numeric($v['selling_price']) ? (float) $v['selling_price'] : null;

                    if ($vCost !== null && $vSell !== null && $vSell < $vCost) {
                        $skuText = ! empty($v['sku']) ? " ({$v['sku']})" : '';
                        $validator->errors()->add("variants.{$idx}.selling_price", "Variant{$skuText} selling price cannot be less than cost price (".number_format($vCost, 2).').');
                    }
                }
            }
        });
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}
