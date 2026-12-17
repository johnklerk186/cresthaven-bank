@extends('layouts.admin')

@section('title', 'New Email Template · Admin')

@section('content')
<div class="mx-auto max-w-3xl">
    <div class="mb-6">
        <h1 class="text-2xl font-bold">New Email Template</h1>
        <p class="mt-1 text-sm text-mist-500">Use <code class="text-gold-600">@{{name}}</code>, <code class="text-gold-600">@{{email}}</code>, <code class="text-gold-600">@{{balance}}</code>, <code class="text-gold-600">@{{phone}}</code>, <code class="text-gold-600">@{{fund_name}}</code>, <code class="text-gold-600">@{{date}}</code> as merge variables.</p>
    </div>

    <div class="rounded-2xl border border-line/70 bg-night-850/80 p-8">
        @include('admin.templates._form', ['action' => route('admin.templates.store'), 'method' => 'POST', 'template' => null])
    </div>
</div>
@endsection
