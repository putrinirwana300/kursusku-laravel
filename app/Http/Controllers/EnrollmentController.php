<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Helpers\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;

class EnrollmentController extends Controller
{
    // 1. Tampilkan Daftar dengan Filter
    public function index(Request $request)
    {
        $query = Enrollment::with(['participant', 'course'])->latest();

        if ($request->filled('participant_name')) {
            $query->whereHas('participant', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->participant_name . '%');
            });
        }
        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $enrollments = $query->get();

        // PERBAIKAN: Tambahkan 'admin.' karena file ada di folder admin/enrollments
        return view('admin.enrollments.index', compact('enrollments')); 
    }

    public function create()
    {
        $participants = Participant::orderBy('name')->get();
        $courses = Course::orderBy('name')->get();

        // PERBAIKAN: Tambahkan 'admin.'
        return view('admin.enrollments.create', compact('participants', 'courses')); 
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'participant_id' => ['required', 'exists:participants,id'],
            'course_id' => [
                'required',
                'exists:courses,id',
                Rule::unique('enrollments')->where(
                    fn ($query) => $query->where('participant_id', $request->participant_id)
                ),
            ],
        ], [
            'course_id.unique' => 'Participant ini sudah terdaftar pada course tersebut.',
        ]);

        $data['status'] = 'registered';
        $enrollment = Enrollment::create($data);

        AuditLogger::log('CREATE', 'Enrollment', $enrollment->id, 'Menambahkan Enrollment untuk Course ID ' . $enrollment->course_id);

        return redirect()->route('admin.enrollments.index')
            ->with('success', 'Enrollment berhasil disimpan.');
    }

    // 2. Export CSV
    public function exportCsv(Request $request)
    {
        $query = Enrollment::with(['participant', 'course'])->latest();

        if ($request->filled('participant_name')) {
            $query->whereHas('participant', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->participant_name . '%');
            });
        }
        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $enrollments = $query->get();
        $filename = "laporan_enrollment_" . date('Ymd_His') . ".csv";
        
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function() use ($enrollments) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF"); 
            fputcsv($file, ['Nama Peserta', 'Email', 'Course', 'Tanggal Daftar', 'Status'], ';');

            foreach ($enrollments as $row) {
                fputcsv($file, [
                    $row->participant->name ?? '-',
                    $row->participant->email ?? '-',
                    $row->course->name ?? '-',
                    $row->created_at->format('d-m-Y H:i'),
                    $row->status
                ], ';');
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // 3. Export PDF
    public function exportPdf(Request $request)
    {
        $query = Enrollment::with(['participant', 'course'])->latest();

        if ($request->filled('participant_name')) {
            $query->whereHas('participant', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->participant_name . '%');
            });
        }
        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $enrollments = $query->get();
        
        // PERBAIKAN: Sudah benar, memanggil admin.enrollments.pdf
        $pdf = Pdf::loadView('admin.enrollments.pdf', compact('enrollments'));
        return $pdf->download('laporan_enrollment_' . date('Ymd_His') . '.pdf');
    }
}