<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Database Browser') - {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600" rel="stylesheet">
    @yield('extra_head')
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: #2d2d30;
            color: #d4d4d4;
            min-height: 100vh;
            line-height: 1.4;
            font-size: 13px;
            overflow: hidden;
        }

        a {
            color: #3794ff;
            text-decoration: none;
        }

        a:hover {
            color: #569cd6;
        }

        /* Menu bar */
        .menu-bar {
            height: 22px;
            background: #323233;
            border-bottom: 1px solid #3c3c3c;
            display: flex;
            align-items: center;
            padding: 0 8px;
            gap: 4px;
        }

        .menu-bar .app-title {
            color: #888;
            font-size: 12px;
            margin-right: 12px;
        }

        .menu-bar a {
            color: #d4d4d4;
            padding: 2px 8px;
            font-size: 12px;
        }

        .menu-bar a:hover {
            background: #2a2d2e;
            color: #fff;
        }

        /* Toolbar */
        .toolbar {
            background: #323233;
            border-bottom: 1px solid #3c3c3c;
            padding: 6px 10px;
            display: flex;
            align-items: center;
            gap: 4px;
            flex-wrap: wrap;
        }

        .toolbar-btn {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-width: 64px;
            height: 52px;
            padding: 4px 8px;
            background: transparent;
            border: 1px solid transparent;
            border-radius: 4px;
            color: #d4d4d4;
            cursor: pointer;
            font-size: 11px;
            transition: all 0.15s;
        }

        .toolbar-btn:hover {
            background: #2a2d2e;
            color: #fff;
        }

        .toolbar-btn.active {
            background: #094771;
            color: #fff;
            border-color: #094771;
        }

        .toolbar-btn svg {
            width: 24px;
            height: 24px;
            margin-bottom: 2px;
            fill: currentColor;
        }

        /* Main layout */
        .app-body {
            display: flex;
            height: calc(100vh - 22px - 66px);
        }

        .sidebar {
            width: 260px;
            min-width: 200px;
            background: #252526;
            border-right: 1px solid #3c3c3c;
            overflow-y: auto;
            flex-shrink: 0;
        }

        .sidebar-hidden .sidebar {
            display: none;
        }

        .sidebar-hidden .main-content {
            flex: 1;
        }

        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            background: #2d2d30;
            overflow: hidden;
        }

        /* Tree view */
        .tree {
            padding: 4px 0;
        }

        .tree-node {
            display: flex;
            align-items: center;
            padding: 2px 8px 2px 4px;
            cursor: pointer;
            user-select: none;
            min-height: 22px;
        }

        .tree-node:hover {
            background: #2a2d2e;
        }

        .tree-node.active {
            background: #094771;
            color: #fff;
        }

        .tree-node.active a {
            color: #fff;
        }

        .tree-toggle {
            width: 16px;
            height: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            color: #858585;
            flex-shrink: 0;
        }

        .tree-toggle.expanded::before {
            content: '▼';
        }

        .tree-toggle.collapsed::before {
            content: '▶';
        }

        .tree-node.tree-leaf .tree-toggle::before {
            content: none;
        }

        .tree-icon {
            width: 16px;
            height: 16px;
            margin-right: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 12px;
        }

        .tree-label {
            flex: 1;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .tree-children {
            margin-left: 12px;
        }

        .tree-root .tree-label {
            font-weight: 600;
            color: #d4d4d4;
        }

        /* Content area with tabs */
        .content-tabs {
            display: flex;
            background: #323233;
            border-bottom: 1px solid #3c3c3c;
            padding: 0 4px;
            gap: 2px;
            min-height: 30px;
            align-items: flex-end;
        }

        .content-tab {
            padding: 4px 12px 6px;
            font-size: 12px;
            color: #969696;
            background: transparent;
            border: 1px solid transparent;
            border-bottom: none;
            border-radius: 4px 4px 0 0;
            cursor: pointer;
        }

        .content-tab:hover {
            color: #d4d4d4;
        }

        .content-tab.active {
            background: #2d2d30;
            color: #d4d4d4;
        }

        .content-pane {
            flex: 1;
            overflow: auto;
            padding: 16px;
        }

        /* Cards & forms (inside content) */
        .card {
            background: #252526;
            border: 1px solid #3c3c3c;
            border-radius: 4px;
            overflow: hidden;
            margin-bottom: 12px;
        }

        .card-header {
            background: #323233;
            padding: 8px 12px;
            font-weight: 600;
            font-size: 12px;
            color: #d4d4d4;
            border-bottom: 1px solid #3c3c3c;
        }

        .card-body {
            padding: 12px;
        }

        .form-group {
            margin-bottom: 12px;
        }

        .form-group label {
            display: block;
            margin-bottom: 4px;
            font-weight: 500;
            color: #969696;
            font-size: 12px;
        }

        .form-control {
            width: 100%;
            padding: 6px 10px;
            border: 1px solid #3c3c3c;
            border-radius: 4px;
            background: #3c3c3c;
            color: #d4d4d4;
            font-size: 13px;
        }

        .form-control:focus {
            outline: none;
            border-color: #3794ff;
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
            font-family: 'Consolas', 'Monaco', monospace;
            font-size: 12px;
        }

        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th,
        td {
            padding: 6px 10px;
            text-align: left;
            border-bottom: 1px solid #3c3c3c;
        }

        th {
            background: #323233;
            font-weight: 600;
            color: #969696;
            position: sticky;
            top: 0;
        }

        tr:hover td {
            background: #2a2d2e;
        }

        .sql-results {
            overflow: auto;
            max-height: 400px;
        }

        /* Buttons */
        .btn {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 4px;
            font-weight: 500;
            font-size: 12px;
            cursor: pointer;
            border: none;
            transition: background 0.15s;
        }

        .btn-primary {
            background: #0e639c;
            color: #fff;
        }

        .btn-primary:hover {
            background: #1177bb;
        }

        .btn-secondary {
            background: #3c3c3c;
            color: #d4d4d4;
            border: 1px solid #3c3c3c;
        }

        .btn-secondary:hover {
            background: #505050;
        }

        .btn-danger {
            background: #c5282c;
            color: #fff;
        }

        .btn-danger:hover {
            background: #e03e42;
        }

        .alert {
            padding: 8px 12px;
            border-radius: 4px;
            margin-bottom: 12px;
            font-size: 12px;
        }

        .alert-success {
            background: rgba(0, 122, 0, 0.2);
            border: 1px solid #4ec94e;
            color: #4ec94e;
        }

        .alert-error {
            background: rgba(163, 0, 0, 0.2);
            border: 1px solid #f14c4c;
            color: #f14c4c;
        }

        .list-group {
            list-style: none;
        }

        .list-group-item {
            display: block;
            padding: 8px 12px;
            border-bottom: 1px solid #3c3c3c;
            color: #3794ff;
        }

        .list-group-item:hover {
            background: #2a2d2e;
        }

        .list-group-item:last-child {
            border-bottom: none;
        }

        .badge {
            display: inline-block;
            padding: 2px 6px;
            font-size: 11px;
            border-radius: 2px;
            background: #3c3c3c;
            color: #969696;
            margin-left: 6px;
        }

        .content-subtabs {
            display: flex;
            gap: 2px;
            margin-bottom: 12px;
            border-bottom: 1px solid #3c3c3c;
        }

        .content-subtabs .content-tab {
            padding: 6px 12px;
            font-size: 12px;
        }

        @yield('extra_styles')
    </style>
</head>

<body>
    <header class="menu-bar">
        <span class="app-title">Database Browser</span>
        <a href="{{ route('home') }}">File</a>
        <a href="#">Edit</a>
        <a href="#">View</a>
        <a href="#">Tools</a>
        <a href="#">Window</a>
        <a href="#">Help</a>
    </header>

    <div class="toolbar">
        <a href="{{ route('home') }}" class="toolbar-btn {{ request()->routeIs('home') ? 'active' : '' }}" title="Connection">
            <svg viewBox="0 0 24 24">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z" />
            </svg>
            Connection
        </a>
        <a href="{{ route('sql.index') }}" class="toolbar-btn {{ request()->routeIs('sql.*') ? 'active' : '' }}" title="New Query">
            <svg viewBox="0 0 24 24">
                <path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z" />
            </svg>
            New Query
        </a>
        <a href="{{ route('databases.index') }}" class="toolbar-btn {{ request()->routeIs('databases.*') ? 'active' : '' }}" title="Tables">
            <svg viewBox="0 0 24 24">
                <path d="M4 6H2v14c0 1.1.9 2 2 2h14v-2H4V6zm16-4H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-1 9H9V9h10v2zm-4 4H9v-2h6v2zm4-8H9V5h10v2z" />
            </svg>
            Table
        </a>
        <a href="{{ route('sql.index') }}" class="toolbar-btn" title="Query">
            <svg viewBox="0 0 24 24">
                <path d="M3 17v2h6v-2H3zM3 5v2h10V5H3zm10 16v-2h8v-2h-8v-2h-2v6h2zM5 9v2H3v2h2v2h2v-2h2V9H5zm8 4v2h6v-2h-6z" />
            </svg>
            Query
        </a>
        @if(session()->has('mysql_connection'))
        <form action="{{ route('disconnect') }}" method="post" style="margin-left: auto;">
            @csrf
            <button type="submit" class="toolbar-btn" title="Disconnect" style="color: #f14c4c;">Disconnect</button>
        </form>
        @endif
    </div>

    <div class="app-body {{ session()->has('mysql_connection') ? '' : 'sidebar-hidden' }}">
        @if(session()->has('mysql_connection'))
        <aside class="sidebar">
            <div class="tree">
                <div class="tree-node tree-root">
                    <span class="tree-toggle expanded"></span>
                    <span class="tree-icon">🗄️</span>
                    <span class="tree-label">MySQL Connection</span>
                </div>
                <div class="tree-children">
                    @forelse($sidebarDatabases ?? [] as $db)
                    <a href="{{ route('databases.tables', $db) }}" class="tree-node tree-leaf {{ (request()->routeIs('databases.tables') && request()->route('database') == $db) || (request()->routeIs('databases.table') && request()->route('database') == $db) ? 'active' : '' }}">
                        <span class="tree-toggle"></span>
                        <span class="tree-icon">📁</span>
                        <span class="tree-label">{{ $db }}</span>
                    </a>
                    @empty
                    <div class="tree-node" style="color: #858585;"><span class="tree-icon"></span><span class="tree-label">No databases</span></div>
                    @endforelse
                </div>
            </div>
        </aside>
        @endif

        <main class="main-content">
            <div class="content-tabs">
                <span class="content-tab active">@yield('tab_title', 'Objects')</span>
            </div>
            <div class="content-pane">
                @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>
    @yield('extra_scripts')
</body>

</html>