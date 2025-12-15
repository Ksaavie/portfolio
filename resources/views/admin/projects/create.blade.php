@extends('admin.layout')

@section('admin-title', 'Nieuw project')

@section('admin-content')
    <form method="POST" action="{{ route('admin.projects.store') }}" class="max-w-3xl space-y-4">
        @include('admin.projects.form')
    </form>
@endsection


