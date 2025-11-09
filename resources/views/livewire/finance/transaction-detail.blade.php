{{-- resources/views/livewire/finance/transaction-detail.blade.php --}}
<div class="mt-3">
  <div class="card">
    <div class="card-header d-flex">
      <div class="flex-fill">
        <a href="{{ route('app.finance.index') }}" class="text-decoration-none"><small class="text-muted">&lt; Kembali</small></a>
        <h3>{{ $tx->title }}</h3>
      </div>
      <div><button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editReceiptModal">Ubah Bukti</button></div>
    </div>
    <div class="card-body">
      <p><strong>Tanggal:</strong> {{ $tx->date->format('d M Y') }}</p>
      <p><strong>Tipe:</strong> {{ $tx->type==='income'?'Pemasukan':'Pengeluaran' }}</p>
      <p><strong>Kategori:</strong> {{ $tx->category ?? '-' }}</p>
      <p><strong>Jumlah:</strong> Rp {{ number_format($tx->amount,2,',','.') }}</p>
      <hr>
      @if($tx->receipt)
        <img src="{{ asset('storage/'.$tx->receipt) }}" alt="Bukti" style="max-width:100%">
        <hr>
      @endif
      <div style="font-size: 18px;">{!! nl2br(e($tx->notes)) !!}</div>
    </div>
  </div>

  <form wire:submit.prevent="updateReceipt">
    <div class="modal fade" id="editReceiptModal" tabindex="-1" wire:ignore.self>
      <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Ubah Bukti</h5>
          <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="file" class="form-control" wire:model="newReceipt">
          @error('newReceipt')<span class="text-danger">{{ $message }}</span>@enderror
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">Batal</button>
          <button class="btn btn-primary" type="submit" @disabled(!$newReceipt)>Simpan</button>
        </div>
      </div></div>
    </div>
  </form>
</div>
