@extends('layouts.app')

@section('content')

<h2>Decision List</h2>

<ul>
@foreach($items as $item)
    <li>
        <a href="/items/{{ $item['id'] }}">
            {{ $item['name'] }}
        </a>
        (Priority: {{ $item['priority'] }})
    </li>
@endforeach
</ul>

@endsection