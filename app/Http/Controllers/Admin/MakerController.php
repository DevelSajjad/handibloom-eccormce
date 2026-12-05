<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Maker;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class MakerController extends Controller
{
    public function index()
    {
        return view('admin.makers.index', [
            'stats' => [
                'total' => Maker::count(),
                'cities' => Maker::distinct()->count('city'),
                'empty' => Maker::doesntHave('products')->count(),
            ],
        ]);
    }

    public function data()
    {
        $query = Maker::query()->withCount('products')->orderBy('name');

        return DataTables::eloquent($query)
            ->addColumn('action', fn (Maker $maker) => $this->actions($maker))
            ->rawColumns(['action'])
            ->toJson();
    }

    public function edit(Maker $maker)
    {
        return response()->json([
            'id' => $maker->id,
            'name' => $maker->name,
            'slug' => $maker->slug,
            'initials' => $maker->initials,
            'city' => $maker->city,
            'since' => $maker->since,
            'note' => $maker->note,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Maker::create($this->payload($data, null));

        return response()->json(['message' => 'Maker created.']);
    }

    public function update(Request $request, Maker $maker)
    {
        $data = $this->validated($request);
        $maker->update($this->payload($data, $maker->id));

        return response()->json(['message' => 'Maker updated.']);
    }

    public function destroy(Maker $maker)
    {
        if ($maker->products()->exists()) {
            return response()->json(['message' => 'This maker still has products. Reassign or delete them first.'], 422);
        }

        $maker->delete();

        return response()->json(['message' => 'Maker deleted.']);
    }

    public function bulkDestroy(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ]);

        $makers = Maker::whereIn('id', $data['ids'])->withCount('products')->get();
        $deleted = 0;
        $skipped = 0;

        foreach ($makers as $maker) {
            if ($maker->products_count > 0) {
                $skipped++;
                continue;
            }
            $maker->delete();
            $deleted++;
        }

        $message = $deleted.' '.($deleted === 1 ? 'maker' : 'makers').' deleted.';
        if ($skipped > 0) {
            $message .= ' '.$skipped.' skipped — still has products.';
        }

        return response()->json(['message' => $message]);
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'slug' => ['nullable', 'string', 'max:100'],
            'initials' => ['nullable', 'string', 'max:4'],
            'city' => ['required', 'string', 'max:80'],
            'since' => ['required', 'integer', 'min:1900', 'max:'.(int) date('Y')],
            'note' => ['required', 'string', 'max:500'],
        ]);
    }

    protected function payload(array $data, ?int $ignoreId): array
    {
        $initials = strtoupper(trim((string) ($data['initials'] ?? '')));

        if ($initials === '') {
            $parts = preg_split('/\s+/', trim($data['name'])) ?: [];
            $initials = strtoupper(((($parts[0] ?? 'A')[0] ?? 'A')).(($parts[1] ?? '')[0] ?? ''));
        }

        return [
            'name' => $data['name'],
            'slug' => $this->uniqueSlug($data['slug'] ?: $data['name'], $ignoreId),
            'initials' => mb_substr($initials, 0, 4),
            'city' => $data['city'],
            'since' => (int) $data['since'],
            'note' => $data['note'],
        ];
    }

    protected function uniqueSlug(string $source, ?int $ignoreId): string
    {
        $base = Str::slug($source) ?: 'maker';
        $slug = $base;
        $n = 1;
        while (Maker::where('slug', $slug)->where('id', '!=', $ignoreId ?? 0)->exists()) {
            $n++;
            $slug = $base.'-'.$n;
        }

        return $slug;
    }

    protected function actions(Maker $maker): string
    {
        return '<div class="row-actions">'
            .'<button type="button" class="row-act act-edit" data-id="'.$maker->id.'" title="Edit maker" aria-label="Edit maker">'
            .'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>'
            .'</button>'
            .'<button type="button" class="row-act act-del" data-id="'.$maker->id.'" data-name="'.e($maker->name).'" title="Delete maker" aria-label="Delete maker">'
            .'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></svg>'
            .'</button>'
            .'</div>';
    }
}
