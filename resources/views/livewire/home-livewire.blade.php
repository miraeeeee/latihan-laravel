{{-- resources/views/livewire/home-livewire.blade.php --}}
<div class="mt-3">
  <div class="card">
    <div class="card-header d-flex">
      <div class="flex-fill">
        <h3>Hay, {{ $auth->name }}</h3>
      </div>
      <div>
        <a href="{{ route('auth.logout') }}" class="btn btn-warning">Keluar</a>
      </div>
    </div>

    <div class="card-body">
      <div class="d-flex mb-2">
        <div class="flex-fill">
          <h3>Daftar Todo</h3>
        </div>
        <div>
          <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTodoModal">
            Tambah Todo
          </button>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table table-striped align-middle">
          <thead class="table-light">
            <tr>
              <th>No</th>
              <th>Judul</th>
              <th>Dibuat pada</th>
              <th>Diubah pada</th>
              <th>Status</th>
              <th>Tindakan</th>
            </tr>
          </thead>
          <tbody>
          @forelse ($todos as $i => $todo)
            <tr>
              <td>{{ $i + 1 }}</td>
              <td>{{ $todo->title }}</td>
              <td>{{ \Carbon\Carbon::parse($todo->created_at)->translatedFormat('d F Y, H:i') }}</td>
              <td>{{ \Carbon\Carbon::parse($todo->updated_at)->translatedFormat('d F Y, H:i') }}</td>
              <td>
                @if ($todo->is_finished)
                  <span class="badge bg-success">Selesai</span>
                @else
                  <span class="badge bg-danger">Belum selesai</span>
                @endif
              </td>
              <td class="text-nowrap">
                <a href="{{ route('app.todos.detail', ['todo_id' => $todo->id]) }}" class="btn btn-sm btn-info text-white">
                  Detail
                </a>
                <button wire:click="prepareEditTodo({{ $todo->id }})" class="btn btn-sm btn-warning">
                  Edit
                </button>
                <button wire:click="prepareDeleteTodo({{ $todo->id }})" class="btn btn-sm btn-danger">
                  Hapus
                </button>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-muted py-4">Belum ada data todo yang tersedia.</td>
            </tr>
          @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  {{-- =========================
       MODALS
       ========================= --}}

  {{-- ADD TODO MODAL
       Komponen add membutuhkan variabel $description → kita kirimkan.
       Pakai old() untuk menjaga input saat validasi gagal.
  --}}
  @include('components.modals.todos.add', [
      // jika komponenmu memakai id "addTodoModal", ini akan cocok dengan tombol di atas
      'description' => old('description', $createDescription ?? '')
  ])

  {{-- EDIT TODO MODAL
       Jika komponen edit tidak butuh props khusus, cukup include saja.
       (Kalau nanti muncul variabel undefined, kabari nama variabelnya —
        tinggal kita passing seperti pola di atas.)
  --}}
  @include('components.modals.todos.edit')

  {{-- DELETE TODO MODAL
       Komponen delete membutuhkan $confirmDeleteTitle → kita isi dengan judul yang wajib diketik ulang.
  --}}
  @include('components.modals.todos.delete', [
      'confirmDeleteTitle' => $deleteTitle ?? ''
  ])
</div>
