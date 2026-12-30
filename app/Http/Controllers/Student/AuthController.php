<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function redirectToGoogle(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(): RedirectResponse
    {
        $googleUser = Socialite::driver('google')->user();

        $user = User::withTrashed()
            ->where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        if ($user && $user->trashed()) {
            return redirect('/login.html?error=disabled');
        }

        if (!$user) {
            $user = User::create([
                'name' => $googleUser->getName() ?: 'শিক্ষার্থী',
                'email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'role' => 'student',
            ]);
        } elseif (!$user->google_id) {
            $user->update(['google_id' => $googleUser->getId()]);
        }

        Auth::guard('web')->login($user, true);

        if ($user->role === 'teacher') {
            return redirect('/teacher/index.html');
        }

        $hasProfile = DB::table('student_profiles')->where('user_id', $user->id)->exists();
        return redirect($hasProfile ? '/dashboard.html' : '/onboarding.html');
    }

    public function me(Request $request): JsonResponse
    {
        $user = Auth::guard('web')->user();
        if (!$user || $user->trashed()) {
            return response()->json(['message' => 'অনুগ্রহ করে লগইন করুন।'], 401);
        }

        $hasProfile = $user->role !== 'student'
            || DB::table('student_profiles')->where('user_id', $user->id)->exists();

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'profile_completed' => $hasProfile,
            'needs_onboarding' => !$hasProfile,
        ]);
    }

    public function demoLogin(Request $request): JsonResponse
    {
        if (!app()->environment('local')) {
            return response()->json(['message' => 'Demo login শুধুমাত্র local environment-এ চালু।'], 403);
        }

        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $demoCredentials = [
            'student@eduhelp.local' => 'Student@1234',
            'teacher@eduhelp.local' => 'Teacher@1234',
        ];

        $email = strtolower($validated['email']);
        if (!isset($demoCredentials[$email]) || !hash_equals($demoCredentials[$email], $validated['password'])) {
            return response()->json(['message' => 'ইমেইল বা পাসওয়ার্ড সঠিক নয়।'], 401);
        }

        $user = User::where('email', $email)->first();
        if (!$user || $user->trashed()) {
            return response()->json(['message' => 'ডেমো ব্যবহারকারী পাওয়া যায়নি।'], 404);
        }

        Auth::guard('web')->login($user, true);
        $request->session()->regenerate();

        $redirect = $user->role === 'teacher' ? '/teacher/index.html' : '/dashboard.html';

        return response()->json([
            'message' => 'ডেমো লগইন সফল হয়েছে।',
            'role' => $user->role,
            'redirect' => $redirect,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['message' => 'সফলভাবে লগআউট হয়েছে।']);
    }

    public function deleteAccount(Request $request): JsonResponse
    {
        $user = Auth::guard('web')->user();

        $imagePaths = DB::table('answer_images')
            ->join('answers', 'answers.id', '=', 'answer_images.answer_id')
            ->join('attempts', 'attempts.id', '=', 'answers.attempt_id')
            ->where('attempts.user_id', $user->id)
            ->pluck('answer_images.path', 'answer_images.disk');

        foreach ($imagePaths as $disk => $path) {
            Storage::disk($disk ?: 'local')->delete($path);
        }

        Auth::guard('web')->logout();
        $user->forceDelete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['message' => 'আপনার অ্যাকাউন্ট ও সব তথ্য স্থায়ীভাবে মুছে ফেলা হয়েছে।']);
    }
}
