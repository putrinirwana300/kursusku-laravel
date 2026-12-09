<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    // 1. Untuk Halaman Beranda Publik (/)
    public function index()
    {
        $siteName = 'KursusKu';
        
        $featured = Course::where('status', 'open')
                          ->take(6)
                          ->get();

        return view('home', compact('siteName', 'featured'));
    }

    // 2. Untuk Halaman Dashboard Analitik (/dashboard)
    public function dashboard()
    {
        // 1. KPI Utama
        $totalCourses = Course::count();
        $openCourses = Course::where('status', 'open')->count();
        $totalParticipants = Participant::count();
        $totalEnrollments = Enrollment::count();

        // 2. KPI Tambahan
        $enrollmentsThisMonth = Enrollment::whereMonth('created_at', date('m'))
                                          ->whereYear('created_at', date('Y'))
                                          ->count();

        $mostPopularCourse = Course::withCount('enrollments')
                                   ->orderBy('enrollments_count', 'desc')
                                   ->first();

        $avgEnrollment = $totalCourses > 0 ? round($totalEnrollments / $totalCourses, 1) : 0;

        // PERBAIKAN: Tambahkan perhitungan $quotaUsage di sini
        $totalQuota = Course::sum('quota');
        $quotaUsage = $totalQuota > 0 ? round(($totalEnrollments / $totalQuota) * 100, 1) : 0;

        // 3. Data Grafik 1: Enrollment per Course (Top 8)
        $chart1Data = Course::withCount('enrollments')
                            ->orderBy('enrollments_count', 'desc')
                            ->take(8)
                            ->get();

        // 4. Data Grafik 2: Trend Enrollment 6 Bulan Terakhir (Format Array agar Line Chart terbentuk)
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

        // Kirim semua data ke view 'dashboard'
        return view('dashboard', compact(
            'totalCourses', 'openCourses', 'totalParticipants', 'totalEnrollments',
            'enrollmentsThisMonth', 'mostPopularCourse', 'avgEnrollment', 'quotaUsage',
            'chart1Data', 'chart2Data'
        ));
    }
}