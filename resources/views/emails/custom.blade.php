@extends('emails.layout')

@section('title', $mailSubject)

@section('content')
    @php
        $looksLikeHtml = str_contains(ltrim($mailBody), '<');
    @endphp

    @if($looksLikeHtml)
        {!! $mailBody !!}
    @else
        <div style="white-space:pre-line;">{{ $mailBody }}</div>
    @endif
@endsection
