<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

#[Signature('package:create {vendor} {name}')]
#[Description('Create a new Laravel package in packages folder')]
class CreatePackage extends Command
{
    public function handle()
    {
        $vendor = $this->argument('vendor');
        $name = $this->argument('name');

        $basePath = base_path("packages/$vendor/$name");

        $this->info("Creating package/module at: $basePath");

        // Folders
        $folders = [
            "$basePath/src/Controllers",
            "$basePath/src/Models",
            "$basePath/src/Services",
            "$basePath/src/Contracts",
            "$basePath/src/Providers",
            "$basePath/src/Events",
            "$basePath/src/Listeners",
            "$basePath/src/Policies",
            "$basePath/routes",
            "$basePath/config",
            "$basePath/database/migrations",
            "$basePath/database/seeders",
            "$basePath/database/factories",
            "$basePath/resources/views",
            "$basePath/resources/lang",
        ];

        foreach ($folders as $folder) {
            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0777, true);
                $this->info("Created folder: $folder");
            } else {
                $this->warn("Folder already exists: $folder");
            }
        }

        // Files
        $files = [
            "$basePath/src/Controllers/ExampleController.php",
            "$basePath/src/Models/Example.php",
            "$basePath/src/Services/ExampleService.php",
            "$basePath/src/Contracts/ExampleContract.php",
            "$basePath/src/Providers/ModuleServiceProvider.php",
            "$basePath/routes/web.php",
            "$basePath/routes/api.php",
            "$basePath/config/module.php",
            "$basePath/composer.json",
            "$basePath/README.md",
        ];

        foreach ($files as $file) {
            if (!File::exists($file)) {
                File::put($file, "<?php\n\n// Stub file: $file\n");
                $this->info("Created file: $file");
            } else {
                $this->warn("File already exists: $file");
            }
        }

        $this->info("✅ Package/module $vendor/$name created successfully in packages folder!");
        return 0;
    }
}
