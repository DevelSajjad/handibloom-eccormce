<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Maker;
use App\Models\Product;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function collections()
    {
        $all = Product::with('category', 'maker')->orderBy('position')->get();

        $sets = [
            [
                'title' => 'The Garden Table',
                'note' => 'Pressed petals, resin and the softest pinks. Everything you would put on a table for a long lunch.',
                'art' => 'art-earrings', 'bg' => '#F8EFE9',
                'match' => fn ($p) => in_array($p->category->slug, ['jewelry', 'bangles'], true),
            ],
            [
                'title' => 'Warm Light',
                'note' => 'Soy candles and diffusers poured in Pune. For evenings that start early.',
                'art' => 'art-candle', 'bg' => '#F3EEF0',
                'match' => fn ($p) => $p->category->slug === 'candles' || $p->slug === 'diffuser-amber',
            ],
            [
                'title' => 'Quiet Walls',
                'note' => 'Woven stars, dried wreaths and baskets. Small structures that hold a room together.',
                'art' => 'art-wreath', 'bg' => '#F1F3EC',
                'match' => fn ($p) => $p->category->slug === 'decor',
            ],
            [
                'title' => 'Small Gifts',
                'note' => 'Under ৳500, ready to give. Keychains, bookmarks and the pieces people actually use.',
                'art' => 'art-bookmark', 'bg' => '#FBF3E7',
                'match' => fn ($p) => $p->price < 500,
            ],
        ];

        $collections = array_map(function ($set) use ($all) {
            $set['count'] = $all->filter($set['match'])->count();

            return $set;
        }, $sets);

        return view('collections', [
            'collections' => $collections,
            'all' => $all->take(8),
        ]);
    }

    public function story()
    {
        $makers = Maker::orderBy('name')->get();

        $notes = [
            ['t' => 'A batch of forty petals', 'b' => 'The September pressing is the best we have had. Deeper colour, thinner edges, and they set into resin without a single bubble.', 'd' => '3 weeks ago'],
            ['t' => 'Why the candles cure for a week', 'b' => 'Skipping the cure is the fastest way to a candle that tunnels. We would rather ship later and have it burn clean to the last hour.', 'd' => '1 month ago'],
            ['t' => 'Sea glass from Murudeshwar', 'b' => 'A weekend of collecting turned into a tealight that looks like water held still. Made twelve, kept two.', 'd' => '2 months ago'],
        ];

        return view('story', compact('makers', 'notes'));
    }

    public function contact()
    {
        $topics = config('store.contact_topics');

        $faq = [
            ['q' => 'Where is my order?', 'a' => 'Every order has a tracking page. Enter your order number on the Track page and you will see exactly which stage it is at. If it has been more than nine days without movement, write to us and we will chase the courier the same day.'],
            ['q' => 'Can you make something to order?', 'a' => 'Yes, for commissions over ৳2,500. Send a note with the colours, the occasion and a date you need it by. We usually need three weeks.'],
            ['q' => 'Do you ship outside India?', 'a' => 'Not yet. Customs paperwork and the drying times do not mix well. We are working on it for 2027.'],
        ];

        return view('contact', compact('topics', 'faq') + ['site' => \App\Models\SiteSetting::current()]);
    }

    public function contactSubmit(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2'],
            'email' => ['required', 'email'],
            'topic' => ['required', 'string'],
            'order_number' => ['nullable', 'string'],
            'message' => ['required', 'string', 'min:10'],
        ]);

        $message = \App\Models\ContactMessage::create($data);

        \App\Models\AdminNotification::record(
            \App\Models\AdminNotification::TYPE_CONTACT,
            'New message · '.$message->topic,
            $message->name.' — '.$message->preview(80),
            route('admin.messages', ['open' => $message->id], false),
            $message
        );

        return back()->with('contact_sent', true)->with('contact_email', $data['email']);
    }

    public function faq()
    {
        $groups = [
            [
                'title' => 'The pieces',
                'items' => [
                    ['q' => 'Why does my piece look slightly different from the photo?', 'a' => 'Because it is genuinely handmade. Petals are pressed individually and resin shifts tone slightly between casts. Colour, petal placement and bubble patterns will differ from the photograph and from each other. That is the nature of the thing, not a defect.'],
                    ['q' => 'Is the gold real?', 'a' => 'The hooks and chains are 18k gold plated brass, not solid gold. Plating wears over years of daily wear; we test every batch for nickel release and none of it is a skin irritant.'],
                    ['q' => 'How should I care for resin jewelry?', 'a' => 'Keep it away from perfume, hairspray and chlorine. Wipe with a dry cloth rather than washing. Store flat so hooks do not bend, and out of direct sun, since resin yellows very slowly in daylight.'],
                    ['q' => 'Do the candles have a scent?', 'a' => 'Yes, lightly. Bloom is white tea and jasmine. The sandalwood duo is warmer and woodier. We keep the fragrance low so it does not become a headache in a small room.'],
                ],
            ],
            [
                'title' => 'Orders',
                'items' => [
                    ['q' => 'When will my order arrive?', 'a' => 'Five to seven working days to dispatch, then two to seven days in transit depending on where you are. Your tracking page moves as each stage completes.'],
                    ['q' => 'Can I change my address after ordering?', 'a' => 'Within two hours, yes — reply to your confirmation email. After that the parcel is usually packed; if it has not left yet we can still catch it.'],
                    ['q' => 'Can I cancel?', 'a' => 'Any time before dispatch, yes. Because pieces are made to order, we can only cancel before the batch starts, which is usually the same day.'],
                    ['q' => 'Do you take commission work?', 'a' => 'For orders over ৳2,500, yes. Tell us the colours, the occasion and the date you need it. Allow three weeks.'],
                ],
            ],
            [
                'title' => 'Gifting',
                'items' => [
                    ['q' => 'Can you send it straight to the recipient?', 'a' => 'Yes. Tick gift wrap at checkout and add their address. We leave the price off the slip and include a blank hand-written card.'],
                    ['q' => 'Can I add a message?', 'a' => 'Write it in the gift note box at checkout, up to 120 characters. We copy it by hand, so keep it clean.'],
                ],
            ],
            [
                'title' => 'The studio',
                'items' => [
                    ['q' => 'Can I visit?', 'a' => 'Thursday to Saturday, 11am to 6pm, at 14 Indiranagar 2nd Stage in Bengaluru. No appointment needed for the shop; for a studio walk-through, message first.'],
                    ['q' => 'Are you on Instagram?', 'a' => 'Yes, @handibloom. Batch notes, restocks and the occasional imperfect sale.'],
                ],
            ],
        ];

        return view('faq', compact('groups'));
    }

    public function shipping()
    {
        return view('shipping', ['site' => \App\Models\SiteSetting::current()]);
    }

    public function returns()
    {
        return view('returns', ['site' => \App\Models\SiteSetting::current()]);
    }

    public function privacy()
    {
        return view('privacy', ['site' => \App\Models\SiteSetting::current()]);
    }

    public function terms()
    {
        return view('terms', ['site' => \App\Models\SiteSetting::current()]);
    }

    public function account()
    {
        $user = auth()->user();

        return view('account', [
            'orders' => \App\Models\Order::with('items')
                ->where('email', $user->email)
                ->latest('id')
                ->get(),
            'wishlistProducts' => wishlist()->products(),
        ]);
    }
}
