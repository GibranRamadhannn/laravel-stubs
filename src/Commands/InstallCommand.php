<?php

namespace Geeb\LaravelStubs\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;

class InstallCommand extends Command
{
 /**
  * The name and signature of the console command.
  */
 protected $signature = 'geeb:stubs-install {--force : Overwrite existing stubs without confirmation}';

 /**
  * The console command description.
  */
 protected $description = 'Install Geeb custom stubs into your Laravel project';

 /**
  * Execute the console command.
  */
 public function handle(Filesystem $files): int
 {
  $stubsSource = __DIR__ . '/../../stubs';
  $stubsTarget = base_path('stubs');

  // Wajib jalankan php artisan stub:publish terlebih dahulu
  if (! $files->isDirectory($stubsTarget)) {
   $this->components->error('Folder stubs/ tidak ditemukan di root project Anda.');
   $this->components->warn('Jalankan perintah berikut terlebih dahulu, lalu ulangi instalasi:');
   $this->newLine();
   $this->line('   <fg=cyan>php artisan stub:publish</>');
   $this->newLine();

   return self::FAILURE;
  }

  // Ambil semua file dari folder stubs package
  $stubs = $files->files($stubsSource);

  if (empty($stubs)) {
   $this->components->error('No stub files found in package.');

   return self::FAILURE;
  }

  $published = 0;
  $skipped   = 0;

  foreach ($stubs as $stub) {
   $filename = $stub->getFilename();
   $target   = $stubsTarget . '/' . $filename;

   if ($files->exists($target) && ! $this->option('force')) {
    $this->line("  <fg=yellow>SKIPPED</>  {$filename} (already exists, use --force to overwrite)");
    $skipped++;
    continue;
   }

   $files->copy($stub->getPathname(), $target);
   $this->line("  <fg=green>REPLACED</> {$filename}");
   $published++;
  }

  $this->newLine();

  if ($published > 0) {
   $this->components->info("✅ {$published} custom stub(s) installed successfully!");
  }

  if ($skipped > 0) {
   $this->components->warn("{$skipped} stub(s) skipped. Run with --force to overwrite.");
  }

  if ($published === 0 && $skipped === 0) {
   $this->components->error('No stubs were installed.');

   return self::FAILURE;
  }

  return self::SUCCESS;
 }
}
