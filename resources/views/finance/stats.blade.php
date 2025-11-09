{{-- resources/views/finance/stats.blade.php --}}
@extends('layouts.app')
@section('title','Statistik Keuangan')
@section('content')
  <div class="card mb-4">
    <div class="card-body">
      <div class="d-flex align-items-center">
        <h4 class="mb-0">Statistik 12 Bulan Terakhir</h4>
        <a class="btn btn-light btn-sm ms-auto" href="{{ route('app.finance.index') }}">Kembali</a>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div id="chart-income-expense"></div>
        </div>
      </div>
    </div>
  </div>

  @push('scripts')
  <script>
    document.addEventListener('livewire:navigated', mountChart);
    document.addEventListener('DOMContentLoaded', mountChart);

    function mountChart(){
      const el = document.querySelector('#chart-income-expense');
      if(!el || typeof @json($seriesIncome ?? null) === 'undefined') return;

      const options = {
        chart: { type: 'area', height: 360, toolbar: { show: false } },
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth', width: 2 },
        series: [
          { name: 'Pemasukan', data: @json($seriesIncome) },
          { name: 'Pengeluaran', data: @json($seriesExpense) }
        ],
        xaxis: { categories: @json($categories) },
        yaxis: { labels: { formatter: v => new Intl.NumberFormat('id-ID', {style:'currency', currency:'IDR'}).format(v) } },
        tooltip: { y: { formatter: v => new Intl.NumberFormat('id-ID', {style:'currency', currency:'IDR'}).format(v) } },
        colors: undefined // pakai default Apex
      };
      el.innerHTML = '';
      new ApexCharts(el, options).render();
    }
  </script>
  @endpush
@endsection
