<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Maker;
use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageTitlesTest extends TestCase
{
    use RefreshDatabase;

    protected function seedProduct(): Product
    {
        $category = Category::create(['name' => 'Cat', 'slug' => 'cat', 'art' => 'art-earrings', 'position' => 0]);
        $maker = Maker::create(['name' => 'Maker', 'slug' => 'maker', 'initials' => 'MK', 'city' => 'Dhaka', 'since' => 2020, 'note' => 'n']);

        return Product::create([
            'name' => 'Pink Blossom Earrings',
            'slug' => 'pink-blossom',
            'category_id' => $category->id,
            'maker_id' => $maker->id,
            'price' => 500,
            'blurb' => 'A pair of earrings.',
            'description' => 'A piece.',
            'stock' => 10,
            'colors' => [['name' => 'Blush', 'tint' => '#F9E3E1', 'art' => 'art-earrings']],
            'sizes' => [['name' => 'Standard', 'dim' => '3.4 cm']],
            'materials' => [],
            'art' => 'art-earrings',
            'tint' => '#F9E3E1',
        ]);
    }

    protected function rename(string $name, ?string $tagline = null): void
    {
        $settings = SiteSetting::current();
        $settings->site_name = $name;
        if ($tagline !== null) {
            $settings->tagline = $tagline;
        }
        $settings->save();
    }

    protected function titleOf(string $uri): string
    {
        $html = $this->get($uri)->assertOk()->getContent();
        preg_match('/<title>(.*?)<\/title>/s', $html, $m);

        return html_entity_decode(trim($m[1] ?? ''));
    }

    public function test_the_home_title_uses_the_configured_name_and_tagline(): void
    {
        $this->rename('Bloom & Co', 'Pressed by hand');

        $this->assertSame('Bloom & Co — Pressed by hand', $this->titleOf('/'));
    }

    public function test_section_titles_use_the_configured_name(): void
    {
        $this->rename('Bloom & Co', 'Pressed by hand');

        foreach ([
            '/cart' => 'Your cart',
            '/contact' => 'Contact',
            '/faq' => 'FAQ',
            '/shipping' => 'Shipping & delivery',
            '/returns' => 'Returns & exchanges',
            '/privacy' => 'Privacy policy',
            '/terms' => 'Terms of service',
            '/track' => 'Track an order',
            '/wishlist' => 'Your wishlist',
            '/login' => 'Sign in',
            '/register' => 'Create an account',
        ] as $uri => $section) {
            $this->assertSame($section.' — Bloom & Co', $this->titleOf($uri), "title for $uri");
        }
    }

    public function test_a_product_title_carries_the_product_then_the_store(): void
    {
        $product = $this->seedProduct();
        $this->rename('Bloom & Co');

        $this->assertSame('Pink Blossom Earrings — Bloom & Co', $this->titleOf('/product/'.$product->slug));
    }

    public function test_the_shop_title_uses_the_configured_name(): void
    {
        $this->seedProduct();
        $this->rename('Bloom & Co');

        $this->assertStringEndsWith('— Bloom & Co', $this->titleOf('/shop'));
    }

    public function test_renaming_the_store_re_renders_every_title(): void
    {
        $this->rename('First Name');
        $this->assertSame('Your cart — First Name', $this->titleOf('/cart'));

        $this->rename('Second Name');
        $this->assertSame('Your cart — Second Name', $this->titleOf('/cart'));
    }

    public function test_meta_descriptions_follow_the_store_name(): void
    {
        $this->rename('Bloom & Co');

        $html = $this->get('/privacy')->assertOk()->getContent();
        $this->assertStringContainsString(
            'Bloom &amp; Co collects, why, how long we keep it',
            $html
        );
        $this->assertStringNotContainsString('HandiBloom collects', $html);
    }

    public function test_the_description_helper_substitutes_the_name(): void
    {
        $this->rename('Bloom & Co');

        $this->assertSame('Order from Bloom & Co today.', page_description('Order from {site} today.'));
    }

    public function test_the_title_helper_composes_the_expected_shapes(): void
    {
        $this->rename('Bloom & Co', 'Pressed by hand');

        $this->assertSame('Bloom & Co — Pressed by hand', page_title());
        $this->assertSame('Your cart — Bloom & Co', page_title('Your cart'));
        $this->assertSame('Orders — Bloom & Co Console', page_title('Orders', 'Console'));
    }

    public function test_the_storefront_header_and_footer_show_the_configured_name(): void
    {
        $this->rename('Bloom & Co');

        $this->get('/')->assertOk()->assertSee('Bloom & Co');
    }

    public function test_policy_pages_name_the_store_from_settings(): void
    {
        $this->rename('Bloom & Co');

        $this->get('/privacy')->assertOk()->assertSee('Bloom & Co');
        $this->get('/terms')->assertOk()->assertSee('Bloom & Co');
        $this->get('/shipping')->assertOk()->assertSee('Bloom & Co');
        $this->get('/returns')->assertOk()->assertSee('Bloom & Co');
    }
}
