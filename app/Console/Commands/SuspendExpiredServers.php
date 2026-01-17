<?php

namespace App\Console\Commands;

use App\Classes\PterodactylClient;
use App\Models\Server;
use App\Settings\PterodactylSettings;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SuspendExpiredServers extends Command
{
    protected $signature = 'servers:suspend-expired';
    protected $description = 'Suspend servers whose paid period has expired.';

    public function handle(): int
    {
        $ptero = new PterodactylClient(new PterodactylSettings());

        Server::whereNotNull('paid_until')
            ->where('paid_until', '<', now())
            ->whereNull('suspended')
            ->chunkById(50, function ($servers) use ($ptero) {
                foreach ($servers as $server) {
                    try {
                        $ptero->suspendServer($server);
                        $server->update(['suspended' => now()]);
                    } catch (Exception $exception) {
                        Log::error('Failed to suspend server', [
                            'server_id' => $server->id,
                            'error' => $exception->getMessage(),
                        ]);
                    }
                }
            });

        Server::whereNotNull('paid_until')
            ->where('paid_until', '>=', now())
            ->whereNotNull('suspended')
            ->chunkById(50, function ($servers) use ($ptero) {
                foreach ($servers as $server) {
                    try {
                        $ptero->unSuspendServer($server);
                        $ptero->powerAction($server, 'start');
                        $server->update(['suspended' => null]);
                    } catch (Exception $exception) {
                        Log::error('Failed to unsuspend server', [
                            'server_id' => $server->id,
                            'error' => $exception->getMessage(),
                        ]);
                    }
                }
            });

        return Command::SUCCESS;
    }
}
