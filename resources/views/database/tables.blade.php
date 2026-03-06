@extends('layouts.app')

@section('title', "Tables - {$database}")
@section('tab_title', "{$database} › Tables")

@section('content')
<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; flex-wrap: wrap; gap: 8px;">
    <h2 style="font-size: 14px; font-weight: 600; color: #d4d4d4;">Tables <span id="table-count" style="font-weight:400; color:#858585; font-size:12px;">({{ count($tables) }})</span></h2>
    <a href="{{ route('sql.index', ['database' => $database]) }}" class="btn btn-secondary">New Query</a>
</div>

{{-- Search Box --}}
<div style="margin-bottom: 10px; position: relative;">
    <input
        type="text"
        id="table-search"
        class="form-control"
        placeholder="🔍 Search tables..."
        autocomplete="off"
        style="padding-left: 12px; padding-right: 32px; max-width: 360px; background: #3c3c3c; border: 1px solid #4a4a4a;">
    <button
        id="search-clear"
        type="button"
        style="position:absolute; top:50%; right:auto; left:332px; transform:translateY(-50%); background:none; border:none; color:#858585; cursor:pointer; font-size:14px; display:none; padding:4px;"
        title="Clear">&times;</button>
</div>

<div class="card">
    <div class="card-body" style="padding: 0;">
        <table>
            <thead>
                <tr>
                    <th style="width: 28px;"><input type="checkbox" disabled aria-label="Select"></th>
                    <th>Name</th>
                </tr>
            </thead>
            <tbody id="table-body">
                @forelse($tables as $name)
                <tr data-name="{{ strtolower($name) }}">
                    <td><input type="checkbox" aria-label="Select {{ $name }}"></td>
                    <td><a href="{{ route('databases.table', [$database, $name]) }}">{{ $name }}</a></td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" style="color: #858585; padding: 16px;">No tables</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div id="no-match" style="display:none; color:#858585; padding:16px; text-align:center; font-size:12px;">No matching tables found.</div>
    </div>
</div>

@section('extra_scripts')
<script>
    (function() {
        var input = document.getElementById('table-search');
        var clearBtn = document.getElementById('search-clear');
        var tbody = document.getElementById('table-body');
        var rows = tbody ? tbody.querySelectorAll('tr[data-name]') : [];
        var countEl = document.getElementById('table-count');
        var noMatch = document.getElementById('no-match');
        var total = rows.length;

        input.addEventListener('input', function() {
            var q = this.value.toLowerCase().trim();
            clearBtn.style.display = q ? 'block' : 'none';
            var visible = 0;
            rows.forEach(function(row) {
                var name = row.getAttribute('data-name');
                var match = !q || name.indexOf(q) !== -1;
                row.style.display = match ? '' : 'none';
                if (match) visible++;
            });
            countEl.textContent = '(' + visible + (q ? '/' + total : '') + ')';
            noMatch.style.display = (visible === 0 && total > 0) ? 'block' : 'none';
        });

        clearBtn.addEventListener('click', function() {
            input.value = '';
            input.dispatchEvent(new Event('input'));
            input.focus();
        });

        input.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                input.value = '';
                input.dispatchEvent(new Event('input'));
            }
        });
    })();
</script>
@endsection
@endsection