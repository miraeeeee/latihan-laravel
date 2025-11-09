<div>
  {{-- ===== Toolbar: Search & Filters ===== --}}
  <div class="card shadow-sm mb-3">
    <div class="card-body">
      <div class="row g-2">
        <div class="col-md-4">
          <label class="form-label small text-muted mb-1">Pencarian</label>
          <input type="text" class="form-control" placeholder="Cari judul/kategori/catatan"
                 wire:model.debounce.500ms="search">
        </div>
        <div class="col-md-2">
          <label class="form-label small text-muted mb-1">Tipe</label>
          <select class="form-select" wire:model="filterType">
            <option value="">Semua Tipe</option>
            <option value="income">Pemasukan</option>
            <option value="expense">Pengeluaran</option>
          </select>
        </div>
        <div class="col-md-2">
          <label class="form-label small text-muted mb-1">Dari Tanggal</label>
          <input type="date" class="form-control" wire:model="filterDateFrom">
        </div>
        <div class="col-md-2">
          <label class="form-label small text-muted mb-1">Sampai Tanggal</label>
          <input type="date" class="form-control" wire:model="filterDateTo">
        </div>
        <div class="col-md-1">
          <label class="form-label small text-muted mb-1">Min</label>
          <input type="number" step="0.01" class="form-control" wire:model="min">
        </div>
        <div class="col-md-1">
          <label class="form-label small text-muted mb-1">Max</label>
          <input type="number" step="0.01" class="form-control" wire:model="max">
        </div>
      </div>
      <div class="mt-3 d-flex justify-content-between align-items-center">
        <small class="text-muted">Menampilkan 20 data per halaman (sesuai ketentuan praktikum).</small>
        <button class="btn btn-primary" wire:click="$dispatch('showModal', {id:'createTxModal'})">
          Tambah Transaksi
        </button>
      </div>
    </div>
  </div>

  {{-- ===== Table ===== --}}
  <div class="card shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
        <tr>
          <th style="width:72px">#</th>
          <th style="width:140px">Tanggal</th>
          <th>Judul</th>
          <th style="width:180px">Kategori</th>
          <th style="width:140px">Tipe</th>
          <th style="width:160px">Jumlah</th>
          <th class="text-end" style="width:220px">Tindakan</th>
        </tr>
        </thead>
        <tbody>
        @forelse($tx as $i => $t)
          <tr>
            <td>{{ $tx->firstItem() + $i }}</td>
            <td>{{ optional($t->date)->translatedFormat('d M Y') }}</td>
            <td class="fw-semibold">
              {{ $t->title }}
              @if($t->receipt)
                <span class="ms-1" data-bs-toggle="tooltip" title="Ada bukti">
                  📎
                </span>
              @endif
            </td>
            <td class="text-muted">{{ $t->category ?? '—' }}</td>
            <td>
              @if($t->type === 'income')
                <span class="badge rounded-pill text-bg-success">Pemasukan</span>
              @else
                <span class="badge rounded-pill text-bg-danger">Pengeluaran</span>
              @endif
            </td>
            <td class="fw-bold">Rp {{ number_format($t->amount,2,',','.') }}</td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-info" href="{{ route('app.finance.detail',$t->id) }}">Detail</a>
              <button class="btn btn-sm btn-outline-warning" wire:click="prepareEdit({{ $t->id }})">Edit</button>
              <button class="btn btn-sm btn-outline-danger" wire:click="prepareDelete({{ $t->id }})">Hapus</button>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="text-center py-5 text-muted">Belum ada data transaksi.</td>
          </tr>
        @endforelse
        </tbody>
      </table>
    </div>
    @if($tx->hasPages())
      <div class="card-footer">
        {{ $tx->links('pagination::bootstrap-5') }}
      </div>
    @endif
  </div>

  {{-- ===== Modal: CREATE ===== --}}
  <div wire:ignore.self class="modal fade" id="createTxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Transaksi</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-label">Judul</label>
              <input type="text" class="form-control" wire:model.defer="createTitle">
              @error('createTitle') <div class="small text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
              <label class="form-label">Tipe</label>
              <select class="form-select" wire:model.defer="createType">
                <option value="expense">Pengeluaran</option>
                <option value="income">Pemasukan</option>
              </select>
              @error('createType') <div class="small text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
              <label class="form-label">Kategori</label>
              <input type="text" class="form-control" wire:model.defer="createCategory">
            </div>
            <div class="col-md-4">
              <label class="form-label">Jumlah</label>
              <input type="number" step="0.01" class="form-control" wire:model.defer="createAmount">
              @error('createAmount') <div class="small text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
              <label class="form-label">Tanggal</label>
              <input type="date" class="form-control" wire:model.defer="createDate">
              @error('createDate') <div class="small text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
              <label class="form-label">Catatan (Trix)</label>
              <input id="createNotes" type="hidden" wire:model.defer="createNotes">
              <trix-editor input="createNotes"></trix-editor>
            </div>
            <div class="col-12">
              <label class="form-label">Bukti (Gambar)</label>
              <input type="file" class="form-control" accept="image/*" wire:model="createReceipt">
              @error('createReceipt') <div class="small text-danger">{{ $message }}</div> @enderror
              <div wire:loading wire:target="createReceipt" class="small text-muted mt-1">Mengunggah...</div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-light" data-bs-dismiss="modal">Batal</button>
          <button class="btn btn-primary" wire:click="create">Simpan</button>
        </div>
      </div>
    </div>
  </div>

  {{-- ===== Modal: EDIT ===== --}}
  <div wire:ignore.self class="modal fade" id="editTxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Transaksi</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-label">Judul</label>
              <input type="text" class="form-control" wire:model.defer="editTitle">
              @error('editTitle') <div class="small text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
              <label class="form-label">Tipe</label>
              <select class="form-select" wire:model.defer="editType">
                <option value="expense">Pengeluaran</option>
                <option value="income">Pemasukan</option>
              </select>
              @error('editType') <div class="small text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
              <label class="form-label">Kategori</label>
              <input type="text" class="form-control" wire:model.defer="editCategory">
            </div>
            <div class="col-md-4">
              <label class="form-label">Jumlah</label>
              <input type="number" step="0.01" class="form-control" wire:model.defer="editAmount">
              @error('editAmount') <div class="small text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
              <label class="form-label">Tanggal</label>
              <input type="date" class="form-control" wire:model.defer="editDate">
              @error('editDate') <div class="small text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
              <label class="form-label">Catatan (Trix)</label>
              <input id="editNotes" type="hidden" wire:model.defer="editNotes">
              <trix-editor input="editNotes"></trix-editor>
            </div>
            <div class="col-12">
              <label class="form-label">Ganti Bukti (opsional)</label>
              <input type="file" class="form-control" accept="image/*" wire:model="editReceipt">
              @error('editReceipt') <div class="small text-danger">{{ $message }}</div> @enderror
              <div wire:loading wire:target="editReceipt" class="small text-muted mt-1">Mengunggah...</div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-light" data-bs-dismiss="modal">Batal</button>
          <button class="btn btn-primary" wire:click="update">Simpan</button>
        </div>
      </div>
    </div>
  </div>

  {{-- ===== Modal: DELETE ===== --}}
  <div wire:ignore.self class="modal fade" id="deleteTxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Hapus Transaksi</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <p>Ketik <b>{{ $deleteTitle }}</b> untuk konfirmasi.</p>
          <input type="text" class="form-control" wire:model.defer="deleteConfirm">
          @error('deleteConfirm') <div class="small text-danger">{{ $message }}</div> @enderror
        </div>
        <div class="modal-footer">
          <button class="btn btn-light" data-bs-dismiss="modal">Batal</button>
          <button class="btn btn-danger" wire:click="delete">Hapus</button>
        </div>
      </div>
    </div>
  </div>
</div>
