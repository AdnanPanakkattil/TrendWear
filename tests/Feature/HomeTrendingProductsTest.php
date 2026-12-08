<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\ProductManagement\Models\Category;
use Modules\ProductManagement\Models\ColorManagement;
use Modules\ProductManagement\Models\ItemMaster;
use Modules\ProductManagement\Models\Size;
use Tests\TestCase;

class HomeTrendingProductsTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_trending_section_shows_only_trending_and_featured_products_with_view_all_link(): void
    {
        Storage::fake('public');

        $menCategory = Category::create([
            'name_en' => 'Men',
            'name_ar' => 'رجال',
            'sort_order' => 1,
        ]);

        $featuredTrending = ItemMaster::create([
            'sku' => 'POLO-001',
            'item_code' => '1001',
            'name_en' => 'Classic Polo T-Shirt',
            'name_ar' => 'تيشيرت بولو كلاسيكي',
            'category_id' => $menCategory->id,
            'selling_price' => 1599,
            'offer_price' => 799,
            'offer_product_status' => true,
            'featured_product' => true,
            'trending_product' => true,
        ]);

        $featuredTrending->syncMediaFile(
            UploadedFile::fake()->image('polo.jpg', 600, 600),
            'item_masters',
            'master_image'
        );

        ItemMaster::create([
            'sku' => 'HOODIE-002',
            'item_code' => '1002',
            'name_en' => 'Non Featured Trending Hoodie',
            'name_ar' => 'هودي ترند',
            'category_id' => $menCategory->id,
            'selling_price' => 1999,
            'featured_product' => false,
            'trending_product' => true,
        ]);

        ItemMaster::create([
            'sku' => 'JEANS-003',
            'item_code' => '1003',
            'name_en' => 'Featured Not Trending Jeans',
            'name_ar' => 'جينز',
            'category_id' => $menCategory->id,
            'selling_price' => 1499,
            'featured_product' => true,
            'trending_product' => false,
        ]);

        $homeResponse = $this->get(route('index'));

        $homeResponse->assertOk()
            ->assertSee('Trending Products')
            ->assertSee('View All Products')
            ->assertSee(route('trending.products'), false)
            ->assertDontSee('data-tp-tab=', false)
            ->assertSee('Classic Polo T-Shirt')
            ->assertSee('-50%')
            ->assertSee('₹799')
            ->assertSee('₹1,599')
            ->assertDontSee('Non Featured Trending Hoodie')
            ->assertDontSee('Featured Not Trending Jeans');

        $trendingPageResponse = $this->get(route('trending.products'));

        $trendingPageResponse->assertOk()
            ->assertViewIs('frontend.trending-products')
            ->assertSee('All Trending Products')
            ->assertSee('Filters')
            ->assertSee('Price Range')
            ->assertSee('Discount')
            ->assertSee('Classic Polo T-Shirt')
            ->assertSee('Non Featured Trending Hoodie')
            ->assertDontSee('Featured Not Trending Jeans');
    }

    public function test_trending_product_cards_show_backend_colors_with_product_name(): void
    {
        Storage::fake('public');

        $category = Category::create([
            'name_en' => 'Men',
            'name_ar' => 'رجال',
            'sort_order' => 1,
        ]);

        $black = ColorManagement::create([
            'name_en' => 'Black',
            'name_ar' => 'أسود',
            'color_code' => '#000000',
            'status' => 1,
            'is_delete' => 0,
        ]);

        $white = ColorManagement::create([
            'name_en' => 'White',
            'name_ar' => 'أبيض',
            'color_code' => '#ffffff',
            'status' => 1,
            'is_delete' => 0,
        ]);

        $shirt = ItemMaster::create([
            'sku' => 'SHIRT-100',
            'item_code' => '2001',
            'name_en' => 'Slim Fit Solid Casual Shirt',
            'name_ar' => 'قميص كاجوال',
            'slug' => 'slim-fit-solid-casual-shirt',
            'category_id' => $category->id,
            'colors' => [$black->id, $white->id],
            'selling_price' => 2800,
            'featured_product' => true,
            'trending_product' => true,
        ]);

        $blackCover = UploadedFile::fake()->image('black-cover.jpg', 600, 600)->store('item_masters/colors/'.$black->id.'/cover', 'public');
        $whiteCover = UploadedFile::fake()->image('white-cover.jpg', 600, 600)->store('item_masters/colors/'.$white->id.'/cover', 'public');

        $shirt->colorImages()->create([
            'color_id' => $black->id,
            'image_path' => $blackCover,
            'file_name' => 'black-cover.jpg',
            'is_primary' => true,
            'sort_order' => 0,
        ]);

        $shirt->colorImages()->create([
            'color_id' => $white->id,
            'image_path' => $whiteCover,
            'file_name' => 'white-cover.jpg',
            'is_primary' => true,
            'sort_order' => 0,
        ]);

        $homeResponse = $this->get(route('index'));
        $homeResponse->assertOk()
            ->assertSee('Slim Fit Solid Casual Shirt')
            ->assertSee('data-card-colors', false)
            ->assertSee('data-color-name="Black"', false)
            ->assertSee('data-color-name="White"', false)
            ->assertSee('#000000')
            ->assertSee('#ffffff');

        $trendingResponse = $this->get(route('trending.products'));
        $trendingResponse->assertOk()
            ->assertSee('Slim Fit Solid Casual Shirt')
            ->assertSee('data-card-colors', false)
            ->assertSee('data-color-name="Black"', false)
            ->assertSee('data-color-name="White"', false);
    }

    public function test_product_details_displays_backend_colors_sizes_and_color_based_images(): void
    {
        Storage::fake('public');

        $category = Category::create([
            'name_en' => 'Men',
            'name_ar' => 'رجال',
            'sort_order' => 1,
        ]);

        $black = ColorManagement::create([
            'name_en' => 'Black',
            'name_ar' => 'أسود',
            'color_code' => '#000000',
            'status' => 1,
            'is_delete' => 0,
        ]);

        $navy = ColorManagement::create([
            'name_en' => 'Navy Blue',
            'name_ar' => 'أزرق داكن',
            'color_code' => '#000080',
            'status' => 1,
            'is_delete' => 0,
        ]);

        $sizeM = Size::create([
            'name' => 'Medium',
            'code' => 'M',
            'category_id' => $category->id,
            'status' => 1,
            'is_delete' => 0,
        ]);

        $sizeL = Size::create([
            'name' => 'Large',
            'code' => 'L',
            'category_id' => $category->id,
            'status' => 1,
            'is_delete' => 0,
        ]);

        $product = ItemMaster::create([
            'sku' => 'SHIRT-200',
            'item_code' => '2002',
            'name_en' => 'FUAARK Men Slim Fit Shirt',
            'name_ar' => 'قميص سليم فيت',
            'slug' => 'fuaark-men-slim-fit-shirt',
            'category_id' => $category->id,
            'colors' => [$black->id, $navy->id],
            'size' => [$sizeM->id, $sizeL->id],
            'selling_price' => 2800,
            'featured_product' => true,
            'trending_product' => true,
        ]);

        $product->variants()->create([
            'color_id' => $black->id,
            'size_id' => $sizeM->id,
            'sku' => 'SHIRT-200-M-BLK',
            'selling_price' => 2800,
            'status' => 1,
        ]);

        $product->variants()->create([
            'color_id' => $navy->id,
            'size_id' => $sizeL->id,
            'sku' => 'SHIRT-200-L-NVY',
            'selling_price' => 2600,
            'status' => 1,
        ]);

        $blackCoverPath = UploadedFile::fake()->image('black-cover.jpg', 600, 600)->store('item_masters/colors/'.$black->id.'/cover', 'public');
        $blackSubPath = UploadedFile::fake()->image('black-sub.jpg', 600, 600)->store('item_masters/colors/'.$black->id.'/sub', 'public');
        $navyCoverPath = UploadedFile::fake()->image('navy-cover.jpg', 600, 600)->store('item_masters/colors/'.$navy->id.'/cover', 'public');

        $blackCoverImg = $product->colorImages()->create([
            'color_id' => $black->id,
            'image_path' => $blackCoverPath,
            'file_name' => 'black-cover.jpg',
            'is_primary' => true,
            'sort_order' => 0,
        ]);

        $blackSubImg = $product->colorImages()->create([
            'color_id' => $black->id,
            'image_path' => $blackSubPath,
            'file_name' => 'black-sub.jpg',
            'is_primary' => false,
            'sort_order' => 1,
        ]);

        $navyCoverImg = $product->colorImages()->create([
            'color_id' => $navy->id,
            'image_path' => $navyCoverPath,
            'file_name' => 'navy-cover.jpg',
            'is_primary' => true,
            'sort_order' => 0,
        ]);

        // Default view selects Black (first color with images) and shows Black's cover + sub images
        $defaultResponse = $this->get(route('product.details', $product->slug));
        $defaultResponse->assertOk()
            ->assertViewIs('frontend.product-details')
            ->assertSee('FUAARK Men Slim Fit Shirt')
            ->assertSee('data-color-name="Black"', false)
            ->assertSee('data-color-name="Navy Blue"', false)
            ->assertSee('data-size-code="M"', false)
            ->assertSee('data-size-code="L"', false)
            ->assertSee('data-pd-src="'.$blackCoverImg->url.'"', false)
            ->assertSee('data-pd-src="'.$blackSubImg->url.'"', false)
            ->assertDontSee('White / Yellow / Black')
            ->assertDontSee('Jet Black')
            ->assertDontSee('Crimson Red');

        // Selecting Navy Blue via query param displays Navy Blue's image and variant price
        $navyResponse = $this->get(route('product.details', ['identifier' => $product->slug, 'color' => $navy->id]));
        $navyResponse->assertOk()
            ->assertSee('data-pd-src="'.$navyCoverImg->url.'"', false)
            ->assertDontSee('data-pd-src="'.$blackSubImg->url.'"', false)
            ->assertSee('₹2,600');
    }

    public function test_product_details_hides_color_and_size_sections_when_not_configured(): void
    {
        $category = Category::create([
            'name_en' => 'Accessories',
            'name_ar' => 'إكسسوارات',
            'sort_order' => 2,
        ]);

        $watch = ItemMaster::create([
            'sku' => 'WATCH-001',
            'item_code' => '2003',
            'name_en' => 'Classic Analog Watch',
            'name_ar' => 'ساعة كلاسيكية',
            'slug' => 'classic-analog-watch',
            'category_id' => $category->id,
            'colors' => null,
            'size' => null,
            'selling_price' => 1499,
            'featured_product' => true,
            'trending_product' => true,
        ]);

        $response = $this->get(route('product.details', $watch->slug));
        $response->assertOk()
            ->assertSee('Classic Analog Watch')
            ->assertDontSee('data-pd-color-group', false)
            ->assertDontSee('data-pd-size-group', false);
    }
}
