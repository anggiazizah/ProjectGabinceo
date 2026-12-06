@extends('layouts.app')

@section('title', 'Tambah Bahan Baku')

@section('content')
<div class="container" style="max-width:700px">
    <h4 class="mb-3">Tambah Bahan Baku</h4>
    <form action="{{ route('admin.bahan-baku.store') }}" method="POST">
        @include('admin.bahan_baku._form')
    </form>
</div>
@endsection
