@extends('admin.layout')

@section('admin-title', 'Project bewerken')

@section('admin-content')
    <form method="POST" action="{{ route('admin.projects.update', $project) }}" class="max-w-3xl space-y-4">
        @method('PUT')
        @include('admin.projects.form')
    </form>
@endsection


