<?php

namespace Geeb\LaravelStubs;

use Illuminate\Support\ServiceProvider;

class StubsServiceProvider extends ServiceProvider
{
 /**
  * Bootstrap any application services.
  */
 public function boot(): void
 {
  if ($this->app->runningInConsole()) {
   $this->registerStubPublishing();
   $this->registerCommands();
  }
 }

 /**
  * Register stub files untuk dipublish via `php artisan vendor:publish`.
  */
 protected function registerStubPublishing(): void
 {
  $this->publishes([
   __DIR__ . '/../stubs' => base_path('stubs'),
  ], 'geeb-stubs');
 }

 /**
  * Register custom artisan commands.
  */
 protected function registerCommands(): void
 {
  $this->commands([
   Commands\InstallCommand::class,
  ]);
 }
}
