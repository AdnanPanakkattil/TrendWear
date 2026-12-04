<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\ProductManagement\Models\Category;
use Modules\ProductManagement\Models\ItemMaster;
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
}
