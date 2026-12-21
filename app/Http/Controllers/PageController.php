<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    /**
     * Menampilkan halaman panduan penanganan insiden.
     */
    public function guide()
    {
        return view('pages.guide');
    }

    /**
     * Menampilkan halaman informasi tentang portal CSIRT.
     */
    public function about()
    {
        return view('pages.about');
    }

    /**
     * Menampilkan halaman dokumen RFC 2350 CSIRT.
     */
    public function rfc2350()
    {
        return view('pages.rfc2350');
    }

    /**
     * Menampilkan halaman layanan CSIRT.
     */
    public function services()
    {
        return view('pages.services');
    }

    /**
     * Menampilkan halaman kontak dan pelaporan insiden.
     */
    public function contact()
    {
        return view('pages.contact');
    }
}
