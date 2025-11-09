{{-- resources/views/finance/detail.blade.php --}}
@extends('layouts.app')
@section('title','Detail Transaksi')
@section('content')
  <div class="card">
    <div class="card-body">
      <a href="{{ route('app.finance.index') }}" class="btn btn-light btn-sm mb-3">&larr; Kembali</a>
      <livewire:finance.transaction-detail :id="$id" />
    </div>
  </div>
@endsection
