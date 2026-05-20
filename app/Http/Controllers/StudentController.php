<?php

namespace App\Http\Controllers;

// Mengimpor model Student agar controller dapat berinteraksi
// dengan tabel students di database.
use App\Models\Student;

// Mengimpor class Request untuk mengambil data dari form.
use Illuminate\Http\Request;

// Membuat class StudentController yang mewarisi Controller.
class StudentController extends Controller
{
    /**
     * Menampilkan seluruh data mahasiswa.
     */
    public function index()
    {
        // Mengambil semua data dari tabel students.
        // Student::all() menghasilkan collection berisi seluruh record.
        $data = Student::all(); 

        // Mengirim data ke file view students/index.blade.php.
        // compact('data') sama dengan ['data' => $data].
        return view('students.index', compact('data'));
    }

    /**
     * Menampilkan form tambah data mahasiswa.
     */
    public function create()
    {
        // Menampilkan halaman form input data.
        return view('students.create');
    }

    /**
     * Menyimpan data mahasiswa baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi data yang dikirim dari form.
        // Jika tidak sesuai aturan, Laravel otomatis kembali ke form
        // dan menampilkan pesan error.
        $request->validate([
            // Nama wajib diisi, harus berupa teks, maksimal 255 karakter.
            'name'    => 'required|string|max:255',

            // NIM wajib diisi, berupa teks, maksimal 50 karakter,
            // dan tidak boleh sama dengan NIM yang sudah ada.
            'nim'     => 'required|string|max:50|unique:students,nim',

            // Alamat wajib diisi, berupa teks, maksimal 255 karakter.
            'address' => 'required|string|max:255',
        ]);

        // Menyimpan data baru ke tabel students.
        Student::create([
            // Mengambil nilai input name dari form.
            'name'    => $request->name,

            // Mengambil nilai input nim dari form.
            'nim'     => $request->nim,

            // Mengambil nilai input address dari form.
            'address' => $request->address,
        ]);

        // Setelah data berhasil disimpan,
        // arahkan kembali ke halaman /students
        // sambil membawa pesan sukses.
        return redirect('/students')
            ->with('success', 'Data student berhasil disimpan!');
    }

    /**
     * Menampilkan form edit data berdasarkan ID.
     */
    public function edit($id)
    {
        // Mencari data mahasiswa berdasarkan ID.
        // Jika ID tidak ditemukan, otomatis menampilkan error 404.
        $student = Student::findOrFail($id);

        // Mengirim data mahasiswa ke form edit.
        return view('students.edit', compact('student'));
    }

    /**
     * Memperbarui data mahasiswa berdasarkan ID.
     */
    public function update(Request $request, $id)
    {
        // Mencari data mahasiswa berdasarkan ID.
        // Jika tidak ditemukan, akan muncul error 404.
        $student = Student::findOrFail($id);

        // Validasi data input.
        $request->validate([
            // Nama wajib diisi.
            'name'    => 'required|string|max:255',

            // NIM wajib diisi dan harus unik.
            // Namun, NIM milik data yang sedang diedit boleh tetap sama.
            // Contoh:
            // unique:students,nim,3
            // Artinya cek keunikan NIM, kecuali data dengan id = 3.
            'nim'     => 'required|string|max:50|unique:students,nim,' . $id,

            // Alamat wajib diisi.
            'address' => 'required|string|max:255',
        ]);

        // Mengupdate data yang ditemukan.
        $student->update([
            // Mengganti nama dengan input terbaru.
            'name'    => $request->name,

            // Mengganti NIM dengan input terbaru.
            'nim'     => $request->nim,

            // Mengganti alamat dengan input terbaru.
            'address' => $request->address,
        ]);

        // Setelah berhasil diupdate,
        // kembali ke halaman /students
        // dengan pesan sukses.
        return redirect('/students')
            ->with('success', 'Data student berhasil diupdate!');
    }

    /**
     * Menghapus data mahasiswa berdasarkan ID.
     */
    public function destroy($id)
    {
        // Mencari data mahasiswa berdasarkan ID.
        // Jika tidak ditemukan, Laravel akan menampilkan error 404.
        $student = Student::findOrFail($id);

        // Menghapus data dari database.
        $student->delete();

        // Setelah berhasil dihapus,
        // kembali ke halaman /students
        // dengan pesan sukses.
        return redirect('/students')
            ->with('success', 'Data student berhasil dihapus!');
    }
}