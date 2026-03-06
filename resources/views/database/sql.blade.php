@extends('layouts.app')

@section('title', 'SQL Query')
@section('tab_title', 'Query')

@section('extra_head')
{{-- CodeMirror 5 — Core + SQL mode + Material Darker theme --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.18/codemirror.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.18/theme/material-darker.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.18/addon/hint/show-hint.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.18/codemirror.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.18/mode/sql/sql.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.18/addon/hint/show-hint.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.18/addon/hint/sql-hint.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.18/addon/edit/matchbrackets.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.18/addon/edit/closebrackets.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.18/addon/selection/active-line.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.18/addon/comment/comment.min.js"></script>
@endsection

@section('extra_styles')
/* ===== SQL Editor — Navicat-style ===== */

/* Full-height wrapper */
.sql-editor-wrapper {
display: flex; flex-direction: column; height: 100%; min-height: 0;
}

/* ── Query toolbar ── */
.query-toolbar {
display: flex; align-items: center; gap: 6px; padding: 4px 8px;
background: #2d2d30; border-bottom: 1px solid #3c3c3c; flex-shrink: 0;
}
.query-toolbar .qt-group { display: flex; align-items: center; gap: 4px; }
.query-toolbar .qt-sep { width: 1px; height: 24px; background: #3c3c3c; margin: 0 4px; }
.query-toolbar label { font-size: 11px; color: #858585; white-space: nowrap; }
.query-toolbar select {
background: #3c3c3c; color: #d4d4d4; border: 1px solid #4a4a4a; border-radius: 3px;
padding: 3px 6px; font-size: 11px; outline: none; min-width: 100px;
}
.query-toolbar select:focus { border-color: #3794ff; }

/* Run button */
.btn-run {
display: inline-flex; align-items: center; gap: 5px;
background: #2ea043; color: #fff; border: none; border-radius: 3px;
padding: 5px 14px; font-size: 12px; font-weight: 600; cursor: pointer;
transition: background 0.15s;
}
.btn-run:hover { background: #3fb950; }
.btn-run svg { width: 12px; height: 12px; fill: currentColor; }

/* Small toolbar buttons */
.btn-stop {
display: inline-flex; align-items: center; gap: 5px;
background: #5a5a5a; color: #d4d4d4; border: none; border-radius: 3px;
padding: 5px 10px; font-size: 12px; cursor: pointer; transition: background 0.15s;
}
.btn-stop:hover { background: #6a6a6a; }
.btn-stop svg { width: 12px; height: 12px; fill: currentColor; }

/* Query Builder button */
.btn-qb {
display: inline-flex; align-items: center; gap: 5px;
background: #0e639c; color: #fff; border: none; border-radius: 3px;
padding: 5px 12px; font-size: 12px; font-weight: 500; cursor: pointer;
transition: background 0.15s;
}
.btn-qb:hover { background: #1177bb; }
.btn-qb svg { width: 14px; height: 14px; fill: currentColor; }

/* ── Split pane ── */
.split-container { display: flex; flex-direction: column; flex: 1; min-height: 0; }
.editor-pane { flex: 1; min-height: 120px; display: flex; flex-direction: column; overflow: hidden; }
.results-pane { min-height: 100px; display: flex; flex-direction: column; overflow: hidden; }

/* Drag handle */
.split-handle {
height: 5px; background: #3c3c3c; cursor: row-resize; flex-shrink: 0;
position: relative; transition: background 0.15s;
}
.split-handle:hover, .split-handle.dragging { background: #3794ff; }
.split-handle::after {
content: ''; position: absolute; left: 50%; top: 50%;
transform: translate(-50%, -50%); width: 30px; height: 2px;
background: #858585; border-radius: 1px;
}

/* ── CodeMirror overrides ── */
.editor-pane .CodeMirror {
flex: 1; height: auto; font-family: 'Consolas', 'Monaco', 'Courier New', monospace;
font-size: 13px; line-height: 1.5;
}
.editor-pane .CodeMirror-gutters { background: #212121; border-right: 1px solid #333; }
.editor-pane .CodeMirror-linenumber { color: #555; padding: 0 8px 0 4px; min-width: 36px; }
.editor-pane .CodeMirror-activeline-background { background: #2a2d2e !important; }
.editor-pane .CodeMirror-cursor { border-left-color: #d4d4d4 !important; }
.editor-pane .CodeMirror-selected { background: #264f78 !important; }
.editor-pane .CodeMirror-focused .CodeMirror-selected { background: #264f78 !important; }
.CodeMirror-hints {
background: #252526 !important; border: 1px solid #3c3c3c !important;
box-shadow: 0 4px 12px rgba(0,0,0,.5) !important; font-size: 12px !important;
font-family: 'Consolas', 'Monaco', monospace !important;
}
.CodeMirror-hint { color: #d4d4d4 !important; padding: 3px 8px !important; }
.CodeMirror-hint-active { background: #094771 !important; color: #fff !important; }

/* ── Result tabs ── */
.result-tabs {
display: flex; background: #252526; border-bottom: 1px solid #3c3c3c;
padding: 0 4px; gap: 0; flex-shrink: 0;
}
.result-tab {
padding: 6px 16px; font-size: 12px; color: #858585; cursor: pointer;
border: none; background: transparent; border-bottom: 2px solid transparent;
transition: all 0.15s; white-space: nowrap;
}
.result-tab:hover { color: #d4d4d4; }
.result-tab.active { color: #d4d4d4; border-bottom-color: #3794ff; background: #2d2d30; }
.result-content { flex: 1; overflow: auto; background: #1e1e1e; }
.result-content table { width: 100%; border-collapse: collapse; font-size: 12px; }
.result-content th {
background: #252526; color: #858585; font-weight: 500; padding: 5px 10px;
text-align: left; border-bottom: 1px solid #3c3c3c; border-right: 1px solid #3c3c3c;
position: sticky; top: 0; z-index: 1; white-space: nowrap;
}
.result-content td {
padding: 4px 10px; border-bottom: 1px solid #2a2a2a; border-right: 1px solid #2a2a2a;
white-space: nowrap; max-width: 300px; overflow: hidden; text-overflow: ellipsis; color: #d4d4d4;
}
.result-content td.null-val { color: #858585; font-style: italic; }
.result-content tr:hover td { background: #2a2d2e; }
.result-content th:last-child, .result-content td:last-child { border-right: none; }
.result-content th.row-num, .result-content td.row-num {
color: #858585; text-align: right; padding-right: 8px; width: 50px; background: #252526; font-size: 11px;
}
.messages-panel { padding: 12px 16px; font-size: 12px; line-height: 1.8; }
.messages-panel .msg-success { color: #4ec94e; }
.messages-panel .msg-error { color: #f14c4c; }
.messages-panel .msg-info { color: #858585; }
.messages-panel .msg-timestamp { color: #555; font-size: 11px; margin-right: 8px; }

/* ── Status bar ── */
.status-bar {
display: flex; align-items: center; gap: 16px; padding: 2px 12px;
background: #007acc; color: #fff; font-size: 11px; flex-shrink: 0; min-height: 22px;
}
.status-bar .status-item { display: flex; align-items: center; gap: 4px; }
.status-bar .status-sep { flex: 1; }

/* ===== Query Builder Modal ===== */
.qb-overlay {
display: none; position: fixed; inset: 0; background: rgba(0,0,0,.6); z-index: 9999;
align-items: center; justify-content: center;
}
.qb-overlay.open { display: flex; }
.qb-modal {
background: #252526; border: 1px solid #3c3c3c; border-radius: 6px;
width: 900px; max-width: 95vw; height: 600px; max-height: 85vh;
display: flex; flex-direction: column; box-shadow: 0 8px 32px rgba(0,0,0,.6);
}
.qb-header {
display: flex; align-items: center; justify-content: space-between;
padding: 8px 14px; background: #323233; border-bottom: 1px solid #3c3c3c;
border-radius: 6px 6px 0 0; flex-shrink: 0;
}
.qb-header h3 { font-size: 13px; font-weight: 600; color: #d4d4d4; margin: 0; }
.qb-close {
background: none; border: none; color: #858585; font-size: 18px; cursor: pointer;
padding: 2px 8px; border-radius: 3px;
}
.qb-close:hover { background: #3c3c3c; color: #fff; }
.qb-body { display: flex; flex: 1; min-height: 0; overflow: hidden; }

/* Left panel — table tree */
.qb-left {
width: 240px; border-right: 1px solid #3c3c3c; display: flex; flex-direction: column;
flex-shrink: 0; overflow: hidden;
}
.qb-left-header {
padding: 6px 10px; background: #2d2d30; border-bottom: 1px solid #3c3c3c;
display: flex; align-items: center; gap: 6px; flex-shrink: 0;
}
.qb-left-header select {
flex: 1; background: #3c3c3c; color: #d4d4d4; border: 1px solid #4a4a4a;
border-radius: 3px; padding: 3px 6px; font-size: 11px; outline: none;
}
.qb-left-header select:focus { border-color: #3794ff; }
.qb-tree { flex: 1; overflow-y: auto; padding: 4px 0; }
.qb-tree-item {
display: flex; align-items: center; padding: 3px 10px; cursor: pointer;
font-size: 12px; color: #d4d4d4; user-select: none;
}
.qb-tree-item:hover { background: #2a2d2e; }
.qb-tree-item.selected { background: #094771; color: #fff; }
.qb-tree-icon { margin-right: 6px; font-size: 11px; }
.qb-tree-loading { padding: 12px; color: #555; font-size: 12px; text-align: center; }

/* Right panel — builder */
.qb-right { flex: 1; display: flex; flex-direction: column; min-width: 0; overflow: hidden; }

/* Clause tabs */
.qb-tabs {
display: flex; background: #2d2d30; border-bottom: 1px solid #3c3c3c;
padding: 0 4px; gap: 0; flex-shrink: 0;
}
.qb-tab {
padding: 6px 14px; font-size: 12px; color: #858585; cursor: pointer;
border: none; background: transparent; border-bottom: 2px solid transparent;
transition: all 0.15s; white-space: nowrap;
}
.qb-tab:hover { color: #d4d4d4; }
.qb-tab.active { color: #d4d4d4; border-bottom-color: #3794ff; background: #323233; }

.qb-panel { display: none; flex: 1; overflow: auto; padding: 10px 14px; }
.qb-panel.active { display: block; }

/* Clause inputs */
.qb-field-row {
display: flex; align-items: center; gap: 6px; margin-bottom: 6px; flex-wrap: wrap;
}
.qb-field-row select, .qb-field-row input {
background: #3c3c3c; color: #d4d4d4; border: 1px solid #4a4a4a; border-radius: 3px;
padding: 4px 8px; font-size: 12px; outline: none;
}
.qb-field-row select:focus, .qb-field-row input:focus { border-color: #3794ff; }
.qb-add-row {
background: transparent; border: 1px dashed #4a4a4a; color: #858585; border-radius: 3px;
padding: 3px 10px; font-size: 11px; cursor: pointer; transition: all 0.15s;
}
.qb-add-row:hover { border-color: #858585; color: #d4d4d4; }
.qb-remove-row {
background: none; border: none; color: #f14c4c; cursor: pointer; font-size: 14px; padding: 2px 4px;
}

/* Column checkboxes */
.qb-col-list { list-style: none; padding: 0; margin: 0; }
.qb-col-list li {
display: flex; align-items: center; gap: 8px; padding: 3px 0; font-size: 12px; color: #d4d4d4;
}
.qb-col-list li label { cursor: pointer; display: flex; align-items: center; gap: 6px; }
.qb-col-type { color: #569cd6; font-size: 11px; }
.qb-col-key { color: #dcdcaa; font-size: 10px; }
.qb-select-all { font-size: 11px; color: #858585; cursor: pointer; margin-bottom: 6px; }
.qb-select-all:hover { color: #d4d4d4; }

/* Preview */
.qb-preview {
background: #1e1e1e; border: 1px solid #3c3c3c; border-radius: 3px;
padding: 10px 12px; font-family: 'Consolas', 'Monaco', monospace;
font-size: 12px; color: #d4d4d4; white-space: pre-wrap; min-height: 60px;
line-height: 1.5; overflow: auto; max-height: 200px;
}
.qb-preview .kw { color: #569cd6; font-weight: 500; }
.qb-preview .tbl { color: #4ec94e; }
.qb-preview .str { color: #ce9178; }

/* Footer */
.qb-footer {
display: flex; align-items: center; justify-content: flex-end; gap: 8px;
padding: 8px 14px; background: #323233; border-top: 1px solid #3c3c3c;
border-radius: 0 0 6px 6px; flex-shrink: 0;
}
.qb-footer .btn-build {
background: #0e639c; color: #fff; border: none; border-radius: 3px;
padding: 6px 18px; font-size: 12px; font-weight: 600; cursor: pointer;
}
.qb-footer .btn-build:hover { background: #1177bb; }
.qb-footer .btn-build-run {
background: #2ea043; color: #fff; border: none; border-radius: 3px;
padding: 6px 18px; font-size: 12px; font-weight: 600; cursor: pointer;
}
.qb-footer .btn-build-run:hover { background: #3fb950; }
.qb-footer .btn-cancel {
background: #3c3c3c; color: #d4d4d4; border: 1px solid #4a4a4a; border-radius: 3px;
padding: 6px 18px; font-size: 12px; cursor: pointer;
}
.qb-footer .btn-cancel:hover { background: #505050; }

/* Checkbox in table header */
.qb-chk-all { margin-right: 6px; }

.qb-hint { color: #555; font-size: 11px; margin-bottom: 8px; }
@endsection

@section('content')
<div class="sql-editor-wrapper" id="sql-editor-wrapper">
    {{-- Hidden form --}}
    <form id="sql-form" action="{{ route('sql.execute') }}" method="post" style="display:none;">
        @csrf
        <input type="hidden" name="database" id="form-database" value="{{ old('database', $database ?? '') }}">
        <input type="hidden" name="query" id="form-query" value="">
        <input type="hidden" name="limit" id="form-limit" value="{{ old('limit', $limit ?? 500) }}">
    </form>

    {{-- Query Toolbar --}}
    <div class="query-toolbar">
        <button type="button" class="btn-run" id="btn-run" title="Run Query (Ctrl+Enter)">
            <svg viewBox="0 0 24 24">
                <path d="M8 5v14l11-7z" />
            </svg>
            Run
        </button>
        <button type="button" class="btn-stop" id="btn-clear" title="Clear Editor">
            <svg viewBox="0 0 24 24">
                <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z" />
            </svg>
        </button>

        <div class="qt-sep"></div>

        {{-- Query Builder button --}}
        <button type="button" class="btn-qb" id="btn-query-builder" title="Open Query Builder">
            <svg viewBox="0 0 24 24">
                <path d="M22 9V7h-2V5a2 2 0 00-2-2H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-2h2v-2h-2v-2h2v-2h-2V9h2zM4 19V5h14v14H4zm2-6h4v-2H6v2zm0 4h4v-2H6v2zm0-8h10V7H6v2zm6 4h4v-2h-4v2z" />
            </svg>
            Query Builder
        </button>

        <div class="qt-sep"></div>

        <div class="qt-group">
            <label for="db-select">Database:</label>
            <select id="db-select">
                <option value="">-- all --</option>
                @foreach($databases ?? [] as $db)
                <option value="{{ $db }}" {{ old('database', $database ?? '') == $db ? 'selected' : '' }}>{{ $db }}</option>
                @endforeach
            </select>
        </div>

        <div class="qt-sep"></div>

        <div class="qt-group">
            <label for="limit-select">Limit:</label>
            @php $currentLimit = (int) old('limit', $limit ?? 500); @endphp
            <select id="limit-select">
                <option value="100" {{ $currentLimit == 100 ? 'selected' : '' }}>100</option>
                <option value="250" {{ $currentLimit == 250 ? 'selected' : '' }}>250</option>
                <option value="500" {{ $currentLimit == 500 ? 'selected' : '' }}>500</option>
                <option value="1000" {{ $currentLimit == 1000 ? 'selected' : '' }}>1,000</option>
            </select>
        </div>

        @if(isset($executionTime))
        <div class="qt-sep"></div>
        <div class="qt-group">
            <span style="color: #4ec94e; font-size: 11px;">⏱ {{ $executionTime }} ms</span>
        </div>
        @endif

        <div style="flex:1;"></div>

        <div class="qt-group">
            <span style="font-size:11px; color:#555;">Ctrl+Enter = Run &nbsp;|&nbsp; Ctrl+Space = Autocomplete</span>
        </div>
    </div>

    {{-- Split container --}}
    <div class="split-container" id="split-container">
        <div class="editor-pane" id="editor-pane">
            <textarea id="code-textarea" style="display:none;">{{ old('query', $query ?? '') }}</textarea>
        </div>
        <div class="split-handle" id="split-handle" title="Drag to resize"></div>
        <div class="results-pane" id="results-pane">
            <div class="result-tabs">
                <button class="result-tab active" data-tab="result" id="tab-result">
                    Result
                    @if(isset($results) && is_array($results) && !isset($results['affected']))
                    <span style="color:#858585; margin-left:4px;">({{ $rowCount ?? 0 }} rows)</span>
                    @endif
                </button>
                <button class="result-tab" data-tab="messages" id="tab-messages">
                    Messages
                    @if(isset($error) && $error)
                    <span style="color:#f14c4c; margin-left:4px;">●</span>
                    @endif
                </button>
            </div>
            <div class="result-content" id="panel-result">
                @if(isset($results))
                @if(is_array($results) && isset($results['affected']))
                <div class="messages-panel">
                    <div class="msg-success">✔ {{ $results['message'] ?? 'Query executed successfully.' }}</div>
                </div>
                @elseif(is_array($results) && count($results) > 0)
                @php $firstRow = $results[0] ?? []; $columns = is_array($firstRow) ? array_keys($firstRow) : []; @endphp
                <table>
                    <thead>
                        <tr>
                            <th class="row-num">#</th>@foreach($columns as $key)<th>{{ e($key) }}</th>@endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($results as $idx => $row)
                        <tr>
                            <td class="row-num">{{ $idx + 1 }}</td>
                            @foreach($columns as $col)
                            @php $val = is_array($row) ? ($row[$col] ?? null) : null; $str = $val === null ? 'NULL' : (is_scalar($val) ? (string) $val : '[Object]'); $str = mb_check_encoding($str, 'UTF-8') ? $str : '[Binary]'; @endphp
                            <td class="{{ $val === null ? 'null-val' : '' }}">{{ $val === null ? 'NULL' : e(mb_substr($str, 0, 500)) }}{{ mb_strlen($str) > 500 ? '…' : '' }}</td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <div class="messages-panel">
                    <div class="msg-info">No rows returned.</div>
                </div>
                @endif
                @else
                <div class="messages-panel">
                    <div class="msg-info">Run a query to see results here.</div>
                </div>
                @endif
            </div>
            <div class="result-content" id="panel-messages" style="display:none;">
                <div class="messages-panel">
                    @if(isset($executionTime))<div class="msg-info"><span class="msg-timestamp">[{{ now()->format('H:i:s') }}]</span> ⏱ Execution time: {{ $executionTime }} ms</div>@endif
                    @if(isset($error) && $error)
                    <div class="msg-error"><span class="msg-timestamp">[{{ now()->format('H:i:s') }}]</span> ✖ Error: {{ $error }}</div>
                    @elseif(isset($results))
                    @if(is_array($results) && isset($results['affected']))
                    <div class="msg-success"><span class="msg-timestamp">[{{ now()->format('H:i:s') }}]</span> ✔ {{ $results['message'] ?? 'Query executed successfully.' }}</div>
                    @elseif(is_array($results) && count($results) > 0)
                    <div class="msg-success"><span class="msg-timestamp">[{{ now()->format('H:i:s') }}]</span> ✔ Query returned {{ $rowCount ?? count($results) }} row(s).</div>
                    @if(!empty($resultsTruncated))<div class="msg-info"><span class="msg-timestamp">[{{ now()->format('H:i:s') }}]</span> ⚠ Results truncated to {{ number_format($limit ?? 500) }} rows.</div>@endif
                    @else
                    <div class="msg-info"><span class="msg-timestamp">[{{ now()->format('H:i:s') }}]</span> Query executed. No rows returned.</div>
                    @endif
                    @else
                    <div class="msg-info">No query has been executed yet.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Status Bar --}}
    <div class="status-bar">
        <div class="status-item"><span>🗄️</span><span id="status-db">{{ $database ?? 'No database selected' }}</span></div>
        <div class="status-item" id="status-pos" style="margin-left:12px;">Ln 1, Col 1</div>
        <div class="status-sep"></div>
        @if(isset($results) && is_array($results) && !isset($results['affected']))
        <div class="status-item">Rows: {{ $rowCount ?? 0 }}</div>
        @endif
        @if(isset($executionTime))
        <div class="status-item">Time: {{ $executionTime }} ms</div>
        @endif
        <div class="status-item">Limit: {{ $limit ?? 500 }}</div>
        <div class="status-item">SQL</div>
    </div>
</div>

{{-- ===== Query Builder Modal ===== --}}
<div class="qb-overlay" id="qb-overlay">
    <div class="qb-modal">
        <div class="qb-header">
            <h3>🔨 Query Builder</h3>
            <button class="qb-close" id="qb-close">&times;</button>
        </div>
        <div class="qb-body">
            {{-- Left: Table tree --}}
            <div class="qb-left">
                <div class="qb-left-header">
                    <select id="qb-db-select">
                        <option value="">-- Select Database --</option>
                        @foreach($databases ?? [] as $db)
                        <option value="{{ $db }}" {{ old('database', $database ?? '') == $db ? 'selected' : '' }}>{{ $db }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="qb-tree" id="qb-tree">
                    <div class="qb-tree-loading">Select a database to view tables</div>
                </div>
            </div>

            {{-- Right: Builder --}}
            <div class="qb-right">
                <div class="qb-tabs">
                    <button class="qb-tab active" data-qb-panel="qb-select">SELECT</button>
                    <button class="qb-tab" data-qb-panel="qb-from">FROM</button>
                    <button class="qb-tab" data-qb-panel="qb-where">WHERE</button>
                    <button class="qb-tab" data-qb-panel="qb-groupby">GROUP BY</button>
                    <button class="qb-tab" data-qb-panel="qb-orderby">ORDER BY</button>
                    <button class="qb-tab" data-qb-panel="qb-limit">LIMIT</button>
                    <button class="qb-tab" data-qb-panel="qb-preview-panel">Preview</button>
                </div>

                {{-- SELECT panel --}}
                <div class="qb-panel active" id="qb-select">
                    <div class="qb-hint">Select columns from the chosen table. Click a table in the left panel first.</div>
                    <div id="qb-select-content">
                        <div style="color:#555; font-size:12px;">No table selected. Click a table on the left to load columns.</div>
                    </div>
                </div>

                {{-- FROM panel --}}
                <div class="qb-panel" id="qb-from">
                    <div class="qb-hint">Tables to query from.</div>
                    <div id="qb-from-content">
                        <div style="color:#555; font-size:12px;">Click a table on the left to add it.</div>
                    </div>
                </div>

                {{-- WHERE panel --}}
                <div class="qb-panel" id="qb-where">
                    <div class="qb-hint">Add WHERE conditions to filter results.</div>
                    <div id="qb-where-rows"></div>
                    <button type="button" class="qb-add-row" id="qb-add-where" style="margin-top:6px;">+ Add Condition</button>
                </div>

                {{-- GROUP BY panel --}}
                <div class="qb-panel" id="qb-groupby">
                    <div class="qb-hint">Select columns to group by.</div>
                    <div id="qb-groupby-content">
                        <div style="color:#555; font-size:12px;">No table selected.</div>
                    </div>
                </div>

                {{-- ORDER BY panel --}}
                <div class="qb-panel" id="qb-orderby">
                    <div class="qb-hint">Add ORDER BY columns.</div>
                    <div id="qb-orderby-rows"></div>
                    <button type="button" class="qb-add-row" id="qb-add-orderby" style="margin-top:6px;">+ Add Column</button>
                </div>

                {{-- LIMIT panel --}}
                <div class="qb-panel" id="qb-limit">
                    <div class="qb-hint">Set LIMIT and OFFSET.</div>
                    <div class="qb-field-row">
                        <label style="font-size:12px; color:#858585; min-width:50px;">LIMIT:</label>
                        <input type="number" id="qb-limit-val" value="100" min="0" style="width:120px;">
                    </div>
                    <div class="qb-field-row" style="margin-top:8px;">
                        <label style="font-size:12px; color:#858585; min-width:50px;">OFFSET:</label>
                        <input type="number" id="qb-offset-val" value="0" min="0" style="width:120px;">
                    </div>
                </div>

                {{-- Preview panel --}}
                <div class="qb-panel" id="qb-preview-panel">
                    <div class="qb-hint">Generated SQL query preview.</div>
                    <div class="qb-preview" id="qb-preview-sql">Click "Build" to generate the SQL query.</div>
                </div>
            </div>
        </div>
        <div class="qb-footer">
            <button class="btn-build" id="qb-build">Build</button>
            <button class="btn-build-run" id="qb-build-run">Build and Run</button>
            <button class="btn-cancel" id="qb-cancel">Cancel</button>
        </div>
    </div>
</div>
@endsection

@section('extra_scripts')
<script>
    (function() {
        // ═══ CodeMirror Editor ═══
        var form = document.getElementById('sql-form');
        var btnRun = document.getElementById('btn-run');
        var btnClear = document.getElementById('btn-clear');
        var splitContainer = document.getElementById('split-container');
        var editorPane = document.getElementById('editor-pane');
        var resultsPane = document.getElementById('results-pane');
        var splitHandle = document.getElementById('split-handle');
        var statusPos = document.getElementById('status-pos');

        var contentPane = document.querySelector('.content-pane');
        if (contentPane) {
            contentPane.style.padding = '0';
            contentPane.style.overflow = 'hidden';
            contentPane.style.display = 'flex';
            contentPane.style.flexDirection = 'column';
        }

        var editor = CodeMirror(editorPane, {
            value: document.getElementById('code-textarea').value,
            mode: 'text/x-mysql',
            theme: 'material-darker',
            lineNumbers: true,
            matchBrackets: true,
            autoCloseBrackets: true,
            styleActiveLine: true,
            indentWithTabs: false,
            indentUnit: 4,
            tabSize: 4,
            lineWrapping: false,
            autofocus: true,
            extraKeys: {
                'Ctrl-Enter': function() {
                    runQuery();
                },
                'Cmd-Enter': function() {
                    runQuery();
                },
                'Ctrl-Space': 'autocomplete',
                'Ctrl-/': 'toggleComment',
                'Cmd-/': 'toggleComment'
            },
            hintOptions: {
                completeSingle: false
            }
        });

        editor.on('cursorActivity', function() {
            var pos = editor.getCursor();
            statusPos.textContent = 'Ln ' + (pos.line + 1) + ', Col ' + (pos.ch + 1);
        });
        editor.on('inputRead', function(cm, change) {
            if (change.text[0] && /[a-zA-Z_]/.test(change.text[0])) {
                var token = cm.getTokenAt(cm.getCursor());
                if (token.string.length >= 2) cm.showHint({
                    completeSingle: false
                });
            }
        });

        function renderTable(results, columns) {
            var html = '<table><thead><tr><th class="row-num">#</th>';
            columns.forEach(function(col) {
                var esc = document.createElement('div');
                esc.textContent = col;
                html += '<th>' + esc.innerHTML + '</th>';
            });
            html += '</tr></thead><tbody>';
            results.forEach(function(row, idx) {
                html += '<tr><td class="row-num">' + (idx + 1) + '</td>';
                columns.forEach(function(col) {
                    var val = row[col];
                    if (val === null || val === undefined) {
                        html += '<td class="null-val">NULL</td>';
                    } else {
                        var str = typeof val === 'object' ? '[Object]' : String(val);
                        var esc = document.createElement('div');
                        esc.textContent = str.substring(0, 500) + (str.length > 500 ? '…' : '');
                        html += '<td>' + esc.innerHTML + '</td>';
                    }
                });
                html += '</tr>';
            });
            html += '</tbody></table>';
            return html;
        }

        function runQuery() {
            var db = document.getElementById('db-select').value;
            var query = editor.getValue().trim();
            var limit = document.getElementById('limit-select').value;
            var token = document.querySelector('input[name="_token"]').value;

            if (!query) {
                document.getElementById('panel-result').innerHTML = '<div class="messages-panel"><div class="msg-info">Run a query to see results here.</div></div>';
                return;
            }

            // Show loading state
            document.getElementById('tab-result').click();
            document.getElementById('panel-result').innerHTML = '<div style="padding: 24px; text-align: center; color: #858585; font-size: 13px;"><svg style="animation: spin 1s linear infinite; width: 20px; height: 20px; fill: currentColor; margin-bottom: 8px;" viewBox="0 0 24 24"><path d="M12 2v4a8 8 0 0 1 0 16v4a12 12 0 0 0 0-24z" opacity=".3"/><path d="M12 2A10 10 0 0 0 2 12h4a6 6 0 0 1 6-6V2z"/></svg><br>Fetching Data...</div>';
            var msgPanel = document.getElementById('panel-messages');
            msgPanel.innerHTML = '<div class="messages-panel"><div class="msg-info">Executing query...</div></div>';

            var formData = new FormData();
            formData.append('_token', token);
            formData.append('database', db);
            formData.append('query', query);
            formData.append('limit', limit);

            fetch("{{ route('sql.execute') }}", {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    var resPanel = document.getElementById('panel-result');
                    var msgHtml = '<div class="messages-panel">';
                    var now = new Date().toLocaleTimeString('en-US', {
                        hour12: false
                    });

                    if (data.executionTime) {
                        msgHtml += '<div class="msg-info"><span class="msg-timestamp">[' + now + ']</span> ⏱ Execution time: ' + data.executionTime + ' ms</div>';
                    }

                    if (data.error) {
                        resPanel.innerHTML = '<div class="messages-panel"><div class="msg-info">Run a query to see results here.</div></div>';
                        msgHtml += '<div class="msg-error"><span class="msg-timestamp">[' + now + ']</span> ✖ Error: ' + data.error + '</div>';
                        document.getElementById('tab-messages').click();
                    } else if (data.results) {
                        if (data.results.affected) {
                            resPanel.innerHTML = '<div class="messages-panel"><div class="msg-success">✔ ' + (data.results.message || 'Query executed successfully.') + '</div></div>';
                            msgHtml += '<div class="msg-success"><span class="msg-timestamp">[' + now + ']</span> ✔ ' + (data.results.message || 'Query executed successfully.') + '</div>';
                        } else if (Array.isArray(data.results) && data.results.length > 0) {
                            var cols = Object.keys(data.results[0]);
                            resPanel.innerHTML = renderTable(data.results, cols);
                            msgHtml += '<div class="msg-success"><span class="msg-timestamp">[' + now + ']</span> ✔ Query returned ' + data.rowCount + ' row(s).</div>';
                            if (data.resultsTruncated) {
                                msgHtml += '<div class="msg-info"><span class="msg-timestamp">[' + now + ']</span> ⚠ Results truncated to ' + data.limit + ' rows.</div>';
                            }
                        } else {
                            resPanel.innerHTML = '<div class="messages-panel"><div class="msg-info">No rows returned.</div></div>';
                            msgHtml += '<div class="msg-info"><span class="msg-timestamp">[' + now + ']</span> Query executed. No rows returned.</div>';
                        }
                    } else {
                        resPanel.innerHTML = '<div class="messages-panel"><div class="msg-info">Run a query to see results here.</div></div>';
                        msgHtml += '<div class="msg-info">No query has been executed yet.</div>';
                    }

                    msgHtml += '</div>';
                    msgPanel.innerHTML = msgHtml;

                    // Update Status Bar
                    document.getElementById('status-db').textContent = db || 'No database selected';
                    var statusRows = data.results && !data.results.affected ? data.rowCount : 0;
                    var statusCards = document.querySelectorAll('.status-item');
                    if (statusCards[2]) statusCards[2].innerHTML = 'Rows: ' + statusRows;
                    if (statusCards[3] && data.executionTime) statusCards[3].innerHTML = 'Time: ' + data.executionTime + ' ms';
                })
                .catch(err => {
                    document.getElementById('panel-result').innerHTML = '<div class="messages-panel"><div class="msg-info">Run a query to see results here.</div></div>';
                    var now = new Date().toLocaleTimeString('en-US', {
                        hour12: false
                    });
                    document.getElementById('panel-messages').innerHTML = '<div class="messages-panel"><div class="msg-error"><span class="msg-timestamp">[' + now + ']</span> ✖ Network Error: ' + err.message + '</div></div>';
                    document.getElementById('tab-messages').click();
                });
        }
        btnRun.addEventListener('click', runQuery);
        btnClear.addEventListener('click', function() {
            editor.setValue('');
            editor.focus();
        });

        // Result tabs
        document.querySelectorAll('.result-tab').forEach(function(tab) {
            tab.addEventListener('click', function() {
                document.querySelectorAll('.result-tab').forEach(function(t) {
                    t.classList.remove('active');
                });
                this.classList.add('active');
                var t = this.getAttribute('data-tab');
                document.getElementById('panel-result').style.display = t === 'result' ? '' : 'none';
                document.getElementById('panel-messages').style.display = t === 'messages' ? '' : 'none';
            });
        });

        // Split handle drag
        var isDragging = false,
            startY = 0,
            startH = 0;
        splitHandle.addEventListener('mousedown', function(e) {
            isDragging = true;
            startY = e.clientY;
            startH = editorPane.offsetHeight;
            splitHandle.classList.add('dragging');
            document.body.style.cursor = 'row-resize';
            document.body.style.userSelect = 'none';
            e.preventDefault();
        });
        document.addEventListener('mousemove', function(e) {
            if (!isDragging) return;
            var ch = splitContainer.offsetHeight - splitHandle.offsetHeight;
            var nh = Math.max(80, Math.min(ch - 80, startH + (e.clientY - startY)));
            editorPane.style.flex = 'none';
            editorPane.style.height = nh + 'px';
            resultsPane.style.flex = '1';
            editor.refresh();
        });
        document.addEventListener('mouseup', function() {
            if (isDragging) {
                isDragging = false;
                splitHandle.classList.remove('dragging');
                document.body.style.cursor = '';
                document.body.style.userSelect = '';
                editor.refresh();
            }
        });
        requestAnimationFrame(function() {
            var ch = splitContainer.offsetHeight - splitHandle.offsetHeight;
            editorPane.style.flex = 'none';
            editorPane.style.height = Math.floor(ch * 0.30) + 'px';
            resultsPane.style.flex = '1';
            editor.refresh();
        });

        @if(isset($error) && $error)
        document.getElementById('tab-messages').click();
        @endif

        // ═══ Query Builder ═══
        var qbOverlay = document.getElementById('qb-overlay');
        var qbDbSelect = document.getElementById('qb-db-select');
        var qbTree = document.getElementById('qb-tree');
        var qbState = {
            db: '',
            table: '',
            columns: [], // [{name, type, key, nullable}]
            selectedCols: [], // column names
            selectAll: true,
            whereConds: [],
            orderCols: [],
            groupCols: [],
            limitVal: 100,
            offsetVal: 0,
            distinct: false
        };

        // Open / Close
        document.getElementById('btn-query-builder').addEventListener('click', function() {
            qbOverlay.classList.add('open');
            // Sync db from main selector
            var mainDb = document.getElementById('db-select').value;
            if (mainDb) {
                qbDbSelect.value = mainDb;
                loadTables(mainDb);
            }
        });

        function closeQB() {
            qbOverlay.classList.remove('open');
        }
        document.getElementById('qb-close').addEventListener('click', closeQB);
        document.getElementById('qb-cancel').addEventListener('click', closeQB);
        qbOverlay.addEventListener('click', function(e) {
            if (e.target === qbOverlay) closeQB();
        });

        // QB Tabs
        document.querySelectorAll('.qb-tab').forEach(function(tab) {
            tab.addEventListener('click', function() {
                document.querySelectorAll('.qb-tab').forEach(function(t) {
                    t.classList.remove('active');
                });
                document.querySelectorAll('.qb-panel').forEach(function(p) {
                    p.classList.remove('active');
                });
                this.classList.add('active');
                var p = document.getElementById(this.getAttribute('data-qb-panel'));
                if (p) p.classList.add('active');
            });
        });

        // Load tables when DB selected
        qbDbSelect.addEventListener('change', function() {
            var db = this.value;
            qbState.db = db;
            qbState.table = '';
            qbState.columns = [];
            qbState.selectedCols = [];
            if (!db) {
                qbTree.innerHTML = '<div class="qb-tree-loading">Select a database to view tables</div>';
                return;
            }
            loadTables(db);
        });

        function loadTables(db) {
            qbState.db = db;
            qbTree.innerHTML = '<div class="qb-tree-loading">Loading tables...</div>';
            fetch('/api/databases/' + encodeURIComponent(db) + '/tables')
                .then(function(r) {
                    return r.json();
                })
                .then(function(tables) {
                    if (tables.error) {
                        qbTree.innerHTML = '<div class="qb-tree-loading" style="color:#f14c4c;">Error: ' + tables.error + '</div>';
                        return;
                    }
                    var html = '';
                    tables.forEach(function(t) {
                        html += '<div class="qb-tree-item" data-table="' + t + '"><span class="qb-tree-icon">📋</span>' + t + '</div>';
                    });
                    qbTree.innerHTML = html || '<div class="qb-tree-loading">No tables found</div>';
                    // Click handler for table items
                    qbTree.querySelectorAll('.qb-tree-item').forEach(function(item) {
                        item.addEventListener('click', function() {
                            qbTree.querySelectorAll('.qb-tree-item').forEach(function(i) {
                                i.classList.remove('selected');
                            });
                            this.classList.add('selected');
                            selectTable(this.getAttribute('data-table'));
                        });
                    });
                })
                .catch(function() {
                    qbTree.innerHTML = '<div class="qb-tree-loading" style="color:#f14c4c;">Failed to load tables</div>';
                });
        }

        // Load columns when table selected
        function selectTable(table) {
            qbState.table = table;
            fetch('/api/databases/' + encodeURIComponent(qbState.db) + '/tables/' + encodeURIComponent(table) + '/columns')
                .then(function(r) {
                    return r.json();
                })
                .then(function(cols) {
                    if (cols.error) return;
                    qbState.columns = cols;
                    qbState.selectedCols = cols.map(function(c) {
                        return c.name;
                    });
                    qbState.selectAll = true;
                    renderSelectPanel();
                    renderFromPanel();
                    renderGroupByPanel();
                    renderWhereRows();
                    renderOrderByRows();
                });
        }

        // ── SELECT panel ──
        function renderSelectPanel() {
            var html = '<div style="margin-bottom:8px;"><label style="font-size:12px; color:#d4d4d4; cursor:pointer;"><input type="checkbox" id="qb-distinct" ' + (qbState.distinct ? 'checked' : '') + '> DISTINCT</label></div>';
            html += '<div class="qb-select-all" id="qb-toggle-all">' + (qbState.selectAll ? '☑ Deselect All' : '☐ Select All') + '</div>';
            html += '<ul class="qb-col-list">';
            qbState.columns.forEach(function(c) {
                var checked = qbState.selectedCols.indexOf(c.name) !== -1;
                html += '<li><label><input type="checkbox" data-col="' + c.name + '" class="qb-col-chk" ' + (checked ? 'checked' : '') + '> ';
                if (c.key === 'PRI') html += '<span class="qb-col-key">🔑</span> ';
                html += c.name + ' <span class="qb-col-type">' + c.type + '</span></label></li>';
            });
            html += '</ul>';
            document.getElementById('qb-select-content').innerHTML = html;

            // Events
            document.querySelectorAll('.qb-col-chk').forEach(function(chk) {
                chk.addEventListener('change', function() {
                    var col = this.getAttribute('data-col');
                    if (this.checked) {
                        if (qbState.selectedCols.indexOf(col) === -1) qbState.selectedCols.push(col);
                    } else {
                        qbState.selectedCols = qbState.selectedCols.filter(function(c) {
                            return c !== col;
                        });
                    }
                    qbState.selectAll = qbState.selectedCols.length === qbState.columns.length;
                    document.getElementById('qb-toggle-all').textContent = qbState.selectAll ? '☑ Deselect All' : '☐ Select All';
                });
            });
            document.getElementById('qb-toggle-all').addEventListener('click', function() {
                qbState.selectAll = !qbState.selectAll;
                qbState.selectedCols = qbState.selectAll ? qbState.columns.map(function(c) {
                    return c.name;
                }) : [];
                renderSelectPanel();
            });
            var dist = document.getElementById('qb-distinct');
            if (dist) dist.addEventListener('change', function() {
                qbState.distinct = this.checked;
            });
        }

        // ── FROM panel ──
        function renderFromPanel() {
            var html = '<div style="padding:6px 0; font-size:12px; color:#d4d4d4;">';
            html += '<span style="color:#569cd6; font-weight:500;">FROM</span> ';
            html += '<span style="color:#4ec94e;">`' + qbState.db + '`.`' + qbState.table + '`</span>';
            html += '</div>';
            document.getElementById('qb-from-content').innerHTML = html;
        }

        // ── WHERE panel ──
        function renderWhereRows() {
            var container = document.getElementById('qb-where-rows');
            container.innerHTML = '';
            if (qbState.whereConds.length === 0) {
                addWhereRow();
                return;
            }
            qbState.whereConds.forEach(function(cond, i) {
                addWhereRow(cond, i);
            });
        }

        function addWhereRow(cond, idx) {
            cond = cond || {
                col: '',
                op: '=',
                val: '',
                logic: 'AND'
            };
            if (idx === undefined) {
                idx = qbState.whereConds.length;
                qbState.whereConds.push(cond);
            }
            var container = document.getElementById('qb-where-rows');
            var row = document.createElement('div');
            row.className = 'qb-field-row';
            row.setAttribute('data-idx', idx);

            var logicHtml = idx > 0 ? '<select class="qb-w-logic" style="width:60px;"><option value="AND"' + (cond.logic === 'AND' ? ' selected' : '') + '>AND</option><option value="OR"' + (cond.logic === 'OR' ? ' selected' : '') + '>OR</option></select>' : '';

            var colOpts = '<option value="">-- Column --</option>';
            qbState.columns.forEach(function(c) {
                colOpts += '<option value="' + c.name + '"' + (cond.col === c.name ? ' selected' : '') + '>' + c.name + '</option>';
            });

            var ops = ['=', '!=', '>', '<', '>=', '<=', 'LIKE', 'NOT LIKE', 'IN', 'IS NULL', 'IS NOT NULL'];
            var opOpts = '';
            ops.forEach(function(o) {
                opOpts += '<option value="' + o + '"' + (cond.op === o ? ' selected' : '') + '>' + o + '</option>';
            });

            var disabled = (cond.op === 'IS NULL' || cond.op === 'IS NOT NULL') ? ' disabled' : '';

            row.innerHTML = logicHtml +
                '<select class="qb-w-col" style="min-width:120px;">' + colOpts + '</select>' +
                '<select class="qb-w-op" style="min-width:90px;">' + opOpts + '</select>' +
                '<input type="text" class="qb-w-val" value="' + (cond.val || '').replace(/"/g, '&quot;') + '" placeholder="Value" style="min-width:140px; flex:1;"' + disabled + '>' +
                '<button type="button" class="qb-remove-row" title="Remove">&times;</button>';
            container.appendChild(row);

            // Events
            var self = row;
            row.querySelector('.qb-w-col').addEventListener('change', function() {
                qbState.whereConds[idx].col = this.value;
            });
            row.querySelector('.qb-w-op').addEventListener('change', function() {
                qbState.whereConds[idx].op = this.value;
                var inp = self.querySelector('.qb-w-val');
                if (this.value === 'IS NULL' || this.value === 'IS NOT NULL') {
                    inp.disabled = true;
                    inp.value = '';
                } else {
                    inp.disabled = false;
                }
            });
            row.querySelector('.qb-w-val').addEventListener('input', function() {
                qbState.whereConds[idx].val = this.value;
            });
            if (row.querySelector('.qb-w-logic')) row.querySelector('.qb-w-logic').addEventListener('change', function() {
                qbState.whereConds[idx].logic = this.value;
            });
            row.querySelector('.qb-remove-row').addEventListener('click', function() {
                qbState.whereConds.splice(idx, 1);
                renderWhereRows();
            });
        }
        document.getElementById('qb-add-where').addEventListener('click', function() {
            addWhereRow();
        });

        // ── GROUP BY panel ──
        function renderGroupByPanel() {
            var html = '<ul class="qb-col-list">';
            qbState.columns.forEach(function(c) {
                var checked = qbState.groupCols.indexOf(c.name) !== -1;
                html += '<li><label><input type="checkbox" data-gcol="' + c.name + '" class="qb-gcol-chk" ' + (checked ? 'checked' : '') + '> ' + c.name + '</label></li>';
            });
            html += '</ul>';
            document.getElementById('qb-groupby-content').innerHTML = html;
            document.querySelectorAll('.qb-gcol-chk').forEach(function(chk) {
                chk.addEventListener('change', function() {
                    var col = this.getAttribute('data-gcol');
                    if (this.checked) {
                        if (qbState.groupCols.indexOf(col) === -1) qbState.groupCols.push(col);
                    } else {
                        qbState.groupCols = qbState.groupCols.filter(function(c) {
                            return c !== col;
                        });
                    }
                });
            });
        }

        // ── ORDER BY panel ──
        function renderOrderByRows() {
            var container = document.getElementById('qb-orderby-rows');
            container.innerHTML = '';
            if (qbState.orderCols.length === 0) {
                addOrderRow();
                return;
            }
            qbState.orderCols.forEach(function(o, i) {
                addOrderRow(o, i);
            });
        }

        function addOrderRow(order, idx) {
            order = order || {
                col: '',
                dir: 'ASC'
            };
            if (idx === undefined) {
                idx = qbState.orderCols.length;
                qbState.orderCols.push(order);
            }
            var container = document.getElementById('qb-orderby-rows');
            var row = document.createElement('div');
            row.className = 'qb-field-row';

            var colOpts = '<option value="">-- Column --</option>';
            qbState.columns.forEach(function(c) {
                colOpts += '<option value="' + c.name + '"' + (order.col === c.name ? ' selected' : '') + '>' + c.name + '</option>';
            });

            row.innerHTML =
                '<select class="qb-o-col" style="min-width:150px;">' + colOpts + '</select>' +
                '<select class="qb-o-dir" style="width:70px;"><option value="ASC"' + (order.dir === 'ASC' ? ' selected' : '') + '>ASC</option><option value="DESC"' + (order.dir === 'DESC' ? ' selected' : '') + '>DESC</option></select>' +
                '<button type="button" class="qb-remove-row" title="Remove">&times;</button>';
            container.appendChild(row);

            row.querySelector('.qb-o-col').addEventListener('change', function() {
                qbState.orderCols[idx].col = this.value;
            });
            row.querySelector('.qb-o-dir').addEventListener('change', function() {
                qbState.orderCols[idx].dir = this.value;
            });
            row.querySelector('.qb-remove-row').addEventListener('click', function() {
                qbState.orderCols.splice(idx, 1);
                renderOrderByRows();
            });
        }
        document.getElementById('qb-add-orderby').addEventListener('click', function() {
            addOrderRow();
        });

        // ── Build SQL ──
        function buildSQL() {
            if (!qbState.table) return '-- No table selected';

            var sql = 'SELECT';
            if (qbState.distinct) sql += ' DISTINCT';

            // Columns
            if (qbState.selectedCols.length === 0 || qbState.selectedCols.length === qbState.columns.length) {
                sql += ' *';
            } else {
                sql += '\n  ' + qbState.selectedCols.map(function(c) {
                    return '`' + c + '`';
                }).join(',\n  ');
            }

            // FROM
            sql += '\nFROM `' + qbState.table + '`';

            // WHERE
            var validWheres = qbState.whereConds.filter(function(w) {
                return w.col && (w.op === 'IS NULL' || w.op === 'IS NOT NULL' || w.val !== '');
            });
            if (validWheres.length > 0) {
                sql += '\nWHERE ';
                validWheres.forEach(function(w, i) {
                    if (i > 0) sql += ' ' + (w.logic || 'AND') + ' ';
                    sql += '`' + w.col + '`';
                    if (w.op === 'IS NULL' || w.op === 'IS NOT NULL') {
                        sql += ' ' + w.op;
                    } else if (w.op === 'IN') {
                        sql += ' IN (' + w.val + ')';
                    } else if (w.op === 'LIKE' || w.op === 'NOT LIKE') {
                        sql += ' ' + w.op + " '" + w.val.replace(/'/g, "\\'") + "'";
                    } else {
                        // Try numeric
                        var isNum = !isNaN(w.val) && w.val.trim() !== '';
                        sql += ' ' + w.op + ' ' + (isNum ? w.val : "'" + w.val.replace(/'/g, "\\'") + "'");
                    }
                });
            }

            // GROUP BY
            if (qbState.groupCols.length > 0) {
                sql += '\nGROUP BY ' + qbState.groupCols.map(function(c) {
                    return '`' + c + '`';
                }).join(', ');
            }

            // ORDER BY
            var validOrders = qbState.orderCols.filter(function(o) {
                return o.col;
            });
            if (validOrders.length > 0) {
                sql += '\nORDER BY ' + validOrders.map(function(o) {
                    return '`' + o.col + '` ' + o.dir;
                }).join(', ');
            }

            // LIMIT
            var lv = parseInt(document.getElementById('qb-limit-val').value, 10);
            var ov = parseInt(document.getElementById('qb-offset-val').value, 10);
            if (lv > 0) {
                sql += '\nLIMIT ' + lv;
                if (ov > 0) sql += ' OFFSET ' + ov;
            }

            return sql + ';';
        }

        function renderPreview() {
            var sql = buildSQL();
            // Syntax highlight keywords
            var highlighted = sql
                .replace(/\b(SELECT|DISTINCT|FROM|WHERE|AND|OR|GROUP BY|ORDER BY|LIMIT|OFFSET|IN|LIKE|NOT LIKE|NOT|IS NULL|IS NOT NULL|ASC|DESC)\b/g, '<span class="kw">$1</span>')
                .replace(/`([^`]+)`/g, '<span class="tbl">`$1`</span>')
                .replace(/'([^']*)'/g, '<span class="str">\'$1\'</span>');
            document.getElementById('qb-preview-sql').innerHTML = highlighted;
        }

        // Build button
        document.getElementById('qb-build').addEventListener('click', function() {
            var sql = buildSQL();
            editor.setValue(sql);
            // Set database
            if (qbState.db) document.getElementById('db-select').value = qbState.db;
            closeQB();
            editor.focus();
        });

        // Build and Run
        document.getElementById('qb-build-run').addEventListener('click', function() {
            var sql = buildSQL();
            editor.setValue(sql);
            if (qbState.db) document.getElementById('db-select').value = qbState.db;
            closeQB();
            runQuery();
        });

        // Auto-update preview when switching to preview tab
        document.querySelectorAll('.qb-tab').forEach(function(tab) {
            tab.addEventListener('click', function() {
                if (this.getAttribute('data-qb-panel') === 'qb-preview-panel') {
                    renderPreview();
                }
            });
        });

    })();
</script>
@endsection