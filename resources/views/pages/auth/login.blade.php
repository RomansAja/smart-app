@extends('layouts.auth')

@section('title', 'Login - SMART')

@section('content')
<div class="login-box">
    
    <div class="login-header">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo">
        <h2>SMART</h2>
        <p>Sistem Manajemen Risiko Terintegrasi</p>
    </div>

    <form method="POST" action="/login">
        @csrf

        @include('components.input', [
            'label' => 'Nama Pengguna',
            'name' => 'username',
            'placeholder' => 'Masukkan nama pengguna'
        ])

        @include('components.input', [
            'label' => 'Kata Sandi',
            'name' => 'password',
            'type' => 'password',
            'placeholder' => 'Masukkan kata sandi'
        ])

        <button class="btn" type="submit">Masuk</button>
    </form>

    <p class="footer-text">
        © Perumda Tirta Senentang - 2026
    </p>
</div>
@endsection