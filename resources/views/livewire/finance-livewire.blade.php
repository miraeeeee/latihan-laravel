<div class="mt-3">
  <div class="card">
    <div class="card-header d-flex align-items-center">
      <div class="flex-fill">
        <h3>Catatan Keuangan</h3>
        <small class="text-muted">Saldo saat ini: <strong>Rp {{ number_format($stats['totals']['balance'], 2, ',', '.') }}</strong></small>
      </div>
      <div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTrxModal">Tambah</button>
      </div>
    </div>
    <div class="card-body">

      {{-- FILTERS --}}
      <div class="row g-2 mb-3">
        <div class="col-12 col-md-3">
          <input type="text" class="form-control" placeholder="Cari judul/desk..." wire:model.debounce.500ms="search">
        </div>
        <div class="col-6 col-md-2">
          <select class="form-select" wire:model="filterType">
            <option value="all">Semua Tipe</option>
            <option value="income">Pemasukan</option>
            <option value="expense">Pengeluaran</option>
          </select>
        </div>
        <div class="col-6 col-md-2">
          <input type="date" class="form-control" wire:model="dateFrom" placeholder="Dari tanggal">
        </div>
        <div class="col-6 col-md-2">
          <input type="date" class="form-control" wire:model="dateTo" placeholder="Sampai tanggal">
        </div>
        <div class="col-3 col-md-1">
          <input type="number" step="0.01" class="form-control" placeholder="Min" wire:model="minAmount">
        </div>
        <div class="col-3 col-md-1">
          <input type="number" step="0.01" class="form-control" placeholder="Max" wire:model="maxAmount">
        </div>
      </div>

      {{-- TABEL --}}
      <div class="table-responsive">
        <table class="table table-striped align-middle">
          <thead class="table-light">
            <tr>
              <th style="width:60px">#</th>
              <th>Judul</th>
              <th>Tipe</th>
              <th>Jumlah</th>
              <th>Tanggal</th>
              <th>Tindakan</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($transactions as $i => $trx)
              <tr>
                <td>{{ $transactions->firstItem() + $i }}</td>
                <td>
                  <div class="fw-semibold">{{ $trx->title }}</div>
                  <div class="small text-muted">{{ Str::limit($trx->description, 80) }}</div>
                </td>
                <td>
                  @if ($trx->type === 'income')
                    <span class="badge bg-success">Pemasukan</span>
                  @else
                    <span class="badge bg-danger">Pengeluaran</span>
                  @endif
                </td>
                <td>Rp {{ number_format($trx->amount, 2, ',', '.') }}</td>
                <td>{{ date('d M Y', strtotime($trx->transacted_at)) }}</td>
                <td>
                  <button class="btn btn-sm btn-warning" wire:click="prepareEdit({{ $trx->id }})">Ubah</button>
                  <button class="btn btn-sm btn-danger" wire:click="prepareDelete({{ $trx->id }})">Hapus</button>
                  @if ($trx->receipt)
                    <a class="btn btn-sm btn-info" target="_blank" href="{{ asset('storage/'.$trx->receipt) }}">Bukti</a>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center">Belum ada data.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      {{ $transactions->links() }}

      <hr>

      {{-- STATISTIK --}}
      <div class="row g-3">
        <div class="col-12 col-xl-8">
          <div class="card">
            <div class="card-header"><strong>Tren 6 Bulan Terakhir</strong></div>
            <div class="card-body">
              <div id="chart-trend"></div>
            </div>
          </div>
        </div>
        <div class="col-12 col-xl-4">
          <div class="card">
            <div class="card-header"><strong>Ringkasan</strong></div>
            <div class="card-body">
              <div class="mb-2">Total Pemasukan: <strong>Rp {{ number_format($stats['totals']['income'], 2, ',', '.') }}</strong></div>
              <div class="mb-2">Total Pengeluaran: <strong>Rp {{ number_format($stats['totals']['expense'], 2, ',', '.') }}</strong></div>
              <div class="mb-3">Saldo: <strong>Rp {{ number_format($stats['totals']['balance'], 2, ',', '.') }}</strong></div>
              <div id="chart-donut"></div>
            </div>
          </div>
        </div>
      </div>

      {{-- Modals --}}
      @include('components.modals.transactions.add')
      @include('components.modals.transactions.edit')
      @include('components.modals.transactions.delete')

    </div>
  </div>
</div>

{{-- Charts Script --}}
<script>
document.addEventListener('livewire:navigated', renderCharts);
document.addEventListener('DOMContentLoaded', renderCharts);

function renderCharts() {
  const elTrend = document.querySelector('#chart-trend');
  const elDonut = document.querySelector('#chart-donut');
  if (!elTrend || !elDonut) return;

  const labels = @json($stats['labels']);
  const seriesIncome = @json($stats['seriesIncome']);
  const seriesExpense = @json($stats['seriesExpense']);
  const totals = @json($stats['totals']);

  // Destroy if exists
  if (elTrend._apexchart) { elTrend._apexchart.destroy(); }
  if (elDonut._apexchart) { elDonut._apexchart.destroy(); }

  const trend = new ApexCharts(elTrend, {
    chart: { type: 'line', height: 300 },
    series: [
      { name: 'Pemasukan', data: seriesIncome },
      { name: 'Pengeluaran', data: seriesExpense }
    ],
    xaxis: { categories: labels },
    stroke: { width: 3 },
  });
  trend.render(); elTrend._apexchart = trend;

  const donut = new ApexCharts(elDonut, {
    chart: { type: 'donut', height: 300 },
    series: [totals.income, totals.expense],
    labels: ['Pemasukan','Pengeluaran']
  });
  donut.render(); elDonut._apexchart = donut;
}
</script>
