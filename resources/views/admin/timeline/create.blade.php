@extends('admin.layout')

@section('admin-title', 'Nieuw timeline item')

@section('admin-content')
    <form method="POST" action="{{ route('admin.timeline.store') }}" class="max-w-3xl space-y-4">
        @include('admin.timeline.form')
    </form>
@endsection


