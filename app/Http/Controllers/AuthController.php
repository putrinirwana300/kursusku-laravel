<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        Auth::logout();
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('profile'))->with('success', 'Berhasil login!');
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    public function profile()
    {
        $user = Auth::user();
        return view('auth.profile', compact('user'));
    }

    public function dashboard()
    {
        // 1. KPI Utama
        $totalCourses = Course::count();
        $openCourses = Course::where('status', 'open')->count();
        $totalParticipants = Participant::count();
        $totalEnrollments = Enrollment::count();
        
        // 2. Ringkasan Analitik
        $enrollmentsThisMonth = Enrollment::whereMonth('created_at', date('m'))
                                          ->whereYear('created_at', date('Y'))
                                          ->count();
        
        $mostPopularCourse = Course::withCount('enrollments')
                                   ->orderBy('enrollments_count', 'desc')
                                   ->first();
                                   
        $avgEnrollment = $totalCourses > 0 ? round($totalEnrollments / $totalCourses, 1) : 0;
        
        $totalQuota = Course::sum('quota');
        $quotaUsage = $totalQuota > 0 ? round(($totalEnrollments / $totalQuota) * 100, 1) : 0;

        // 3. Data Grafik 1: Enrollment per Course
        $chart1Data = Course::withCount('enrollments')
                            ->orderBy('enrollments_count', 'desc')
                            ->take(8)
                            ->get();

        // 4. Data Grafik 2: Trend 6 Bulan (Diperbaiki agar kosong tetap muncul)
        $months = collect();
        $data = collect();

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i)->format('Y-m');
            $months->push($month);
            
            $count = Enrollment::where(DB::raw("DATE_FORMAT(created_at, '%Y-%m')"), $month)->count();
            $data->push($count);
        }

        $chart2Data = [
            'labels' => $months,
            'data' => $data,
        ];

        return view('dashboard', compact(
            'totalCourses', 'openCourses', 'totalParticipants', 'totalEnrollments',
            'enrollmentsThisMonth', 'mostPopularCourse', 'avgEnrollment', 'quotaUsage',
            'chart1Data', 'chart2Data'
        ));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login')->with('success', 'Anda telah logout.');
    }
}