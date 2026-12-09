@extends('layouts.app')

@section('title', 'Audit Log Aktivitas')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1">Audit Log Aktivitas Staff</h1>
            <p class="text-muted mb-0">Memantau siapa melakukan aktivitas, terhadap modul apa, dan kapan.</p>
        </div>
    </div>

    <!-- FORM FILTER -->
    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.activity-logs.index') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Action</label>
                    <select name="action" class="form-select">
                        <option value="">Semua Action</option>
                        <option value="CREATE" {{ request('action') == 'CREATE' ? 'selected' : '' }}>CREATE</option>
                        <option value="UPDATE" {{ request('action') == 'UPDATE' ? 'selected' : '' }}>UPDATE</option>
                        <option value="DELETE" {{ request('action') == 'DELETE' ? 'selected' : '' }}>DELETE</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Module</label>
                    <select name="module" class="form-select">
                        <option value="">Semua Module</option>
                        <option value="Course" {{ request('module') == 'Course' ? 'selected' : '' }}>Course</option>
                        <option value="Participant" {{ request('module') == 'Participant' ? 'selected' : '' }}>Participant</option>
                        <option value="Enrollment" {{ request('module') == 'Enrollment' ? 'selected' : '' }}>Enrollment</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">User</label>
                    <input type="text" name="user" class="form-control" placeholder="Nama Staff..." value="{{ request('user') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="date" class="form-control" value="{{ request('date') }}">
                </div>
                
                <!-- TOMBOL FILTER & RESET (SEJAJAR) -->
                <div class="col-12 mt-4 d-flex align-items-center gap-2">
                    <button type="submit" class="btn btn-primary px-4 py-2">Filter Log</button>
                    <a href="{{ route('admin.activity-logs.index') }}" class="btn btn-secondary px-4 py-2">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- TABEL DATA -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Waktu</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Module</th>
                        <th>Record ID</th>
                        <th>Deskripsi</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td>{{ $log->created_at->format('d-m-Y H:i:s') }}</td>
                            <td>{{ $log->user }}</td>
                            <td>
                                <span class="badge bg-{{ $log->action === 'CREATE' ? 'success' : ($log->action === 'UPDATE' ? 'warning' : 'danger') }}">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td>{{ $log->module }}</td>
                            <td>{{ $log->record_id }}</td>
                            <td>{{ $log->description }}</td>
                            <td>{{ $log->ip_address }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada aktivitas yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">
            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection