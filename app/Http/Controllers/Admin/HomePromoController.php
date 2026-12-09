<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomePromo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class HomePromoController extends Controller
{
    public function index()
    {
        return view('admin.home-promos.index', [
            'stats' => [
                'total' => HomePromo::count(),
                'active' => HomePromo::where('is_active', true)->count(),
                'withPhoto' => HomePromo::whereNotNull('image')->count(),
                'showing' => optional(HomePromo::featured())->title_top ?? 'Default',
            ],
            'artSymbols' => HomePromo::ART_SYMBOLS,
        ]);
    }

    public function data()
    {
        $query = HomePromo::query()->orderBy('position')->orderBy('id');

        return DataTables::eloquent($query)
            ->addColumn('preview', fn (HomePromo $p) => $this->previewCell($p))
            ->addColumn('status', fn (HomePromo $p) => $p->is_active
                ? '<span class="pill delivered">Active</span>'
                : '<span class="pill pending">Hidden</span>')
            ->addColumn('action', fn (HomePromo $p) => $this->actions($p))
            ->rawColumns(['preview', 'status', 'action'])
            ->toJson();
    }

    public function edit(HomePromo $promo)
    {
        return response()->json([
            'id' => $promo->id,
            'kicker' => $promo->kicker,
            'title_top' => $promo->title_top,
            'title_accent' => $promo->title_accent,
            'body' => $promo->body,
            'button_label' => $promo->button_label,
            'link_url' => $promo->link_url,
            'art' => $promo->art,
            'image' => $promo->imageUrl(),
            'position' => $promo->position,
            'is_active' => $promo->is_active,
        ]);
    }

    public function store(Request $request)
    {
        HomePromo::create($this->payload($request, null));

        return response()->json(['message' => 'Section created.']);
    }

    public function update(Request $request, HomePromo $promo)
    {
        $promo->update($this->payload($request, $promo));

        return response()->json(['message' => 'Section updated.']);
    }

    public function destroy(HomePromo $promo)
    {
        $this->forgetImage($promo);
        $promo->delete();

        return response()->json(['message' => 'Section deleted.']);
    }

    public function bulkDestroy(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ]);

        $promos = HomePromo::whereIn('id', $data['ids'])->get();
        foreach ($promos as $p) {
            $this->forgetImage($p);
            $p->delete();
        }

        return response()->json([
            'message' => $promos->count().' '.($promos->count() === 1 ? 'section' : 'sections').' deleted.',
        ]);
    }

    public function bulkStatus(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
            'is_active' => ['required', 'boolean'],
        ]);

        $count = HomePromo::whereIn('id', $data['ids'])->update(['is_active' => $data['is_active']]);

        return response()->json([
            'message' => $count.' '.($count === 1 ? 'section' : 'sections').' '
                .($data['is_active'] ? 'shown.' : 'hidden.'),
        ]);
    }

    protected function payload(Request $request, ?HomePromo $promo): array
    {
        $data = $request->validate([
            'kicker' => ['nullable', 'string', 'max:80'],
            'title_top' => ['required', 'string', 'max:80'],
            'title_accent' => ['nullable', 'string', 'max:80'],
            'body' => ['nullable', 'string', 'max:600'],
            'button_label' => ['nullable', 'string', 'max:60'],
            'link_url' => ['nullable', 'string', 'max:255'],
            'art' => ['required', 'string', \Illuminate\Validation\Rule::in(HomePromo::ART_SYMBOLS)],
            'position' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
        ], [
            'image.max' => 'Keep the photo under 4 MB.',
        ]);

        $imagePath = $promo?->image;

        if ($request->boolean('remove_image')) {
            if ($promo) {
                $this->forgetImage($promo);
            }
            $imagePath = null;
        }

        if ($request->hasFile('image')) {
            if ($promo) {
                $this->forgetImage($promo);
            }
            $imagePath = $request->file('image')->store('home-promos', 'public');
        }

        return [
            'kicker' => $data['kicker'] ?? null,
            'title_top' => $data['title_top'],
            'title_accent' => $data['title_accent'] ?? null,
            'body' => $data['body'] ?? null,
            'button_label' => $data['button_label'] ?? null,
            'link_url' => $data['link_url'] ?? null,
            'art' => $data['art'],
            'image' => $imagePath,
            'position' => $data['position'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ];
    }

    protected function forgetImage(HomePromo $promo): void
    {
        if ($promo->image && Storage::disk('public')->exists($promo->image)) {
            Storage::disk('public')->delete($promo->image);
        }
    }

    protected function previewCell(HomePromo $p): string
    {
        $thumb = $p->imageUrl()
            ? '<img src="'.e($p->imageUrl()).'" alt="" />'
            : '<span class="hp-art"><svg viewBox="0 0 200 200"><use href="#'.e($p->art).'"/></svg></span>';

        return '<div class="hp-cell">'
            .'<span class="hp-thumb">'.$thumb.'</span>'
            .'<div class="hp-body">'
                .($p->kicker ? '<span class="hp-kicker">'.e($p->kicker).'</span>' : '')
                .'<span class="hp-title">'.e($p->title_top)
                    .($p->title_accent ? ' <em>'.e($p->title_accent).'</em>' : '').'</span>'
                .($p->button_label ? '<span class="cell-sub">Button: '.e($p->button_label).'</span>' : '')
            .'</div></div>';
    }

    protected function actions(HomePromo $p): string
    {
        return '<div class="row-actions">'
            .'<button type="button" class="row-act act-edit" data-id="'.$p->id.'" title="Edit section" aria-label="Edit section">'
            .'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>'
            .'</button>'
            .'<button type="button" class="row-act act-del" data-id="'.$p->id.'" data-name="'.e($p->title_top).'" title="Delete section" aria-label="Delete section">'
            .'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></svg>'
            .'</button>'
            .'</div>';
    }
}
