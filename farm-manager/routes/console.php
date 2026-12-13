<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('reminders:vaccinations')->dailyAt('07:00');
