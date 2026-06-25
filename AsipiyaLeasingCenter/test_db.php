<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$settings = \App\Models\AppSettings::first();
echo "Mon: " . $settings->collection_status_monday . "\n";
echo "Tue: " . $settings->collection_status_tuesday . "\n";
echo "Wed: " . $settings->collection_status_wednesday . "\n";
echo "Thu: " . $settings->collection_status_thursday . "\n";
echo "Fri: " . $settings->collection_status_friday . "\n";
echo "Sat: " . $settings->collection_status_saturday . "\n";
echo "Sun: " . $settings->collection_status_sunday . "\n";
