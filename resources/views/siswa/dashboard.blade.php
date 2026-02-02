@if(session('success'))
<script>
    alert("{{ session('success') }}");
</script>
@endif

<h2>Dashboard Siswa</h2>

<hr>
<a href="/siswa/aspirasi/create">➕ Input Aspirasi</a> |
<a href="/siswa/aspirasi">📄 History</a>

<form method="POST" action="{{ route('logout') }}" style="display:inline;">
    @csrf
    <button type="submit">🚪 Logout</button>
</form>
