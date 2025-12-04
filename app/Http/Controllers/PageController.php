<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home', ['title' => 'Home']);
    }

    public function about()
    {
        return view('about', ['title' => 'About']);
    }

    public function contact()
    {
        return view('contact', ['title' => 'Contact']);
    }
    public function sendContact(Request $request)
{
    // Validasi input sederhana
    $request->validate([
        'nama' => 'required',
        'email' => 'required|email',
        'pesan' => 'required',
    ]);

    // DI SINI nanti bisa kamu simpan ke database atau kirim email
    // untuk sekarang kita tampilin saja pesan sukses

    return redirect('/contact')->with('success', 'Pesan kamu berhasil dikirim! Terima kasih 😊');
}
}
    
