<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\ProductManagement\Models\ProductAttribute;

class ProductAttributeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $attributes = [
            // Clothing Attributes
            [
                'name' => 'Fabric',
                'code' => 'fabric',
                'category_type' => 'clothing',
                'input_type' => 'select',
                'options' => ['100% Cotton', 'Polyester Blend', 'Pure Linen', 'Denim', 'Silk', 'Wool', 'Rayon', 'Spandex', 'Cotton Lycra'],
                'sort_order' => 1,
            ],
            [
                'name' => 'Fit Type',
                'code' => 'fit_type',
                'category_type' => 'clothing',
                'input_type' => 'select',
                'options' => ['Regular Fit', 'Slim Fit', 'Loose Fit', 'Oversized', 'Relaxed Fit', 'Tailored Fit'],
                'sort_order' => 2,
            ],
            [
                'name' => 'Pattern',
                'code' => 'pattern',
                'category_type' => 'clothing',
                'input_type' => 'select',
                'options' => ['Solid', 'Striped', 'Checked', 'Printed', 'Floral', 'Graphic Print', 'Textured', 'Tie-Dye'],
                'sort_order' => 3,
            ],
            [
                'name' => 'Sleeve Type',
                'code' => 'sleeve_type',
                'category_type' => 'clothing',
                'input_type' => 'select',
                'options' => ['Full Sleeve', 'Half Sleeve', 'Short Sleeve', 'Sleeveless', '3/4 Sleeve', 'Roll-up Sleeve'],
                'sort_order' => 4,
            ],
            [
                'name' => 'Neck Type',
                'code' => 'neck_type',
                'category_type' => 'clothing',
                'input_type' => 'select',
                'options' => ['Round Neck', 'V-Neck', 'Polo Collar', 'Mandarin / Chinese Collar', 'Spread Collar', 'Hooded', 'Crew Neck'],
                'sort_order' => 5,
            ],
            [
                'name' => 'Occasion',
                'code' => 'occasion',
                'category_type' => 'clothing',
                'input_type' => 'select',
                'options' => ['Casual', 'Formal', 'Party Wear', 'Festive / Wedding', 'Sports / Activewear', 'Lounge Wear'],
                'sort_order' => 6,
            ],

            // Footwear Attributes
            [
                'name' => 'Shoe Material',
                'code' => 'shoe_material',
                'category_type' => 'footwear',
                'input_type' => 'select',
                'options' => ['Genuine Leather', 'Synthetic Leather (PU)', 'Breathable Mesh', 'Canvas', 'Suede', 'Textile'],
                'sort_order' => 10,
            ],
            [
                'name' => 'Sole Type',
                'code' => 'sole_type',
                'category_type' => 'footwear',
                'input_type' => 'select',
                'options' => ['Anti-Slip Rubber', 'Lightweight EVA', 'TPR', 'Phylon', 'Cushioned PU', 'Leather'],
                'sort_order' => 11,
            ],
            [
                'name' => 'Closure Type',
                'code' => 'closure_type',
                'category_type' => 'footwear',
                'input_type' => 'select',
                'options' => ['Lace-Up', 'Slip-On', 'Velcro Strap', 'Zipper', 'Buckle'],
                'sort_order' => 12,
            ],
            [
                'name' => 'Shoe Type',
                'code' => 'shoe_type',
                'category_type' => 'footwear',
                'input_type' => 'select',
                'options' => ['Sneakers', 'Loafers', 'Oxford / Derby (Formal)', 'Running / Sports Shoes', 'Boots', 'Sandals / Floaters', 'Slippers / Slides'],
                'sort_order' => 13,
            ],

            // Accessories Attributes
            [
                'name' => 'Material',
                'code' => 'accessory_material',
                'category_type' => 'accessories',
                'input_type' => 'select',
                'options' => ['Genuine Leather', 'Stainless Steel / Metal', 'Durable Canvas', 'Nylon / Polyester', 'Silicone', 'Vegan Leather'],
                'sort_order' => 20,
            ],
            [
                'name' => 'Dimensions',
                'code' => 'dimensions',
                'category_type' => 'accessories',
                'input_type' => 'text',
                'options' => null,
                'sort_order' => 21,
            ],
            [
                'name' => 'Style',
                'code' => 'style',
                'category_type' => 'accessories',
                'input_type' => 'select',
                'options' => ['Modern', 'Classic', 'Vintage / Retro', 'Minimalist', 'Urban / Streetwear', 'Luxury'],
                'sort_order' => 22,
            ],
            [
                'name' => 'Weight',
                'code' => 'accessory_weight',
                'category_type' => 'accessories',
                'input_type' => 'text',
                'options' => null,
                'sort_order' => 23,
            ],
        ];

        foreach ($attributes as $attr) {
            ProductAttribute::updateOrCreate(
                ['code' => $attr['code']],
                $attr
            );
        }
    }
}
