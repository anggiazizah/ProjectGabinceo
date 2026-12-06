@extends('layouts.app')

@section('title', 'Edit Bahan Baku')

@section('content')
<div class="container" style="max-width:700px">
    <h4 class="mb-3">Edit Bahan Baku</h4>
    <form action="{{ route('admin.bahan-baku.update', $bahan) }}" method="POST">
        @method('PUT')
        @include('admin.bahan_baku._form')
    </form>
</div>
@endsection
