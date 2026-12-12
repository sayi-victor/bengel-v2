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

        DB::connection("legacy")
            ->table("payments")
            ->whereNull("migrated_at")
            ->orderBy("id")
            ->chunkById(500, function ($payments) use ($cedes) {
                $records = [];
                $legacyIds = [];

                foreach ($payments as $payment) {
                    $total = (float) $payment->amount1 + (float) $payment->amount2;

                    $records[] = [
                        "legacy_id" => $payment->id,
                        "pid" => $payment->pid,
                        "amount_minor" => MoneyService::toMinor($total, $cedes),
                        "method" => $payment->method,
                        "description" => $payment->description,
                        "currency_id" => $cedes->id,
                        "paid_at" => $payment->dtime ? Carbon::parse($payment->dtime) : null,
                        "reference" => $payment->receipt_number,
                        "created_at" => now(),
                        "updated_at" => now()
                ];

                $legacyIds[] = $payment->id;
            }

            if ($records) {
                DB::table("payments")->insertOrIgnore($records);

                 // Mark legacy records as migrated
                DB::connection("legacy")
                    ->table("payments")
                    ->whereIn("id", $legacyIds)
                    ->update([
                        "migrated_at" => now(),
                    ]);
            }
        });

        $this->info("Payments copied successfully.");

        return self::SUCCESS;
    }
}
