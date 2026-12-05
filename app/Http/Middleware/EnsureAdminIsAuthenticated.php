<?php

namespace App\Http\Middleware;

use App\Models\AdminUser;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminIsAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        $admin = AdminUser::find($request->session()->get('admin_user_id'));

        if ($admin === null) {
            $request->session()->forget('admin_user_id');

            return redirect()->route('admin.login');
        }

        $request->attributes->set('adminUser', $admin);

        return $next($request);
    }
}
