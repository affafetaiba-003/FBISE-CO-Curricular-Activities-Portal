<?php

use Illuminate\Support\Facades\Schedule;

// Publishes scheduled invitations, sends 2-day deadline reminders and
// notifies admins when deadlines pass. On the server, add one cron entry:
// * * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
Schedule::command('portal:process-deadlines')->everyFifteenMinutes()->withoutOverlapping();
