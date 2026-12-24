<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class DeployController extends Controller
{
    public function __invoke(Request $request, string $action): Response
    {
        $expectedToken = (string) config('app.deploy_token', '');

        if (strlen($expectedToken) < 16) {
            abort(404);
        }

        $providedToken = (string) $request->query('token', '');
        if ($providedToken === '' || ! hash_equals($expectedToken, $providedToken)) {
            abort(403, 'Invalid deploy token.');
        }

        $output = match ($action) {
            'migrate' => $this->runCommand('migrate', ['--force' => true]),
            'seed' => $this->runCommand('db:seed', ['--force' => true]),
            'migrate-seed' => $this->runCommand('migrate', ['--force' => true])
                ."\n"
                .$this->runCommand('db:seed', ['--force' => true]),
            'storage-link' => $this->runCommand('storage:link'),
            'fix-storage' => $this->fixStorage(),
            'upload-check' => $this->uploadCheck(),
            'optimize-clear' => $this->runCommand('optimize:clear'),
            default => abort(404, 'Unknown deploy action.'),
        };

        return response($output, 200, ['Content-Type' => 'text/plain; charset=utf-8']);
    }

    private function fixStorage(): string
    {
        $dirs = [
            'products',
            'products/gallery',
            'categories',
            'banners',
            'brands',
            'drivers',
            'settings',
            'livewire-tmp',
        ];

        $log = ">>> Ensuring storage/app/public directories exist...\n";
        foreach ($dirs as $dir) {
            $path = storage_path('app/public/'.$dir);
            if (! File::exists($path)) {
                File::makeDirectory($path, 0755, true, true);
                $log .= "Created: {$dir}\n";
            } else {
                @chmod($path, 0755);
                $log .= "OK: {$dir}\n";
            }
        }

        $privateTmp = storage_path('app/private/livewire-tmp');
        if (! File::exists($privateTmp)) {
            File::makeDirectory($privateTmp, 0755, true, true);
        }

        return $log."\n".$this->runCommand('storage:link')."\n".$this->runCommand('optimize:clear');
    }

    private function uploadCheck(): string
    {
        $lines = [
            '=== PHP UPLOAD CONFIG ===',
            'PHP Version: '.PHP_VERSION,
            'file_uploads: '.ini_get('file_uploads'),
            'upload_max_filesize: '.ini_get('upload_max_filesize'),
            'post_max_size: '.ini_get('post_max_size'),
            'memory_limit: '.ini_get('memory_limit'),
            'max_execution_time: '.ini_get('max_execution_time'),
            'upload_tmp_dir: '.(ini_get('upload_tmp_dir') ?: sys_get_temp_dir()),
            'sys_temp_writable: '.(is_writable(sys_get_temp_dir()) ? 'YES' : 'NO'),
            'ext_fileinfo: '.(extension_loaded('fileinfo') ? 'YES' : 'NO'),
            'ext_gd: '.(extension_loaded('gd') ? 'YES' : 'NO'),
            '',
            '=== APP & LIVEWIRE CONFIG ===',
            'APP_ENV: '.config('app.env'),
            'APP_URL: '.config('app.url'),
            'FILESYSTEM_DISK: '.config('filesystems.default'),
            'livewire.tmp.disk: '.(config('livewire.temporary_file_upload.disk') ?? 'null'),
            'livewire.tmp.dir: '.(config('livewire.temporary_file_upload.directory') ?? 'null'),
            '',
            '=== STORAGE DIRECTORIES ===',
        ];

        $paths = [
            'storage/app/public',
            'storage/app/public/livewire-tmp',
            'storage/app/public/products',
            'storage/app/public/categories',
            'storage/app/public/banners',
            'storage/app/public/settings',
            'storage/app/public/drivers',
            'storage/app/private/livewire-tmp',
            'public/storage',
        ];

        foreach ($paths as $rel) {
            $full = base_path($rel);
            $exists = file_exists($full);
            $isLink = is_link($full);
            $writable = $exists && is_writable($full);
            $target = $isLink ? ' -> '.@readlink($full) : '';
            $lines[] = sprintf('%s: exists=%s writable=%s link=%s%s', $rel, $exists ? 'YES' : 'NO', $writable ? 'YES' : 'NO', $isLink ? 'YES' : 'NO', $target);
        }

        $logFile = storage_path('logs/laravel.log');
        $lines[] = '';
        $lines[] = '=== LATEST ERROR HEADLINES ===';
        if (is_file($logFile)) {
            $content = @file($logFile) ?: [];
            $errorLines = array_values(array_filter(
                $content,
                fn (string $l): bool => str_contains($l, '.ERROR:') || str_contains($l, '.CRITICAL:'),
            ));
            foreach (array_slice($errorLines, -8) as $errLine) {
                $lines[] = mb_substr(trim($errLine), 0, 260);
            }
            if ($errorLines === []) {
                $lines[] = '(no ERROR lines found)';
            }
        } else {
            $lines[] = '(no laravel.log found)';
        }

        return implode("\n", $lines);
    }

    /**
     * @param  array<string, mixed>  $parameters
     */
    private function runCommand(string $command, array $parameters = []): string
    {
        $exitCode = Artisan::call($command, $parameters);

        return ">>> php artisan {$command} (exit: {$exitCode})\n".trim(Artisan::output())."\n";
    }
}
