<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories.index', [
            'stats' => [
                'total' => Category::count(),
                'products' => Product::count(),
                'empty' => Category::doesntHave('products')->count(),
            ],
            'artSymbols' => Product::ART_SYMBOLS,
        ]);
    }

    public function data()
    {
        $query = Category::query()->withCount('products')->orderBy('position')->orderBy('name');

        return DataTables::eloquent($query)
            ->addColumn('action', fn (Category $category) => $this->actions($category))
            ->rawColumns(['action'])
            ->toJson();
    }

    public function edit(Category $category)
    {
        return response()->json([
            'id' => $category->id,
            'name' => $category->name,
            'slug' => $category->slug,
            'art' => $category->art,
            'position' => $category->position,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Category::create([
            'name' => $data['name'],
            'slug' => $this->uniqueSlug($data['slug'] ?: $data['name'], null),
            'art' => $data['art'],
            'position' => $data['position'] ?? 0,
        ]);

        return response()->json(['message' => 'Category created.']);
    }

    public function update(Request $request, Category $category)
    {
        $data = $this->validated($request);
        $category->update([
            'name' => $data['name'],
            'slug' => $this->uniqueSlug($data['slug'] ?: $data['name'], $category->id),
            'art' => $data['art'],
            'position' => $data['position'] ?? 0,
        ]);

        return response()->json(['message' => 'Category updated.']);
    }

    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return response()->json(['message' => 'This category still has products. Move or delete them first.'], 422);
        }

        $category->delete();

        return response()->json(['message' => 'Category deleted.']);
    }

    public function bulkDestroy(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ]);

        $categories = Category::whereIn('id', $data['ids'])->withCount('products')->get();
        $deleted = 0;
        $skipped = 0;

        foreach ($categories as $category) {
            if ($category->products_count > 0) {
                $skipped++;
                continue;
            }
            $category->delete();
            $deleted++;
        }

        $message = $deleted.' '.($deleted === 1 ? 'category' : 'categories').' deleted.';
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
            'art' => ['required', 'string', Rule::in(Product::ART_SYMBOLS)],
            'position' => ['nullable', 'integer', 'min:0'],
        ]);
    }

    protected function uniqueSlug(string $source, ?int $ignoreId): string
    {
        $base = Str::slug($source) ?: 'category';
        $slug = $base;
        $n = 1;
        while (Category::where('slug', $slug)->where('id', '!=', $ignoreId ?? 0)->exists()) {
            $n++;
            $slug = $base.'-'.$n;
        }

        return $slug;
    }

    protected function actions(Category $category): string
    {
        return '<div class="row-actions">'
            .'<button type="button" class="row-act act-edit" data-id="'.$category->id.'" title="Edit category" aria-label="Edit category">'
            .'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>'
            .'</button>'
            .'<button type="button" class="row-act act-del" data-id="'.$category->id.'" data-name="'.e($category->name).'" title="Delete category" aria-label="Delete category">'
            .'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></svg>'
            .'</button>'
            .'</div>';
    }
}
