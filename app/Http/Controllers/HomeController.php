<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $reviews = Review::where('is_visible', true)
            ->latest()
            ->take(9)
            ->get();

        return view('pages.home', compact('reviews'));
    }

    public function storeReview(Request $request)
    {
        $validated = $request->validate([
            'author_name'   => ['required', 'string', 'max:100'],
            'event_context' => ['nullable', 'string', 'max:120'],
            'rating'        => ['required', 'integer', 'min:1', 'max:5'],
            'quote'         => ['required', 'string', 'min:10', 'max:600'],
        ], [
            'author_name.required' => 'Nama Anda wajib diisi.',
            'rating.required'      => 'Silakan pilih rating bintang.',
            'quote.required'       => 'Isi ulasan wajib ditulis.',
            'quote.min'            => 'Ulasan minimal terdiri dari 10 karakter.',
        ]);

        Review::create([
            'author_name'   => $validated['author_name'],
            'event_context' => $validated['event_context'] ?: 'Pelanggan Dimas Ireng',
            'rating'        => $validated['rating'],
            'quote'         => $validated['quote'],
            'is_visible'    => true,
        ]);

        return redirect()->to(route('home') . '#testimoni')
            ->with('notify_title', 'Terima Kasih atas Ulasan Anda!')
            ->with('notify_message', 'Ulasan Anda telah berhasil ditampilkan.');
    }
}