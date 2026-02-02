@if(session('success'))
    <div style="color: green; margin-bottom:10px;">
        {{ session('success') }}
    </div>
@endif

<h2>Data Aspirasi</h2>

<a href="/admin/dashboard">🏠 Dashboard</a>

<hr>

@foreach($aspirasi as $a)
<form method="POST" action="/admin/aspirasi/{{ $a->id }}">
    @csrf

    <b>{{ $a->judul }}</b><br>
    Siswa: {{ $a->user->name }}<br><br>

    <!-- KATEGORI -->
    <select name="kategori_id">
        @foreach($kategori as $k)
            <option value="{{ $k->id }}"
                {{ $a->kategori_id == $k->id ? 'selected' : '' }}>
                {{ $k->ket_kategori }}
            </option>
        @endforeach
    </select>

    <!-- STATUS -->
    <select name="status">
        <option value="menunggu" {{ $a->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
        <option value="diproses" {{ $a->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
        <option value="selesai" {{ $a->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
    </select>

    <button type="submit">Update</button>
</form>
<hr>
@endforeach
