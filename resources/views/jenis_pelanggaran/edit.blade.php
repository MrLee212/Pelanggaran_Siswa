@extends('layouts.app')
@section('title', 'Ubah Jenis Pelanggaran')

@section('content')
<h4 class="mb-3">Ubah Jenis Pelanggaran</h4>
<div class="card card-body">
    <form action="{{ route('jenis-pelanggaran.update', $jenisPelanggaran) }}" method="POST">
        @method('PUT')
        @include('jenis_pelanggaran._form')
    </form>
</div>
@endsection
