@extends('layouts.admin')

@section('title', 'Edit Template · Admin')

@section('content')
<div class="mx-auto max-w-3xl">
    <div class="mb-6">
        <h1 class="text-2xl font-bold">Edit Template</h1>
        <p class="mt-1 text-sm text-mist-500">{{ $template->name }}</p>
    </div>

    <div class="rounded-2xl border border-line/70 bg-night-850/80 p-8">
        @include('admin.templates._form', ['action' => route('admin.templates.update', $template), 'method' => 'PUT', 'template' => $template])
    </div>
</div>
@endsection
