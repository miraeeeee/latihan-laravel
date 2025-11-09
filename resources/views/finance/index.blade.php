@extends('layouts.app')

@section('content')
<div class="container py-4">
  <div class="row mb-4">
    <div class="col">
      <h1 class="fw-bold mb-1">Catatan Keuangan</h1>
      <p class="text-muted mb-0">Kelola pemasukan & pengeluaranmu. Ada pencarian, filter, upload bukti, pagination 20/halaman, dan statistik.</p>
    </div>
    <div class="col-auto d-flex align-items-center gap-2">
      <a href="{{ route('app.finance.stats') }}" class="btn btn-outline-secondary">Lihat Statistik</a>
      <a href="{{ route('auth.logout') }}" class="btn btn-warning">Keluar</a>
    </div>
  </div>

  @livewire('finance.transactions-index')
</div>
@endsection
