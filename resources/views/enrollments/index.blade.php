@extends('layouts.app')

@section('title', 'Laporan Enrollment')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1">Laporan Enrollment KursusKu</h1>
            <p class="text-muted mb-0">Data pendaftaran peserta ke kursus.</p>
        </div>
        
        <!-- TOMBOL AKSI -->
        <div class="d-flex gap-2">
            <a href="{{ route('admin.enrollments.create') }}" class="btn btn-primary">+ Tambah Enrollment</a>
            <a href="{{ route('admin.enrollments.export-csv', request()->query()) }}" class="btn btn-success">Export CSV</a>
            <a href="{{ route('admin.enrollments.export-pdf', request()->query()) }}" class="btn btn-danger">Export PDF</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- FORM FILTER (DIPERBARUI) -->
    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.enrollments.index') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Nama Peserta</label>
                    <input type="text" name="participant_name" class="form-control" placeholder="Cari nama..." value="{{ request('participant_name') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Course</label>
                    <select name="course_id" class="form-select">
                        <option value="">Semua Course</option>
                        @foreach(\App\Models\Course::all() as $c)
                            <option value="{{ $c->id }}" {{ request('course_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="registered" {{ request('status') == 'registered' ? 'selected' : '' }}>Registered</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>
                
                <!-- TOMBOL FILTER & RESET DI BARIS BARU -->
                <div class="col-12 mt-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Filter Data</button>
                    <a href="{{ route('admin.enrollments.index') }}" class="btn btn-secondary text-center">Reset Filter</a>
                </div>
            </form>
        </div>
    </div>

    <!-- TABEL DATA -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Peserta</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Tanggal Daftar</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($enrollments as $index => $enrollment)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $enrollment->participant->name }}</td>
                            <td>{{ $enrollment->participant->email }}</td>
                            <td>{{ $enrollment->course->name }}</td>
                            <td>{{ $enrollment->created_at->format('d-m-Y H:i') }}</td>
                            <td>
                                <span class="badge bg-{{ $enrollment->status === 'registered' ? 'success' : 'warning' }}">
                                    {{ ucfirst($enrollment->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada enrollment yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection