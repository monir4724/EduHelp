<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\AuditLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate(['password' => ['required', 'string']]);
        $hash = (string) config('services.admin.password_hash');

        if ($hash === '' || !Hash::check($validated['password'], $hash)) {
            return response()->json(['message' => 'পাসওয়ার্ড সঠিক নয়।'], 401);
        }

        $admin = User::where('role', 'admin')->where('is_system', true)->first();
        if (!$admin) {
            return response()->json(['message' => 'System admin user পাওয়া যায়নি।'], 500);
        }

        Auth::guard('admin')->login($admin);
        $request->session()->regenerate();
        AuditLogger::log($admin->id, $admin->name, 'admin_login', 'user', $admin->id);

        return response()->json(['message' => 'অ্যাডমিন লগইন সফল হয়েছে।']);
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::guard('admin')->logout();
        return response()->json(['message' => 'অ্যাডমিন লগআউট সম্পন্ন।']);
    }

    public function me(): JsonResponse
    {
        $admin = Auth::guard('admin')->user();
        return response()->json([
            'id' => $admin->id,
            'name' => $admin->name,
            'role' => $admin->role,
        ]);
    }
}
