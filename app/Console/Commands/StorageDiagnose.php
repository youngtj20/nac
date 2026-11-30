<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Throwable;

class StorageDiagnose extends Command
{
    protected $signature = 'storage:diagnose';

    protected $description = 'Check public image storage, permissions, upload limits and the public storage link.';

    public function handle(): int
    {
        $root = storage_path('app/public');
        $link = public_path('storage');
        $rootReal = realpath($root);
        $linkReal = realpath($link);
        $appUrl = (string) config('app.url');
        $diskUrl = (string) config('filesystems.disks.public.url');
        $urlWithoutScheme = preg_replace('#^https?://#i', '', $diskUrl) ?? '';
        $uploadMax = ini_get('upload_max_filesize') ?: 'unknown';
        $postMax = ini_get('post_max_size') ?: 'unknown';
        $uploadTmp = ini_get('upload_tmp_dir') ?: sys_get_temp_dir();

        $linkOk = file_exists($link) && $rootReal !== false && $linkReal === $rootReal;
        $rootWritable = is_writable($root);
        $urlClean = ! str_contains($urlWithoutScheme, '//');

        $this->table(['Check', 'Value'], [
            ['APP_URL', $appUrl],
            ['APP_URL has trailing slash', str_ends_with($appUrl, '/') ? 'YES (should be removed)' : 'no'],
            ['Public disk URL', $diskUrl],
            ['Public disk URL is clean', $urlClean ? 'yes' : 'NO — duplicate slash'],
            ['Storage root', $root],
            ['Storage root realpath', $rootReal ?: 'unresolved'],
            ['Storage root exists', file_exists($root) ? 'yes' : 'NO'],
            ['Storage root writable', $rootWritable ? 'yes' : 'NO'],
            ['Public storage link', $link],
            ['Public link exists', file_exists($link) ? 'yes' : 'NO'],
            ['Public link is a symlink', is_link($link) ? 'yes' : 'NO'],
            ['Raw link target', is_link($link) ? (readlink($link) ?: 'unreadable') : 'not a symlink'],
            ['Public link realpath', $linkReal ?: 'unresolved'],
            ['Public link resolves to storage root', $linkOk ? 'yes' : 'NO'],
            ['Upload max filesize', $uploadMax],
            ['Post max size', $postMax],
            ['Upload temp directory', $uploadTmp],
            ['Upload temp writable', is_writable($uploadTmp) ? 'yes' : 'NO'],
            ['Filesystem disk', (string) config('filesystems.default')],
        ]);

        $writeOk = false;
        $testPath = 'diagnostics/'.bin2hex(random_bytes(6)).'.txt';

        try {
            Storage::disk('public')->put($testPath, 'storage diagnostic');

            $exists = Storage::disk('public')->exists($testPath);
            $url = Storage::disk('public')->url($testPath);

            $writeOk = $exists;
            $this->table(['Write test', 'Result'], [
                ['put()', $exists ? 'ok' : 'FAILED'],
                ['exists()', $exists ? 'ok' : 'FAILED'],
                ['URL', $url],
            ]);

            Storage::disk('public')->delete($testPath);
        } catch (Throwable $exception) {
            $this->error('Write test failed: '.$exception->getMessage());
        }

        if (! $rootWritable || ! $linkOk || ! $writeOk || ! $urlClean) {
            $this->newLine();
            $this->error('Storage is not fully healthy. Fix the failed checks above before uploading images.');

            if (! $linkOk) {
                if (file_exists($link) && ! is_link($link)) {
                    $this->warn('public/storage is a real directory, not a symbolic link.');
                    $this->line('Move it aside, create the link, then copy its contents into storage/app/public:');
                    $this->line('  mv public/storage public/storage-backup');
                    $this->line('  php artisan storage:link');
                    $this->line('  cp -an public/storage-backup/. storage/app/public/');
                } else {
                    $this->warn('public/storage is not serving storage/app/public. Recreate it with: php artisan storage:link --force');
                    $this->line('If the link already exists and --force is unsupported, remove the symlink first: unlink public/storage');
                }
            }

            $this->line('If APP_URL has a trailing slash, set APP_URL without it and run php artisan config:clear && php artisan config:cache.');

            return self::FAILURE;
        }

        $this->newLine();
        $this->info('Public image storage is healthy.');

        return self::SUCCESS;
    }
}
