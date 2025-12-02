@extends('layouts.auth', ['title' => 'Register', 'subtitle' => 'Buat akun baru Taleo'])

@section('content')
    @livewire('auth.register-form')
@endsection
