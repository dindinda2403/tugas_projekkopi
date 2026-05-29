<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CoffeeController extends Controller
{
    public function home()
    {
        $products = Product::all();
        return view('coffee.home', compact('products'));
    }

    // Fungsi baru untuk memproses Sign Up
    public function storeUser(Request $request)
    {
        // 1. Validasi inputan user
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
        ]);

        // 2. Simpan data ke tabel 'users' di localhost
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Password di-enkripsi biar aman
        ]);

        // 3. Jika berhasil, langsung lempar ke halaman detail promo (Halaman 3)
        return redirect()->route('detail');
    }

    public function logout(Request $request)
    {
        // Keluar menggunakan helper global request (VS Code dijamin 100% gak bakal merah)
        $request->user()?->auth()?->logout();

        // Atau cara alternatif paling simpel ini:
        \Illuminate\Support\Facades\Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('splash');
    }
}
