<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Fortify;
use App\Models\User;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        // ✅ Custom login menggunakan username + reCAPTCHA
        Fortify::authenticateUsing(function (Request $request) {

            // --- 1️⃣ Validasi input + reCAPTCHA ---
            Validator::make($request->all(), [
                'username' => 'required|string',
                'password' => 'required|string',
                'g-recaptcha-response' => 'required|captcha',
            ], [
                'username.required' => 'Username wajib diisi.',
                'password.required' => 'Password wajib diisi.',
                'g-recaptcha-response.required' => 'Mohon verifikasi reCAPTCHA terlebih dahulu.',
                'g-recaptcha-response.captcha' => 'Verifikasi reCAPTCHA gagal, coba lagi.',
            ])->validate();

            // --- 2️⃣ Cek user berdasarkan username ---
            $user = User::where('username', $request->username)->first();

            // --- 3️⃣ Verifikasi password ---
            if ($user && Hash::check($request->password, $user->password)) {
                return $user;
            }

            // --- 4️⃣ Jika gagal login ---
            return null;
        });

        // Tampilan login kustom
        Fortify::loginView(function () {
            return view('auth.login');
        });

        // Redirect setelah login
        $this->app->singleton(
            \Laravel\Fortify\Contracts\LoginResponse::class,
            \App\Http\Responses\LoginResponse::class
        );

        // Redirect setelah logout
        $this->app->singleton(
            \Laravel\Fortify\Contracts\LogoutResponse::class,
            \App\Http\Responses\LogoutResponse::class
        );

        // Rate limiter untuk login
        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->username) . '|' . $request->ip());
            return Limit::perMinute(5)->by($throttleKey);
        });

        // Rate limiter untuk two-factor auth
        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });
    }
}
