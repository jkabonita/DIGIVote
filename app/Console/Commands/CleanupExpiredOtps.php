<?php

namespace App\Console\Commands;

use App\Models\EnrollmentOtp;
use Illuminate\Console\Command;

class CleanupExpiredOtps extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'otp:cleanup {--days=7 : Delete OTPs older than this many days}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up expired and old OTP records from the database';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $days = (int) $this->option('days');
        $cutoffDate = now()->subDays($days);

        $deleted = EnrollmentOtp::query()
            ->where('created_at', '<', $cutoffDate)
            ->delete();

        $this->info("Deleted {$deleted} OTP records older than {$days} days.");

        // Also clean up expired but recent OTPs (older than 1 hour)
        $expiredDeleted = EnrollmentOtp::query()
            ->where('expires_at', '<', now()->subHour())
            ->whereNull('verified_at')
            ->delete();

        $this->info("Deleted {$expiredDeleted} expired unverified OTP records.");

        $remaining = EnrollmentOtp::query()->count();
        $this->info("Remaining OTP records: {$remaining}");

        return Command::SUCCESS;
    }
}
