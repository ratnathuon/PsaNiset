<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\Process\Process;
use Throwable;

#[Signature('dev:ready {--wait=15 : Maximum seconds to wait for readiness}')]
#[Description('Check that the Laravel dev server, Vite, database, queue connection, and queue worker are ready')]
class DevReady extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $waitSeconds = max(1, (int) $this->option('wait'));
        $deadline = microtime(true) + $waitSeconds;

        while (microtime(true) < $deadline) {
            $server = $this->serverReady();
            $vite = $this->portOpen('localhost', 5173);
            $database = $this->databaseReady();
            $queue = $this->queueReady();
            $queueWorker = $this->queueWorkerRunning();

            if ($server && $vite && $database && $queue && $queueWorker) {
                $this->info('READY: Laravel HTTP, Vite, database, queue connection, and queue worker are available.');

                return self::SUCCESS;
            }

            $this->line(sprintf(
                'Waiting... server=%s vite=%s database=%s queue=%s worker=%s',
                $server ? 'OK' : '--',
                $vite ? 'OK' : '--',
                $database ? 'OK' : '--',
                $queue ? 'OK' : '--',
                $queueWorker ? 'OK' : '--',
            ));
            usleep(500_000);
        }

        $this->error("NOT READY: The development environment did not become ready within {$waitSeconds} seconds.");
        $this->line('Run "php artisan dev --inline --timestamps" in a separate terminal and keep it running.');

        return self::FAILURE;
    }

    private function serverReady(): bool
    {
        try {
            return Http::timeout(2)->get(url('/up'))->successful();
        } catch (Throwable) {
            return false;
        }
    }

    private function portOpen(string $host, int $port): bool
    {
        $connection = @fsockopen($host, $port, $errorCode, $errorMessage, 1);

        if ($connection === false) {
            return false;
        }

        fclose($connection);

        return true;
    }

    private function databaseReady(): bool
    {
        try {
            DB::connection()->getPdo();

            return true;
        } catch (Throwable) {
            return false;
        }
    }

    private function queueReady(): bool
    {
        try {
            $connection = config('queue.default');

            if ($connection === 'sync') {
                return true;
            }

            if ($connection === 'database') {
                return Schema::hasTable('jobs');
            }

            return true;
        } catch (Throwable) {
            return false;
        }
    }

    private function queueWorkerRunning(): bool
    {
        if (PHP_OS_FAMILY === 'Windows') {
            $process = new Process([
                'powershell.exe',
                '-NoProfile',
                '-Command',
                "(Get-CimInstance Win32_Process | Where-Object { \$_.CommandLine -match 'queue:listen' }).Count",
            ]);
        } else {
            $process = new Process(['pgrep', '-f', 'php artisan queue:listen']);
        }

        $process->setTimeout(3)->run();

        if (! $process->isSuccessful()) {
            return false;
        }

        return (int) trim($process->getOutput()) > 0;
    }
}
