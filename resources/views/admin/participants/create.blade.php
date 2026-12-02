@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1>Tambah Peserta Baru</h1>
    <form action="{{ route('admin.participants.store') }}" method="POST">
        @csrf
        <!-- Input Nama, Email, No HP -->
    </form>
</div>
@endsection