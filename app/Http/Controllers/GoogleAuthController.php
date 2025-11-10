<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Storage;

class GoogleAuthController extends Controller
{
    /**
     * Redirect the user to Google OAuth.
     */
    public function redirect()
    {
        return Socialite::driver('google')->stateless()->redirect();
    }

    /**
     * Handle Google callback.
     */
    public function callback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();

            // Find existing user or create a new one
            $user = User::updateOrCreate(
                ['google_id' => $googleUser->getId()],
                [
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                    'password' => null, // Google users don’t need a password
                ]
            );

            // ✅ Download and save the avatar locally instead of using the Google URL
            if ($googleUser->getAvatar()) {
                $avatarContents = file_get_contents($googleUser->getAvatar());
                $avatarName = 'avatars/' . uniqid() . '.jpg';

                // Save file to storage/app/public/avatars/
                Storage::disk('public')->put($avatarName, $avatarContents);

                // Save local path to the database
                $user->avatar = '/storage/' . $avatarName;
                $user->save();
            }

            // Log in the user using Sanctum-compatible session handling
            Auth::login($user, true);

            // Properly handle session regeneration
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            $request->session()->regenerate();

            // Redirect to your frontend
            return redirect(config('app.frontend_url') . '/');
        } catch (Exception $e) {
            \Log::error('Google login error: ' . $e->getMessage());

            // Redirect to frontend login with an error message
            return redirect(config('app.frontend_url') . '/login?error=' . urlencode('Google login failed. Please try again.'));
        }
    }
}
