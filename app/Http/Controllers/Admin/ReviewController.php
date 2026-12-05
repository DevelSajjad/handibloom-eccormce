<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class ReviewController extends Controller
{
    public function index()
    {
        $stats = [
            'total' => Review::count(),
            'published' => Review::count(),
            'photos' => Review::where('photos', true)->count(),
            'avg' => round((float) Review::avg('stars'), 1),
        ];

        return view('admin.reviews.index', compact('stats'));
    }

    public function data()
    {
        $query = Review::query()->with('product')->latest('id');

        return DataTables::eloquent($query)
            ->filterColumn('product_name', function ($query, $keyword) {
                $query->whereHas('product', fn ($q) => $q->where('name', 'like', '%'.$keyword.'%'));
            })
            ->addColumn('product_name', fn (Review $review) => '<span class="cell-email">'.e(optional($review->product)->name ?? '—').'</span>')
            ->addColumn('action', fn (Review $review) => $this->actions($review))
            ->rawColumns(['product_name', 'action'])
            ->toJson();
    }

    public function edit(Review $review)
    {
        return response()->json([
            'id' => $review->id,
            'name' => $review->name,
            'stars' => $review->stars,
            'title' => $review->title,
            'body' => $review->body,
            'date_label' => $review->date_label,
            'verified' => $review->verified,
            'photos' => $review->photos,
            'product' => optional($review->product)->name,
        ]);
    }

    public function update(Request $request, Review $review)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'stars' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['required', 'string', 'max:100'],
            'body' => ['required', 'string', 'max:1200'],
            'date_label' => ['required', 'string', 'max:40'],
            'verified' => ['boolean'],
            'photos' => ['boolean'],
        ]);

        $parts = preg_split('/\s+/', trim($data['name'])) ?: [];
        $initials = strtoupper(mb_substr($parts[0] ?? 'A', 0, 1).mb_substr($parts[1] ?? '', 0, 1));

        $review->update([
            'name' => $data['name'],
            'initials' => mb_substr($initials !== '' ? $initials : 'A', 0, 4),
            'stars' => (int) $data['stars'],
            'title' => $data['title'],
            'body' => $data['body'],
            'date_label' => $data['date_label'],
            'verified' => $request->boolean('verified'),
            'photos' => $request->boolean('photos'),
        ]);

        return response()->json(['message' => 'Review updated.']);
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return response()->json(['message' => 'Review deleted.']);
    }

    public function bulkDestroy(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ]);

        $count = Review::whereIn('id', $data['ids'])->delete();

        return response()->json([
            'message' => $count.' '.($count === 1 ? 'review' : 'reviews').' deleted.',
        ]);
    }

    protected function actions(Review $review): string
    {
        return '<div class="row-actions">'
            .'<button type="button" class="row-act act-edit" data-id="'.$review->id.'" title="Edit review" aria-label="Edit review">'
            .'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>'
            .'</button>'
            .'<button type="button" class="row-act act-del" data-id="'.$review->id.'" data-name="'.e($review->name).'" title="Delete review" aria-label="Delete review">'
            .'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></svg>'
            .'</button>'
            .'</div>';
    }
}
