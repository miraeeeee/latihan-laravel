@extends('layouts.auth')

@section('content')
  <style>
    .auth-illustration{ max-width: 220px; height: auto; }
    @media (max-width: 576px){ .auth-illustration{ max-width: 160px; } }
  </style>

  @livewire('auth-login-livewire')
@endsection
