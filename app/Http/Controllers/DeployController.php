<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Artisan;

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
            'optimize-clear' => $this->runCommand('optimize:clear'),
            default => abort(404, 'Unknown deploy action.'),
        };

        return response($output, 200, ['Content-Type' => 'text/plain; charset=utf-8']);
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
