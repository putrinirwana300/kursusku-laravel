<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Participant;
use App\Models\Enrollment;
use App\Models\Course;
use Illuminate\Support\Facades\Storage;

class PublicRegistrationController extends Controller
{
    // 1. Tampilkan Form Pendaftaran
    public function create()
    {
        // Ambil semua course yang statusnya 'open' saja
        $courses = Course::where('status', 'open')->get();
        return view('public.register', compact('courses'));
    }

    // 2. Proses Simpan Pendaftaran
    public function store(Request $request)
    {
        // Validasi Server-Side (Wajib)
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // Maks 2MB
        ]);

        // Cek apakah email sudah terdaftar sebagai Participant
        $participant = Participant::firstOrCreate(
            ['email' => $validated['email']],
            [
                'name' => $validated['name'],
                'phone' => $validated['phone'],
            ]
        );

        // Handle Upload Foto (jika ada)
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('participants', 'public');
            $participant->update(['photo' => $path]);
        }

        // Cek Duplikasi Enrollment (Apakah participant ini sudah mendaftar di course yang sama?)
        $existingEnrollment = Enrollment::where('participant_id', $participant->id)
                                        ->where('course_id', $validated['course_id'])
                                        ->first();

        if ($existingEnrollment) {
            return back()->withErrors(['email' => 'Anda sudah terdaftar di kursus ini.'])->withInput();
        }

        // Simpan Enrollment Baru
        Enrollment::create([
            'participant_id' => $participant->id,
            'course_id' => $validated['course_id'],
            'status' => 'pending', // Status awal
        ]);

        return redirect()->route('public.register')->with('success', 'Pendaftaran berhasil! Silakan tunggu konfirmasi dari admin.');
    }
}