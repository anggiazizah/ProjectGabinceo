@extends('layouts.app')

@section('content')
<div class="container" style="max-width:700px">
    <h4 class="mb-3">Tambah Supplier</h4>
    <form method="POST" action="{{ route('supplier.store') }}">
        @csrf
        @include('admin.supplier._form')
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('supplier.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
