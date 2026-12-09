<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function landing()
    {
        $upcomingSchedules = Schedule::where('date', '>=', now()->toDateString())
            ->orderBy('date')
            ->take(3)
            ->get();

        $announcements = Announcement::latest()->take(2)->get();

        $totalStudents = User::where('role', 'student')->where('status', 'active')->count();

        return view('landing', compact('upcomingSchedules', 'announcements', 'totalStudents'));
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            if (Auth::user()->status !== 'active') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Akun Anda sedang tidak aktif.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('student.dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'class_name' => ['required', 'string', 'max:50'],
            'password' => ['required', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'class_name' => $data['class_name'],
            'password' => Hash::make($data['password']),
            'role' => 'student',
            'points' => 10, // Welcome bonus
            'status' => 'active',
        ]);

        Auth::login($user);

        return redirect()->route('student.dashboard')->with('success', 'Selamat bergabung di VibeEnglish! Kamu mendapat +10 Joyful Points.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }
}
