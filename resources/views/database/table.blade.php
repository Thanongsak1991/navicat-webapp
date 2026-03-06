@extends('layouts.app')

@section('title', "{$table} - {$database}")
@section('tab_title', "{$table} <{$database}.tables>")

    @section('extra_styles')
    /* ── Table detail tabs ── */
    .detail-tabs {
    display: flex; gap: 0; border-bottom: 1px solid #3c3c3c; margin-bottom: 0; padding: 0 4px;
    background: #252526;
    }
    .detail-tab {
    padding: 7px 18px; font-size: 12px; color: #858585; cursor: pointer;
    border: none; background: transparent; border-bottom: 2px solid transparent;
    transition: all 0.15s; white-space: nowrap;
    }
    .detail-tab:hover { color: #d4d4d4; }
    .detail-tab.active { color: #d4d4d4; border-bottom-color: #3794ff; background: #2d2d30; }
    .detail-tab .tab-badge {
    display: inline-block; padding: 1px 6px; font-size: 10px; border-radius: 8px;
    background: #3c3c3c; color: #969696; margin-left: 6px;
    }
    .detail-panel { display: none; }
    .detail-panel.active { display: block; }

    /* ── Filter bar (Navicat-style) ── */
    .filter-bar {
    background: #2d2d30; border-bottom: 1px solid #3c3c3c; padding: 6px 10px;
    display: flex; align-items: center; gap: 6px; flex-wrap: wrap;
    }
    .filter-bar .filter-label { font-size: 11px; color: #858585; white-space: nowrap; }
    .filter-bar .filter-toggle {
    display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px;
    background: transparent; border: 1px solid #4a4a4a; border-radius: 3px;
    color: #d4d4d4; font-size: 11px; cursor: pointer; transition: all 0.15s;
    }
    .filter-bar .filter-toggle:hover { background: #3c3c3c; }
    .filter-bar .filter-toggle.active { background: #094771; border-color: #094771; color: #fff; }
    .filter-bar .filter-toggle svg { width: 12px; height: 12px; fill: currentColor; }

    /* Filter rows container */
    .filter-panel {
    background: #252526; border-bottom: 1px solid #3c3c3c; padding: 8px 10px;
    display: none;
    }
    .filter-panel.open { display: block; }

    .filter-row {
    display: flex; align-items: center; gap: 6px; margin-bottom: 6px; flex-wrap: wrap;
    }
    .filter-row:last-child { margin-bottom: 0; }
    .filter-row select, .filter-row input {
    background: #3c3c3c; color: #d4d4d4; border: 1px solid #4a4a4a; border-radius: 3px;
    padding: 4px 8px; font-size: 12px; outline: none;
    }
    .filter-row select:focus, .filter-row input:focus { border-color: #3794ff; }
    .filter-row .f-col { min-width: 140px; }
    .filter-row .f-op { min-width: 120px; }
    .filter-row .f-val { min-width: 180px; flex: 1; max-width: 300px; }
    .filter-row .f-remove {
    background: none; border: none; color: #f14c4c; cursor: pointer;
    font-size: 16px; padding: 2px 6px; border-radius: 3px; transition: background 0.15s;
    }
    .filter-row .f-remove:hover { background: rgba(241,76,76,0.15); }

    .filter-actions {
    display: flex; gap: 6px; margin-top: 8px; align-items: center;
    }
    .filter-actions .btn-apply {
    display: inline-flex; align-items: center; gap: 4px;
    background: #0e639c; color: #fff; border: none; border-radius: 3px;
    padding: 4px 14px; font-size: 12px; cursor: pointer; transition: background 0.15s;
    }
    .filter-actions .btn-apply:hover { background: #1177bb; }
    .filter-actions .btn-add {
    background: transparent; border: 1px dashed #4a4a4a; color: #858585; border-radius: 3px;
    padding: 4px 12px; font-size: 12px; cursor: pointer; transition: all 0.15s;
    }
    .filter-actions .btn-add:hover { border-color: #858585; color: #d4d4d4; }
    .filter-actions .btn-clear-filter {
    background: transparent; border: 1px solid #4a4a4a; color: #858585; border-radius: 3px;
    padding: 4px 12px; font-size: 12px; cursor: pointer; transition: all 0.15s;
    }
    .filter-actions .btn-clear-filter:hover { border-color: #858585; color: #d4d4d4; }

    .active-filter-badge {
    display: inline-block; padding: 1px 6px; font-size: 10px; border-radius: 8px;
    background: #094771; color: #fff; margin-left: 4px;
    }
    @endsection

    @section('content')
    <div style="margin-bottom: 12px; display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
        <span style="font-size: 13px; font-weight: 600; color: #d4d4d4;">📋 {{ $table }}</span>
        <span class="badge">{{ number_format($rowCount) }} rows</span>
        @if(!empty($activeFilters))
        <span class="badge" style="background:#094771; color:#fff;">Filtered: {{ number_format($filteredCount) }}</span>
        @endif
        <a href="{{ route('sql.index', ['database' => $database]) }}" class="btn btn-secondary" style="margin-left: auto;">New Query</a>
    </div>

    {{-- Tabs --}}
    <div class="detail-tabs">
        <button class="detail-tab active" data-panel="panel-data">
            Data
            <span class="tab-badge">{{ !empty($activeFilters) ? number_format($filteredCount) : number_format($rowCount) }}</span>
        </button>
        <button class="detail-tab" data-panel="panel-structure">
            Structure
            <span class="tab-badge">{{ count($columns) }}</span>
        </button>
    </div>

    {{-- Data Panel --}}
    <div class="detail-panel active" id="panel-data">
        {{-- Filter Bar --}}
        <div class="filter-bar">
            <button type="button" class="filter-toggle {{ !empty($activeFilters) ? 'active' : '' }}" id="filter-toggle" title="Toggle Filter">
                <svg viewBox="0 0 24 24">
                    <path d="M10 18h4v-2h-4v2zM3 6v2h18V6H3zm3 7h12v-2H6v2z" />
                </svg>
                Filter
                @if(!empty($activeFilters))
                <span class="active-filter-badge">{{ count($activeFilters) }}</span>
                @endif
            </button>
            @if(!empty($activeFilters))
            <span style="font-size:11px; color:#858585;">
                @foreach($activeFilters as $i => $f)
                <span style="color:#569cd6;">{{ $f['col'] }}</span>
                <span style="color:#d4d4d4;">{{ $f['op'] }}</span>
                @if(!in_array($f['op'], ['IS NULL', 'IS NOT NULL']))
                <span style="color:#ce9178;">'{{ $f['val'] }}'</span>
                @endif
                @if($i < count($activeFilters) - 1) <span style="color:#555;"> AND </span> @endif
            @endforeach
            </span>
            @endif
        </div>

        {{-- Filter Panel (expandable) --}}
        <form method="GET" action="{{ route('databases.table', [$database, $table]) }}" id="filter-form">
            <div class="filter-panel {{ !empty($activeFilters) ? 'open' : '' }}" id="filter-panel">
                <div id="filter-rows">
                    @if(!empty($activeFilters))
                    @foreach($activeFilters as $i => $f)
                    <div class="filter-row">
                        <select name="filter_col[]" class="f-col">
                            <option value="">-- Column --</option>
                            @foreach($columnNames as $cn)
                            <option value="{{ $cn }}" {{ $f['col'] == $cn ? 'selected' : '' }}>{{ $cn }}</option>
                            @endforeach
                        </select>
                        <select name="filter_op[]" class="f-op">
                            <option value="contains" {{ $f['op'] == 'contains' ? 'selected' : '' }}>contains</option>
                            <option value="not_contains" {{ $f['op'] == 'not_contains' ? 'selected' : '' }}>not contains</option>
                            <option value="=" {{ $f['op'] == '=' ? 'selected' : '' }}>=</option>
                            <option value="!=" {{ $f['op'] == '!=' ? 'selected' : '' }}>!=</option>
                            <option value=">" {{ $f['op'] == '>' ? 'selected' : '' }}>&gt;</option>
                            <option value="<" {{ $f['op'] == '<' ? 'selected' : '' }}>&lt;</option>
                            <option value=">=" {{ $f['op'] == '>=' ? 'selected' : '' }}>&gt;=</option>
                            <option value="<=" {{ $f['op'] == '<=' ? 'selected' : '' }}>&lt;=</option>
                            <option value="starts" {{ $f['op'] == 'starts' ? 'selected' : '' }}>starts with</option>
                            <option value="ends" {{ $f['op'] == 'ends' ? 'selected' : '' }}>ends with</option>
                            <option value="IS NULL" {{ $f['op'] == 'IS NULL' ? 'selected' : '' }}>IS NULL</option>
                            <option value="IS NOT NULL" {{ $f['op'] == 'IS NOT NULL' ? 'selected' : '' }}>IS NOT NULL</option>
                        </select>
                        <input type="text" name="filter_val[]" class="f-val" value="{{ $f['val'] }}" placeholder="Value"
                            {{ in_array($f['op'], ['IS NULL', 'IS NOT NULL']) ? 'disabled' : '' }}>
                        <button type="button" class="f-remove" title="Remove">&times;</button>
                    </div>
                    @endforeach
                    @else
                    <div class="filter-row">
                        <select name="filter_col[]" class="f-col">
                            <option value="">-- Column --</option>
                            @foreach($columnNames as $cn)
                            <option value="{{ $cn }}">{{ $cn }}</option>
                            @endforeach
                        </select>
                        <select name="filter_op[]" class="f-op">
                            <option value="contains">contains</option>
                            <option value="not_contains">not contains</option>
                            <option value="=">=</option>
                            <option value="!=">!=</option>
                            <option value=">">&gt;</option>
                            <option value="<">&lt;</option>
                            <option value=">=">&gt;=</option>
                            <option value="<=">&lt;=</option>
                            <option value="starts">starts with</option>
                            <option value="ends">ends with</option>
                            <option value="IS NULL">IS NULL</option>
                            <option value="IS NOT NULL">IS NOT NULL</option>
                        </select>
                        <input type="text" name="filter_val[]" class="f-val" placeholder="Value">
                        <button type="button" class="f-remove" title="Remove">&times;</button>
                    </div>
                    @endif
                </div>
                <div class="filter-actions">
                    <button type="submit" class="btn-apply">
                        <svg viewBox="0 0 24 24" style="width:12px;height:12px;fill:currentColor;">
                            <path d="M10 18h4v-2h-4v2zM3 6v2h18V6H3zm3 7h12v-2H6v2z" />
                        </svg>
                        Apply Filter
                    </button>
                    <button type="button" class="btn-add" id="btn-add-filter">+ Add Condition</button>
                    @if(!empty($activeFilters))
                    <a href="{{ route('databases.table', [$database, $table]) }}" class="btn-clear-filter">✕ Clear All</a>
                    @endif
                </div>
            </div>
        </form>

        <div class="card" style="border-top: none; border-radius: 0 0 4px 4px;">
            <div class="card-body sql-results" style="padding: 0; overflow-x: auto; max-height: calc(100vh - 300px);">
                <table>
                    <thead>
                        <tr>
                            <th style="width:40px; text-align:right; color:#555; padding-right:8px;">#</th>
                            @if($rows->isNotEmpty())
                            @foreach(array_keys((array) $rows->first()) as $key)
                            <th>{{ $key }}</th>
                            @endforeach
                            @else
                            <th>No data</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rows as $idx => $row)
                        <tr>
                            <td style="text-align:right; color:#555; padding-right:8px; font-size:11px; background:#252526;">{{ $idx + 1 }}</td>
                            @foreach((array) $row as $val)
                            @if($val === null)
                            <td style="color:#858585; font-style:italic;">NULL</td>
                            @else
                            <td>{{ e(substr((string)$val, 0, 200)) }}{{ strlen((string)$val) > 200 ? '…' : '' }}</td>
                            @endif
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @if($rows->isEmpty())
                <div style="padding:24px; text-align:center; color:#858585; font-size:12px;">
                    @if(!empty($activeFilters))
                    No rows match the current filter.
                    @else
                    No data in table.
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Structure Panel --}}
    <div class="detail-panel" id="panel-structure">
        <div class="card" style="border-top: none; border-radius: 0 0 4px 4px;">
            <div class="card-body" style="padding: 0; overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th style="width:40px; text-align:right; color:#555; padding-right:8px;">#</th>
                            <th>Field</th>
                            <th>Type</th>
                            <th>Null</th>
                            <th>Key</th>
                            <th>Default</th>
                            <th>Extra</th>
                            <th>Collation</th>
                            <th>Comment</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($columns as $idx => $col)
                        @php $c = (array) $col; @endphp
                        <tr>
                            <td style="text-align:right; color:#555; padding-right:8px; font-size:11px; background:#252526;">{{ $idx + 1 }}</td>
                            <td style="font-weight:500;">
                                @if(($c['Key'] ?? '') === 'PRI')🔑 @endif{{ $c['Field'] ?? $c['field'] ?? '-' }}
                            </td>
                            <td><span style="color:#569cd6;">{{ $c['Type'] ?? $c['type'] ?? '-' }}</span></td>
                            <td>
                                @if(($c['Null'] ?? $c['null'] ?? '') === 'YES')
                                <span style="color:#858585;">YES</span>
                                @else
                                <span style="color:#d4d4d4;">NO</span>
                                @endif
                            </td>
                            <td>
                                @php $key = $c['Key'] ?? $c['key'] ?? ''; @endphp
                                @if($key === 'PRI')<span style="color:#dcdcaa;">PRI</span>
                                @elseif($key === 'UNI')<span style="color:#4ec94e;">UNI</span>
                                @elseif($key === 'MUL')<span style="color:#569cd6;">MUL</span>
                                @else <span style="color:#555;">-</span>
                                @endif
                            </td>
                            <td style="color:#ce9178;">{{ $c['Default'] ?? $c['default'] ?? 'NULL' }}</td>
                            <td>
                                @php $extra = $c['Extra'] ?? $c['extra'] ?? ''; @endphp
                                @if($extra)<span style="color:#dcdcaa;">{{ $extra }}</span>@else <span style="color:#555;">-</span>@endif
                            </td>
                            <td style="color:#858585; font-size:11px;">{{ $c['Collation'] ?? $c['collation'] ?? '-' }}</td>
                            <td style="color:#858585; font-size:11px;">{{ $c['Comment'] ?? $c['comment'] ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @section('extra_scripts')
    <script>
        (function() {
            // Tab switching
            document.querySelectorAll('.detail-tab').forEach(function(tab) {
                tab.addEventListener('click', function() {
                    document.querySelectorAll('.detail-tab').forEach(function(t) {
                        t.classList.remove('active');
                    });
                    document.querySelectorAll('.detail-panel').forEach(function(p) {
                        p.classList.remove('active');
                    });
                    this.classList.add('active');
                    var panel = document.getElementById(this.getAttribute('data-panel'));
                    if (panel) panel.classList.add('active');
                });
            });

            // Filter toggle
            var filterToggle = document.getElementById('filter-toggle');
            var filterPanel = document.getElementById('filter-panel');
            filterToggle.addEventListener('click', function() {
                filterPanel.classList.toggle('open');
                this.classList.toggle('active');
            });

            // Column list for new rows
            var columnOptions = '';
            @if(isset($columnNames))
            columnOptions = '<option value="">-- Column --</option>';
            @foreach($columnNames as $cn)
            columnOptions += '<option value="{{ $cn }}">{{ $cn }}</option>';
            @endforeach
            @endif

            var opOptions = '<option value="contains">contains</option>' +
                '<option value="not_contains">not contains</option>' +
                '<option value="=">=</option>' +
                '<option value="!=">!=</option>' +
                '<option value=">">&gt;</option>' +
                '<option value="<">&lt;</option>' +
                '<option value=">=">&gt;=</option>' +
                '<option value="<=">&lt;=</option>' +
                '<option value="starts">starts with</option>' +
                '<option value="ends">ends with</option>' +
                '<option value="IS NULL">IS NULL</option>' +
                '<option value="IS NOT NULL">IS NOT NULL</option>';

            // Add filter row
            document.getElementById('btn-add-filter').addEventListener('click', function() {
                var row = document.createElement('div');
                row.className = 'filter-row';
                row.innerHTML =
                    '<select name="filter_col[]" class="f-col">' + columnOptions + '</select>' +
                    '<select name="filter_op[]" class="f-op">' + opOptions + '</select>' +
                    '<input type="text" name="filter_val[]" class="f-val" placeholder="Value">' +
                    '<button type="button" class="f-remove" title="Remove">&times;</button>';
                document.getElementById('filter-rows').appendChild(row);
                attachRowEvents(row);
            });

            function attachRowEvents(row) {
                row.querySelector('.f-remove').addEventListener('click', function() {
                    var rows = document.querySelectorAll('.filter-row');
                    if (rows.length > 1) {
                        row.remove();
                    } else {
                        // Reset instead of removing last row
                        row.querySelector('.f-col').selectedIndex = 0;
                        row.querySelector('.f-op').selectedIndex = 0;
                        row.querySelector('.f-val').value = '';
                        row.querySelector('.f-val').disabled = false;
                    }
                });
                // Disable value input for IS NULL / IS NOT NULL
                row.querySelector('.f-op').addEventListener('change', function() {
                    var val = this.value;
                    var input = row.querySelector('.f-val');
                    if (val === 'IS NULL' || val === 'IS NOT NULL') {
                        input.value = '';
                        input.disabled = true;
                    } else {
                        input.disabled = false;
                    }
                });
            }

            // Attach events to existing rows
            document.querySelectorAll('.filter-row').forEach(attachRowEvents);

            // --- NEW: AJAX Form Submission ---
            var filterForm = document.getElementById('filter-form');
            var resultsContainer = document.querySelector('.sql-results');

            function renderTable(rows, columns) {
                if (!rows || rows.length === 0) {
                    return '<div style="padding:24px; text-align:center; color:#858585; font-size:12px;">No rows match the current filter.</div>';
                }

                var html = '<table><thead><tr><th style="width:40px; text-align:right; color:#555; padding-right:8px;">#</th>';
                columns.forEach(function(col) {
                    var esc = document.createElement('div');
                    esc.textContent = col;
                    html += '<th>' + esc.innerHTML + '</th>';
                });
                html += '</tr></thead><tbody>';

                rows.forEach(function(row, idx) {
                    html += '<tr><td style="text-align:right; color:#555; padding-right:8px; font-size:11px; background:#252526;">' + (idx + 1) + '</td>';
                    columns.forEach(function(col) {
                        var val = row[col];
                        if (val === null || val === undefined) {
                            html += '<td style="color:#858585; font-style:italic;">NULL</td>';
                        } else {
                            var str = String(val);
                            var esc = document.createElement('div');
                            esc.textContent = str.substring(0, 200) + (str.length > 200 ? '…' : '');
                            html += '<td>' + esc.innerHTML + '</td>';
                        }
                    });
                    html += '</tr>';
                });
                html += '</tbody></table>';
                return html;
            }

            filterForm.addEventListener('submit', function(e) {
                e.preventDefault();

                // Show loading state
                resultsContainer.innerHTML = '<div style="padding: 24px; text-align: center; color: #858585; font-size: 13px;"><svg style="animation: spin 1s linear infinite; width: 20px; height: 20px; fill: currentColor; margin-bottom: 8px;" viewBox="0 0 24 24"><path d="M12 2v4a8 8 0 0 1 0 16v4a12 12 0 0 0 0-24z" opacity=".3"/><path d="M12 2A10 10 0 0 0 2 12h4a6 6 0 0 1 6-6V2z"/></svg><br>Fetching Data...</div>';

                var formData = new FormData(filterForm);

                // Clear query string from URL for clean copy/pasting if they want
                // Note: since this is a GET form, we could also update the URL bar, 
                // but AJAX makes that less necessary.
                var params = new URLSearchParams(formData).toString();

                fetch("{{ route('databases.table', [$database, $table]) }}?" + params, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.error) {
                            resultsContainer.innerHTML = '<div style="padding:24px; color:#f14c4c;">Error: ' + data.error + '</div>';
                            return;
                        }

                        // Render new HTML
                        resultsContainer.innerHTML = renderTable(data.rows, data.columns);

                        // Update Top Stats Badge
                        var statsBadge = document.querySelector('.bg-blue-900\\/50');
                        if (statsBadge) {
                            statsBadge.textContent = data.filteredCount + ' rows filtered (Total ' + data.rowCount + ' row(s))';
                        }

                        // Show the 'Clear All' button dynamically if there are filters
                        var isFiltered = false;
                        var cols = document.querySelectorAll('.f-col');
                        var vals = document.querySelectorAll('.f-val');
                        for (var i = 0; i < cols.length; i++) {
                            if (cols[i].value !== '' && (vals[i].value !== '' || vals[i].disabled)) {
                                isFiltered = true;
                                break;
                            }
                        }

                        var clearBtn = document.querySelector('.btn-clear-filter');
                        if (isFiltered && !clearBtn) {
                            var newClear = document.createElement('a');
                            newClear.href = "{{ route('databases.table', [$database, $table]) }}";
                            newClear.className = "btn-clear-filter";
                            newClear.textContent = "✕ Clear All";
                            document.querySelector('.filter-actions').appendChild(newClear);
                        } else if (!isFiltered && clearBtn) {
                            clearBtn.remove();
                        }
                    })
                    .catch(err => {
                        resultsContainer.innerHTML = '<div style="padding:24px; color:#f14c4c;">Network Error: ' + err.message + '</div>';
                    });
            });
            // --- END NEW ---
        })();
    </script>
    @endsection
    @endsection