@extends('layouts.app')

@section('content')

<h2>{{ $item['name'] }}</h2>

<p>{{ $item['description'] }}</p>
<p>Priority: {{ $item['priority'] }}</p>
<p>Score: {{ $item['score'] }}</p>

<a href="/items">⬅ Back</a>

@endsection