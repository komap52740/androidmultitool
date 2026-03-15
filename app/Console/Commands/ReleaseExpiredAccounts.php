<?php

namespace App\Console\Commands;

use App\Services\AccountAllocator;
use Illuminate\Console\Command;

class ReleaseExpiredAccounts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'accounts:release-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Освобождает просроченные выданные аккаунты';

    /**
     * Execute the console command.
     */
    public function handle(AccountAllocator $accountAllocator): int
    {
        $released = $accountAllocator->releaseExpiredAccountsFor();

        $this->info("Освобождено аккаунтов: {$released}");

        return self::SUCCESS;
    }
}
