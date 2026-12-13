<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Marketing\Models\Banner;
use Tests\TestCase;

class MarketingBannerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_banner_settings_page(): void
    {
        $response = $this->get(route('marketing.banner'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_banner_settings_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('marketing.banner'));

        $response->assertOk()
            ->assertViewIs('marketing::banner')
            ->assertSee('Banner Lists')
            ->assertSee('Add Banner')
            ->assertSee('Text English')
            ->assertSee('Text Arabic')
            ->assertSee('Banners_table');
    }

    public function test_banner_can_be_created_with_image(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        $file = UploadedFile::fake()->image('hero-banner.jpg', 1200, 400);

        $response = $this->postJson(route('marketing.banner.store'), [
            'text_en' => 'New Season Arrivals',
            'text_ar' => 'وصول الموسم الجديد',
            'image' => $file,
        ]);

        $response->assertCreated()
            ->assertJson(['success' => true]);

        $banner = Banner::firstOrFail();

        $this->assertSame('New Season Arrivals', $banner->text_en);
        $this->assertSame('وصول الموسم الجديد', $banner->text_ar);
        $this->assertSame(0, (int) $banner->is_delete);
        $this->assertNotNull($banner->mediaFile);
        Storage::disk('public')->assertExists($banner->mediaFile->path);
    }

    public function test_banner_requires_english_and_arabic_text(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->postJson(route('marketing.banner.store'), []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['text_en', 'text_ar']);
    }

    public function test_banner_datatable_and_edit_update_delete_work(): void
    {
        $this->actingAs(User::factory()->create());

        $banner = Banner::create([
            'text_en' => 'Summer Sale',
            'text_ar' => 'تخفيضات الصيف',
        ]);

        $dataResponse = $this->getJson(route('marketing.banner.data'));
        $dataResponse->assertOk()
            ->assertJsonFragment(['text_en' => 'Summer Sale']);

        $editResponse = $this->getJson(route('marketing.banner.edit', $banner->id));
        $editResponse->assertOk()
            ->assertJsonPath('data.text_en', 'Summer Sale')
            ->assertJsonPath('data.text_ar', 'تخفيضات الصيف');

        $updateResponse = $this->postJson(route('marketing.banner.update', $banner->id), [
            'text_en' => 'Winter Sale',
            'text_ar' => 'تخفيضات الشتاء',
        ]);
        $updateResponse->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('banners', [
            'id' => $banner->id,
            'text_en' => 'Winter Sale',
            'text_ar' => 'تخفيضات الشتاء',
        ]);

        $deleteResponse = $this->postJson(route('marketing.banner.destroy', $banner->id));
        $deleteResponse->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('banners', [
            'id' => $banner->id,
            'is_delete' => 1,
        ]);
    }

    public function test_active_settings_banners_are_displayed_on_frontend_home_page(): void
    {
        Storage::fake('public');

        $activeBanner = Banner::create([
            'text_en' => "Men's Collection Up to 40% OFF",
            'text_ar' => 'مجموعة الرجال خصم حتى 40%',
        ]);
        $activeBanner->syncMediaFile(UploadedFile::fake()->image('mens.png', 600, 400), 'banners');

        $wideProductBanner = Banner::create([
            'text_en' => 'Footwear Collection Up to 45% OFF',
            'text_ar' => 'مجموعة الأحذية خصم حتى 45%',
        ]);
        $wideProductBanner->syncMediaFile(UploadedFile::fake()->image('shoe.png', 800, 400), 'banners');

        $deletedBanner = Banner::create([
            'text_en' => 'Hidden Deleted Banner',
            'text_ar' => 'بانر محذوف',
            'is_delete' => 1,
        ]);

        $response = $this->get(route('index'));

        $response->assertOk()
            ->assertSee('tw-promo-banners-section')
            ->assertDontSee('is-marquee')
            ->assertSee("Men's Collection Up to 40% OFF")
            ->assertSee('Footwear Collection Up to 45% OFF')
            ->assertSee('tw-promo-banner-card--product')
            ->assertSee($activeBanner->mediaFile->url, false)
            ->assertSee($wideProductBanner->mediaFile->url, false)
            ->assertDontSee($deletedBanner->text_en);
    }

    public function test_cannot_store_more_than_six_active_banners(): void
    {
        $this->actingAs(User::factory()->create());

        for ($index = 1; $index <= Banner::MAX_BANNERS; $index++) {
            Banner::create([
                'text_en' => 'Banner '.$index,
                'text_ar' => 'بانر '.$index,
            ]);
        }

        $response = $this->postJson(route('marketing.banner.store'), [
            'text_en' => 'Banner 7',
            'text_ar' => 'بانر 7',
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'success' => false,
                'message' => 'Maximum '.Banner::MAX_BANNERS.' banners can be stored.',
            ]);

        $this->assertSame(Banner::MAX_BANNERS, Banner::where('is_delete', 0)->count());
    }

    public function test_can_edit_at_limit_and_create_new_banner_after_deleting_one(): void
    {
        $this->actingAs(User::factory()->create());

        $banners = [];
        for ($index = 1; $index <= Banner::MAX_BANNERS; $index++) {
            $banners[] = Banner::create([
                'text_en' => 'Banner '.$index,
                'text_ar' => 'بانر '.$index,
            ]);
        }

        $updateResponse = $this->postJson(route('marketing.banner.update', $banners[0]->id), [
            'text_en' => 'Updated Banner 1',
            'text_ar' => 'تحديث بانر 1',
        ]);

        $updateResponse->assertOk()
            ->assertJson(['success' => true]);

        $this->postJson(route('marketing.banner.destroy', $banners[0]->id))
            ->assertOk();

        $createResponse = $this->postJson(route('marketing.banner.store'), [
            'text_en' => 'Replacement Banner',
            'text_ar' => 'بانر بديل',
        ]);

        $createResponse->assertCreated()
            ->assertJson(['success' => true]);

        $this->assertSame(Banner::MAX_BANNERS, Banner::where('is_delete', 0)->count());
    }
}
