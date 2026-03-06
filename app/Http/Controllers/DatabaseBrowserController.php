<?php

namespace App\Http\Controllers;

use App\Services\DatabaseConnectionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class DatabaseBrowserController extends Controller
{
    public function __construct(
        private DatabaseConnectionService $connectionService
    ) {}

    /**
     * Show connection form or redirect to dashboard if already connected.
     */
    public function index(): View|RedirectResponse
    {
        if ($this->connectionService->isConnected()) {
            return redirect()->route('databases.index');
        }
        return view('database.connect');
    }

    /**
     * Attempt to connect and store in session.
     */
    public function connect(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'host' => ['required', 'string', 'max:255'],
            'port' => ['required', 'string', 'max:10'],
            'username' => ['required', 'string', 'max:255'],
            'password' => ['nullable', 'string'],
            'database' => ['nullable', 'string', 'max:255'],
        ]);

        if (!$this->connectionService->testConnection(
            $validated['host'],
            $validated['port'],
            $validated['username'],
            $validated['password'] ?? '',
            $validated['database'] ?? null
        )) {
            return back()->withInput()->with('error', 'ไม่สามารถเชื่อมต่อฐานข้อมูลได้ กรุณาตรวจสอบ Host, Port, Username และ Password');
        }

        $this->connectionService->connect(
            $validated['host'],
            $validated['port'],
            $validated['username'],
            $validated['password'] ?? '',
            $validated['database'] ?? null
        );

        return redirect()->route('databases.index')->with('success', 'เชื่อมต่อสำเร็จ');
    }

    /**
     * Disconnect and clear session.
     */
    public function disconnect(): RedirectResponse
    {
        $this->connectionService->disconnect();
        return redirect()->route('home')->with('success', 'ตัดการเชื่อมต่อแล้ว');
    }

    /**
     * List all databases.
     */
    public function databases(): View|RedirectResponse
    {
        if (!$this->connectionService->isConnected()) {
            return redirect()->route('home');
        }

        try {
            $conn = $this->connectionService->connection();
            $databases = $conn->select('SHOW DATABASES');
            $list = array_map(fn($row) => array_values((array) $row)[0], $databases);
            $list = array_filter($list, fn($name) => !in_array($name, ['information_schema', 'performance_schema', 'sys'], true));

            return view('database.databases', ['databases' => $list]);
        } catch (\Throwable $e) {
            $this->connectionService->disconnect();
            return redirect()->route('home')->with('error', 'การเชื่อมต่อหลุด: ' . $e->getMessage());
        }
    }

    /**
     * List tables in a database.
     */
    public function tables(string $database): View|RedirectResponse
    {
        if (!$this->connectionService->isConnected()) {
            return redirect()->route('home');
        }

        try {
            $conn = $this->connectionService->connection();
            $conn->statement('USE `' . str_replace('`', '``', $database) . '`');

            $tables = $conn->select('SHOW TABLES');
            $tableNames = array_map(fn($row) => array_values((array) $row)[0], $tables);
            return view('database.tables', [
                'database' => $database,
                'tables' => $tableNames,
            ]);
        } catch (\Throwable $e) {
            return redirect()->route('databases.index')->with('error', $e->getMessage());
        }
    }

    /**
     * Show table structure and data.
     */
    public function table(Request $request, string $database, string $table): View|\Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
    {
        if (!$this->connectionService->isConnected()) {
            return redirect()->route('home');
        }

        try {
            $conn = $this->connectionService->connection();
            $safeDb = str_replace('`', '``', $database);
            $safeTable = str_replace('`', '``', $table);
            $conn->statement("USE `{$safeDb}`");

            $columns = $conn->select("SHOW FULL COLUMNS FROM `{$safeTable}`");
            $count = $conn->selectOne("SELECT COUNT(*) as c FROM `{$safeTable}`");

            // Build filtered query
            $query = $conn->table($table);

            // Collect column names for validation
            $columnNames = array_map(fn($col) => ((array) $col)['Field'] ?? ((array) $col)['field'] ?? '', $columns);

            // Parse filters (supports multiple)
            $filterCols = (array) $request->get('filter_col', []);
            $filterOps  = (array) $request->get('filter_op', []);
            $filterVals = (array) $request->get('filter_val', []);

            $activeFilters = [];
            foreach ($filterCols as $i => $col) {
                $op  = $filterOps[$i] ?? '=';
                $val = $filterVals[$i] ?? '';

                if (!$col || !in_array($col, $columnNames, true)) continue;

                $allowedOps = ['=', '!=', '>', '<', '>=', '<=', 'LIKE', 'NOT LIKE', 'IS NULL', 'IS NOT NULL', 'starts', 'ends', 'contains', 'not_contains'];
                if (!in_array($op, $allowedOps, true)) continue;

                $activeFilters[] = ['col' => $col, 'op' => $op, 'val' => $val];

                switch ($op) {
                    case 'IS NULL':
                        $query->whereNull($col);
                        break;
                    case 'IS NOT NULL':
                        $query->whereNotNull($col);
                        break;
                    case 'contains':
                        $query->where($col, 'LIKE', '%' . $val . '%');
                        break;
                    case 'not_contains':
                        $query->where($col, 'NOT LIKE', '%' . $val . '%');
                        break;
                    case 'starts':
                        $query->where($col, 'LIKE', $val . '%');
                        break;
                    case 'ends':
                        $query->where($col, 'LIKE', '%' . $val);
                        break;
                    default:
                        $query->where($col, $op, $val);
                        break;
                }
            }

            $filteredCount = (clone $query)->count();
            $rows = $query->limit(100)->get();

            if ($request->wantsJson()) {
                return response()->json([
                    'rowCount'      => $count->c ?? 0,
                    'filteredCount' => $filteredCount,
                    'rows'          => $rows,
                    'columns'       => $columnNames
                ]);
            }

            return view('database.table', [
                'database'      => $database,
                'table'         => $table,
                'columns'       => $columns,
                'columnNames'   => $columnNames,
                'rowCount'      => $count->c ?? 0,
                'filteredCount' => $filteredCount,
                'rows'          => $rows,
                'activeFilters' => $activeFilters,
            ]);
        } catch (\Throwable $e) {
            if ($request->wantsJson()) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
            return redirect()->route('databases.tables', $database)->with('error', $e->getMessage());
        }
    }

    /**
     * Run SQL and show results (page for form + results).
     */
    public function sql(Request $request): View|\Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
    {
        try {
            // Prevent memory exhaustion when running large SELECTs (results + view rendering)
            if ($request->isMethod('post') && trim((string) $request->get('query', '')) !== '') {
                @ini_set('memory_limit', '256M');
            }

            if (!$this->connectionService->isConnected()) {
                return redirect()->route('home');
            }

            $database = $request->get('database');
            $query = $request->get('query', '');
            $allowedLimits = [100, 250, 500, 1000];
            $limit = (int) $request->get('limit', 500);
            if (! in_array($limit, $allowedLimits, true)) {
                $limit = 500;
            }

            if ($database) {
                try {
                    $conn = $this->connectionService->connection();
                    $conn->statement('USE `' . str_replace('`', '``', $database) . '`');
                } catch (\Throwable $e) {
                    return redirect()->route('databases.index')->with('error', $e->getMessage());
                }
            }

            $results = null;
            $error = null;
            $resultsTruncated = false;
            $executionTime = null;
            $rowCount = 0;

            if ($request->isMethod('post') && trim($query) !== '') {
                $startTime = microtime(true);
                try {
                    $conn = $this->connectionService->connection();
                    if ($database) {
                        $conn->statement('USE `' . str_replace('`', '``', $database) . '`');
                    }

                    $statements = array_filter(
                        array_map('trim', explode(';', $query)),
                        fn($s) => $s !== ''
                    );

                    $lastResult = null;
                    foreach ($statements as $sql) {
                        if (stripos($sql, 'SELECT') === 0 || stripos($sql, 'SHOW') === 0 || stripos($sql, 'EXPLAIN') === 0 || stripos($sql, 'DESCRIBE') === 0) {
                            $sqlToRun = $sql;
                            if (preg_match('/\bLIMIT\s+\d+/i', $sql) === 0) {
                                $sqlToRun = rtrim(rtrim($sql), ';') . ' LIMIT ' . ($limit + 1);
                            }
                            $rows = $conn->select($sqlToRun);
                            if (is_array($rows) && count($rows) > $limit) {
                                $lastResult = array_slice($rows, 0, $limit);
                                $resultsTruncated = true;
                            } else {
                                $lastResult = $rows;
                            }
                        } else {
                            $conn->statement($sql);
                            $lastResult = ['affected' => true, 'message' => 'Query executed successfully.'];
                        }
                    }

                    // Normalize results for safe display (avoid binary/object in view)
                    if (is_array($lastResult) && ! isset($lastResult['affected'])) {
                        try {
                            $results = [];
                            foreach ($lastResult as $row) {
                                $arr = (array) $row;
                                foreach ($arr as $k => $v) {
                                    if ($v === null) {
                                        continue;
                                    }
                                    if (is_object($v) || is_array($v)) {
                                        $arr[$k] = '[Object]';
                                    } elseif (is_string($v) && ! mb_check_encoding($v, 'UTF-8')) {
                                        $arr[$k] = '[Binary data]';
                                    }
                                    // else keep scalar as-is
                                }
                                $results[] = $arr;
                            }
                            unset($lastResult); // free raw result set
                        } catch (\Throwable $e) {
                            $error = 'Error preparing results: ' . $e->getMessage();
                            $results = null;
                        }
                    } else {
                        $results = $lastResult;
                    }
                } catch (\Throwable $e) {
                    $error = $e->getMessage();
                }
                $executionTime = round((microtime(true) - $startTime) * 1000, 2);
                if (is_array($results) && !isset($results['affected'])) {
                    $rowCount = count($results);
                }
            }

            // --- NEW: Handle AJAX request ---
            if ($request->wantsJson()) {
                return response()->json([
                    'database'         => $database,
                    'query'            => $query,
                    'limit'            => $limit,
                    'results'          => $results,
                    'error'            => $error,
                    'resultsTruncated' => $resultsTruncated,
                    'executionTime'    => $executionTime,
                    'rowCount'         => $rowCount,
                ]);
            }
            // --- END NEW ---

            $databases = [];
            try {
                $conn = $this->connectionService->connection();
                $dbList = $conn->select('SHOW DATABASES');
                $databases = array_map(fn($row) => array_values((array) $row)[0], $dbList);
                $databases = array_values(array_filter($databases, fn($n) => !in_array($n, ['information_schema', 'performance_schema', 'sys'], true)));
            } catch (\Throwable $e) {
                $databases = [];
            }

            return view('database.sql', [
                'databases' => $databases,
                'database' => $database,
                'query' => $query,
                'limit' => $limit,
                'results' => $results,
                'resultsTruncated' => $resultsTruncated ?? false,
                'error' => $error,
                'executionTime' => $executionTime ?? null,
                'rowCount' => $rowCount ?? 0,
            ]);
        } catch (\Throwable $e) {
            report($e);
            logger()->error('SQL page error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            return redirect()->route('sql.index')->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * API: Get tables for a database (JSON).
     */
    public function apiTables(string $database): \Illuminate\Http\JsonResponse
    {
        try {
            if (!$this->connectionService->isConnected()) {
                return response()->json(['error' => 'Not connected'], 401);
            }
            $conn = $this->connectionService->connection();
            $conn->statement('USE `' . str_replace('`', '``', $database) . '`');
            $tables = $conn->select('SHOW TABLES');
            $names = array_map(fn($row) => array_values((array) $row)[0], $tables);
            return response()->json($names);
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * API: Get columns for a table (JSON).
     */
    public function apiColumns(string $database, string $table): \Illuminate\Http\JsonResponse
    {
        try {
            if (!$this->connectionService->isConnected()) {
                return response()->json(['error' => 'Not connected'], 401);
            }
            $conn = $this->connectionService->connection();
            $conn->statement('USE `' . str_replace('`', '``', $database) . '`');
            $columns = $conn->select('SHOW FULL COLUMNS FROM `' . str_replace('`', '``', $table) . '`');
            $result = array_map(function ($col) {
                $c = (array) $col;
                return [
                    'name'     => $c['Field'] ?? $c['field'] ?? '',
                    'type'     => $c['Type'] ?? $c['type'] ?? '',
                    'key'      => $c['Key'] ?? $c['key'] ?? '',
                    'nullable' => ($c['Null'] ?? $c['null'] ?? '') === 'YES',
                    'default'  => $c['Default'] ?? $c['default'] ?? null,
                ];
            }, $columns);
            return response()->json($result);
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
