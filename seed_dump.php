<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
echo "Modules: ".App\Models\Module::count()."\n";
foreach (App\Models\Module::orderBy('id')->pluck('module_name') as $name) {
    echo $name."\n";
}
echo "---\n";
foreach (App\Models\Permission::with('module')->orderBy('module_id')->orderBy('id')->get() as $permission) {
    echo $permission->module->module_name.' => '.$permission->permission_name."\n";
}
