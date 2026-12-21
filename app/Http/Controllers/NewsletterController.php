<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscription;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    /**
     * Memvalidasi data pelanggan newsletter dan menyimpan atau memperbarui langganan berdasarkan email.
     *
     * @param  Request  $request  Permintaan HTTP yang berisi nama opsional dan email pelanggan.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
        ]);

        NewsletterSubscription::updateOrCreate(
            ['email' => mb_strtolower($data['email'])],
            ['name' => $data['name'] ?? null]
        );

        return back()->with('success', 'Alamat email berhasil didaftarkan.');
    }
}
