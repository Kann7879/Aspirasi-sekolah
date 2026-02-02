<h2>Dashboard Admin</h2>

<form action="{{ route('logout') }}" method="POST" style="display:inline;">
    @csrf
    <button type="submit">🚪 Logout</button>
</form>

<hr>

<a href="/admin/aspirasi">📄 Data Aspirasi</a>
