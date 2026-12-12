<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command("app:migrate-payments-to-v2")
    ->everyMinute()
    ->withoutOverlapping();