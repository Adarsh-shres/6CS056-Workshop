@props(['action'])
<form action="{{ $action }}" method="POST" class="inline-flex"
      onsubmit="return confirm('Are you sure you want to delete this record?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="inline-flex min-h-10 cursor-pointer items-center rounded-md border border-red-200 bg-white px-3.5 py-2 text-sm font-semibold text-red-700 hover:bg-red-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-700">Delete</button>
</form>
