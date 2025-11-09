<div>
  <div class="card shadow-sm mb-3">
    <div class="card-body d-flex justify-content-between align-items-center">
      <div>
        <h4 class="mb-1">Statistik Keuangan</h4>
        <p class="text-muted mb-0">Rekap 12 bulan terakhir</p>
      </div>
      <a href="{{ route('app.finance.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
  </div>

  <div class="card shadow-sm">
    <div class="card-body">
      <div id="finance-chart"></div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const options = {
        chart: { type: 'area', height: 380, toolbar: { show: false } },
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth', width: 3 },
        series: [
          { name: 'Pemasukan', data: @json($seriesIncome) },
          { name: 'Pengeluaran', data: @json($seriesExpense) }
        ],
        xaxis: { categories: @json($categories) },
        yaxis: { labels: { formatter: (v) => 'Rp ' + v.toLocaleString('id-ID') } },
        tooltip: { y: { formatter: (v) => 'Rp ' + (v ?? 0).toLocaleString('id-ID') } },
        fill: { opacity: 0.25 }
      };
      const chart = new ApexCharts(document.querySelector('#finance-chart'), options);
      chart.render();
    });
  </script>
</div>
