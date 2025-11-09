@props([
    'id' => 'deleteTodoModal',
    'heading' => 'Hapus Data',
    // judul yang harus diketik ulang untuk konfirmasi
    'confirmDeleteTitle' => '',
    // nama properti Livewire untuk input konfirmasi (default: deleteConfirm)
    'wireModel' => 'deleteConfirm',
    // action Livewire untuk eksekusi hapus (default: delete)
    'wireClick' => 'delete',
])

<div wire:ignore.self class="modal fade" id="{{ $id }}" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">{{ $heading }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Ketik <b>{{ $confirmDeleteTitle }}</b> untuk konfirmasi.</p>

        {{-- Perhatikan: props Blade -> Livewire property --}}
        <input type="text" class="form-control" wire:model.defer="{{ $wireModel }}">

        @error($wireModel)
          <div class="text-danger small">{{ $message }}</div>
        @enderror
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button class="btn btn-danger" wire:click="{{ $wireClick }}">Hapus</button>
      </div>
    </div>
  </div>
</div>
