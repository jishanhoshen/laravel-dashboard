<?php

namespace Jishanhoshen\LaravelDashboard\Src\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\File;

class LaravelDashboardServiceProvider extends ServiceProvider
{
  protected $publishPaths = [
    'config' => 'config',
    'database/migrations' => 'database/migrations',
    'routes' => 'routes',
  ];

  public function boot()
  {
    foreach ($this->publishPaths as $source => $destination) {
      $sourcePath = __DIR__ . '/../../' . $source;

      if (File::exists($sourcePath)) {
        // Collect all files dynamically
        $files = File::allFiles($sourcePath);

        $publishArray = [];
        foreach ($files as $file) {
          $relative = str_replace($sourcePath . '/', '', $file->getPathname());

          if ($source === 'config') {
            $publishArray[$file->getPathname()] = config_path($relative);
          } elseif ($source === 'database/migrations') {
            $publishArray[$file->getPathname()] = database_path('migrations/' . $file->getFilename());
          } elseif ($source === 'routes') {
            $publishArray[$file->getPathname()] = base_path('routes/' . $file->getFilename());
          }
        }

        $this->publishes($publishArray, 'apiauth');
      }
    }

    // Load routes & migrations automatically
    $this->loadRoutesFrom(__DIR__ . '/../../routes/api.php');
    $this->loadMigrationsFrom(__DIR__ . '/../../database/migrations');
  }


}