@extends('layouts.app')

@section('title', 'Edit Data Peserta')

@section('content')
<div class="container py-4" style="max-width: 600px;">
    <h1 class="h3 mb-4">Edit Data Peserta</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            {{-- PENTING: enctype="multipart/form-data" agar form bisa upload file --}}
            <form action="{{ route('admin.participants.update', $participant) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Tampilkan Foto Saat Ini --}}
                <div class="mb-3 text-center">
                    @if($participant->photo)
                        <img src="{{ asset('storage/' . $participant->photo) }}" alt="Foto Peserta" width="120" height="120" style="object-fit: cover; border-radius: 10px; margin-bottom: 10px;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center" style="width: 120px; height: 120px; border-radius: 10px; margin: 0 auto 10px;">
                            <span class="text-muted small">Tanpa Foto</span>
                        </div>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">Ganti Foto (Opsional)</label>
                    <input type="file" name="photo" class="form-control" accept="image/*">
                    <div class="form-text">Biarkan kosong jika tidak ingin mengubah foto. Format: JPG, PNG, WEBP. Maks 2MB.</div>
                    @error('photo') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <hr>

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $participant->name) }}" required>
                    @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $participant->email) }}" required>
                    @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">No. HP (Opsional)</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $participant->phone) }}">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update Data</button>
                    <a href="{{ route('admin.participants.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection