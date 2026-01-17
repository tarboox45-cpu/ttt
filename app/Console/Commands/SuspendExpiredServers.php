<?php

namespace App\Console\Commands;

use App\Models\Server;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SuspendExpiredServers extends Command
{
    protected $signature = 'servers:suspend-expired';

    protected $description = 'Suspend servers past their paid_until date and unsuspend when paid.';

    public function handle(): int
    {
        $now = now();

        Server::whereNotNull('paid_until')->chunk(50, function ($servers) use ($now) {
            foreach ($servers as $server) {
                try {
                    if ($server->paid_until->lessThan($now) && !$server->suspended) {
                        $server->suspend();
                    }

                    if ($server->paid_until->greaterThanOrEqualTo($now) && $server->suspended) {
                        $server->unSuspend();
                    }
                } catch (\Exception $exception) {
                    Log::error('Failed to update server suspension state', [
                        'server_id' => $server->id,
                        'error' => $exception->getMessage(),
                    ]);
                }
            }
        });

        return Command::SUCCESS;
    }
}
