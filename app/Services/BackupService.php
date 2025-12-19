<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class BackupService
{
    private string $backupPath;

    public function __construct()
    {
        $this->backupPath = storage_path('app/backup');
        if (!file_exists($this->backupPath)) {
            mkdir($this->backupPath, 0755, true);
        }
    }

    /**
     * Create a complete backup as ZIP file with JSON data and metadata.
     * 
     * @return array{success: bool, filename: string|null, message: string, path: string|null}
     */
    public function createBackup(): array
    {
        try {
            $timestamp = Carbon::now()->format('Y-m-d_His');
            $zipFilename = "backup_{$timestamp}.zip";
            $zipPath = $this->backupPath . '/' . $zipFilename;

            // Create ZIP archive
            $zip = new ZipArchive();
            if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new \Exception('Tidak dapat membuat file ZIP');
            }

            // Export all tables as JSON
            $databaseData = $this->exportDatabaseToArray();
            $zip->addFromString('database.json', json_encode($databaseData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

            // Create metadata
            $metadata = $this->generateMetadata($databaseData);
            $zip->addFromString('metadata.json', json_encode($metadata, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

            // Create restoration instructions
            $instructions = $this->generateInstructions();
            $zip->addFromString('README.txt', $instructions);

            $zip->close();

            // Validate the backup
            $validation = $this->validateBackup($zipPath);
            if (!$validation['valid']) {
                unlink($zipPath);
                throw new \Exception('Backup validation failed: ' . $validation['error']);
            }

            // Log the backup
            Log::info('Backup created successfully', [
                'filename' => $zipFilename,
                'size' => filesize($zipPath),
                'tables' => count($databaseData['tables']),
            ]);

            return [
                'success' => true,
                'filename' => $zipFilename,
                'message' => 'Backup berhasil dibuat',
                'path' => $zipPath,
            ];

        } catch (\Exception $e) {
            Log::error('Backup failed', ['error' => $e->getMessage()]);
            return [
                'success' => false,
                'filename' => null,
                'message' => 'Gagal membuat backup: ' . $e->getMessage(),
                'path' => null,
            ];
        }
    }

    /**
     * Export all important tables to array.
     */
    private function exportDatabaseToArray(): array
    {
        $tables = [
            'users' => DB::table('users')->select('id', 'name', 'email', 'role', 'created_at')->get()->toArray(),
            'ras' => DB::table('ras')->get()->toArray(),
            'estimasi_harga_jual' => DB::table('estimasi_harga_jual')->get()->toArray(),
            'kambing' => DB::table('kambing')->get()->toArray(),
            'penjualan_header' => DB::table('penjualan_header')->get()->toArray(),
            'penjualan_detail' => DB::table('penjualan_detail')->get()->toArray(),
            'settings' => DB::table('settings')->get()->toArray(),
        ];

        return [
            'version' => '1.0',
            'app_name' => config('app.name'),
            'created_at' => Carbon::now()->toIso8601String(),
            'tables' => $tables,
        ];
    }

    /**
     * Generate backup metadata.
     */
    private function generateMetadata(array $data): array
    {
        $recordCount = 0;
        foreach ($data['tables'] as $table => $records) {
            $recordCount += count($records);
        }

        return [
            'backup_version' => '1.0',
            'created_at' => $data['created_at'],
            'app_name' => $data['app_name'],
            'environment' => app()->environment(),
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'statistics' => [
                'total_tables' => count($data['tables']),
                'total_records' => $recordCount,
            ],
            'table_counts' => array_map(fn($records) => count($records), $data['tables']),
            'checksum' => md5(json_encode($data['tables'])),
        ];
    }

    /**
     * Generate restoration instructions.
     */
    private function generateInstructions(): string
    {
        return <<<EOT
===========================================
BACKUP DATA - GOATFARM MANAGEMENT SYSTEM
===========================================

Tanggal Backup: {$this->getCurrentDate()}

FILE DALAM BACKUP:
- database.json : Data lengkap dari database
- metadata.json : Informasi backup dan checksum
- README.txt    : File ini

CARA RESTORE:
1. Login sebagai Admin
2. Masuk ke menu Settings > Backup Data
3. Upload file backup ini
4. Klik tombol "Restore"

PENTING:
- Jangan edit file database.json secara manual
- Simpan backup ini di tempat yang aman
- Backup secara berkala untuk keamanan data

===========================================
EOT;
    }

    private function getCurrentDate(): string
    {
        return Carbon::now()->format('d F Y H:i:s');
    }

    /**
     * Validate backup integrity.
     */
    public function validateBackup(string $zipPath): array
    {
        try {
            if (!file_exists($zipPath)) {
                return ['valid' => false, 'error' => 'File tidak ditemukan'];
            }

            $zip = new ZipArchive();
            if ($zip->open($zipPath) !== true) {
                return ['valid' => false, 'error' => 'File ZIP corrupt'];
            }

            // Check required files
            $requiredFiles = ['database.json', 'metadata.json'];
            foreach ($requiredFiles as $file) {
                if ($zip->locateName($file) === false) {
                    $zip->close();
                    return ['valid' => false, 'error' => "File {$file} tidak ditemukan dalam backup"];
                }
            }

            // Validate JSON structure
            $databaseJson = $zip->getFromName('database.json');
            $database = json_decode($databaseJson, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                $zip->close();
                return ['valid' => false, 'error' => 'database.json tidak valid'];
            }

            if (!isset($database['tables']) || !is_array($database['tables'])) {
                $zip->close();
                return ['valid' => false, 'error' => 'Struktur backup tidak valid'];
            }

            $zip->close();
            return ['valid' => true, 'error' => null];

        } catch (\Exception $e) {
            return ['valid' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Get list of backup files.
     */
    public function getBackupFiles(): array
    {
        if (!file_exists($this->backupPath)) {
            return [];
        }

        $files = glob($this->backupPath . '/backup_*.zip');
        $backups = [];

        foreach ($files as $file) {
            $validation = $this->validateBackup($file);
            $backups[] = [
                'name' => basename($file),
                'size' => $this->formatFileSize(filesize($file)),
                'size_bytes' => filesize($file),
                'date' => date('Y-m-d H:i:s', filemtime($file)),
                'valid' => $validation['valid'],
            ];
        }

        // Sort by date descending
        usort($backups, fn($a, $b) => strcmp($b['date'], $a['date']));

        return $backups;
    }

    /**
     * Get backup file path securely.
     */
    public function getBackupPath(string $filename): ?string
    {
        // Security: validate filename to prevent directory traversal
        $filename = basename($filename);
        
        if (!preg_match('/^backup_\d{4}-\d{2}-\d{2}_\d{6}\.zip$/', $filename)) {
            return null;
        }

        $path = $this->backupPath . '/' . $filename;
        if (!file_exists($path)) {
            return null;
        }

        return $path;
    }

    /**
     * Delete a backup file securely.
     */
    public function deleteBackup(string $filename): bool
    {
        $path = $this->getBackupPath($filename);
        if ($path === null) {
            return false;
        }

        return unlink($path);
    }

    /**
     * Format file size for display.
     */
    private function formatFileSize(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return round($bytes / 1024, 2) . ' KB';
        }
        return $bytes . ' bytes';
    }
}
