<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
      <div class="card shadow-sm">
        <div class="card-body p-4">
          <div class="text-center mb-3">
            <img src="/assets/img/clipboard-check.svg"
                 alt="Ilustrasi"
                 class="img-fluid auth-illustration">
          </div>

          <h3 class="fw-bold mb-3">Masuk</h3>

          <form wire:submit.prevent="login">
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" wire:model.defer="email" required autofocus>
              @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
              <label class="form-label">Kata Sandi</label>
              <input type="password" class="form-control" wire:model.defer="password" required>
              @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="d-grid d-md-flex justify-content-md-end">
              <button type="submit" class="btn btn-primary px-4">Kirim</button>
            </div>
          </form>

          <hr class="my-4">
          <p class="mb-0 text-center">
            Belum memiliki akun? <a href="{{ route('auth.register') }}">Daftar</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>
