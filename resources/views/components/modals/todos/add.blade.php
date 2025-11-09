<form wire:submit.prevent="addTransaction">
  <div class="modal fade" id="addTrxModal" tabindex="-1" wire:ignore.self>
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Transaksi</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-3">
              <label class="form-label">Tipe</label>
              <select class="form-select" wire:model="type">
                <option value="income">Pemasukan</option>
                <option value="expense">Pengeluaran</option>
              </select>
              @error('type') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="col-md-5">
              <label class="form-label">Judul</label>
              <input type="text" class="form-control" wire:model="title">
              @error('title') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="col-md-4">
              <label class="form-label">Jumlah (Rp)</label>
              <input type="number" step="0.01" class="form-control" wire:model="amount">
              @error('amount') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="col-md-4">
              <label class="form-label">Tanggal</label>
              <input type="date" class="form-control" wire:model="transacted_at">
              @error('transacted_at') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="col-md-8">
              <label class="form-label">Bukti (gambar, maks 2MB)</label>
              <input type="file" class="form-control" wire:model="receiptFile" accept="image/*">
              @error('receiptFile') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="col-12">
              <label class="form-label">Deskripsi (opsional)</label>

              {{-- Opsi A: pakai Trix (opsional) --}}
              <div wire:ignore>
                <input id="add-desc" type="hidden" value="{{ $description }}">
                <trix-editor input="add-desc"></trix-editor>
              </div>
              <script>
                document.addEventListener('trix-change', function(e){
                  if (e.target.inputElement && e.target.inputElement.id === 'add-desc') {
                    @this.set('description', e.target.value);
                  }
                });
              </script>

              {{-- Opsi B (alternatif kalau tidak ingin Trix):
                  <textarea class="form-control" rows="4" wire:model="description"></textarea>
              --}}
              @error('description') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </div>
    </div>
  </div>
</form>
