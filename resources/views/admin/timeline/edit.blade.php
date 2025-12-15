@extends('admin.layout')

@section('admin-title', 'Timeline item bewerken')

@section('admin-content')
    <form method="POST" action="{{ route('admin.timeline.update', $item) }}" class="max-w-3xl space-y-4">
        @method('PUT')
        @include('admin.timeline.form')
    </form>
@endsection


