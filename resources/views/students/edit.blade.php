<!--
  Form untuk mengupdate data mahasiswa.
  Data yang ditampilkan berasal dari variabel $student
  yang dikirim dari StudentController melalui method edit().
-->
<form action="/students/{{ $student->id }}" method="POST">

    <!--
      @csrf (Cross Site Request Forgery)
      Token keamanan Laravel untuk memastikan form
      dikirim dari aplikasi yang sah.
      Wajib ada pada semua form POST, PUT, PATCH, dan DELETE.
    -->
    @csrf

    <!--
      HTML form hanya mendukung method GET dan POST.
      Karena kita ingin melakukan UPDATE,
      Laravel menggunakan @method('PUT')
      untuk mensimulasikan request PUT.
    -->
    @method('PUT')

    <!--
      Input untuk Nama Mahasiswa.
      name="name" harus sama dengan field yang diproses di controller.
      value="{{ $student->name }}" menampilkan data lama
      agar dapat diedit.
    -->
    <input type="text"
           name="name"
           value="{{ $student->name }}">

    <!--
      Input untuk NIM Mahasiswa.
      Menampilkan NIM lama agar bisa diperbarui.
    -->
    <input type="text"
           name="nim"
           value="{{ $student->nim }}">

    <!--
      Input untuk Alamat Mahasiswa.
      Menampilkan alamat lama agar bisa diedit.
    -->
    <input type="text"
           name="address"
           value="{{ $student->address }}">

    <!--
      Tombol untuk mengirim data ke server.
      Saat diklik, form akan dikirim ke:
      /students/{id}
      dengan method PUT.
      Controller yang menangani:
      StudentController@update()
    -->
    <button type="submit">
        Update
    </button>

</form>