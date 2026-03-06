@extends('layouts.app')

@section('title', 'เชื่อมต่อ MySQL')
@section('tab_title', 'Connection')

@section('content')
<div class="card" style="max-width: 420px; margin: 40px auto;">
    <div class="card-header">New Connection - MySQL</div>
    <div class="card-body">
        <form action="{{ route('connect') }}" method="post">
            @csrf
            <div class="form-group">
                <label for="host">Host</label>
                <input type="text" id="host" name="host" class="form-control" value="{{ old('host', '127.0.0.1') }}" required placeholder="127.0.0.1">
                @error('host')<small style="color:#f14c4c;">{{ $message }}</small>@enderror
            </div>
            <div class="form-group">
                <label for="port">Port</label>
                <input type="text" id="port" name="port" class="form-control" value="{{ old('port', '3306') }}" required placeholder="3306">
                @error('port')<small style="color:#f14c4c;">{{ $message }}</small>@enderror
            </div>
            <div class="form-group">
                <label for="username">User Name</label>
                <input type="text" id="username" name="username" class="form-control" value="{{ old('username') }}" required placeholder="root">
                @error('username')<small style="color:#f14c4c;">{{ $message }}</small>@enderror
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="(optional)">
                @error('password')<small style="color:#f14c4c;">{{ $message }}</small>@enderror
            </div>
            <div class="form-group">
                <label for="database">Database (optional)</label>
                <input type="text" id="database" name="database" class="form-control" value="{{ old('database') }}" placeholder="Select later">
                @error('database')<small style="color:#f14c4c;">{{ $message }}</small>@enderror
            </div>
            <button type="submit" class="btn btn-primary">Connect</button>
        </form>
    </div>
</div>
@endsection
