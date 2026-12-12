<?php

namespace App\Console\Commands;

use App\Models\Currency;
use App\Services\MoneyService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

#[Signature("app:migrate-payments-to-v2")]
#[Description("Migrates payments from legacy payments to payments version 2")]
class MigratePaymentsToV2Command extends Command
{
    /**
    * Execute the console command.
    */
    public function handle()
    {
        $cedes = Currency::where("code", "GHS")->first();

        if (! $cedes) {
            $this->error("Defined currency does not exist");
            return self::FAILURE;
        }

        $migrated = 0;
        $failed = [];

        DB::connection("legacy")
            ->table("payments")
            ->whereNull("migrated_at")
            ->chunkById(500, function ($payments) use ($cedes, &$migrated, &$failed) {
                $records = [];
                $legacyIds = [];

                foreach ($payments as $payment) {
                    $total = (float) $payment->amount1 + (float) $payment->amount2;

                    $records[] = [
                        "legacy_id"    => $payment->id,
                        "pid"          => $payment->pid,
                        "amount_minor" => MoneyService::toMinor($total, $cedes),
                        "method"       => $payment->method,
                        "description"  => $payment->description,
                        "currency_id"  => $cedes->id,
                        "paid_at"      => $payment->dtime ? Carbon::parse($payment->dtime) : null,
                        "reference"    => $payment->receipt_number,
                        "created_at"   => now(),
                        "updated_at"   => now(),
                    ];
                    $legacyIds[] = $payment->id;
                }

                DB::table("payments")->insertOrIgnore($records);

                // Only trust rows that are really in v2
                $landed = DB::table("payments")
                    ->whereIn("legacy_id", $legacyIds)
                    ->pluck("legacy_id")
                    ->all();

                if ($landed) {
                    DB::connection("legacy")->table("payments")
                        ->whereIn("id", $landed)
                        ->update(["migrated_at" => now()]);
                }

                $migrated += count($landed);
                $failed = array_merge($failed, array_diff($legacyIds, $landed));
            });

            $this->info("Migrated: {$migrated}");

        if ($failed) {
            $this->warn("Not migrated: " . count($failed) . " (first IDs: " . implode(",", array_slice($failed, 0, 20)) . ")");
            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
