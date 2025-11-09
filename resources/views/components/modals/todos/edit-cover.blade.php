<form wire:submit.prevent="updateTransaction">
  <div class="modal fade" id="editTrxModal" tabindex="-1" wire:ignore.self>
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Ubah Transaksi</h5>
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
              <label class="form-label">Ganti Bukti (opsional)</label>
              <input type="file" class="form-control" wire:model="receiptFile" accept="image/*">
              @if ($oldReceiptPath)
                <small class="text-muted d-block mt-1">Bukti saat ini:
                  <a href="{{ asset('storage/'.$oldReceiptPath) }}" target="_blank">Lihat</a>
                </small>
              @endif
              @error('receiptFile') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="col-12">
              <label class="form-label">Deskripsi</label>
              <div wire:ignore>
                <input id="edit-desc" type="hidden" value="{{ $description }}">
                <trix-editor input="edit-desc"></trix-editor>
              </div>
              <script>
                document.addEventListener('trix-change', function(e){
                  if (e.target.inputElement && e.target.inputElement.id === 'edit-desc') {
                    @this.set('description', e.target.value);
                  }
                });
              </script>
              @error('description') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </div>
    </div>
  </div>
</form>
