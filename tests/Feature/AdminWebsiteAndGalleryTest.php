<?php

namespace Tests\Feature;

use App\Models\GalleryItem;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminWebsiteAndGalleryTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Role::findOrCreate('Super Admin', 'web');
        $this->admin = User::create([
            'name' => 'Test Admin',
            'email' => 'admin@site.test',
            'password' => Hash::make('password'),
        ]);
        $this->admin->assignRole('Super Admin');
    }

    /* ---------------- Website settings ---------------- */

    public function test_settings_page_renders_with_defaults(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/settings/website')
            ->assertOk()
            ->assertSee('Website name')
            ->assertSee('HandiBloom');
    }

    public function test_it_saves_brand_and_contact(): void
    {
        $this->actingAs($this->admin)
            ->postJson('/admin/settings/website', [
                'site_name' => 'Bloom Studio',
                'tagline' => 'Made slowly',
                'email' => 'hi@bloom.test',
                'phone' => '01712345678',
                'whatsapp' => '01812345678',
                'address' => '12 Green Road, Dhaka',
                'hours' => 'Mon–Fri, 10am to 5pm',
                'meta_description' => 'Handmade pieces from Dhaka.',
            ])
            ->assertOk()
            ->assertJson(['message' => 'Website settings saved.']);

        $site = SiteSetting::current();
        $this->assertSame('Bloom Studio', $site->site_name);
        $this->assertSame('hi@bloom.test', $site->email);
        $this->assertSame('12 Green Road, Dhaka', $site->address);
    }

    public function test_it_rejects_a_non_bangladeshi_phone(): void
    {
        $this->actingAs($this->admin)
            ->postJson('/admin/settings/website', [
                'site_name' => 'Bloom Studio',
                'phone' => '9876543210',
            ])
            ->assertStatus(422);
    }

    public function test_socials_only_render_when_set(): void
    {
        $this->actingAs($this->admin)->postJson('/admin/settings/website', [
            'site_name' => 'Bloom Studio',
            'facebook' => 'https://facebook.com/bloom',
            'instagram' => '',
        ])->assertOk();

        $links = SiteSetting::current()->socialLinks();

        $this->assertCount(1, $links);
        $this->assertSame('facebook', $links[0]['key']);
    }

    public function test_storefront_reads_the_settings(): void
    {
        SiteSetting::current()->update([
            'site_name' => 'Bloom Studio',
            'tagline' => 'Made slowly',
            'email' => 'hi@bloom.test',
            'phone' => '01712345678',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Bloom Studio')
            ->assertSee('Made slowly');
    }

    /* ---------------- studio map ---------------- */

    public function test_map_url_is_extracted_from_an_iframe_snippet(): void
    {
        $site = SiteSetting::current();
        $site->map_embed = '<iframe src="https://www.google.com/maps/embed?pb=abc123" width="600"></iframe>';

        $this->assertSame('https://www.google.com/maps/embed?pb=abc123', $site->mapEmbedUrl());
        $this->assertTrue($site->hasMap());
    }

    public function test_map_accepts_a_bare_url(): void
    {
        $site = SiteSetting::current();
        $site->map_embed = 'https://maps.google.com/maps?q=dhaka&output=embed';

        $this->assertSame('https://maps.google.com/maps?q=dhaka&output=embed', $site->mapEmbedUrl());
    }

    public function test_map_rejects_untrusted_urls(): void
    {
        $site = SiteSetting::current();

        foreach (['https://evil.example.com/x', 'javascript:alert(1)', 'http://google.com/maps', ''] as $bad) {
            $site->map_embed = $bad;
            $this->assertNull($site->mapEmbedUrl(), "expected null for: {$bad}");
        }
    }

    public function test_contact_page_renders_a_live_map_when_configured(): void
    {
        SiteSetting::current()->update([
            'map_embed' => '<iframe src="https://www.google.com/maps/embed?pb=live"></iframe>',
        ]);

        $this->get('/contact')
            ->assertOk()
            ->assertSee('ct-map-live', false)
            ->assertDontSee('ct-map-drawn', false);
    }

    public function test_contact_page_falls_back_to_the_drawn_map(): void
    {
        SiteSetting::current()->update(['map_embed' => null]);

        $this->get('/contact')
            ->assertOk()
            ->assertSee('ct-map-drawn', false)
            ->assertDontSee('ct-map-live', false);
    }

    public function test_live_map_carries_the_reveal_animation_layer(): void
    {
        SiteSetting::current()->update([
            'map_embed' => 'https://www.google.com/maps/embed?pb=live',
        ]);

        $html = $this->get('/contact')->assertOk()->getContent();

        // the veil and locator are what animate the embedded iframe
        $this->assertStringContainsString('ct-map-veil', $html);
        $this->assertStringContainsString('ct-locator', $html);
        $this->assertStringContainsString('ct-map-tag', $html);
    }

    public function test_contact_page_shows_studio_whatsapp_and_email(): void
    {
        SiteSetting::current()->update([
            'address' => '12 Green Road, Dhaka',
            'hours' => 'Mon–Fri, 10 to 5',
            'email' => 'hi@bloom.test',
            'phone' => '01712345678',
            'whatsapp' => '01812345678',
        ]);

        $this->get('/contact')
            ->assertOk()
            ->assertSee('12 Green Road, Dhaka')
            ->assertSee('hi@bloom.test')
            ->assertSee('WhatsApp')
            ->assertSee('wa.me/8801812345678', false);
    }

    public function test_it_saves_the_map_embed(): void
    {
        $this->actingAs($this->admin)->postJson('/admin/settings/website', [
            'site_name' => 'Bloom Studio',
            'map_embed' => 'https://www.google.com/maps/embed?pb=saved',
        ])->assertOk();

        $this->assertSame(
            'https://www.google.com/maps/embed?pb=saved',
            SiteSetting::current()->mapEmbedUrl()
        );
    }

    /* ---------------- Real Moments gallery ---------------- */

    public function test_gallery_page_and_data(): void
    {
        GalleryItem::create(['caption' => 'A first moment', 'art' => 'art-candle', 'position' => 0, 'is_active' => true]);

        $this->actingAs($this->admin)->get('/admin/gallery')->assertOk()->assertSee('Real Moments');

        $r = $this->actingAs($this->admin)->getJson('/admin/gallery/data')->assertOk();
        $this->assertSame(1, $r->json('recordsTotal'));
    }

    public function test_gallery_crud(): void
    {
        $this->actingAs($this->admin)->postJson('/admin/gallery', [
            'caption' => 'Fresh pour',
            'art' => 'art-candle',
            'is_active' => true,
            'position' => 2,
        ])->assertOk();

        $item = GalleryItem::where('caption', 'Fresh pour')->firstOrFail();
        $this->assertTrue($item->is_active);

        $this->actingAs($this->admin)->putJson('/admin/gallery/'.$item->id, [
            'caption' => 'Renamed',
            'art' => 'art-mandala',
            'is_active' => false,
            'position' => 1,
        ])->assertOk();

        $item->refresh();
        $this->assertSame('Renamed', $item->caption);
        $this->assertFalse($item->is_active);

        $this->actingAs($this->admin)->deleteJson('/admin/gallery/'.$item->id)->assertOk();
        $this->assertNull(GalleryItem::find($item->id));
    }

    public function test_gallery_bulk_status_and_delete(): void
    {
        $a = GalleryItem::create(['caption' => 'A', 'art' => 'art-candle', 'is_active' => true, 'position' => 0]);
        $b = GalleryItem::create(['caption' => 'B', 'art' => 'art-wreath', 'is_active' => true, 'position' => 1]);

        $this->actingAs($this->admin)
            ->postJson('/admin/gallery/bulk-status', ['ids' => [$a->id, $b->id], 'is_active' => false])
            ->assertOk();

        $this->assertFalse($a->fresh()->is_active);
        $this->assertFalse($b->fresh()->is_active);

        $this->actingAs($this->admin)
            ->postJson('/admin/gallery/bulk-destroy', ['ids' => [$a->id, $b->id]])
            ->assertOk();

        $this->assertSame(0, GalleryItem::count());
    }

    public function test_home_page_renders_the_gallery(): void
    {
        GalleryItem::create([
            'caption' => 'Studio moment',
            'art' => 'art-wreath',
            'position' => 0,
            'is_active' => true,
        ]);

        $this->get('/')->assertOk()->assertSee('Studio moment');
    }

    public function test_hidden_moments_stay_off_the_home_page(): void
    {
        GalleryItem::create([
            'caption' => 'Hidden moment',
            'art' => 'art-wreath',
            'position' => 0,
            'is_active' => false,
        ]);

        $this->get('/')->assertOk()->assertDontSee('Hidden moment');
    }

    public function test_guests_cannot_reach_either_module(): void
    {
        $this->get('/admin/settings/website')->assertRedirect('/admin/login');
        $this->get('/admin/gallery')->assertRedirect('/admin/login');
    }
}
