<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Contracts\LoginResponse;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Fortify::loginView(function () {
            return view('auth.login');
        });

        Fortify::registerView(function () {
            return view('auth.register');
        });

        // ĐÂY LÀ CHÌA KHÓA – SỬA ĐÚNG ĐỂ KHÔNG DÍNH NỮA!
        $this->app->instance(\Laravel\Fortify\Contracts\LoginResponse::class, new class implements \Laravel\Fortify\Contracts\LoginResponse {
            public function toResponse($request)
            {
                $user = auth()->user();

                if ($user->role === 'admin') {
                    return redirect()->route('admin.dashboard'); // Admin vào dashboard
                }

                return redirect()->route('home'); // User vào trang chủ
            }
        });
    }
}