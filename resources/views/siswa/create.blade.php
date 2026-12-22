@extends('layouts.app')
@section('title', 'Tambah Siswa')

@section('content')
<h4 class="mb-3">Tambah Siswa</h4>
<div class="card card-body">
    <form action="{{ route('siswa.store') }}" method="POST">
        @include('siswa._form')
    </form>
</div>
@endsection