{{-- resources/views/layouts/app.blade.php --}}
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title','Laravel Catatan Keuangan')</title>
  <link rel="icon" href="/logo.png">
  @livewireStyles

  <link rel="stylesheet" href="/assets/vendor/bootstrap-5.3.8-dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/trix/2.1.5/trix.min.css"/>

  <style>
    body{ background:#f6f7fb }
    .card{ border:0; box-shadow: 0 6px 16px rgba(28,39,60,.06); border-radius:1rem }
    .navbar{ box-shadow:0 2px 12px rgba(28,39,60,.08) }
    trix-editor{ min-height:120px }
  </style>
  @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ route('app.finance.index') }}">Catatan Keuangan</a>
    <div class="ms-auto">
      <a class="btn btn-outline-secondary btn-sm" href="{{ route('app.finance.stats') }}">Statistik</a>
      <a class="btn btn-danger btn-sm ms-2" href="{{ route('auth.logout') }}">Logout</a>
    </div>
  </div>
</nav>

<main class="container py-4">
  @yield('content')
</main>

@livewireScripts
<script src="/assets/vendor/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/trix/2.1.5/trix.umd.min.js"></script>
@stack('scripts')

<script>
  // SweetAlert helper
  const Toast = Swal.mixin({ toast:true, position:'top-right', showConfirmButton:false, timer:2400 });

  document.addEventListener("livewire:initialized", () => {
    Livewire.on('showModal', ({id}) => bootstrap.Modal.getOrCreateInstance(document.getElementById(id)).show());
    Livewire.on('closeModal', ({id}) => bootstrap.Modal.getInstance(document.getElementById(id))?.hide());

    // event swal generic & success/error
    Livewire.on('swal', (e) => Swal.fire({icon:e.icon||'info', title:e.title||'Info', text:e.text||''}));
    Livewire.on('swal:success', (e)=> Toast.fire({icon:'success', title: e?.message || 'Berhasil'}));
    Livewire.on('swal:error',   (e)=> Swal.fire({icon:'error', title:'Gagal', text: e?.message || ''}));
  });
</script>
</body>
</html>
