<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->role !== 'admin') {
            // Không phải admin thì đá về trang chủ hoặc 403
            return redirect()->route('home')->with('error', 'Bạn không có quyền truy cập khu vực quản trị!');
            // Hoặc return abort(403);
        }

        // Là admin thì mới cho qua
        return $next($request);
    }
}