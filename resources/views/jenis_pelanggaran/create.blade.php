@extends('layouts.app')
@section('title', 'Tambah Jenis Pelanggaran')

@section('content')
<h4 class="mb-3">Tambah Jenis Pelanggaran</h4>
<div class="card card-body">
    <form action="{{ route('jenis-pelanggaran.store') }}" method="POST">
        @include('jenis_pelanggaran._form')
    </form>
</div>
@endsection
