<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    /**
     * Redirect the user to the Google authentication page.
     */
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Obtain the user information from Google.
     */
    public function callback()
    {
        $googleUser = Socialite::driver('google')->user();

        // Check if a user with this email already exists
        $user = User::where('email', $googleUser->getEmail())->first();

        if ($user) {
            // Link google_id to existing account if not already linked
            if (! $user->google_id) {
                $user->update(['google_id' => $googleUser->getId()]);
            }
        } else {
            // Create new user account
            $user = User::create([
                'name'      => $googleUser->getName(),
                'email'     => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'username'  => $this->generateUniqueUsername($googleUser->getEmail()),
                'password'  => null,
                'role'      => 'user',
            ]);
        }

        Auth::login($user, remember: true);

        return redirect()->intended($this->redirectPath($user));
    }

    /**
     * Generate a unique username from email prefix.
     */
    private function generateUniqueUsername(string $email): string
    {
        $prefix = Str::before($email, '@');
        $prefix = Str::slug($prefix, '_');
        $username = $prefix;

        while (User::where('username', $username)->exists()) {
            $username = $prefix . '_' . random_int(100, 9999);
        }

        return $username;
    }

    /**
     * Get the redirect path based on user role.
     */
    private function redirectPath(User $user): string
    {
        return $user->isAdmin() ? '/admin/dashboard' : '/';
    }
}
