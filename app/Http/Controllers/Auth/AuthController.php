<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; // This is crucial for checking the hash
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // --- General Login Method (Recommended) ---
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => ['required','string'], // username or email
            'password' => ['required','string'],
        ]);

        $user = User::where('username', $credentials['login'])
            ->orWhere('email', $credentials['login'])
            ->first();

        if ($user) {
            // FIX: Use Hash::check() to securely verify the password
            $passwordOk = Hash::check($credentials['password'], $user->password);
            
            if ($passwordOk) {
                Auth::login($user);
                $request->session()->regenerate();
                return match (strtolower((string)$user->role)) {
                    'admin' => redirect()->intended(route('admin.dashboard')),
                    'teacher' => redirect()->intended(route('teacher.dashboard')),
                    'student' => redirect()->intended(route('student.dashboard')),
                    default => redirect('/'),
                };
            }
        }

        return back()->withErrors(['login' => 'Invalid credentials.'])->withInput();
    }
    // --- End General Login Method ---

    public function showAdminLoginForm()
    {
        return view('auth.admin_login');
    }

    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required','string'],
            'password' => ['required','string'],
        ]);

        $user = User::where('username', $credentials['username'])->first();
        
        // FIX: Use Hash::check() for password verification
        if ($user && Hash::check($credentials['password'], $user->password) && strtolower((string)$user->role) === 'admin') {
            Auth::login($user);
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['username' => 'Invalid credentials or role.'])->withInput();
    }

    public function showTeacherLoginForm()
    {
        return view('auth.teacher_login');
    }

    public function teacherLogin(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required','string'],
            'password' => ['required','string'],
        ]);

        $user = User::where('username', $credentials['username'])->first();

        // FIX: Use Hash::check() for password verification
        if ($user && Hash::check($credentials['password'], $user->password) && strtolower((string)$user->role) === 'teacher') {
            Auth::login($user);
            $request->session()->regenerate();
            return redirect()->route('teacher.dashboard');
        }

        return back()->withErrors(['username' => 'Invalid credentials or role.'])->withInput();
    }

    public function studentLogin(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required','string'],
            'password' => ['required','string'],
        ]);

        $user = User::where('username', $credentials['username'])->first();
        
        // FIX: Use Hash::check() for password verification
        if ($user && Hash::check($credentials['password'], $user->password) && strtolower((string)$user->role) === 'student') {
            Auth::login($user);
            $request->session()->regenerate();
            return redirect()->route('student.dashboard');
        }

        return back()->withErrors(['username' => 'Invalid credentials or role.'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('portal.home');
    }
}
