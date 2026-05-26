<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\PjKuda;
use Illuminate\Support\Facades\Auth;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            // Cari user (PjKuda) berdasarkan email atau google_id
            $pjKuda = PjKuda::where('email', $googleUser->getEmail())
                            ->orWhere('google_id', $googleUser->getId())
                            ->first();

            if ($pjKuda) {
                // Jika sudah ada, update google_id dan avatar
                $pjKuda->update([
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                    // Opsional: jika nama kosong/ingin diupdate sesuai google
                    'nama' => $pjKuda->nama ?? $googleUser->getName(),
                ]);
            } else {
                // Jika belum ada, tolak akses (Closed Registration)
                return redirect()->route('home')->with('error', 'Akses ditolak. Email Anda (' . $googleUser->getEmail() . ') belum didaftarkan di sistem. Silakan hubungi Admin.');
            }

            // Login menggunakan sistem bawaan Laravel (akan memicu session guard)
            Auth::login($pjKuda);

            // Simpan variabel session yang digunakan di views sebelumnya agar tidak error
            session([
                'pj_kuda_id' => $pjKuda->id, 
                'pj_kuda_nama' => $pjKuda->nama
            ]);

            return redirect()->route('dashboard');

        } catch (\Exception $e) {
            return redirect()->route('home')->with('error', 'Gagal login menggunakan Google. Silakan coba lagi.');
        }
    }
}
