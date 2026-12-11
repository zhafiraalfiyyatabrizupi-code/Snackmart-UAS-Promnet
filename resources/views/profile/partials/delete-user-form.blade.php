<section>

    <!-- JUDUL -->
    <div class="mb-4">

        <h2 class="h5 fw-bold" style="color: #93645C;">
            Pengaturan Akun
        </h2>

        <p class="small mb-0" style="color: #A98772;">
            Setelah akun dihapus, seluruh data dan informasi akun akan dihapus secara permanen.
            Pastikan kamu sudah menyimpan informasi yang masih diperlukan.
        </p>

    </div>

    <!-- TOMBOL HAPUS AKUN -->
    <button type="button"
            class="btn text-white fw-bold px-4"
            style="background-color: #C16D73; border-radius: 10px;"
            data-bs-toggle="modal"
            data-bs-target="#confirmUserDeletion">

        Hapus Akun

    </button>


    <!-- MODAL KONFIRMASI -->
    <div class="modal fade"
         id="confirmUserDeletion"
         tabindex="-1"
         aria-labelledby="confirmUserDeletionLabel"
         aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content"
                 style="border: 1px solid #F3D8D8; border-radius: 18px;">

                <!-- HEADER MODAL -->
                <div class="modal-header border-0 pb-0">

                    <h5 class="modal-title fw-bold"
                        id="confirmUserDeletionLabel"
                        style="color: #93645C;">

                        Konfirmasi Hapus Akun

                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close">
                    </button>

                </div>


                <!-- FORM HAPUS AKUN -->
                <form method="post" action="{{ route('profile.destroy') }}">

                    @csrf
                    @method('delete')

                    <div class="modal-body">

                        <p class="small" style="color: #987A70;">
                            Apakah kamu yakin ingin menghapus akun SnackMart?
                            Seluruh data akun akan dihapus secara permanen.
                        </p>

                        <p class="small fw-semibold"
                           style="color: #93645C;">
                            Masukkan password untuk mengonfirmasi penghapusan akun.
                        </p>


                        <!-- PASSWORD -->
                        <div class="mb-3">

                            <label for="delete_password"
                                   class="form-label fw-semibold">

                                Password

                            </label>

                            <input
                                id="delete_password"
                                name="password"
                                type="password"
                                class="form-control"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required
                            >

                            @foreach ($errors->userDeletion->get('password') as $message)

                                <div class="text-danger small mt-2">
                                    {{ $message }}
                                </div>

                            @endforeach

                        </div>

                    </div>


                    <!-- FOOTER MODAL -->
                    <div class="modal-footer border-0 pt-0">

                        <button type="button"
                                class="btn btn-light px-4"
                                data-bs-dismiss="modal">

                            Batal

                        </button>

                        <button type="submit"
                                class="btn text-white fw-bold px-4"
                                style="background-color: #C16D73;">

                            Hapus Akun

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <!-- BUKA MODAL OTOMATIS JIKA VALIDASI PASSWORD GAGAL -->
    @if ($errors->userDeletion->isNotEmpty())

        <script>
            document.addEventListener('DOMContentLoaded', function () {

                const modalElement = document.getElementById('confirmUserDeletion');

                const deleteModal = new bootstrap.Modal(modalElement);

                deleteModal.show();

            });
        </script>

    @endif

</section>