<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BannerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    public function test_homepage_shows_only_active_banners_in_order(): void
    {
        Banner::factory()->create(['title' => 'Second banner', 'sort_order' => 2]);
        Banner::factory()->create(['title' => 'First banner', 'sort_order' => 1]);
        Banner::factory()->inactive()->create(['title' => 'Hidden banner']);

        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['First banner', 'Second banner'])
            ->assertDontSee('Hidden banner');
    }

    public function test_homepage_omits_the_section_when_there_are_no_banners(): void
    {
        $this->get('/')->assertOk()->assertDontSee('home-banner', false);
    }

    public function test_guests_cannot_manage_banners(): void
    {
        $this->get(route('admin.banners.index'))->assertRedirect(route('login'));
        $this->post(route('admin.banners.store'))->assertRedirect(route('login'));
    }

    public function test_admin_can_create_a_banner(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.banners.store'), $this->formData(['image' => UploadedFile::fake()->image('banner.jpg', 1920, 820)]))
            ->assertRedirect(route('admin.banners.index'))
            ->assertSessionHasNoErrors();

        $banner = Banner::sole();
        $this->assertSame('New wing', $banner->title);
        $this->assertTrue($banner->is_active);
        Storage::disk('public')->assertExists($banner->image);

        $this->get(route('admin.banners.index'))->assertOk()->assertSee('New wing');
        $this->get(route('admin.banners.edit', $banner))->assertOk();
        $this->get(route('admin.banners.create'))->assertOk();
    }

    public function test_banner_requires_a_real_image_and_a_safe_link(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.banners.store'), $this->formData([
                'image' => UploadedFile::fake()->create('script.php', 10),
                'link_url' => 'javascript:alert(1)',
            ]))
            ->assertSessionHasErrors(['image', 'link_url']);

        $this->assertDatabaseEmpty('banners');
    }

    public function test_updating_without_a_new_image_keeps_the_current_one(): void
    {
        $banner = $this->bannerWithFile();

        $this->actingAs(User::factory()->create())
            ->put(route('admin.banners.update', $banner), $this->formData(['title' => 'Changed']))
            ->assertSessionHasNoErrors();

        $this->assertSame('Changed', $banner->refresh()->title);
        Storage::disk('public')->assertExists('banners/old.jpg');
    }

    public function test_replacing_the_image_removes_the_old_file(): void
    {
        $banner = $this->bannerWithFile();

        $this->actingAs(User::factory()->create())
            ->put(route('admin.banners.update', $banner), $this->formData(['image' => UploadedFile::fake()->image('new.jpg')]))
            ->assertSessionHasNoErrors();

        Storage::disk('public')->assertMissing('banners/old.jpg');
        Storage::disk('public')->assertExists($banner->refresh()->image);
    }

    public function test_deleting_a_banner_removes_its_file(): void
    {
        $banner = $this->bannerWithFile();

        $this->actingAs(User::factory()->create())->delete(route('admin.banners.destroy', $banner));

        $this->assertModelMissing($banner);
        Storage::disk('public')->assertMissing('banners/old.jpg');
    }

    private function bannerWithFile(): Banner
    {
        Storage::disk('public')->put('banners/old.jpg', 'old');

        return Banner::factory()->create(['image' => 'banners/old.jpg']);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function formData(array $overrides = []): array
    {
        return [
            'title' => 'New wing',
            'badge_text' => 'Gwalior is',
            'badge_highlight' => 'OPEN NOW.',
            'image_position' => 'center',
            'link_url' => '/book-appointment',
            'sort_order' => 1,
            'is_active' => 1,
            ...$overrides,
        ];
    }
}
