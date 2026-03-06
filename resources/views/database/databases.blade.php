@extends('layouts.app')

@section('title', 'ฐานข้อมูล')
@section('tab_title', 'Databases')

@section('content')
<h2 style="font-size: 14px; font-weight: 600; margin-bottom: 12px; color: #d4d4d4;">Databases</h2>
<div class="card">
    <div class="card-header">Select a database from the sidebar, or run a query in Query tab.</div>
    <div class="card-body" style="padding: 0;">
        <ul class="list-group">
            @forelse($databases as $db)
                <a href="{{ route('databases.tables', $db) }}" class="list-group-item">{{ $db }}</a>
            @empty
                <li class="list-group-item" style="color: #858585;">No databases</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection
