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

    /**
     * @param  array<string, mixed>  $parameters
     */
    private function runCommand(string $command, array $parameters = []): string
    {
        $exitCode = Artisan::call($command, $parameters);

        return ">>> php artisan {$command} (exit: {$exitCode})\n".trim(Artisan::output())."\n";
    }
}
