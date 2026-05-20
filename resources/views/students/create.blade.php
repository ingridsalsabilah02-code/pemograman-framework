<!doctype html>
<html lang="en">
<head>
    <!-- Pengaturan karakter agar mendukung berbagai simbol -->
    <meta charset="utf-8">

    <!-- Agar tampilan responsive di HP dan tablet -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Judul halaman pada tab browser -->
    <title>Tambah Student</title>

    <!-- Bootstrap CSS untuk mempercantik tampilan -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <!--
        Container utama.
        max-width: 600px agar form tidak terlalu lebar.
        mt-4 memberi jarak atas.
    -->
    <div class="container mt-4" style="max-width: 600px;">

        <!-- Judul halaman -->
        <h1 class="mb-4">Tambah Data Student</h1>

        <!--
            Menampilkan semua pesan error validasi.
            $errors->any() akan bernilai true jika ada error.
        -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">

                    <!-- Menampilkan setiap pesan error -->
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>
            </div>
        @endif

        <!--
            Form untuk menyimpan data ke database.
            action="/students" akan memanggil route POST /students
            yang ditangani oleh StudentController@store
        -->
        <form action="/students" method="POST">

            <!-- Token keamanan Laravel -->
            @csrf

            <!-- ===================== -->
            <!-- Input Nama Mahasiswa -->
            <!-- ===================== -->
            <div class="mb-3">
                <label class="form-label">Nama</label>

                <input
                    type="text"
                    name="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name') }}"
                    placeholder="Nama lengkap"
                >

                <!-- Menampilkan error khusus field name -->
                @error('name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- ===================== -->
            <!-- Input NIM -->
            <!-- ===================== -->
            <div class="mb-3">
                <label class="form-label">NIM</label>

                <input
                    type="text"
                    name="nim"
                    class="form-control @error('nim') is-invalid @enderror"
                    value="{{ old('nim') }}"
                    placeholder="NIM"
                >

                <!-- Menampilkan error khusus field nim -->
                @error('nim')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- ===================== -->
            <!-- Input Alamat -->
            <!-- ===================== -->
            <div class="mb-3">
                <label class="form-label">Alamat</label>

                <input
                    type="text"
                    name="address"
                    class="form-control @error('address') is-invalid @enderror"
                    value="{{ old('address') }}"
                    placeholder="Alamat"
                >

                <!-- Menampilkan error khusus field address -->
                @error('address')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- ===================== -->
            <!-- Tombol Aksi -->
            <!-- ===================== -->
            <div class="d-flex gap-2">

                <!-- Tombol untuk menyimpan data -->
                <button type="submit" class="btn btn-success">
                    Simpan
                </button>

                <!-- Tombol untuk kembali ke halaman daftar student -->
                <a href="/students" class="btn btn-secondary">
                    Batal
                </a>

            </div>
        </form>
    </div>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>