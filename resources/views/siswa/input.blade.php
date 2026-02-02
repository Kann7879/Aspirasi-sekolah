<h2>Input Aspirasi</h2>

@if ($errors->any())
    <ul style="color:red">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="/siswa/aspirasi">
    @csrf

    <input name="judul" placeholder="Judul" value="{{ old('judul') }}"><br><br>

    <textarea name="isi" placeholder="Isi aspirasi">{{ old('isi') }}</textarea><br><br>

    <select name="kategori_id">
        <option value="">-- Pilih Kategori --</option>
        @foreach($kategori as $k)
            <option value="{{ $k->id }}">
                {{ $k->ket_kategori }}
            </option>
        @endforeach
    </select><br><br>

    <button type="submit">Kirim</button>
</form>

<hr>

<a href="/siswa/dashboard">🏠 Dashboard</a> |
<a href="/siswa/aspirasi">📄 History Aspirasi</a>
