<?php

namespace Tests\Feature;

use App\Models\AdminNotification;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\DeliveryMethod;
use App\Models\Maker;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminNotificationsTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Role::findOrCreate('Super Admin', 'web');
        $this->admin = User::create([
            'name' => 'Test Admin',
            'email' => 'admin@notify.test',
            'password' => Hash::make('password'),
        ]);
        $this->admin->assignRole('Super Admin');
    }

    protected function product(): Product
    {
        $category = Category::create(['name' => 'Cat', 'slug' => 'cat', 'art' => 'art-earrings', 'position' => 0]);
        $maker = Maker::create(['name' => 'Maker', 'slug' => 'maker', 'initials' => 'MK', 'city' => 'Dhaka', 'since' => 2020, 'note' => 'n']);

        return Product::create([
            'name' => 'Test Earrings',
            'slug' => 'test-earrings',
            'category_id' => $category->id,
            'maker_id' => $maker->id,
            'price' => 500,
            'blurb' => 'Handmade.',
            'description' => 'A piece.',
            'stock' => 10,
            'colors' => [['name' => 'Blush', 'tint' => '#F9E3E1', 'art' => 'art-earrings']],
            'sizes' => [],
            'materials' => [],
            'art' => 'art-earrings',
            'tint' => '#F9E3E1',
        ]);
    }

    protected function message(array $overrides = []): ContactMessage
    {
        return ContactMessage::create(array_merge([
            'name' => 'Rhea Menon',
            'email' => 'rhea@example.com',
            'topic' => 'Custom order',
            'order_number' => null,
            'message' => 'Could you make a set in sage green for a wedding in March?',
        ], $overrides));
    }

    /* ---------------- who writes notifications ---------------- */

    public function test_placing_an_order_records_a_notification(): void
    {
        $product = $this->product();
        DeliveryMethod::create(['name' => 'Standard', 'slug' => 'standard', 'fee' => 60, 'free_threshold' => 999, 'is_active' => true, 'position' => 1]);

        $this->post('/cart', ['product_id' => $product->id, 'variant' => 'Blush', 'qty' => 2]);
        $this->post('/checkout', [
            'name' => 'Sajjad Hossain',
            'phone' => '01712345678',
            'address' => 'House 6, Road 2, Dhanmondi, Dhaka',
            'shipping' => 'standard',
            'terms' => '1',
        ])->assertRedirect();

        $notification = AdminNotification::where('type', AdminNotification::TYPE_ORDER)->firstOrFail();
        $this->assertStringContainsString('New order', $notification->title);
        $this->assertStringContainsString('Sajjad Hossain', $notification->body);
        $this->assertStringContainsString('2 items', $notification->body);
        $this->assertStringContainsString('/admin/orders?open=', $notification->url);
        $this->assertTrue($notification->isUnread());
        $this->assertSame(1, AdminNotification::unreadCount());
    }

    public function test_contact_form_records_a_notification(): void
    {
        $this->post('/contact', [
            'name' => 'Nusrat Jahan',
            'email' => 'nusrat@example.com',
            'topic' => 'Where is my order?',
            'message' => 'My parcel has been sitting in Dhaka for four days now.',
        ])->assertRedirect();

        $notification = AdminNotification::where('type', AdminNotification::TYPE_CONTACT)->firstOrFail();
        $message = ContactMessage::firstOrFail();

        $this->assertStringContainsString('New message', $notification->title);
        $this->assertStringContainsString('Nusrat Jahan', $notification->body);
        $this->assertStringContainsString('/admin/messages?open='.$message->id, $notification->url);
    }

    public function test_registration_records_a_customer_notification(): void
    {
        $this->post('/register', [
            'name' => 'Tahmid Chowdhury',
            'email' => 'tahmid@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect();

        $notification = AdminNotification::where('type', AdminNotification::TYPE_CUSTOMER)->firstOrFail();
        $this->assertStringContainsString('Tahmid Chowdhury', $notification->title);
        $this->assertStringContainsString('/admin/customers?q=', $notification->url);
        $this->assertSame(
            route('admin.customers', ['q' => 'tahmid@example.com'], false),
            $notification->url
        );
    }

    /* ---------------- the bell ---------------- */

    public function test_bell_payload_lists_recent_items_and_unread_count(): void
    {
        AdminNotification::record('order', 'New order HB1', 'A · ৳500 · 1 item', '/admin/orders?open=HB1');
        AdminNotification::record('contact', 'New message · Hi', 'B — hello', '/admin/messages?open=1');
        AdminNotification::query()->latest('id')->first()->markRead();

        $res = $this->actingAs($this->admin)->getJson('/admin/notifications')->assertOk();

        $res->assertJson(['unread' => 1]);
        $this->assertCount(2, $res->json('items'));
        $this->assertSame('order', $res->json('items.1.type'));
        $this->assertFalse($res->json('items.0.unread'));
        $this->assertTrue($res->json('items.1.unread'));
        $this->assertArrayHasKey('time', $res->json('items.0'));
    }

    public function test_opening_a_notification_marks_it_read_and_redirects(): void
    {
        $n = AdminNotification::record('order', 'New order HB2', null, '/admin/orders?open=HB2');

        $this->actingAs($this->admin)
            ->get('/admin/notifications/'.$n->id)
            ->assertRedirect('/admin/orders?open=HB2');

        $this->assertNotNull($n->fresh()->read_at);
        $this->assertSame(0, AdminNotification::unreadCount());
    }

    public function test_mark_all_read_clears_every_unread_row(): void
    {
        AdminNotification::record('order', 'A', null, '/admin/orders');
        AdminNotification::record('contact', 'B', null, '/admin/messages');
        AdminNotification::record('customer', 'C', null, '/admin/customers');

        $this->actingAs($this->admin)
            ->postJson('/admin/notifications/read-all')
            ->assertOk()
            ->assertJson(['ok' => true, 'unread' => 0]);

        $this->assertSame(0, AdminNotification::unreadCount());
        $this->assertSame(3, AdminNotification::whereNotNull('read_at')->count());
    }

    public function test_a_single_notification_can_be_marked_read(): void
    {
        $n = AdminNotification::record('order', 'A', null, '/admin/orders');

        $this->actingAs($this->admin)
            ->postJson('/admin/notifications/'.$n->id.'/read')
            ->assertOk()
            ->assertJson(['ok' => true, 'unread' => 0]);

        $this->assertNotNull($n->fresh()->read_at);
    }

    public function test_the_bell_renders_on_every_admin_page(): void
    {
        AdminNotification::record('order', 'New order HB3', 'Someone · ৳500', '/admin/orders?open=HB3');

        $this->actingAs($this->admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('notif-bell', false)
            ->assertSee('Notifications')
            ->assertSee('New order HB3')
            ->assertSee('Mark all read');
    }

    /* ---------------- the inbox ---------------- */

    public function test_messages_page_renders_with_unread_stat(): void
    {
        $this->message();
        $this->message(['email' => 'second@example.com', 'name' => 'Tahmid'])->markRead();

        $this->actingAs($this->admin)
            ->get('/admin/messages')
            ->assertOk()
            ->assertSee('Messages')
            ->assertSee('Unread')
            ->assertSee('Inbox');
    }

    public function test_messages_data_returns_rows_with_status(): void
    {
        $this->message();

        $res = $this->actingAs($this->admin)
            ->getJson('/admin/messages/data?draw=1&start=0&length=10')
            ->assertOk();

        $this->assertSame(1, $res->json('recordsTotal'));
        $this->assertStringContainsString('Rhea Menon', $res->json('data.0.sender'));
        $this->assertStringContainsString('Custom order', $res->json('data.0.subject'));
        $this->assertStringContainsString('ms-new', $res->json('data.0.status_label'));
    }

    public function test_opening_a_message_marks_it_read(): void
    {
        $message = $this->message();
        $this->assertTrue($message->isUnread());

        $this->actingAs($this->admin)
            ->getJson('/admin/messages/'.$message->id)
            ->assertOk()
            ->assertJson(['id' => $message->id, 'email' => 'rhea@example.com']);

        $this->assertFalse($message->fresh()->isUnread());
    }

    public function test_a_message_toggles_between_read_and_unread(): void
    {
        $message = $this->message();

        $this->actingAs($this->admin)
            ->postJson('/admin/messages/'.$message->id.'/toggle')
            ->assertOk()
            ->assertJson(['unread' => false]);

        $this->assertFalse($message->fresh()->isUnread());

        $this->actingAs($this->admin)
            ->postJson('/admin/messages/'.$message->id.'/toggle')
            ->assertOk()
            ->assertJson(['unread' => true]);

        $this->assertTrue($message->fresh()->isUnread());
    }

    public function test_messages_can_be_bulk_marked_and_deleted(): void
    {
        $a = $this->message();
        $b = $this->message(['email' => 'two@example.com', 'name' => 'Second']);

        $this->actingAs($this->admin)
            ->postJson('/admin/messages/bulk-status', ['ids' => [$a->id, $b->id], 'status' => 'read'])
            ->assertOk();

        $this->assertSame(0, ContactMessage::unread()->count());

        $this->actingAs($this->admin)
            ->postJson('/admin/messages/bulk-destroy', ['ids' => [$a->id, $b->id]])
            ->assertOk()
            ->assertJson(['message' => '2 messages deleted.']);

        $this->assertSame(0, ContactMessage::count());
    }

    public function test_a_single_message_can_be_deleted(): void
    {
        $message = $this->message();

        $this->actingAs($this->admin)
            ->deleteJson('/admin/messages/'.$message->id)
            ->assertOk()
            ->assertJson(['message' => 'Message deleted.']);

        $this->assertNull(ContactMessage::find($message->id));
    }

    public function test_guests_cannot_reach_notifications_or_messages(): void
    {
        $this->get('/admin/notifications')->assertRedirect('/admin/login');
        $this->get('/admin/messages')->assertRedirect('/admin/login');
        $this->getJson('/admin/messages/data')->assertRedirect('/admin/login');
        $this->postJson('/admin/notifications/read-all')->assertRedirect('/admin/login');
    }
}
