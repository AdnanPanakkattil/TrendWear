<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\ProductManagement\Models\Category;
use Modules\ProductManagement\Models\ChildCategory;
use Modules\ProductManagement\Models\SubCategory;
use Tests\TestCase;

class ChildCategoryCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_child_categories_page_is_accessible(): void
    {
        $response = $this->get('/child_categories');

        $response->assertOk()
            ->assertSee('Child Categories');
    }

    public function test_child_category_can_be_created(): void
    {
        $category = Category::create([
            'name_en' => 'Men',
            'name_ar' => 'رجال',
        ]);

        $subCategory = SubCategory::create([
            'category_id' => $category->id,
            'name_en' => 'Shirts',
            'name_ar' => 'قمصان',
        ]);

        $response = $this->postJson('/child_categories/store', [
            'category_id' => $category->id,
            'sub_category_id' => $subCategory->id,
            'name_en' => 'Casual Shirts',
            'name_ar' => 'قمصان كاجوال',
        ]);

        $response->assertCreated()
            ->assertJson([
                'success' => true,
                'data' => [
                    'category_id' => $category->id,
                    'sub_category_id' => $subCategory->id,
                    'name_en' => 'Casual Shirts',
                    'name_ar' => 'قمصان كاجوال',
                ],
            ]);

        $this->assertDatabaseHas('child_categories', [
            'category_id' => $category->id,
            'sub_category_id' => $subCategory->id,
            'name_en' => 'Casual Shirts',
            'name_ar' => 'قمصان كاجوال',
        ]);
    }

    public function test_child_category_requires_valid_category_sub_category_and_names(): void
    {
        $response = $this->postJson('/child_categories/store', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['category_id', 'sub_category_id', 'name_en', 'name_ar']);
    }

    public function test_child_category_rejects_mismatched_sub_category(): void
    {
        $men = Category::create(['name_en' => 'Men', 'name_ar' => 'رجال']);
        $women = Category::create(['name_en' => 'Women', 'name_ar' => 'نساء']);

        $womenSub = SubCategory::create([
            'category_id' => $women->id,
            'name_en' => 'Dresses',
            'name_ar' => 'فساتين',
        ]);

        $response = $this->postJson('/child_categories/store', [
            'category_id' => $men->id,
            'sub_category_id' => $womenSub->id,
            'name_en' => 'Evening',
            'name_ar' => 'سهرة',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['sub_category_id']);
    }

    public function test_child_category_can_be_updated_and_deleted(): void
    {
        $category = Category::create(['name_en' => 'Men', 'name_ar' => 'رجال']);
        $subCategory = SubCategory::create([
            'category_id' => $category->id,
            'name_en' => 'Shirts',
            'name_ar' => 'قمصان',
        ]);

        $childCategory = ChildCategory::create([
            'category_id' => $category->id,
            'sub_category_id' => $subCategory->id,
            'name_en' => 'Casual Shirts',
            'name_ar' => 'قمصان كاجوال',
        ]);

        $editResponse = $this->getJson('/child_categories/edit/'.$childCategory->id);
        $editResponse->assertOk()
            ->assertJsonPath('data.name_en', 'Casual Shirts');

        $updateResponse = $this->postJson('/child_categories/update/'.$childCategory->id, [
            'category_id' => $category->id,
            'sub_category_id' => $subCategory->id,
            'name_en' => 'Formal Shirts',
            'name_ar' => 'قمصان رسمية',
        ]);

        $updateResponse->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('child_categories', [
            'id' => $childCategory->id,
            'name_en' => 'Formal Shirts',
            'name_ar' => 'قمصان رسمية',
        ]);

        $deleteResponse = $this->postJson('/child_categories/delete/'.$childCategory->id);
        $deleteResponse->assertOk()
            ->assertJson(['success' => true]);

        $this->assertSoftDeleted('child_categories', ['id' => $childCategory->id]);
    }
}
