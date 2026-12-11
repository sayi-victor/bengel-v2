<?php

namespace Database\Seeders;

use App\Models\Currency;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CurrencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // create ghana currency if not created
        $cedes = Currency::where("code", "GHS")->first();

        if (!$cedes) {
            $model = new Currency;
            $model->code = "GHS";
            $model->name = "Ghanaian Cedi";
            $model->minor_units = 2;
            $model->save();
        }
    }
}
