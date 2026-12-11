<section>

    <!-- JUDUL -->
    <div class="mb-4">

        <h2 class="h5 fw-bold" style="color: #93645C;">
            Keamanan Akun
        </h2>

        <p class="small mb-0" style="color: #A98772;">
            Gunakan password yang kuat untuk menjaga keamanan akunmu.
        </p>

    </div>

    <!-- FORM UPDATE PASSWORD -->
    <form method="post" action="{{ route('password.update') }}">

        @csrf
        @method('put')

        <!-- PASSWORD LAMA -->
        <div class="mb-4">

            <label for="update_password_current_password"
                   class="form-label fw-semibold">
                Password Saat Ini
            </label>

            <input
                id="update_password_current_password"
                name="current_password"
                type="password"
                class="form-control"
                autocomplete="current-password"
            >

            @foreach ($errors->updatePassword->get('current_password') as $message)
                <div class="text-danger small mt-2">
                    {{ $message }}
                </div>
            @endforeach

        </div>

        <!-- PASSWORD BARU -->
        <div class="mb-4">

            <label for="update_password_password"
                   class="form-label fw-semibold">
                Password Baru
            </label>

            <input
                id="update_password_password"
                name="password"
                type="password"
                class="form-control"
                autocomplete="new-password"
            >

            @foreach ($errors->updatePassword->get('password') as $message)
                <div class="text-danger small mt-2">
                    {{ $message }}
                </div>
            @endforeach

        </div>

        <!-- KONFIRMASI PASSWORD -->
        <div class="mb-4">

            <label for="update_password_password_confirmation"
                   class="form-label fw-semibold">
                Konfirmasi Password Baru
            </label>

            <input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                class="form-control"
                autocomplete="new-password"
            >

            @foreach ($errors->updatePassword->get('password_confirmation') as $message)
                <div class="text-danger small mt-2">
                    {{ $message }}
                </div>
            @endforeach

        </div>

        <!-- TOMBOL SIMPAN -->
        <div class="d-flex flex-wrap align-items-center gap-3">

            <button type="submit"
                    class="btn text-white fw-bold px-4"
                    style="background-color: #D99599; border-radius: 10px;">

                Simpan Password

            </button>

            @if (session('status') === 'password-updated')

                <span class="small text-success">
                    Password berhasil diperbarui.
                </span>

            @endif

        </div>

    </form>

</section>