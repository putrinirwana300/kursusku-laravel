<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'KursusKu')</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- HEADER (JUDUL BESAR) -->
    <header class="header">
        <div class="container" style="text-align: center;">
            <h1 style="margin: 0; color: white; font-weight: bold; font-size: 32px;">KursusKu</h1>
            <p style="margin: 5px 0 0 0; color: #d1d5db; font-size: 14px;">Belajar Teknologi, Bangun Masa Depan</p>
        </div>
    </header>

    <!-- NAVBAR -->
    <nav class="navbar" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; padding: 10px 20px;">
        
        <!-- Grup Link Kiri -->
        <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
            <a href="{{ route('home') }}" class="nav-link">Beranda</a>
            <a href="{{ route('home') }}#keunggulan" class="nav-link">Keunggulan</a>
            <a href="{{ route('home') }}#kursus" class="nav-link">Katalog</a>
            <a href="{{ route('home') }}#alur" class="nav-link">Cara Daftar</a>
            <a href="{{ route('home') }}#media" class="nav-link">Media</a>
            <a href="{{ route('home') }}#kontak" class="nav-link">Kontak</a>

            {{-- MENU STAF (Muncul hanya jika sudah login) --}}
            @auth
                {{-- TAMBAHAN: Menu Dashboard --}}
                @if(in_array(Auth::user()->role, ['admin', 'operator']))
                    <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
                @endif
                
                <a href="{{ route('courses.index') }}" class="nav-link">Data Kursus</a>
                <a href="{{ route('admin.participants.index') }}" class="nav-link">Data Peserta</a>
                <a href="{{ route('admin.enrollments.index') }}" class="nav-link">Data Pendaftaran</a>
            @endauth

            <a href="{{ route('public.register') }}" class="nav-link fw-bold" style="color: #ffd700;">Daftar Kursus (Publik)</a>
        </div>

        <!-- Grup Login / Profil Kanan -->
        <div style="display: flex; align-items: center;">
            @guest
                <!-- Tombol Login -->
                <a href="{{ route('login') }}" style="background-color: #ffffff !important; color: #0f766e !important; padding: 6px 16px !important; border-radius: 6px !important; font-weight: bold !important; text-decoration: none !important; display: inline-block !important; border: 1px solid #ffffff !important;">Login</a>
            @endguest

            @auth
                <!-- Dropdown User (Dinamis Role) -->
                <div class="dropdown">
                    <button class="btn btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="background-color: #ffffff !important; color: #0f766e !important; font-weight: bold !important; border: none !important; padding: 6px 16px !important; border-radius: 6px !important;">
                        {{ ucfirst(Auth::user()->role) }}
                    </button>
                    
                    <ul class="dropdown-menu dropdown-menu-end" style="background-color: #ffffff !important; border: 1px solid #dee2e6 !important; box-shadow: 0 4px 6px rgba(0,0,0,0.1); min-width: 160px; padding: 0;">
                        
                        <!-- Profil Saya -->
                        <li style="margin: 0; padding: 0;">
                            <a href="{{ route('profile') }}" style="display: block !important; width: 100% !important; padding: 10px 20px !important; color: #333333 !important; font-size: 14px !important; font-family: inherit !important; text-decoration: none !important; text-align: left !important; background-color: transparent !important; border: none !important; box-sizing: border-box !important; font-weight: normal !important;">
                                Profil Saya
                            </a>
                        </li>

                        <!-- MENU KELOLA AKUN & AUDIT LOG (HANYA UNTUK ADMIN) -->
                        @if(Auth::user()->role === 'admin')
                        <li style="margin: 0; padding: 0;">
                            <a href="{{ route('admin.users.index') }}" style="display: block !important; width: 100% !important; padding: 10px 20px !important; color: #333333 !important; font-size: 14px !important; font-family: inherit !important; text-decoration: none !important; text-align: left !important; background-color: transparent !important; border: none !important; box-sizing: border-box !important; font-weight: normal !important;">
                                Kelola Akun
                            </a>
                        </li>
                        <li style="margin: 0; padding: 0;">
                            <a href="{{ route('admin.activity-logs.index') }}" style="display: block !important; width: 100% !important; padding: 10px 20px !important; color: #333333 !important; font-size: 14px !important; font-family: inherit !important; text-decoration: none !important; text-align: left !important; background-color: transparent !important; border: none !important; box-sizing: border-box !important; font-weight: normal !important;">
                                Audit Log
                            </a>
                        </li>
                        @endif

                        <li style="margin: 0; padding: 0;"><hr class="dropdown-divider" style="margin: 0 !important;"></li>
                        
                        <!-- Logout -->
                        <li style="margin: 0; padding: 0;">
                            <form method="POST" action="{{ route('logout') }}" style="margin: 0 !important; padding: 0 !important; width: 100% !important;">
                                @csrf
                                <button type="submit" style="display: block !important; width: 100% !important; padding: 10px 20px !important; color: #dc3545 !important; font-size: 14px !important; font-family: inherit !important; text-decoration: none !important; text-align: left !important; background-color: transparent !important; border: none !important; cursor: pointer !important; box-sizing: border-box !important; font-weight: normal !important;">
                                    Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            @endauth
        </div>
    </nav>

    <!-- KONTEN UTAMA -->
    <main class="container py-4">
        @yield('content')
    </main>

</body>
</html>