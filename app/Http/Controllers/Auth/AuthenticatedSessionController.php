<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = $request->user();

        $default = $user->isAdmin()
            ? route('admin.dashboard', absolute: false)
            : route('home', absolute: false);

        // Hanya ikuti URL "intended" jika halaman tersebut memang boleh diakses role ini,
        // agar tidak berakhir di halaman 403 (mis. admin ke halaman user atau sebaliknya).
        $intended = $request->session()->pull('url.intended');

        if ($intended && $this->isAllowedFor($user->isAdmin(), $intended)) {
            return redirect()->to($intended);
        }

        return redirect()->to($default);
    }

    private function isAllowedFor(bool $isAdmin, string $url): bool
    {
        $path = '/'.ltrim((string) parse_url($url, PHP_URL_PATH), '/');
        $isAdminPath = $path === '/admin' || str_starts_with($path, '/admin/');

        if ($isAdmin) {
            return $isAdminPath;
        }

        return ! $isAdminPath && $path !== '/dashboard';
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
