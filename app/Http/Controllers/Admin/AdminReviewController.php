<?php

// Tujuan file: moderasi dan analisis ulasan (UC-35).

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\DecisionRequest;
use App\Models\Product;
use App\Models\ProductReview;
use App\Services\AuditLogService;
use App\Services\ReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminReviewController extends Controller
{
    /** Analisis rating dan daftar ulasan. */
    public function index(Request $request, ReportService $reports): View
    {
        $counts = ProductReview::visible()->groupBy('rating')->selectRaw('rating, COUNT(*) n')->pluck('n', 'rating');
        $stars = collect(range(1, 5));

        return view('admin.reviews', [
            'chart' => $reports->formatChartPayload(['title' => 'Sebaran rating', 'labels' => $stars->map(fn ($s) => "{$s} bintang"), 'series' => ['Ulasan' => $stars->map(fn ($s) => $counts[$s] ?? 0)]], 'bar'),
            'ratings' => Product::where('reviews_count', '>', 0)->with('store')->orderByDesc('avg_rating')->orderByDesc('reviews_count')->orderBy('id')->paginate(6, ['*'], 'halaman_produk')->withQueryString(),
            'reviews' => ProductReview::with(['product', 'user', 'store'])
                ->when($request->query('rating'), fn ($q, $rating) => $q->where('rating', (int) $rating))
                ->when($request->filled('visible'), fn ($q) => $q->where('is_visible', $request->boolean('visible')))
                ->when($request->query('q'), fn ($q, $key) => $q->where('comment', 'like', "%{$key}%"))->latest()->paginate(15)->withQueryString(),
        ]);
    }

    /** Sembunyikan (reject) atau tampilkan (approve) ulasan, lalu hitung ulang rating. */
    public function moderate(DecisionRequest $request, ProductReview $review, AuditLogService $audit): RedirectResponse
    {
        $visible = $request->validated('decision') === 'approve';
        DB::transaction(function () use ($request, $review, $audit, $visible) {
            $review->update(['is_visible' => $visible, 'moderation_note' => $visible ? null : $request->validated('reason')]);
            $review->product->recalculateRating();
            $review->store->recalculateRating();
            $audit->record($visible ? 'review.shown' : 'review.hidden', $review, [], ['reason' => $request->validated('reason')]);
        });

        return back()->with('success', $visible ? 'Ulasan ditampilkan.' : 'Ulasan disembunyikan.');
    }
}
