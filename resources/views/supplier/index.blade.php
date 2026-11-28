@extends('layouts.app')

@section('title', 'Data Supplier')

@section('content')
<div>
    <div class="card-header">
        <a href="/supplier/create" class="btn btn-primary btn-sm">Tambah Supplier</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>ID Supplier</th>
                    <th>Nama</th>
                    <th>Lokasi</th>
                    <th>Kontak</th>
                    <th>Tanggal dibuat</th>
                    <th>Tanggal diubah</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $d)
                <tr>
                    <td>{{ $d->id }}</td>
                    <td>{{ $d->nama }}</td>
                    <td>{{ $d->lokasi }}</td>
                    <td>{{ $d->kontak }}</td>
                    <td>{{ $d->created_at }}</td>
                    <td>{{ $d->updated_at }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
