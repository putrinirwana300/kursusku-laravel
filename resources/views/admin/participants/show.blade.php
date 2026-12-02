@extends('layouts.app')

@section('title', 'Detail Peserta')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-4">Detail Peserta</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <p><strong>Nama:</strong> {{ $participant->name }}</p>
            <p><strong>Email:</strong> {{ $participant->email }}</p>
            <p><strong>No. HP:</strong> {{ $participant->phone ?? '-' }}</p>
            <p><strong>Tanggal Daftar:</strong> {{ $participant->created_at->format('d/m/Y H:i') }}</p>
            
            @if($participant->photo)
                <p><strong>Foto:</strong></p>
                <img src="{{ asset('storage/' . $participant->photo) }}" alt="Foto Peserta" width="150" class="img-thumbnail">
            @endif

            <div class="mt-4">
                <a href="{{ route('admin.participants.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection