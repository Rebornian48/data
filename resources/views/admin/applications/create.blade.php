@extends('layouts.admin')
@section('page_title', 'Tambah Aplikasi')
@section('content')
<form method="POST" action="{{ route('admin.applications.store') }}">
    @include('admin.applications._form')
</form>
@endsection
