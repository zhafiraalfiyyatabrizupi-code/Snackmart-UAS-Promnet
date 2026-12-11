<section>

    <!-- JUDUL -->
    <div class="mb-4">

        <h2 class="h5 fw-bold" style="color: #93645C;">
            Informasi Profil
        </h2>

        <p class="small mb-0" style="color: #A98772;">
            Perbarui nama dan alamat email akunmu.
        </p>

    </div>

    <!-- FORM VERIFIKASI EMAIL -->
    <form id="send-verification"
          method="post"
          action="{{ route('verification.send') }}">

        @csrf

    </form>

    <!-- FORM UPDATE PROFIL -->
    <form method="post"
          action="{{ route('profile.update') }}">

        @csrf
        @method('patch')

        <!-- NAMA -->
        <div class="mb-4">

            <label for="name" class="form-label fw-semibold">
                Nama Lengkap
            </label>

            <input
                id="name"
                name="name"
                type="text"
                class="form-control"
                value="{{ old('name', $user->name) }}"
                required
                autofocus
                autocomplete="name"
            >

            @error('name')
                <div class="text-danger small mt-2">
                    {{ $message }}
                </div>
            @enderror

        </div>

        <!-- EMAIL -->
        <div class="mb-4">

            <label for="email" class="form-label fw-semibold">
                Email Address
            </label>

            <input
                id="email"
                name="email"
                type="email"
                class="form-control"
                value="{{ old('email', $user->email) }}"
                required
                autocomplete="username"
            >

            @error('email')
                <div class="text-danger small mt-2">
                    {{ $message }}
                </div>
            @enderror

        </div>

        <!-- VERIFIKASI EMAIL -->
        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())

            <div class="alert alert-warning small">

                <p class="mb-2">
                    Alamat email kamu belum diverifikasi.
                </p>

                <button
                    form="send-verification"
                    type="submit"
                    class="btn btn-link p-0 text-decoration-underline">

                    Klik di sini untuk mengirim ulang email verifikasi.

                </button>

                @if (session('status') === 'verification-link-sent')

                    <p class="text-success mt-2 mb-0">
                        Link verifikasi baru telah dikirim ke alamat email kamu.
                    </p>

                @endif

            </div>

        @endif

        <!-- TOMBOL SIMPAN -->
        <div class="d-flex flex-wrap align-items-center gap-3">

            <button type="submit"
                    class="btn text-white fw-bold px-4"
                    style="background-color: #D99599; border-radius: 10px;">

                Simpan Perubahan

            </button>

            @if (session('status') === 'profile-updated')

                <span class="small text-success">
                    <i class="bi bi-check-circle"></i>
                    Profil berhasil diperbarui.
                </span>

            @endif

        </div>

    </form>

</section>