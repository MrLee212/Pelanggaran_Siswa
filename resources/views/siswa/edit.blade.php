@extends('layouts.app')
@section('title', 'Ubah Siswa')

@section('content')
<h4 class="mb-3">Ubah Data Siswa</h4>
<div class="card card-body">
    <form action="{{ route('siswa.update', $siswa) }}" method="POST">
        @method('PUT')
        @include('siswa._form')
    </form>
</div>
@endsection