@extends('layouts.app')

@section('title', 'Data Peserta')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Data Peserta Kursus</h1>
        <a href="{{ route('admin.participants.create') }}" class="btn btn-primary">+ Tambah Peserta</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Tanggal Daftar</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($participants as $p)
                    <tr>
                        {{-- KOLOM FOTO --}}
                        <td class="align-middle">
                            @if($p->photo)
                                <img src="{{ asset('storage/' . $p->photo) }}" alt="Foto {{ $p->name }}" width="50" height="50" style="object-fit: cover; border-radius: 50%;">
                            @else
                                <span class="text-muted small">Tidak ada</span>
                            @endif
                        </td>

                        <td class="align-middle">{{ $p->name }}</td>
                        <td class="align-middle">{{ $p->email }}</td>
                        <td class="align-middle">{{ $p->phone ?? '-' }}</td>
                        <td class="align-middle">{{ $p->created_at->format('d/m/Y') }}</td>
                        <td class="align-middle text-center">
                            {{-- Tombol Detail (Admin & Operator) --}}
                            <a href="{{ route('admin.participants.show', $p) }}" class="btn btn-sm btn-outline-info">Detail</a>

                            {{-- Tombol Edit (Admin & Operator) --}}
                            <a href="{{ route('admin.participants.edit', $p) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                            
                            {{-- Tombol Hapus (HANYA Admin) --}}
                            @if(auth()->user()->role === 'admin')
                            <form action="{{ route('admin.participants.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus peserta ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection