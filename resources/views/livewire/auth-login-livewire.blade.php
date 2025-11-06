<form wire:submit.prevent="login">
    <div class="card mx-auto" style="max-width: 360px;">
        <div class="card-body">
            <div class="text-center mb-3">
                <img src="/logo.png" alt="Logo" style="max-width: 100px;">
                <h2>Masuk</h2>
            </div>
            <hr>

            {{-- Alamat Email --}}
            <div class="form-group mb-3">
                <label for="email">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    class="form-control"
                    wire:model="email"
                    placeholder="Masukkan alamat email"
                    title="Masukkan alamat email Anda"
                >
                @error('email')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            {{-- Kata Sandi --}}
            <div class="form-group mb-3">
                <label for="password">Kata Sandi</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="form-control"
                    wire:model="password"
                    placeholder="Masukkan kata sandi"
                    title="Masukkan kata sandi Anda"
                >
                @error('password')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            {{-- Tombol Kirim --}}
            <div class="form-group mt-3 text-end">
                <button type="submit" class="btn btn-primary btn-block">Kirim</button>
            </div>

            <hr>
            <p class="text-center">
                Belum memiliki akun?
                <a href="{{ route('auth.register') }}">Daftar</a>
            </p>
        </div>
    </div>
</form>
