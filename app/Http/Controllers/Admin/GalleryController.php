<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class GalleryController extends Controller
{
    public function index()
    {
        return view('admin.gallery.index', [
            'stats' => [
                'total' => GalleryItem::count(),
                'active' => GalleryItem::where('is_active', true)->count(),
                'photos' => GalleryItem::whereNotNull('image')->count(),
            ],
            'artSymbols' => GalleryItem::ART_SYMBOLS,
        ]);
    }

    public function data()
    {
        $query = GalleryItem::query()->orderBy('position')->orderBy('id');

        return DataTables::eloquent($query)
            ->addColumn('preview', fn (GalleryItem $g) => $this->previewCell($g))
            ->addColumn('status', fn (GalleryItem $g) => $g->is_active
                ? '<span class="pill delivered">Visible</span>'
                : '<span class="pill pending">Hidden</span>')
            ->addColumn('action', fn (GalleryItem $g) => $this->actions($g))
            ->rawColumns(['preview', 'status', 'action'])
            ->toJson();
    }

    public function edit(GalleryItem $item)
    {
        return response()->json([
            'id' => $item->id,
            'caption' => $item->caption,
            'art' => $item->art,
            'image' => $item->imageUrl(),
            'link_url' => $item->link_url,
            'position' => $item->position,
            'is_active' => $item->is_active,
        ]);
    }

    public function store(Request $request)
    {
        GalleryItem::create($this->payload($request, null));

        return response()->json(['message' => 'Moment added.']);
    }

    public function update(Request $request, GalleryItem $item)
    {
        $item->update($this->payload($request, $item));

        return response()->json(['message' => 'Moment updated.']);
    }

    public function destroy(GalleryItem $item)
    {
        $this->forgetImage($item);
        $item->delete();

        return response()->json(['message' => 'Moment deleted.']);
    }

    public function bulkDestroy(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ]);

        $items = GalleryItem::whereIn('id', $data['ids'])->get();
        foreach ($items as $item) {
            $this->forgetImage($item);
            $item->delete();
        }

        return response()->json([
            'message' => $items->count().' '.($items->count() === 1 ? 'moment' : 'moments').' deleted.',
        ]);
    }

    public function bulkStatus(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
            'is_active' => ['required', 'boolean'],
        ]);

        $count = GalleryItem::whereIn('id', $data['ids'])->update(['is_active' => $data['is_active']]);

        return response()->json([
            'message' => $count.' '.($count === 1 ? 'moment' : 'moments').' '
                .($data['is_active'] ? 'shown.' : 'hidden.'),
        ]);
    }

    protected function payload(Request $request, ?GalleryItem $item): array
    {
        $data = $request->validate([
            'caption' => ['nullable', 'string', 'max:120'],
            'art' => ['required', 'string', \Illuminate\Validation\Rule::in(GalleryItem::ART_SYMBOLS)],
            'link_url' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
        ], [
            'image.max' => 'Keep the photo under 4 MB.',
        ]);

        $imagePath = $item?->image;

        if ($request->boolean('remove_image')) {
            if ($item) {
                $this->forgetImage($item);
            }
            $imagePath = null;
        }

        if ($request->hasFile('image')) {
            if ($item) {
                $this->forgetImage($item);
            }
            $imagePath = $request->file('image')->store('gallery', 'public');
        }

        return [
            'caption' => $data['caption'] ?? null,
            'art' => $data['art'],
            'image' => $imagePath,
            'link_url' => $data['link_url'] ?? null,
            'position' => $data['position'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ];
    }

    protected function forgetImage(GalleryItem $item): void
    {
        if ($item->image && Storage::disk('public')->exists($item->image)) {
            Storage::disk('public')->delete($item->image);
        }
    }

    protected function previewCell(GalleryItem $g): string
    {
        $thumb = $g->imageUrl()
            ? '<img src="'.e($g->imageUrl()).'" alt="" />'
            : '<span class="g-art" style="background:'.e($g->tint()).'"><svg viewBox="0 0 200 200"><use href="#'.e($g->art).'"/></svg></span>';

        return '<div class="g-cell"><span class="g-thumb">'.$thumb.'</span>'
            .'<div class="g-body"><span class="g-caption">'.e($g->caption ?: 'Untitled moment').'</span>'
            .($g->link_url ? '<span class="cell-sub">'.e($g->link_url).'</span>' : '')
            .'</div></div>';
    }

    protected function actions(GalleryItem $g): string
    {
        return '<div class="row-actions">'
            .'<button type="button" class="row-act act-edit" data-id="'.$g->id.'" title="Edit moment" aria-label="Edit moment">'
            .'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>'
            .'</button>'
            .'<button type="button" class="row-act act-del" data-id="'.$g->id.'" data-name="'.e($g->caption ?: 'moment').'" title="Delete moment" aria-label="Delete moment">'
            .'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></svg>'
            .'</button>'
            .'</div>';
    }
}
