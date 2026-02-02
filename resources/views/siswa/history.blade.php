<h2>Histori Aspirasi</h2>

<a href="/siswa/dashboard">🏠 Dashboard</a> |
<a href="/siswa/aspirasi/create">➕ Input Aspirasi</a>

<hr>

@foreach($aspirasi as $a)
<p>
    <b>{{ $a->judul }}</b><br>
    Status:
    @if($a->status == 'menunggu')
        <span style="color: orange">Menunggu</span>
    @elseif($a->status == 'diproses')
        <span style="color: blue">Diproses</span>
    @else
        <span style="color: green">Selesai</span>
    @endif
</p>
<hr>
@endforeach
