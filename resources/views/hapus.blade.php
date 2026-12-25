<form method="POST" action="{{ $url }}" style="display:inline" onsubmit="return confirm('Hapus data ini?')">
    @csrf @method('DELETE')
    <button class="btn del sm">Hapus</button>
</form>
