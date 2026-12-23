<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductReviewController extends Controller
{
    public function index(int $product)
    {
        $item = DB::table('products')->where('id', $product)->first();
        abort_if(!$item, 404);

        $reviews = DB::table('product_reviews as r')
            ->join('users as u', 'u.id', '=', 'r.user_id')
            ->where('r.product_id', $product)
            ->select('r.id', 'r.user_id', 'r.rating', 'r.komentar', 'r.created_at', 'u.name')
            ->orderByDesc('r.created_at')
            ->paginate(10);

        $stats = DB::table('product_reviews')->where('product_id', $product)
            ->selectRaw('COUNT(*) as jumlah, AVG(rating) as rata_rata')->first();

        $mine = auth()->check()
            ? DB::table('product_reviews')->where('product_id', $product)
                ->where('user_id', auth()->id())->first()
            : null;

        return view('nilai-tambah.ulasan', compact('item', 'reviews', 'stats', 'mine'));
    }

    public function store(Request $request, int $product)
    {
        abort_unless(auth()->user()->role === 'pembeli', 403);
        abort_unless(DB::table('products')->where('id', $product)->exists(), 404);

        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'komentar' => ['required', 'string', 'min:10', 'max:500'],
        ]);

        // Satu ulasan per pembeli per produk; kiriman berikutnya memperbarui ulasan.
        $key = ['product_id' => $product, 'user_id' => auth()->id()];
        $values = ['rating' => $data['rating'], 'komentar' => $data['komentar'], 'updated_at' => now()];
        if (DB::table('product_reviews')->where($key)->exists()) {
            DB::table('product_reviews')->where($key)->update($values);
        } else {
            DB::table('product_reviews')->insert($key + $values + ['created_at' => now()]);
        }

        return redirect()->route('nilai-tambah.ulasan', $product)
            ->with('success', 'Ulasan berhasil disimpan.');
    }

    public function destroy(int $product)
    {
        abort_unless(auth()->user()->role === 'pembeli', 403);
        DB::table('product_reviews')
            ->where('product_id', $product)
            ->where('user_id', auth()->id())->delete();

        return redirect()->route('nilai-tambah.ulasan', $product)
            ->with('success', 'Ulasan berhasil dihapus.');
    }
}
