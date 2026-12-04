<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class SliderController extends Controller
{
    public function index()
    {
        $stats = [
            'total' => Slider::count(),
            'active' => Slider::where('is_active', true)->count(),
            'inactive' => Slider::where('is_active', false)->count(),
        ];

        return view('admin.sliders.index', [
            'stats' => $stats,
            'artSymbols' => Slider::ART_SYMBOLS,
            'frames' => Slider::FRAMES,
        ]);
    }

    public function data()
    {
        $query = Slider::query()->orderBy('position')->orderBy('id');

        return DataTables::eloquent($query)
            ->addColumn('preview', fn (Slider $slider) => $this->preview($slider))
            ->editColumn('position', fn (Slider $slider) => '<span class="count-pill">'.$slider->position.'</span>')
            ->addColumn('status', fn (Slider $slider) => $slider->is_active
                ? '<span class="pill delivered">Active</span>'
                : '<span class="pill pending">Inactive</span>')
            ->addColumn('action', fn (Slider $slider) => $this->actions($slider))
            ->rawColumns(['preview', 'position', 'status', 'action'])
            ->toJson();
    }

    public function edit(Slider $slider)
    {
        return response()->json([
            'id' => $slider->id,
            'title_top' => $slider->title_top,
            'title_bottom' => $slider->title_bottom,
            'accent' => $slider->accent,
            'art' => $slider->art,
            'frame' => array_key_exists((string) $slider->frame, Slider::FRAMES) ? $slider->frame : 'book',
            'link_url' => $slider->link_url,
            'link_label' => $slider->link_label,
            'position' => $slider->position,
            'is_active' => $slider->is_active,
            'image_url' => $slider->imageUrl(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $slider = new Slider($data);
        $slider->image = $this->saveImage($request);
        $slider->is_active = $request->boolean('is_active');
        $slider->position = $data['position'] ?? ((int) Slider::max('position') + 1);
        $slider->save();

        return response()->json(['message' => 'Slide created.']);
    }

    public function update(Request $request, Slider $slider)
    {
        $data = $this->validated($request);

        $slider->fill($data);
        $slider->image = $this->saveImage($request, $slider);
        $slider->is_active = $request->boolean('is_active');
        $slider->position = $data['position'] ?? $slider->position;
        $slider->save();

        return response()->json(['message' => 'Slide updated.']);
    }

    public function destroy(Slider $slider)
    {
        if ($slider->image) {
            Storage::disk('public')->delete($slider->image);
        }

        $slider->delete();

        return response()->json(['message' => 'Slide deleted.']);
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'title_top' => ['required', 'string', 'max:120'],
            'title_bottom' => ['nullable', 'string', 'max:120'],
            'accent' => ['nullable', 'string', 'max:120'],
            'art' => ['nullable', 'string', Rule::in(Slider::ART_SYMBOLS)],
            'frame' => ['nullable', 'string', Rule::in(array_keys(Slider::FRAMES))],
            'link_url' => ['nullable', 'string', 'max:255'],
            'link_label' => ['nullable', 'string', 'max:40'],
            'position' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'image' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp,image/svg+xml,image/gif', 'max:4096'],
        ]);
    }

    protected function saveImage(Request $request, ?Slider $slider = null): ?string
    {
        $path = $slider?->image;

        if ($request->boolean('remove_image') && $path) {
            Storage::disk('public')->delete($path);
            $path = null;
        }

        if ($request->hasFile('image')) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
            $path = $request->file('image')->store('sliders', 'public');
        }

        return $path;
    }

    protected function preview(Slider $slider): string
    {
        if ($slider->image) {
            return '<span class="slider-thumb"><img src="'.e($slider->imageUrl()).'" alt=""></span>';
        }

        $initial = e(mb_substr((string) $slider->title_top, 0, 1));

        return '<span class="slider-thumb slider-thumb--art">'.$initial.'</span>';
    }

    protected function actions(Slider $slider): string
    {
        return '<div class="row-actions">'
            .'<button type="button" class="row-act act-edit" data-id="'.$slider->id.'" title="Edit slide" aria-label="Edit slide">'
            .'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>'
            .'</button>'
            .'<button type="button" class="row-act act-del" data-id="'.$slider->id.'" data-name="'.e($slider->title_top).'" title="Delete slide" aria-label="Delete slide">'
            .'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></svg>'
            .'</button>'
            .'</div>';
    }
}
