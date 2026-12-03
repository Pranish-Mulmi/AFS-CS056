
@props(['action'])

<form action="{{ $action }}" method="POST" style="display:inline;"
      onsubmit="return confirm('Are you sure you want to delete this record?')">
    @csrf
    @method('DELETE')

    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
</form>
