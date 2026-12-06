<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class DeliveryMethodController extends Controller
{
    public function index()
    {
        return view('admin.delivery.index', [
            'stats' => [
                'total' => DeliveryMethod::count(),
                'active' => DeliveryMethod::where('is_active', true)->count(),
                'free' => DeliveryMethod::where('fee', 0)->count(),
            ],
        ]);
    }

    public function data()
    {
        $query = DeliveryMethod::query()->orderBy('position')->orderBy('name');

        return DataTables::eloquent($query)
            ->addColumn('status', fn (DeliveryMethod $m) => $m->is_active
                ? '<span class="pill delivered">Active</span>'
                : '<span class="pill pending">Inactive</span>')
            ->addColumn('action', fn (DeliveryMethod $m) => $this->actions($m))
            ->rawColumns(['status', 'action'])
            ->toJson();
    }

    public function edit(DeliveryMethod $delivery)
    {
        return response()->json([
            'id' => $delivery->id,
            'name' => $delivery->name,
            'slug' => $delivery->slug,
            'description' => $delivery->description,
            'fee' => $delivery->fee,
            'free_threshold' => $delivery->free_threshold,
            'is_active' => $delivery->is_active,
            'position' => $delivery->position,
        ]);
    }

    public function store(Request $request)
    {
        DeliveryMethod::create($this->payload($request, null));

        return response()->json(['message' => 'Delivery method created.']);
    }

    public function update(Request $request, DeliveryMethod $delivery)
    {
        $delivery->update($this->payload($request, $delivery->id));

        return response()->json(['message' => 'Delivery method updated.']);
    }

    public function destroy(DeliveryMethod $delivery)
    {
        $delivery->delete();

        return response()->json(['message' => 'Delivery method deleted.']);
    }

    public function bulkDestroy(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ]);

        $count = DeliveryMethod::whereIn('id', $data['ids'])->delete();

        return response()->json([
            'message' => $count.' '.($count === 1 ? 'method' : 'methods').' deleted.',
        ]);
    }

    protected function payload(Request $request, ?int $ignoreId): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'slug' => ['nullable', 'string', 'max:60', Rule::unique('delivery_methods', 'slug')->ignore($ignoreId)],
            'description' => ['nullable', 'string', 'max:160'],
            'fee' => ['required', 'integer', 'min:0'],
            'free_threshold' => ['nullable', 'integer', 'min:0'],
            'position' => ['nullable', 'integer', 'min:0'],
        ]);

        return [
            'name' => $data['name'],
            'slug' => $this->uniqueSlug(($data['slug'] ?? null) ?: $data['name'], $ignoreId),
            'description' => $data['description'] ?? null,
            'fee' => (int) $data['fee'],
            'free_threshold' => ($data['free_threshold'] ?? null) ?: null,
            'position' => $data['position'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ];
    }

    protected function uniqueSlug(string $source, ?int $ignoreId): string
    {
        $base = Str::slug($source) ?: 'delivery';
        $slug = $base;
        $n = 1;
        while (DeliveryMethod::where('slug', $slug)->where('id', '!=', $ignoreId ?? 0)->exists()) {
            $n++;
            $slug = $base.'-'.$n;
        }

        return $slug;
    }

    protected function actions(DeliveryMethod $delivery): string
    {
        return '<div class="row-actions">'
            .'<button type="button" class="row-act act-edit" data-id="'.$delivery->id.'" title="Edit method" aria-label="Edit method">'
            .'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>'
            .'</button>'
            .'<button type="button" class="row-act act-del" data-id="'.$delivery->id.'" data-name="'.e($delivery->name).'" title="Delete method" aria-label="Delete method">'
            .'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></svg>'
            .'</button>'
            .'</div>';
    }
}
