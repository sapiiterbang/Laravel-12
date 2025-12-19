<?php

namespace App\Livewire\Admin\Settings;

use App\Services\BackupService;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Symfony\Component\HttpFoundation\StreamedResponse;

#[Layout('admin.layouts.main')]
class Index extends Component
{
    // General Settings
    public string $nama_peternakan = '';
    public string $alamat = '';
    public string $telepon = '';

    // Notifications
    public bool $email_notifikasi = true;
    public bool $notif_stok_rendah = true;
    public bool $notif_transaksi_baru = true;

    // Security
    public bool $two_factor_auth = false;
    public int $session_timeout = 60;

    protected BackupService $backupService;

    public function boot(BackupService $backupService): void
    {
        $this->backupService = $backupService;
    }

    public function mount(): void
    {
        $this->loadSettings();
    }

    private function loadSettings(): void
    {
        $settings = DB::table('settings')->pluck('value', 'key');

        $this->nama_peternakan = $settings['nama_peternakan'] ?? 'GoatFarm';
        $this->alamat = $settings['alamat'] ?? '';
        $this->telepon = $settings['telepon'] ?? '';
        $this->email_notifikasi = (bool) ($settings['email_notifikasi'] ?? true);
        $this->notif_stok_rendah = (bool) ($settings['notif_stok_rendah'] ?? true);
        $this->notif_transaksi_baru = (bool) ($settings['notif_transaksi_baru'] ?? true);
        $this->two_factor_auth = (bool) ($settings['two_factor_auth'] ?? false);
        $this->session_timeout = (int) ($settings['session_timeout'] ?? 60);
    }

    private function saveSetting(string $key, $value): void
    {
        DB::table('settings')->updateOrInsert(
            ['key' => $key],
            ['value' => (string) $value, 'updated_at' => now()]
        );
    }

    public function saveGeneral(): void
    {
        $this->validate([
            'nama_peternakan' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:20',
        ]);

        $this->saveSetting('nama_peternakan', $this->nama_peternakan);
        $this->saveSetting('alamat', $this->alamat);
        $this->saveSetting('telepon', $this->telepon);

        session()->flash('success', 'Pengaturan umum berhasil disimpan!');
    }

    public function saveNotifications(): void
    {
        $this->saveSetting('email_notifikasi', $this->email_notifikasi ? '1' : '0');
        $this->saveSetting('notif_stok_rendah', $this->notif_stok_rendah ? '1' : '0');
        $this->saveSetting('notif_transaksi_baru', $this->notif_transaksi_baru ? '1' : '0');

        session()->flash('success', 'Pengaturan notifikasi berhasil disimpan!');
    }

    public function saveSecurity(): void
    {
        $this->saveSetting('two_factor_auth', $this->two_factor_auth ? '1' : '0');
        $this->saveSetting('session_timeout', $this->session_timeout);

        session()->flash('success', 'Pengaturan keamanan berhasil disimpan!');
    }

    public function createBackup(): ?StreamedResponse
    {
        $result = $this->backupService->createBackup();

        if ($result['success'] && $result['path']) {
            $path = $result['path'];
            $filename = $result['filename'];

            session()->flash('success', 'Backup berhasil dibuat: ' . $filename);

            return response()->streamDownload(function () use ($path) {
                readfile($path);
            }, $filename, [
                'Content-Type' => 'application/zip',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]);
        }

        session()->flash('error', $result['message']);
        return null;
    }

    public function downloadBackup(string $filename): ?StreamedResponse
    {
        $path = $this->backupService->getBackupPath($filename);
        
        if ($path === null) {
            session()->flash('error', 'File backup tidak ditemukan atau tidak valid');
            return null;
        }

        return response()->streamDownload(function () use ($path) {
            readfile($path);
        }, $filename, [
            'Content-Type' => 'application/zip',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function deleteBackup(string $filename): void
    {
        if ($this->backupService->deleteBackup($filename)) {
            session()->flash('success', 'Backup berhasil dihapus');
        } else {
            session()->flash('error', 'Gagal menghapus backup');
        }
    }

    public function render()
    {
        return view('livewire.admin.settings.index', [
            'backupFiles' => $this->backupService->getBackupFiles(),
        ]);
    }
}
