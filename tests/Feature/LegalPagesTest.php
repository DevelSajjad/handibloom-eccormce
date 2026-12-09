<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use Tests\TestCase;

class LegalPagesTest extends TestCase
{
    use \Illuminate\Foundation\Testing\RefreshDatabase;

    public function test_privacy_policy_is_written_for_bangladesh(): void
    {
        $r = $this->get('/privacy')->assertOk();

        $r->assertSee('Privacy policy');
        $r->assertSee('Bangladesh');
        // Bangladeshi statutes it leans on
        $r->assertSee('Consumer Rights Protection Act, 2009');
        $r->assertSee('Cyber Security Act, 2023');
        $r->assertSee('Digital Security Act, 2018');
        // and the local data-handling realities
        $r->assertSee('bKash');
        $r->assertSee('Nagad');
        $r->assertSee('NID');
    }

    public function test_privacy_states_retention_and_rights(): void
    {
        $r = $this->get('/privacy')->assertOk();

        $r->assertSee('six years');
        $r->assertSee('seven working days');
        $r->assertSee('DNCRP');
    }

    public function test_privacy_uses_the_configured_studio_address(): void
    {
        SiteSetting::current()->update([
            'address' => 'House 24, Road 11, Banani, Dhaka 1213',
        ]);

        $this->get('/privacy')
            ->assertOk()
            ->assertSee('Banani, Dhaka 1213');
    }

    public function test_terms_of_service_is_written_for_bangladesh(): void
    {
        $r = $this->get('/terms')->assertOk();

        $r->assertSee('Terms of service');
        $r->assertSee('Bangladeshi Taka');
        $r->assertSee('VAT');
        $r->assertSee('bKash');
        $r->assertSee('Nagad');
        $r->assertSee('Rocket');
    }

    public function test_terms_cite_bangladeshi_law_and_courts(): void
    {
        $r = $this->get('/terms')->assertOk();

        $r->assertSee('Republic of Bangladesh');
        $r->assertSee('Consumer Rights Protection Act, 2009');
        $r->assertSee('Copyright Act, 2000');
        $r->assertSee('Trade Marks Act, 2009');
        $r->assertSee('Cyber Security Act, 2023');
        $r->assertSee('competent courts of');
        $r->assertSee('Dhaka');
    }

    public function test_terms_cover_contract_formation_and_returns(): void
    {
        $r = $this->get('/terms')->assertOk();

        $r->assertSee('When a contract is formed');
        $r->assertSee('Faulty goods and returns');
        $r->assertSee('Handmade variation');
        $r->assertSee('Governing law');
    }

    public function test_shipping_is_written_for_bangladesh(): void
    {
        $r = $this->get('/shipping')->assertOk();

        $r->assertSee('Shipping &amp; delivery', false);
        $r->assertSee('Bangladesh');
        $r->assertSee('Pathao');
        $r->assertSee('Steadfast');
        $r->assertSee('RedX');
        $r->assertSee('Sundarban');
        $r->assertSee('Cash on delivery');
        $r->assertSee('Inside Dhaka');
    }

    public function test_returns_are_written_for_bangladesh(): void
    {
        $r = $this->get('/returns')->assertOk();

        $r->assertSee('Returns &amp; exchanges', false);
        $r->assertSee('Consumer Rights Protection Act, 2009');
        $r->assertSee('bKash, Nagad or Rocket');
        $r->assertSee('DNCRP');
        $r->assertSee('seven days');
    }

    public function test_all_four_pages_show_the_admin_contact_details(): void
    {
        SiteSetting::current()->update([
            'address' => 'House 24, Road 11, Banani, Dhaka 1213',
            'hours' => 'Thu–Sat, 11am to 6pm',
            'email' => 'hello@bloom.test',
            'phone' => '01712345678',
            'whatsapp' => '01812345678',
        ]);

        foreach (['/shipping', '/returns', '/privacy', '/terms'] as $path) {
            $r = $this->get($path)->assertOk();

            $r->assertSee('Talk to the studio');
            $r->assertSee('01712 345678');
            $r->assertSee('hello@bloom.test');
            $r->assertSee('Banani, Dhaka 1213');
            $r->assertSee('wa.me/8801812345678', false);
        }
    }

    public function test_contact_block_omits_fields_that_are_blank(): void
    {
        SiteSetting::current()->update([
            'email' => null,
            'phone' => null,
            'whatsapp' => null,
        ]);

        $r = $this->get('/privacy')->assertOk();

        $r->assertSee('Talk to the studio');
        $r->assertDontSee('pc-label">Email', false);
        $r->assertDontSee('pc-label">WhatsApp', false);
        $r->assertDontSee('pc-label">Call', false);
    }

    public function test_legal_pages_do_not_mention_the_old_indian_basis(): void
    {
        foreach (['/privacy', '/terms', '/shipping', '/returns'] as $path) {
            $html = $this->get($path)->assertOk()->getContent();

            $this->assertStringNotContainsString('Bengaluru', $html, "{$path} still references Bengaluru");
            $this->assertStringNotContainsString('Indian law', $html, "{$path} still cites Indian law");
            $this->assertStringNotContainsString('Indian rupees', $html, "{$path} still prices in rupees");
            $this->assertStringNotContainsString('UPI', $html, "{$path} still mentions UPI");
            $this->assertStringNotContainsString('Delhivery', $html, "{$path} still mentions Delhivery");
        }
    }
}
