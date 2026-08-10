<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if (Schema::hasTable('users')) {
    foreach (App\Models\User::all() as $u) {
        echo $u->id.' | '.$u->email.' | roles: '.implode(',', $u->getRoleNames()->toArray()).PHP_EOL;
    }
} else {
    echo "users table not found".PHP_EOL;
}