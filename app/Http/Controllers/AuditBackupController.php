<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Controller Audit Trail (Log Aktivitas) & Backup Database untuk Superadmin.
 */
class AuditBackupController extends Controller
{
    /**
     * Tampilkan halaman monitoring Log Aktivitas dan utilitas Backup Database.
     */
    public function index(Request $request)
    {
        $query = LogAktivitas::with('user')->orderByDesc('waktu')->orderByDesc('id');

        if ($request->filled('user_id')) {
            $query->where('user_id', (int) $request->input('user_id'));
        }

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where('aksi', 'like', "%{$q}%");
        }

        if ($request->filled('dari')) {
            $query->whereDate('waktu', '>=', $request->input('dari'));
        }

        if ($request->filled('sampai')) {
            $query->whereDate('waktu', '<=', $request->input('sampai'));
        }

        $logs = $query->paginate(25)->withQueryString();
        $users = User::orderBy('name')->get(['id', 'name', 'username', 'role']);

        return view('audit-backup.index', compact('logs', 'users'));
    }

    /**
     * Hasilkan dan unduh file backup database (.sql) menggunakan koneksi PDO aktif.
     */
    public function backup()
    {
        $dbName = config('database.connections.' . config('database.default') . '.database');
        $pdo = DB::connection()->getPdo();

        $sql = "-- SIGAP BANSER Database Backup\n";
        $sql .= "-- Database: `{$dbName}`\n";
        $sql .= "-- Generated at: " . Carbon::now()->toDateTimeString() . "\n\n";
        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        $tables = $pdo->query('SHOW TABLES')->fetchAll(\PDO::FETCH_COLUMN);

        foreach ($tables as $table) {
            $createRow = $pdo->query("SHOW CREATE TABLE `{$table}`")->fetch(\PDO::FETCH_ASSOC);
            $createSql = $createRow['Create Table'] ?? array_values($createRow)[1] ?? '';

            $sql .= "DROP TABLE IF EXISTS `{$table}`;\n";
            $sql .= $createSql . ";\n\n";

            $rows = $pdo->query("SELECT * FROM `{$table}`")->fetchAll(\PDO::FETCH_ASSOC);
            if (!empty($rows)) {
                $columns = '`' . implode('`, `', array_keys($rows[0])) . '`';
                foreach (array_chunk($rows, 100) as $chunk) {
                    $valuesList = [];
                    foreach ($chunk as $row) {
                        $escaped = array_map(function ($val) use ($pdo) {
                            if ($val === null) {
                                return 'NULL';
                            }
                            return $pdo->quote((string) $val);
                        }, array_values($row));
                        $valuesList[] = '(' . implode(', ', $escaped) . ')';
                    }
                    $sql .= "INSERT INTO `{$table}` ({$columns}) VALUES\n" . implode(",\n", $valuesList) . ";\n";
                }
                $sql .= "\n";
            }
        }

        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

        LogAktivitas::create([
            'user_id' => Auth::id() ?? 1,
            'aksi'    => "Mengunduh backup database ({$dbName})",
            'waktu'   => Carbon::now(),
        ]);

        $filename = 'sigap_banser_backup_' . date('Ymd_His') . '.sql';

        return response($sql, 200, [
            'Content-Type'        => 'application/sql; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
