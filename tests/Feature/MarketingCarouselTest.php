<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Marketing\Models\Carousel;
use Tests\TestCase;

class MarketingCarouselTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_carousel_settings_page(): void
    {
        $response = $this->get(route('marketing.carousel'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_carousel_settings_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('marketing.carousel'));

        $response->assertOk()
            ->assertViewIs('marketing::carousel')
            ->assertSee('Carousel Lists')
            ->assertSee('Add Carousel')
            ->assertSee('Title')
            ->assertSee('Heading')
            ->assertSee('Subheading')
            ->assertSee('Shop Now URL')
            ->assertSee('Carousels_table');
    }

    public function test_carousel_can_be_created_with_image(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        $file = UploadedFile::fake()->image('hero-slide.jpg', 1600, 600);

        $response = $this->postJson(route('marketing.carousel.store'), [
            'title' => 'NEW SEASON ARRIVALS',
            'heading' => 'Upgrade Your Style',
            'subheading' => "Discover the latest trends in Men's Fashion",
            'shop_now_url' => 'https://example.com/men-collection',
            'image' => $file,
        ]);

        $response->assertCreated()
            ->assertJson(['success' => true]);

        $carousel = Carousel::firstOrFail();

        $this->assertSame('NEW SEASON ARRIVALS', $carousel->title);
        $this->assertSame('Upgrade Your Style', $carousel->heading);
        $this->assertSame("Discover the latest trends in Men's Fashion", $carousel->subheading);
        $this->assertSame('https://example.com/men-collection', $carousel->shop_now_url);
        $this->assertSame(0, (int) $carousel->is_delete);
        $this->assertNotNull($carousel->mediaFile);
        Storage::disk('public')->assertExists($carousel->mediaFile->path);
    }

    public function test_carousel_requires_title_and_heading(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->postJson(route('marketing.carousel.store'), []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title', 'heading']);
    }

    public function test_carousel_datatable_and_edit_update_delete_work(): void
    {
        $this->actingAs(User::factory()->create());

        $carousel = Carousel::create([
            'title' => "WOMEN'S COLLECTION",
            'heading' => 'Elevate Your Look',
            'subheading' => "Discover the latest trends in Women's Fashion",
            'shop_now_url' => '#women-collection',
        ]);

        $dataResponse = $this->getJson(route('marketing.carousel.data'));
        $dataResponse->assertOk()
            ->assertJsonFragment(['heading' => 'Elevate Your Look']);

        $editResponse = $this->getJson(route('marketing.carousel.edit', $carousel->id));
        $editResponse->assertOk()
            ->assertJsonPath('data.title', "WOMEN'S COLLECTION")
            ->assertJsonPath('data.heading', 'Elevate Your Look')
            ->assertJsonPath('data.subheading', "Discover the latest trends in Women's Fashion")
            ->assertJsonPath('data.shop_now_url', '#women-collection');

        $updateResponse = $this->postJson(route('marketing.carousel.update', $carousel->id), [
            'title' => "KIDS' EDITION",
            'heading' => 'Little Stars Big Style',
            'subheading' => 'Playful & Trendy Styles',
            'shop_now_url' => '#kids-collection',
        ]);
        $updateResponse->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('carousels', [
            'id' => $carousel->id,
            'title' => "KIDS' EDITION",
            'heading' => 'Little Stars Big Style',
            'subheading' => 'Playful & Trendy Styles',
            'shop_now_url' => '#kids-collection',
        ]);

        $deleteResponse = $this->postJson(route('marketing.carousel.destroy', $carousel->id));
        $deleteResponse->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('carousels', [
            'id' => $carousel->id,
            'is_delete' => 1,
        ]);
    }

    public function test_active_settings_carousels_are_displayed_on_frontend_home_page(): void
    {
        Storage::fake('public');

        $activeCarousel = Carousel::create([
            'title' => 'FAMILY COLLECTION',
            'heading' => 'Style For Everyone',
            'subheading' => 'Explore curated fashion for Men, Women & Kids',
            'shop_now_url' => '#family-collection',
        ]);
        $activeCarousel->syncMediaFile(UploadedFile::fake()->image('family.jpg', 1920, 800), 'carousels');

        $deletedCarousel = Carousel::create([
            'title' => 'HIDDEN CAROUSEL',
            'heading' => 'Deleted Slide',
            'subheading' => 'Should not appear',
            'shop_now_url' => '#deleted-slide',
            'is_delete' => 1,
        ]);

        $response = $this->get(route('index'));

        $response->assertOk()
            ->assertSee('heroBannerCarousel')
            ->assertSee('FAMILY COLLECTION')
            ->assertSee('Style For')
            ->assertSee('Everyone')
            ->assertSee('Explore curated fashion for Men, Women &amp; Kids', false)
            ->assertSee('#family-collection')
            ->assertSee($activeCarousel->mediaFile->url, false)
            ->assertDontSee($deletedCarousel->title);
    }
}
