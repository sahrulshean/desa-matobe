<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AdminLoginController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->filled('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return redirect()
                ->intended(route('admin.dashboard'))
                ->with('success', 'Login berhasil.');
        }

        return back()
            ->withErrors([
                'email' => 'Email atau password salah.',
            ])
            ->onlyInput('email');
    }

    public function showForgotPassword()
    {
        return view('admin.auth.forgot-password');
    }

    public function sendForgotOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return back()->withErrors([
                'email' => 'Email admin tidak ditemukan.',
            ])->onlyInput('email');
        }

        $otp = (string) random_int(100000, 999999);

        session([
            'password_reset_email' => $user->email,
            'password_reset_otp_hash' => Hash::make($otp),
            'password_reset_otp_expires_at' => now()->addMinutes(10)->timestamp,
        ]);

        Mail::raw(
            "Kode OTP reset password admin Desa Matobe adalah: {$otp}\n\nKode ini berlaku 10 menit. Jangan bagikan kode ini kepada orang lain.",
            function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Kode OTP Reset Password Admin Desa Matobe');
            }
        );

        return back()
            ->with('otp_sent', true)
            ->with('success', 'Kode OTP sudah dikirim ke email admin. Jika masih lokal dan MAIL_MAILER=log, lihat kode OTP di storage/logs/laravel.log.')
            ->withInput(['email' => $user->email]);
    }

    public function processForgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $resetEmail = session('password_reset_email');
        $otpHash = session('password_reset_otp_hash');
        $expiresAt = session('password_reset_otp_expires_at');

        if (! $resetEmail || ! $otpHash || ! $expiresAt) {
            return back()->withErrors([
                'otp' => 'Kode OTP belum dikirim. Silakan kirim OTP terlebih dahulu.',
            ])->withInput();
        }

        if ((int) $expiresAt < now()->timestamp) {
            session()->forget([
                'password_reset_email',
                'password_reset_otp_hash',
                'password_reset_otp_expires_at',
            ]);

            return back()->withErrors([
                'otp' => 'Kode OTP sudah kedaluwarsa. Silakan kirim OTP baru.',
            ])->withInput();
        }

        if ($request->email !== $resetEmail) {
            return back()->withErrors([
                'email' => 'Email tidak sesuai dengan email penerima OTP.',
            ])->withInput();
        }

        if (! Hash::check($request->otp, $otpHash)) {
            return back()->withErrors([
                'otp' => 'Kode OTP salah.',
            ])->withInput();
        }

        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return back()->withErrors([
                'email' => 'Email admin tidak ditemukan.',
            ])->withInput();
        }

        $user->password = $request->password;
        $user->save();

        session()->forget([
            'password_reset_email',
            'password_reset_otp_hash',
            'password_reset_otp_expires_at',
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Password berhasil direset. Silakan login menggunakan password baru.');
    }

    public function showChangePassword()
    {
        return view('admin.auth.change-password');
    }

    public function processChangePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = $request->user();

        if (! Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Password lama tidak sesuai.',
            ]);
        }

        $user->password = $request->password;
        $user->save();

        return back()->with('success', 'Password berhasil diperbarui.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Anda berhasil logout.');
    }
}
