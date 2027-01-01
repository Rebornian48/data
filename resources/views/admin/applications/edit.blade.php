@extends('layouts.admin')
@section('page_title', 'Edit Aplikasi')
@section('content')
<form method="POST" action="{{ route('admin.applications.update', $row) }}">
    @method('PUT')
    @include('admin.applications._form')
</form>
@endsection
