<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class ProcessQueueOnceCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:process-queue-once-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process the queue once and then exit. This is useful for running a single worker process in environments where you want to control the lifecycle of the worker, such as in a containerized environment.';

    public function handle(): int
    {
        $retry_after_value = config('queue.connections.database.retry_after', 90);
        $retry_after       = is_numeric($retry_after_value) ? (int) $retry_after_value : 90;
        if ($retry_after <= 10) {
            $this->error('The database queue retry_after must exceed 10 seconds.');

            return self::FAILURE;
        }

        $worker_timeout_value = config('queue.worker_timeout', 60);
        $worker_timeout       = min(is_numeric($worker_timeout_value) ? (int) $worker_timeout_value : 60, $retry_after - 10);
        $this->info('Starting queue processing...');

        $exit_code = Artisan::call('queue:work', [
            '--stop-when-empty' => true,
            '--tries'           => 1,
            '--timeout'         => $worker_timeout,
            '--max-jobs'        => 1000, // Optional: Limit the number of jobs processed in one run to prevent long-running processes
            '--max-time'        => 10800, // Maximum total execution time (3 hours)
        ]);

        if ($exit_code === 0) {
            $this->info('Queue processing completed successfully.');
        } else {
            $this->error('Queue processing failed with exit code: ' . $exit_code);
        }

        return $exit_code;
    }
}
