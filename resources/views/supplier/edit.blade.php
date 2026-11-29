<h1>Edit Supplier</h1>
<form method="POST" action="{{ route('supplier.update', $s->id) }}">
    @csrf
    @method('PUT')
    @include('admin.supplier._form')
    <button type="submit">Perbarui</button>
</form>
