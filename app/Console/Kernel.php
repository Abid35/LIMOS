protected function schedule(Schedule $schedule)
{
    $schedule->command('shopify:fetch-orders')->everyFifteenMinutes()->withoutOverlapping();
}
'role' => \App\Http\Middleware\RoleMiddleware::class,
$schedule->command('shopify:fetch-orders')->everyFifteenMinutes()->withoutOverlapping();
