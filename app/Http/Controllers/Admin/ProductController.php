<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Maker;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{
    public function index()
    {
        return view('admin.products.index', [
            'stats' => [
                'total' => Product::count(),
                'low' => Product::where('stock', '<', 5)->count(),
                'featured' => Product::where('featured', true)->count(),
            ],
            'categories' => Category::orderBy('position')->orderBy('name')->get(),
            'makers' => Maker::orderBy('name')->get(),
            'artSymbols' => Product::ART_SYMBOLS,
        ]);
    }

    public function data()
    {
        $query = Product::query()->with('category', 'maker')->orderBy('position')->orderBy('id');

        return DataTables::eloquent($query)
            ->addColumn('preview', function (Product $p) {
                if ($p->image) {
                    return '<span class="prod-thumb"><img src="'.e($p->imageUrl()).'" alt=""></span>';
                }

                return '<span class="prod-thumb" style="background:'.e($p->tint).'">'.e(mb_substr($p->name, 0, 1)).'</span>';
            })
            ->addColumn('status', function (Product $p) {
                $tag = $p->tag ? '<span class="tag tag-role">'.e($p->tag).'</span>' : '';
                $feat = $p->featured ? '<span class="tag tag-perm">Featured</span>' : '';
                return $tag.$feat ?: '<span class="tag tag-empty">—</span>';
            })
            ->addColumn('action', fn (Product $p) => $this->actions($p))
            ->rawColumns(['preview', 'status', 'action'])
            ->toJson();
    }

    public function edit(Product $product)
    {
        return response()->json([
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'category_id' => $product->category_id,
            'maker_id' => $product->maker_id,
            'price' => $product->price,
            'compare_price' => $product->compare_price,
            'stock' => $product->stock,
            'tag' => $product->tag,
            'position' => $product->position,
            'featured' => $product->featured,
            'tint' => $product->tint,
            'art' => $product->art,
            'blurb' => $product->blurb,
            'colors_text' => $this->colorsToText($product->colors ?? []),
            'sizes_text' => $this->sizesToText($product->sizes ?? []),
            'materials_text' => $this->materialsToText($product->materials ?? []),
            'image_url' => $product->imageUrl(),
            'images' => $product->images->map(fn ($image) => [
                'id' => $image->id,
                'url' => $image->imageUrl(),
            ])->values(),
        ]);
    }

    public function store(Request $request)
    {
        $product = new Product();
        $this->apply($product, $request);
        $this->syncImages($request, $product);

        return response()->json(['message' => 'Product created.']);
    }

    public function update(Request $request, Product $product)
    {
        $this->apply($product, $request);
        $this->syncImages($request, $product);

        return response()->json(['message' => 'Product updated.']);
    }

    protected function syncImages(Request $request, Product $product): void
    {
        $removed = array_filter((array) $request->input('removed_images', []));

        if ($removed !== []) {
            $images = $product->images()->whereIn('id', $removed)->get();
            foreach ($images as $image) {
                Storage::disk('public')->delete($image->path);
                $image->delete();
            }
        }

        if ($request->hasFile('images')) {
            $position = (int) $product->images()->max('position');
            foreach ($request->file('images') as $file) {
                if (! $file || ! $file->isValid()) {
                    continue;
                }
                $position++;
                $product->images()->create([
                    'path' => $file->store('products', 'public'),
                    'position' => $position,
                ]);
            }
        }

        $first = $product->images()->first();
        $primary = $first ? $first->path : null;
        if ($product->image !== $primary) {
            $product->image = $primary;
            $product->save();
        }
    }

    protected function deleteProductFiles(Product $product): void
    {
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->path);
        }
        if ($product->image && ! $product->images->contains('path', $product->image)) {
            Storage::disk('public')->delete($product->image);
        }
    }

    public function destroy(Product $product)
    {
        $this->deleteProductFiles($product);
        $product->delete();

        return response()->json(['message' => 'Product deleted.']);
    }

    public function bulkDestroy(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ]);

        $products = Product::with('images')->whereIn('id', $data['ids'])->get();
        foreach ($products as $product) {
            $this->deleteProductFiles($product);
        }
        $deleted = Product::whereIn('id', $data['ids'])->delete();

        return response()->json([
            'message' => $deleted.' '.($deleted === 1 ? 'product' : 'products').' deleted.',
        ]);
    }

    protected function apply(Product $product, Request $request): void
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:140'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'maker_id' => ['required', 'integer', 'exists:makers,id'],
            'price' => ['required', 'integer', 'min:0'],
            'compare_price' => ['nullable', 'integer', 'min:0'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'tag' => ['nullable', 'string', 'max:20'],
            'position' => ['nullable', 'integer', 'min:0'],
            'tint' => ['required', 'string', 'max:16'],
            'art' => ['required', 'string', Rule::in(Product::ART_SYMBOLS)],
            'blurb' => ['required', 'string', 'max:600'],
            'colors_text' => ['required', 'string'],
            'sizes_text' => ['required', 'string'],
            'materials_text' => ['required', 'string'],
            'images' => ['nullable', 'array'],
            'images.*' => ['file', 'mimetypes:image/jpeg,image/png,image/webp,image/svg+xml,image/gif', 'max:4096'],
            'removed_images' => ['nullable', 'array'],
            'removed_images.*' => ['integer'],
        ]);

        $colors = $this->parseColors($data['colors_text']);
        if ($colors === []) {
            throw ValidationException::withMessages(['colors_text' => 'Add at least one colorway.']);
        }
        $sizes = $this->parseSizes($data['sizes_text']);
        if ($sizes === []) {
            throw ValidationException::withMessages(['sizes_text' => 'Add at least one size.']);
        }
        $materials = $this->parseMaterials($data['materials_text']);

        $product->fill([
            'name' => $data['name'],
            'slug' => $this->uniqueSlug(($data['slug'] ?? '') ?: $data['name'], $product->id),
            'category_id' => $data['category_id'],
            'maker_id' => $data['maker_id'],
            'price' => $data['price'],
            'compare_price' => ($data['compare_price'] ?? null) ?: null,
            'stock' => $data['stock'] ?? 0,
            'tag' => ($data['tag'] ?? null) ?: null,
            'position' => $data['position'] ?? 0,
            'tint' => $data['tint'],
            'art' => $data['art'],
            'blurb' => $data['blurb'],
            'colors' => $colors,
            'sizes' => $sizes,
            'materials' => $materials,
            'featured' => $request->boolean('featured'),
        ]);

        $product->save();
    }

    protected function uniqueSlug(string $source, ?int $ignoreId): string
    {
        $base = Str::slug($source) ?: 'product';
        $slug = $base;
        $n = 1;
        while (Product::where('slug', $slug)->where('id', '!=', $ignoreId ?? 0)->exists()) {
            $n++;
            $slug = $base.'-'.$n;
        }

        return $slug;
    }

    protected function parseColors(string $text): array
    {
        $rows = [];
        foreach (preg_split('/\r?\n/', $text) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $p = array_map('trim', explode('|', $line));
            if (($p[0] ?? '') === '') {
                continue;
            }
            $row = [
                'name' => $p[0],
                'tint' => ($p[1] ?? '') ?: '#F7F1EA',
                'art' => ($p[2] ?? '') ?: 'art-earrings',
            ];
            if (! empty($p[3]) && preg_match('/sold|out|yes|1/i', $p[3])) {
                $row['soldout'] = true;
            }
            $rows[] = $row;
        }

        return $rows;
    }

    protected function parseSizes(string $text): array
    {
        $rows = [];
        foreach (preg_split('/\r?\n/', $text) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $p = array_map('trim', explode('|', $line));
            if (($p[0] ?? '') === '') {
                continue;
            }
            $rows[] = ['name' => $p[0], 'dim' => $p[1] ?? ''];
        }

        return $rows;
    }

    protected function parseMaterials(string $text): array
    {
        $rows = [];
        foreach (preg_split('/\r?\n/', $text) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $p = array_map('trim', explode('|', $line));
            if (($p[0] ?? '') === '') {
                continue;
            }
            $rows[] = [$p[0], $p[1] ?? ''];
        }

        return $rows;
    }

    protected function colorsToText(array $colors): string
    {
        return collect($colors)->map(function ($c) {
            $line = ($c['name'] ?? '').' | '.($c['tint'] ?? '').' | '.($c['art'] ?? '');
            if (! empty($c['soldout'])) {
                $line .= ' | soldout';
            }
            return $line;
        })->implode("\n");
    }

    protected function sizesToText(array $sizes): string
    {
        return collect($sizes)->map(fn ($s) => ($s['name'] ?? '').' | '.($s['dim'] ?? ''))->implode("\n");
    }

    protected function materialsToText(array $materials): string
    {
        return collect($materials)->map(fn ($m) => is_array($m) ? (($m[0] ?? '').' | '.($m[1] ?? '')) : (string) $m)->implode("\n");
    }

    protected function actions(Product $product): string
    {
        return '<div class="row-actions">'
            .'<button type="button" class="row-act act-edit" data-id="'.$product->id.'" title="Edit product" aria-label="Edit product">'
            .'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>'
            .'</button>'
            .'<button type="button" class="row-act act-del" data-id="'.$product->id.'" data-name="'.e($product->name).'" title="Delete product" aria-label="Delete product">'
            .'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></svg>'
            .'</button>'
            .'</div>';
    }
}
