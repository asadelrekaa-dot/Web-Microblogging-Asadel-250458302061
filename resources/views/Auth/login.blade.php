@extends('components.layouts.auth', ['title' => 'Login', 'subtitle' => 'Masuk ke akun Taleo'])

@section('content')
    @livewire('auth.login-form')
@endsection
