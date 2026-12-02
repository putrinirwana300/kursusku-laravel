@extends('layouts.app')

@section('title', 'Lupa Password - KursusKu')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-5 text-center">
                    <h3 class="fw-bold mb-3">Lupa Password?</h3>
                    <p class="text-muted mb-4">
                        Silakan hubungi Administrator di <strong>admin@kursusku.test</strong> untuk mereset password akun Anda.
                    </p>
                    <a href="{{ route('login') }}" class="btn btn-primary w-100 py-2" style="background-color: #0f766e; border: none;">
                        Kembali ke Halaman Login
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection