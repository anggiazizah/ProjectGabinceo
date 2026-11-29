<h1>Tambah Supplier</h1>
<form method="POST" action="{{ route('supplier.store') }}">
    @csrf
    @include('admin.supplier._form')
    <button type="submit">Simpan</button>
</form>
