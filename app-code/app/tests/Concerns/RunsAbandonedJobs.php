<?php

declare(strict_types=1);

namespace Tests\Concerns;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

trait RunsAbandonedJobs
{
    /**
     * A killed worker leaves its job reserved, with the attempt counted. The next worker takes it after `retry_after`.
     */
    private function runAbandonedJob(ShouldQueue $job): void
    {
        config(['queue.default' => 'database', 'queue.failed.driver' => 'null']);
        dispatch($job);
        DB::table('jobs')->update(['attempts' => 1, 'reserved_at' => now()->subHour()->getTimestamp()]);

        Artisan::call('queue:work', ['--stop-when-empty' => true, '--tries' => 1, '--memory' => 1024]);

        self::assertSame(0, DB::table('jobs')->count());
    }
}
