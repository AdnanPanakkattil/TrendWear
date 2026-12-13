<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\ProductManagement\Models\Category;
use Modules\ProductManagement\Models\ChildCategory;
use Modules\ProductManagement\Models\ColorManagement;
use Modules\ProductManagement\Models\ItemMaster;
use Modules\ProductManagement\Models\ItemVariant;
use Modules\ProductManagement\Models\ProductAttribute;
use Modules\ProductManagement\Models\Size;
use Modules\ProductManagement\Models\SubCategory;
use Tests\TestCase;

class ItemMasterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_item_master_can_be_created(): void
    {
        $category = Category::create([
            'name_en' => 'Clothing',
            'name_ar' => 'ملابس',
        ]);

        $subCategory = SubCategory::create([
            'category_id' => $category->id,
            'name_en' => 'Shirts',
            'name_ar' => 'قمصان',
        ]);

        $response = $this->postJson('/item_master/store', [
            'sku' => 'SKU-001',
            'itemcodeId' => 'ITM-001',
            'itemName_en' => 'Casual Cotton Shirt',
            'itemName_ar' => 'قميص قطني كاجوال',
            'category_id' => $category->id,
            'sub_category_id' => $subCategory->id,
            'itemMinRetailPrice' => 49.99,
            'itemProfitLevel' => '20%',
            'itemMinimunQty' => 5,
            'itemReorderQty' => 10,
            'itemMaximunQty' => 100,
            'itemDescription' => 'High quality casual cotton shirt',
        ]);

        $response->assertCreated()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('item_masters', [
            'sku' => 'SKU-001',
            'item_code' => 'ITM-001',
            'name_en' => 'Casual Cotton Shirt',
            'name_ar' => 'قميص قطني كاجوال',
            'category_id' => $category->id,
            'sub_category_id' => $subCategory->id,
            'min_qty' => 5,
            'reorder_qty' => 10,
            'max_qty' => 100,
            'deleted_at' => null,
        ]);
    }

    public function test_item_master_requires_english_title(): void
    {
        $response = $this->postJson('/item_master/store', [
            'sku' => 'SKU-002',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['itemName_en']);
    }

    public function test_item_master_can_be_updated(): void
    {
        $item = ItemMaster::create([
            'sku' => 'SKU-OLD',
            'name_en' => 'Old Title',
            'min_retail_price' => 30.00,
        ]);

        $response = $this->postJson('/item_master/update/'.$item->id, [
            'sku' => 'SKU-NEW',
            'itemName_en' => 'Updated Title',
            'itemMinRetailPrice' => 45.00,
        ]);

        $response->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('item_masters', [
            'id' => $item->id,
            'sku' => 'SKU-NEW',
            'name_en' => 'Updated Title',
            'min_retail_price' => 45.00,
        ]);
    }

    public function test_item_master_can_be_soft_deleted(): void
    {
        $item = ItemMaster::create([
            'sku' => 'SKU-DEL',
            'name_en' => 'Item to Delete',
        ]);

        $response = $this->postJson('/item_master/delete/'.$item->id);

        $response->assertOk()
            ->assertJson(['success' => true]);

        $this->assertSoftDeleted('item_masters', [
            'id' => $item->id,
        ]);
    }

    public function test_item_master_datatable_endpoint_returns_json(): void
    {
        ItemMaster::create([
            'sku' => 'SKU-TABLE',
            'name_en' => 'Table Item',
        ]);

        $response = $this->getJson('/item_master/data');

        $response->assertOk()
            ->assertJsonStructure([
                'draw',
                'recordsTotal',
                'recordsFiltered',
                'data',
            ]);
    }

    public function test_item_code_increments_sequentially(): void
    {
        $response1 = $this->postJson('/item_master/store', [
            'itemName_en' => 'First Product',
        ]);
        $response1->assertCreated();
        $this->assertDatabaseHas('item_masters', [
            'name_en' => 'First Product',
            'item_code' => '1',
        ]);

        $response2 = $this->postJson('/item_master/store', [
            'itemName_en' => 'Second Product',
        ]);
        $response2->assertCreated();
        $this->assertDatabaseHas('item_masters', [
            'name_en' => 'Second Product',
            'item_code' => '2',
        ]);

        $this->assertEquals('3', ItemMaster::generateNextItemCode());
    }

    public function test_item_master_can_store_multiple_colors(): void
    {
        $colorRed = ColorManagement::create([
            'name_en' => 'Red',
            'name_ar' => 'أحمر',
            'color_code' => '#ff0000',
            'status' => 1,
            'is_delete' => 0,
        ]);

        $colorBlue = ColorManagement::create([
            'name_en' => 'Blue',
            'name_ar' => 'أزرق',
            'color_code' => '#0000ff',
            'status' => 1,
            'is_delete' => 0,
        ]);

        $response = $this->postJson('/item_master/store', [
            'itemName_en' => 'T-Shirt with colors',
            'colors' => [$colorRed->id, $colorBlue->id],
        ]);

        $response->assertCreated()
            ->assertJson(['success' => true]);

        $item = ItemMaster::where('name_en', 'T-Shirt with colors')->firstOrFail();
        $this->assertEquals([$colorRed->id, $colorBlue->id], $item->colors);
        $this->assertCount(2, $item->color_models);
    }

    public function test_item_master_can_update_multiple_colors(): void
    {
        $colorRed = ColorManagement::create([
            'name_en' => 'Red',
            'name_ar' => 'أحمر',
            'color_code' => '#ff0000',
            'status' => 1,
            'is_delete' => 0,
        ]);

        $colorBlack = ColorManagement::create([
            'name_en' => 'Black',
            'name_ar' => 'أسود',
            'color_code' => '#000000',
            'status' => 1,
            'is_delete' => 0,
        ]);

        $item = ItemMaster::create([
            'name_en' => 'Item Initial Colors',
            'colors' => [$colorRed->id],
        ]);

        $response = $this->postJson('/item_master/update/'.$item->id, [
            'itemName_en' => 'Item Updated Colors',
            'colors' => [$colorRed->id, $colorBlack->id],
        ]);

        $response->assertOk()
            ->assertJson(['success' => true]);

        $item->refresh();
        $this->assertEquals([$colorRed->id, $colorBlack->id], $item->colors);
    }

    public function test_create_and_edit_item_master_view_contains_colors(): void
    {
        $color = ColorManagement::create([
            'name_en' => 'Emerald Green',
            'name_ar' => 'أخضر زمردي',
            'color_code' => '#50c878',
            'status' => 1,
            'is_delete' => 0,
        ]);

        $createResponse = $this->get('/add_item_master');
        $createResponse->assertOk();
        $createResponse->assertViewHas('colors');
        $createResponse->assertSee('Color Theme');
        $createResponse->assertSee('Emerald Green');

        $item = ItemMaster::create([
            'name_en' => 'Color Item Test',
            'colors' => [$color->id],
        ]);

        $editResponse = $this->get('/item_master/edit/'.$item->id);
        $editResponse->assertOk();
        $editResponse->assertViewHas('colors');
        $editResponse->assertSee('Emerald Green');
    }

    public function test_selling_price_cannot_be_less_than_cost_price_on_create(): void
    {
        $response = $this->postJson('/item_master/store', [
            'itemName_en' => 'Invalid Price Product',
            'cost_price' => 100.00,
            'selling_price' => 80.00,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['selling_price']);
    }

    public function test_selling_price_cannot_be_less_than_cost_price_on_update(): void
    {
        $item = ItemMaster::create([
            'name_en' => 'Existing Product',
            'cost_price' => 50.00,
            'selling_price' => 60.00,
        ]);

        $response = $this->postJson('/item_master/update/'.$item->id, [
            'itemName_en' => 'Existing Product Updated',
            'cost_price' => 100.00,
            'selling_price' => 90.00,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['selling_price']);
    }

    public function test_selling_price_equal_or_greater_than_cost_price_succeeds(): void
    {
        $response = $this->postJson('/item_master/store', [
            'itemName_en' => 'Valid Price Product',
            'cost_price' => 100.00,
            'selling_price' => 150.00,
        ]);

        $response->assertCreated()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('item_masters', [
            'name_en' => 'Valid Price Product',
            'cost_price' => 100.00,
            'selling_price' => 150.00,
        ]);
    }

    public function test_item_master_can_store_variants_with_custom_pricing_and_sku(): void
    {
        $category = Category::create([
            'name_en' => 'Fashion',
            'name_ar' => 'أزياء',
        ]);

        $sizeS = Size::create([
            'category_id' => $category->id,
            'name' => 'Small',
            'code' => 'S',
            'status' => 1,
            'is_delete' => 0,
        ]);

        $sizeM = Size::create([
            'category_id' => $category->id,
            'name' => 'Medium',
            'code' => 'M',
            'status' => 1,
            'is_delete' => 0,
        ]);

        $colorBlack = ColorManagement::create([
            'name_en' => 'Black',
            'name_ar' => 'أسود',
            'color_code' => '#000000',
            'status' => 1,
            'is_delete' => 0,
        ]);

        $response = $this->postJson('/item_master/store', [
            'itemName_en' => 'Crewneck Tee',
            'category_id' => $category->id,
            'cost_price' => 200.00,
            'selling_price' => 500.00,
            'size' => [$sizeS->id, $sizeM->id],
            'colors' => [$colorBlack->id],
            'variants' => [
                [
                    'size_id' => $sizeS->id,
                    'color_id' => $colorBlack->id,
                    'sku' => 'TW001-S-BK',
                    'cost_price' => 250.00,
                    'selling_price' => 599.00,
                ],
                [
                    'size_id' => $sizeM->id,
                    'color_id' => $colorBlack->id,
                    'sku' => 'TW001-M-BK',
                    'cost_price' => 250.00,
                    'selling_price' => 599.00,
                ],
            ],
        ]);

        $response->assertCreated()
            ->assertJson(['success' => true]);

        $item = ItemMaster::where('name_en', 'Crewneck Tee')->firstOrFail();
        $this->assertCount(2, $item->variants);

        $this->assertDatabaseHas('item_variants', [
            'item_master_id' => $item->id,
            'size_id' => $sizeS->id,
            'color_id' => $colorBlack->id,
            'sku' => 'TW001-S-BK',
            'cost_price' => 250.00,
            'selling_price' => 599.00,
        ]);

        $this->assertDatabaseHas('item_variants', [
            'item_master_id' => $item->id,
            'size_id' => $sizeM->id,
            'color_id' => $colorBlack->id,
            'sku' => 'TW001-M-BK',
            'cost_price' => 250.00,
            'selling_price' => 599.00,
        ]);
    }

    public function test_item_master_variants_fail_validation_if_selling_price_less_than_cost_price(): void
    {
        $response = $this->postJson('/item_master/store', [
            'itemName_en' => 'Variant Error Test',
            'cost_price' => 100.00,
            'selling_price' => 200.00,
            'variants' => [
                [
                    'sku' => 'TW001-S-BK',
                    'cost_price' => 300.00,
                    'selling_price' => 250.00,
                ],
            ],
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['variants.0.selling_price']);
    }

    public function test_item_master_variants_are_synchronized_on_update(): void
    {
        $item = ItemMaster::create([
            'name_en' => 'Sync Test Item',
            'cost_price' => 100.00,
            'selling_price' => 200.00,
        ]);

        $variant1 = ItemVariant::create([
            'item_master_id' => $item->id,
            'sku' => 'OLD-SKU',
            'cost_price' => 100.00,
            'selling_price' => 200.00,
        ]);

        $response = $this->postJson('/item_master/update/'.$item->id, [
            'itemName_en' => 'Sync Test Item Updated',
            'cost_price' => 100.00,
            'selling_price' => 200.00,
            'variants' => [
                [
                    'sku' => 'NEW-SKU-1',
                    'cost_price' => 120.00,
                    'selling_price' => 250.00,
                ],
            ],
        ]);

        $response->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('item_variants', [
            'id' => $variant1->id,
            'sku' => 'OLD-SKU',
        ]);

        $this->assertDatabaseHas('item_variants', [
            'item_master_id' => $item->id,
            'sku' => 'NEW-SKU-1',
            'cost_price' => 120.00,
            'selling_price' => 250.00,
        ]);
    }

    public function test_item_master_saves_shipping_and_seo_fields(): void
    {
        $response = $this->postJson('/item_master/store', [
            'itemName_en' => 'E-Commerce Polo Shirt',
            'cost_price' => 20.00,
            'selling_price' => 45.00,
            'weight' => 0.35,
            'length' => 30.0,
            'width' => 20.0,
            'height' => 3.0,
            'is_return_eligible' => 1,
            'return_period_days' => 14,
            'is_exchange_available' => 1,
            'is_free_shipping' => 1,
            'seo_title' => 'Buy Men E-Commerce Polo Shirt Online | TrendWear',
            'meta_description' => 'Premium cotton polo shirt with perfect fit and durable quality.',
            'slug' => 'e-commerce-polo-shirt',
            'search_keywords' => 'polo, shirt, men fashion, cotton',
        ]);

        $response->assertCreated()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('item_masters', [
            'name_en' => 'E-Commerce Polo Shirt',
            'weight' => 0.35,
            'length' => 30.0,
            'width' => 20.0,
            'height' => 3.0,
            'is_return_eligible' => 1,
            'return_period_days' => 14,
            'is_exchange_available' => 1,
            'is_free_shipping' => 1,
            'seo_title' => 'Buy Men E-Commerce Polo Shirt Online | TrendWear',
            'slug' => 'e-commerce-polo-shirt',
            'search_keywords' => 'polo, shirt, men fashion, cotton',
        ]);
    }

    public function test_item_master_saves_enhanced_variant_pricing_fields(): void
    {
        $color = ColorManagement::create([
            'name_en' => 'Black',
            'name_ar' => 'أسود',
            'color_code' => '#000000',
            'status' => 1,
        ]);

        $size = Size::create([
            'name' => 'Large',
            'code' => 'L',
            'status' => 1,
        ]);

        $response = $this->postJson('/item_master/store', [
            'itemName_en' => 'Enhanced Variant Shirt',
            'cost_price' => 100.00,
            'selling_price' => 200.00,
            'variants' => [
                [
                    'size_id' => $size->id,
                    'color_id' => $color->id,
                    'sku' => 'EV-SHIRT-L-BK',
                    'cost_price' => 100.00,
                    'selling_price' => 200.00,
                    'min_retail_price' => 180.00,
                    'offer_price' => 150.00,
                    'barcode' => '8901234567890',
                    'status' => 1,
                ],
            ],
        ]);

        $response->assertCreated()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('item_variants', [
            'sku' => 'EV-SHIRT-L-BK',
            'cost_price' => 100.00,
            'selling_price' => 200.00,
            'min_retail_price' => 180.00,
            'offer_price' => 150.00,
            'barcode' => '8901234567890',
            'status' => 1,
        ]);
    }

    public function test_item_master_saves_color_wise_images_and_manages_them(): void
    {
        Storage::fake('public');

        $color = ColorManagement::create([
            'name_en' => 'Navy Blue',
            'name_ar' => 'أزرق كحلي',
            'color_code' => '#000080',
            'status' => 1,
        ]);

        $file1 = UploadedFile::fake()->image('navy_front.jpg');
        $file2 = UploadedFile::fake()->image('navy_back.jpg');

        $response = $this->postJson('/item_master/store', [
            'itemName_en' => 'Color Image Test Polo',
            'cost_price' => 50.00,
            'selling_price' => 100.00,
            'colors' => [$color->id],
            'color_images' => [
                $color->id => [$file1, $file2],
            ],
        ]);

        $response->assertCreated()
            ->assertJson(['success' => true]);

        $item = ItemMaster::where('name_en', 'Color Image Test Polo')->firstOrFail();
        $this->assertCount(2, $item->colorImages);

        $primaryImg = $item->colorImages()->where('is_primary', true)->firstOrFail();
        $secondaryImg = $item->colorImages()->where('is_primary', false)->firstOrFail();

        // Test set primary image
        $setPrimaryResp = $this->postJson("/item_master/{$item->id}/color-image/set-primary/{$secondaryImg->id}");
        $setPrimaryResp->assertOk()->assertJson(['success' => true]);

        $this->assertTrue($secondaryImg->fresh()->is_primary);
        $this->assertFalse($primaryImg->fresh()->is_primary);

        // Test delete color image
        $delResp = $this->postJson("/item_master/{$item->id}/color-image/delete/{$secondaryImg->id}");
        $delResp->assertOk()->assertJson(['success' => true]);

        $this->assertDatabaseMissing('item_color_images', [
            'id' => $secondaryImg->id,
        ]);
    }

    public function test_item_master_saves_dynamic_attributes_and_retrieves_by_category(): void
    {
        $fabricAttr = ProductAttribute::create([
            'name' => 'Fabric',
            'code' => 'fabric',
            'category_type' => 'clothing',
            'input_type' => 'text',
            'status' => 1,
        ]);

        $category = Category::create([
            'name_en' => 'Men Clothing',
            'name_ar' => 'ملابس رجالية',
        ]);

        $response = $this->postJson('/item_master/store', [
            'itemName_en' => 'Attribute Test Item',
            'category_id' => $category->id,
            'cost_price' => 30.00,
            'selling_price' => 60.00,
            'attributes' => [
                $fabricAttr->id => '100% Pima Cotton',
            ],
        ]);

        $response->assertCreated()
            ->assertJson(['success' => true]);

        $item = ItemMaster::where('name_en', 'Attribute Test Item')->firstOrFail();

        $this->assertDatabaseHas('item_attribute_values', [
            'item_master_id' => $item->id,
            'attribute_id' => $fabricAttr->id,
            'attribute_value' => '100% Pima Cotton',
        ]);

        // Test attributes by category endpoint
        $catResp = $this->getJson("/product_attributes/by-category/{$category->id}");
        $catResp->assertOk()
            ->assertJson(['success' => true, 'category_type' => 'clothing']);
    }

    public function test_item_master_saves_trending_product_toggle_as_one_or_zero(): void
    {
        $category = Category::create([
            'name_en' => 'Men',
            'name_ar' => 'رجال',
        ]);

        $subCategory = SubCategory::create([
            'category_id' => $category->id,
            'name_en' => 'T-Shirts',
            'name_ar' => 'تيشيرتات',
        ]);

        $createResponse = $this->postJson('/item_master/store', [
            'itemName_en' => 'Trending Polo Tee',
            'itemName_ar' => 'بولو ترند',
            'category_id' => $category->id,
            'sub_category_id' => $subCategory->id,
            'itemDescription' => 'Trending polo description',
            'itemDescriptionAr' => 'وصف بولو ترند',
            'trending_product' => 1,
        ]);

        $createResponse->assertCreated()
            ->assertJson(['success' => true]);

        $item = ItemMaster::where('name_en', 'Trending Polo Tee')->firstOrFail();

        $this->assertDatabaseHas('item_masters', [
            'id' => $item->id,
            'trending_product' => 1,
        ]);

        $updateResponse = $this->postJson('/item_master/update/'.$item->id, [
            'itemName_en' => 'Trending Polo Tee',
            'itemName_ar' => 'بولو ترند',
            'category_id' => $category->id,
            'sub_category_id' => $subCategory->id,
            'itemDescription' => 'Trending polo description',
            'itemDescriptionAr' => 'وصف بولو ترند',
        ]);

        $updateResponse->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('item_masters', [
            'id' => $item->id,
            'trending_product' => 0,
        ]);
    }

    public function test_item_master_index_renders_stats_and_filters(): void
    {
        ItemMaster::create([
            'sku' => 'TW1002',
            'name_en' => 'FUAARK Men Slim Fit Solid Casual Shirt',
            'cost_price' => 2760,
            'selling_price' => 2800,
            'featured_product' => true,
        ]);

        $response = $this->get(route('productmanagement.item_master'));

        $response->assertOk()
            ->assertViewIs('productmanagement::item_master')
            ->assertSee('Total Products')
            ->assertSee('Active Products')
            ->assertSee('Inactive Products')
            ->assertSee('Featured Products')
            ->assertSee('Add New Product');

        $dataResponse = $this->getJson('/item_master/data?status=featured&search_text=TW1002');
        $dataResponse->assertOk()
            ->assertJsonPath('stats.total', 1)
            ->assertJsonPath('stats.active', 1)
            ->assertJsonPath('stats.featured', 1)
            ->assertJsonFragment(['sku_text' => 'TW1002']);
    }

    public function test_item_master_saves_and_renders_top_selling_product_toggle(): void
    {
        $category = Category::create(['name_en' => 'Men', 'name_ar' => 'رجال']);
        $subCategory = SubCategory::create([
            'category_id' => $category->id,
            'name_en' => 'Shirts',
            'name_ar' => 'قمصان',
        ]);

        $createResponse = $this->postJson('/item_master/store', [
            'itemName_en' => 'Top Selling Shirt',
            'itemName_ar' => 'قميص الأكثر مبيعاً',
            'category_id' => $category->id,
            'sub_category_id' => $subCategory->id,
            'itemDescription' => 'Top selling shirt description',
            'itemDescriptionAr' => 'وصف قميص الأكثر مبيعاً',
            'top_selling_product' => 1,
        ]);

        $createResponse->assertCreated()
            ->assertJson(['success' => true]);

        $item = ItemMaster::where('name_en', 'Top Selling Shirt')->firstOrFail();

        $this->assertDatabaseHas('item_masters', [
            'id' => $item->id,
            'top_selling_product' => 1,
        ]);

        $editWhenOne = $this->get(route('productmanagement.item_master.edit', $item->id));
        $editWhenOne->assertOk()
            ->assertSee('Top Selling')
            ->assertSee('id="top_selling_product"', false)
            ->assertSee('name="top_selling_product"', false);

        $this->assertMatchesRegularExpression(
            '/<input[^>]*id="top_selling_product"[^>]*checked/s',
            $editWhenOne->getContent()
        );

        $updateResponse = $this->postJson('/item_master/update/'.$item->id, [
            'itemName_en' => 'Top Selling Shirt',
            'itemName_ar' => 'قميص الأكثر مبيعاً',
            'category_id' => $category->id,
            'sub_category_id' => $subCategory->id,
            'itemDescription' => 'Top selling shirt description',
            'itemDescriptionAr' => 'وصف قميص الأكثر مبيعاً',
        ]);

        $updateResponse->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('item_masters', [
            'id' => $item->id,
            'top_selling_product' => 0,
        ]);

        $editWhenZero = $this->get(route('productmanagement.item_master.edit', $item->id));
        $editWhenZero->assertOk();

        $this->assertDoesNotMatchRegularExpression(
            '/<input[^>]*id="top_selling_product"[^>]*checked/s',
            $editWhenZero->getContent()
        );
    }

    public function test_item_master_stores_edits_and_updates_child_category_id(): void
    {
        $category = Category::create([
            'name_en' => 'Men',
            'name_ar' => 'رجال',
        ]);

        $subCategory = SubCategory::create([
            'category_id' => $category->id,
            'name_en' => 'Topwear',
            'name_ar' => 'ملابس علوية',
        ]);

        $childOne = ChildCategory::create([
            'category_id' => $category->id,
            'sub_category_id' => $subCategory->id,
            'name_en' => 'T-Shirts',
            'name_ar' => 'تيشيرتات',
        ]);

        $childTwo = ChildCategory::create([
            'category_id' => $category->id,
            'sub_category_id' => $subCategory->id,
            'name_en' => 'Polos',
            'name_ar' => 'بولو',
        ]);

        $bySubResponse = $this->getJson(route('productmanagement.child_categories.by_sub_category', $subCategory->id));
        $bySubResponse->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonFragment(['id' => $childOne->id, 'name_en' => 'T-Shirts'])
            ->assertJsonFragment(['id' => $childTwo->id, 'name_en' => 'Polos']);

        $storeResponse = $this->postJson('/item_master/store', [
            'sku' => 'SKU-CHILD-001',
            'itemName_en' => 'Graphic Tee',
            'itemName_ar' => 'تيشيرت',
            'category_id' => $category->id,
            'sub_category_id' => $subCategory->id,
            'child_category_id' => $childOne->id,
            'itemDescription' => 'Graphic tee description',
            'itemDescriptionAr' => 'وصف التيشيرت',
        ]);

        $storeResponse->assertCreated()
            ->assertJson(['success' => true]);

        $itemId = $storeResponse->json('id');

        $this->assertDatabaseHas('item_masters', [
            'id' => $itemId,
            'category_id' => $category->id,
            'sub_category_id' => $subCategory->id,
            'child_category_id' => $childOne->id,
        ]);

        $editResponse = $this->get(route('productmanagement.item_master.edit', $itemId));
        $editResponse->assertOk()
            ->assertSee('id="child_category_id"', false)
            ->assertSee('initialChildCategoryId: '.json_encode($childOne->id), false);

        $updateResponse = $this->postJson('/item_master/update/'.$itemId, [
            'sku' => 'SKU-CHILD-001',
            'itemName_en' => 'Polo Tee',
            'itemName_ar' => 'تيشيرت بولو',
            'category_id' => $category->id,
            'sub_category_id' => $subCategory->id,
            'child_category_id' => $childTwo->id,
            'itemDescription' => 'Updated polo description',
            'itemDescriptionAr' => 'وصف بولو',
        ]);

        $updateResponse->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('item_masters', [
            'id' => $itemId,
            'child_category_id' => $childTwo->id,
        ]);
    }
}
