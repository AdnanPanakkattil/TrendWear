<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\ProductManagement\Models\Category;
use Modules\ProductManagement\Models\ChildCategory;
use Modules\ProductManagement\Models\ItemMaster;
use Modules\ProductManagement\Models\SubCategory;
use Tests\TestCase;

class HeaderCategoriesTest extends TestCase
{
    use RefreshDatabase;

    public function test_header_renders_megamenu_for_categories_with_subcategories_and_plain_link_without_subcategories(): void
    {
        $men = Category::create([
            'name_en' => 'Men',
            'name_ar' => 'رجال',
            'sort_order' => 1,
        ]);

        $topwear = SubCategory::create([
            'category_id' => $men->id,
            'name_en' => 'Topwear',
            'name_ar' => 'ملابس علوية',
        ]);

        $bottomwear = SubCategory::create([
            'category_id' => $men->id,
            'name_en' => 'Bottomwear',
            'name_ar' => 'ملابس سفلية',
        ]);

        ChildCategory::create([
            'category_id' => $men->id,
            'sub_category_id' => $topwear->id,
            'name_en' => 'T-Shirts',
            'name_ar' => 'تيشيرتات',
        ]);

        ChildCategory::create([
            'category_id' => $men->id,
            'sub_category_id' => $bottomwear->id,
            'name_en' => 'Jeans',
            'name_ar' => 'جينز',
        ]);

        $accessories = Category::create([
            'name_en' => 'Accessories',
            'name_ar' => 'إكسسوارات',
            'sort_order' => 2,
        ]);

        $response = $this->get(route('index'));

        $response->assertOk()
            ->assertSee('id="categoryDropdown'.$men->id.'"', false)
            ->assertSee('Topwear')
            ->assertSee('Bottomwear')
            ->assertSee('T-Shirts')
            ->assertSee('Jeans')
            ->assertSee('Accessories')
            ->assertDontSee('id="categoryDropdown'.$accessories->id.'"', false)
            ->assertDontSee('Explore Collection')
            ->assertDontSee('Deals <span class="tw-fire-emoji">', false)
            ->assertSeeInOrder(['Men', 'Accessories']);

        preg_match('/<ul class="navbar-nav tw-cat-nav.*?<\/nav>/s', $response->getContent(), $matches);
        $navHtml = $matches[0] ?? '';

        $this->assertNotEmpty($navHtml);
        $this->assertStringNotContainsString('All Categories', $navHtml);
        $this->assertStringNotContainsString('New Arrivals', $navHtml);
        $this->assertStringNotContainsString('Deals', $navHtml);
        $this->assertStringNotContainsString('/category/', $navHtml);
        $this->assertStringNotContainsString('sub_category=', $navHtml);
        $this->assertStringNotContainsString('child_category=', $navHtml);
        $this->assertStringContainsString('/men"', $navHtml);
        $this->assertStringContainsString('/men/topwear"', $navHtml);
        $this->assertStringContainsString('/men/topwear/t-shirts"', $navHtml);
        $this->assertStringContainsString('/accessories"', $navHtml);
    }

    public function test_clean_category_subcategory_and_child_category_urls_filter_products_without_shadowing_other_routes(): void
    {
        $men = Category::create([
            'name_en' => 'Men',
            'name_ar' => 'رجال',
        ]);

        $topwear = SubCategory::create([
            'category_id' => $men->id,
            'name_en' => 'Topwear',
            'name_ar' => 'ملابس علوية',
        ]);

        $shirt = ChildCategory::create([
            'category_id' => $men->id,
            'sub_category_id' => $topwear->id,
            'name_en' => 'Shirt',
            'name_ar' => 'قميص',
        ]);

        $jeans = ChildCategory::create([
            'category_id' => $men->id,
            'sub_category_id' => $topwear->id,
            'name_en' => 'Jeans',
            'name_ar' => 'جينز',
        ]);

        ItemMaster::create([
            'sku' => 'SHIRT-1',
            'name_en' => 'Oxford Cotton Shirt',
            'name_ar' => 'قميص قطن',
            'category_id' => $men->id,
            'sub_category_id' => $topwear->id,
            'child_category_id' => $shirt->id,
            'selling_price' => 999,
        ]);

        ItemMaster::create([
            'sku' => 'JEANS-1',
            'name_en' => 'Slim Fit Jeans',
            'name_ar' => 'جينز',
            'category_id' => $men->id,
            'sub_category_id' => $topwear->id,
            'child_category_id' => $jeans->id,
            'selling_price' => 1499,
        ]);

        $this->get('/men')
            ->assertOk()
            ->assertSee('Oxford Cotton Shirt')
            ->assertSee('Slim Fit Jeans');

        $this->get('/men/topwear')
            ->assertOk()
            ->assertSee('All Topwear Products')
            ->assertSee('Oxford Cotton Shirt')
            ->assertSee('Slim Fit Jeans');

        $this->get('/men/topwear/shirt')
            ->assertOk()
            ->assertSee('All Shirt Products')
            ->assertSee('Oxford Cotton Shirt')
            ->assertDontSee('Slim Fit Jeans');

        $this->get('/login')->assertOk();
        $this->get('/trending-products')->assertOk();
        $this->get('/item_master')->assertRedirect('/login');
    }
}
