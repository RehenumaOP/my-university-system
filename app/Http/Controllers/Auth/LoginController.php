<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    // Show separate login forms
    public function showAdminLogin() { return view('auth.admin_login'); }
    public function showTeacherLogin() { return view('auth.teacher_login'); }
    public function showStudentLogin() { return view('auth.student_login'); }

    /**
     * Handles the login request. This method is generic but checks the role
     * after a successful login attempt, routing the user to the correct dashboard.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Attempt to authenticate the user using the username and hashed password
        if (Auth::attempt(['username' => $credentials['username'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            
            $request->session()->regenerate();
            
            /** @var \App\Models\User $user */
            $user = Auth::user();
            $role = strtolower((string)$user->role); // Ensure role is lowercase for comparison

            // Route user based on their role
            return match ($role) {
                'admin' => redirect()->intended('/admin/dashboard'),
                'teacher' => redirect()->intended('/teacher/dashboard'),
                'student' => redirect()->intended('/student/dashboard'),
                
                // If the role is something else, log them out and redirect to home
                default => $this->redirectToHome($request)
            };
        }

        // If Auth::attempt fails, throw the validation exception
        throw ValidationException::withMessages([
            'username' => __('auth.failed'),
        ]);
    }

    /**
     * Handles the admin login request specifically.
     */
    public function adminLogin(Request $request)
    {
        return $this->attemptRoleLogin($request, 'admin', '/admin/dashboard');
    }

    /**
     * Handles the teacher login request specifically.
     */
    public function teacherLogin(Request $request)
    {
        return $this->attemptRoleLogin($request, 'teacher', '/teacher/dashboard');
    }

    /**
     * Handles the student login request specifically.
     */
    public function studentLogin(Request $request)
    {
        return $this->attemptRoleLogin($request, 'student', '/student/dashboard');
    }

    /**
     * Common logic to attempt login and verify role.
     */
    private function attemptRoleLogin(Request $request, string $requiredRole, string $redirectPath)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Add the role to the credentials check to limit who can log in here
        if (Auth::attempt(['username' => $credentials['username'], 'password' => $credentials['password'], 'role' => $requiredRole], $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended($redirectPath);
        }
        
        // If Auth::attempt fails or the role doesn't match the attempt criteria
        throw ValidationException::withMessages([
            'username' => __('auth.failed'),
        ]);
    }


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    private function redirectToHome(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->withErrors(['login' => 'Your account role is invalid or not yet assigned.']);
    }
}
