<?php

namespace App\Observers;

use App\Models\Course;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth; // Untuk mengambil user yang login
use Illuminate\Support\Facades\Request; // Untuk mengambil IP Address

class CourseObserver
{
    public function created(Course $course)
    {
        $this->logActivity('CREATE', 'Course', $course->id, 'Menambahkan Course baru: ' . $course->name);
    }

    public function updated(Course $course)
    {
        $this->logActivity('UPDATE', 'Course', $course->id, 'Mengubah Course: ' . $course->name);
    }

    public function deleted(Course $course)
    {
        $this->logActivity('DELETE', 'Course', $course->id, 'Menghapus Course: ' . $course->name);
    }

    private function logActivity($action, $module, $recordId, $description)
    {
        AuditLog::create([
            'user' => Auth::check() ? Auth::user()->name : 'System',
            'role' => Auth::check() ? Auth::user()->role : 'system', // Sesuaikan dengan kolom role di tabel users
            'action' => $action,
            'module' => $module,
            'record_id' => $recordId,
            'description' => $description,
            'ip_address' => Request::ip(),
        ]);
    }
}