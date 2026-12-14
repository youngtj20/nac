<?php

use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

if (! function_exists('settings')) {
    function settings(): array
    {
        static $settings = null;

        if ($settings === null) {
            $settings = [];

            try {
                if (Schema::hasTable('settings')) {
                    $settings = Setting::query()->pluck('value', 'key')->toArray();
                }
            } catch (Throwable $e) {
                $settings = [];
            }
        }

        return $settings;
    }
}

if (! function_exists('setting')) {
    function setting(string $key, ?string $default = null): ?string
    {
        $value = settings()[$key] ?? null;

        return ($value === null || $value === '') ? $default : $value;
    }
}

if (! function_exists('content')) {
    function content(string $key, ?string $default = null): string
    {
        $field = config('site_content.fields', [])[$key] ?? [];
        $fallback = $default ?? ($field['default'] ?? '');
        $storedKey = "content.{$key}";
        $settings = settings();

        if (array_key_exists($storedKey, $settings)) {
            return (string) $settings[$storedKey];
        }

        return (string) $fallback;
    }
}

if (! function_exists('content_enabled')) {
    function content_enabled(string $key, bool $default = true): bool
    {
        return content($key, $default ? '1' : '0') === '1';
    }
}

if (! function_exists('content_image')) {
    function content_image(string $key, ?string $fallback = null): ?string
    {
        $field = config('site_content.fields', [])[$key] ?? [];
        $default = $fallback;

        if ($default === null && ! empty($field['default'])) {
            $default = Str::startsWith($field['default'], ['http://', 'https://', '/'])
                ? $field['default']
                : asset($field['default']);
        }

        return media_url(setting("content.{$key}"), $default);
    }
}

if (! function_exists('content_lines')) {
    function content_lines(string $key, array $fallback = []): array
    {
        $value = content($key, implode("\n", $fallback));

        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $value) ?: [])));
    }
}

if (! function_exists('menu_items')) {
    function menu_items(string $location = 'primary'): \Illuminate\Support\Collection
    {
        try {
            if (! Schema::hasTable('menus')) {
                return collect();
            }

            $menu = Menu::query()
                ->where('location', $location)
                ->with(['topItems.children' => fn ($query) => $query->where('is_active', true)->orderBy('sort_order')])
                ->first();

            return $menu?->topItems
                ->where('is_active', true)
                ->values() ?? collect();
        } catch (Throwable $exception) {
            return collect();
        }
    }
}

if (! function_exists('menu_url')) {
    function menu_url(MenuItem $item): string
    {
        $url = trim((string) $item->url);

        if ($url === '' || $url === '#') {
            return '#';
        }

        if (preg_match('#^(https?://|mailto:|tel:)#i', $url)) {
            return $url;
        }

        return url($url);
    }
}

if (! function_exists('media_url')) {
    function media_url(?string $path, ?string $fallback = null): ?string
    {
        if (! $path) {
            return $fallback;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        if (file_exists(public_path($path))) {
            return preg_replace('#(?<!:)//+#', '/', asset($path));
        }

        return preg_replace('#(?<!:)//+#', '/', Storage::disk('public')->url($path));
    }
}

if (! function_exists('safe_html')) {
    function safe_html(?string $html): string
    {
        if (! $html) {
            return '';
        }

        $allowed = '<p><br><h2><h3><h4><h5><ul><ol><li><strong><b><em><i><a><blockquote><table><thead><tbody><tr><th><td><img><figure><figcaption><hr><span><small><sup><sub><div><section><article>';

        $clean = strip_tags($html, $allowed);
        $clean = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean) ?? '';
        $clean = preg_replace('/(href|src)\s*=\s*("|\')?\s*javascript:[^"\'>\s]*/i', '$1="#"', $clean) ?? '';

        return $clean;
    }
}

if (! function_exists('initials')) {
    function initials(string $name): string
    {
        $honorifics = ['dr', 'dr.', 'engr', 'engr.', 'barr', 'barr.', 'mrs', 'mrs.', 'mr', 'mr.', 'ms', 'ms.', 'prof', 'prof.', 'hon', 'hon.', 'chief', 'alhaji', 'alhaja'];

        $parts = array_values(array_filter(
            preg_split('/\s+/', trim($name)) ?: [],
            fn (string $part) => ! in_array(mb_strtolower($part), $honorifics, true) && preg_match('/[[:alpha:]]/u', $part)
        ));

        $letters = '';

        foreach (array_slice($parts, 0, 2) as $part) {
            $letters .= mb_strtoupper(mb_substr($part, 0, 1));
        }

        return $letters ?: 'N';
    }
}

if (! function_exists('format_bytes')) {
    function format_bytes(?int $bytes): string
    {
        $bytes = (int) $bytes;

        if ($bytes <= 0) {
            return 'PDF';
        }

        $units = ['B', 'KB', 'MB', 'GB'];
        $power = min((int) floor(log($bytes, 1024)), count($units) - 1);

        return round($bytes / (1024 ** $power), $power > 1 ? 1 : 0).' '.$units[$power];
    }
}

if (! function_exists('excerpt_text')) {
    function excerpt_text(?string $html, int $limit = 140): string
    {
        $text = html_entity_decode(strip_tags((string) $html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = trim(preg_replace('/\s+/', ' ', $text) ?? '');

        return Str::limit($text, $limit);
    }
}

if (! function_exists('is_active_route')) {
    function is_active_route(string ...$patterns): bool
    {
        foreach ($patterns as $pattern) {
            if (request()->routeIs($pattern)) {
                return true;
            }
        }

        return false;
    }
}

if (! function_exists('upload_media')) {
    function upload_media(?UploadedFile $file, string $folder, ?string $oldPath = null): ?string
    {
        if (! $file) {
            return $oldPath;
        }

        if (! $file->isValid()) {
            throw ValidationException::withMessages([
                'upload' => 'The selected file could not be uploaded. Please try again.',
            ]);
        }

        $root = (string) config('filesystems.disks.public.root');
        $link = public_path('storage');

        try {
            $newPath = $file->store(trim($folder, '/'), 'public');

            if (! $newPath || ! Storage::disk('public')->exists($newPath)) {
                throw new RuntimeException('The public disk did not confirm the stored file.');
            }
        } catch (Throwable $exception) {
            Log::error('Media upload failed.', [
                'folder' => $folder,
                'disk_root' => $root,
                'disk_root_writable' => is_writable($root),
                'public_storage_link' => $link,
                'public_storage_link_exists' => file_exists($link),
                'app_url' => config('app.url'),
                'error' => $exception->getMessage(),
            ]);

            throw ValidationException::withMessages([
                'upload' => 'The image could not be saved on the server. Check storage permissions and the public storage link, then try again.',
            ]);
        }

        $oldPathIsLocal = $oldPath && ! Str::startsWith($oldPath, ['http://', 'https://', '/']);

        if ($oldPathIsLocal && $oldPath !== $newPath) {
            Storage::disk('public')->delete($oldPath);
        }

        return $newPath;
    }
}

if (! function_exists('store_optimised_team_photo')) {
    function store_optimised_team_photo(
        UploadedFile $file,
        ?string $oldPath = null,
        int $maxWidth = 1000,
        int $maxHeight = 1250,
        int $quality = 82,
        bool $crop = false
    ): ?string {
        if (! $file->isValid()) {
            throw ValidationException::withMessages([
                'photo' => 'The selected photo could not be uploaded. Please try again.',
            ]);
        }

        $maxWidth = max(200, min(2000, $maxWidth));
        $maxHeight = max(200, min(2500, $maxHeight));
        $quality = max(50, min(95, $quality));

        $sourcePath = $file->getRealPath();
        $info = $sourcePath ? @getimagesize($sourcePath) : false;

        if (! $info || ! function_exists('imagecreatetruecolor')) {
            return upload_media($file, 'team', $oldPath);
        }

        $source = match ($info['mime'] ?? '') {
            'image/jpeg' => @imagecreatefromjpeg($sourcePath),
            'image/png' => @imagecreatefrompng($sourcePath),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($sourcePath) : false,
            default => false,
        };

        if (! $source) {
            return upload_media($file, 'team', $oldPath);
        }

        $width = imagesx($source);
        $height = imagesy($source);

        if ($crop) {
            $targetWidth = $maxWidth;
            $targetHeight = $maxHeight;
            $sourceAspect = $width / max($height, 1);
            $targetAspect = $targetWidth / max($targetHeight, 1);

            if ($sourceAspect > $targetAspect) {
                $sourceHeight = $height;
                $sourceWidth = (int) round($height * $targetAspect);
                $sourceX = (int) round(($width - $sourceWidth) / 2);
                $sourceY = 0;
            } else {
                $sourceWidth = $width;
                $sourceHeight = (int) round($width / $targetAspect);
                $sourceX = 0;
                $sourceY = (int) round(($height - $sourceHeight) / 2);
            }
        } else {
            $scale = min(1, $maxWidth / max($width, 1), $maxHeight / max($height, 1));
            $targetWidth = max(1, (int) round($width * $scale));
            $targetHeight = max(1, (int) round($height * $scale));
            $sourceWidth = $width;
            $sourceHeight = $height;
            $sourceX = 0;
            $sourceY = 0;
        }

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefill($canvas, 0, 0, $white);
        imagecopyresampled(
            $canvas,
            $source,
            0,
            0,
            $sourceX,
            $sourceY,
            $targetWidth,
            $targetHeight,
            $sourceWidth,
            $sourceHeight
        );

        ob_start();
        imagejpeg($canvas, null, $quality);
        $contents = ob_get_clean();

        imagedestroy($source);
        imagedestroy($canvas);

        if ($contents === false || $contents === '') {
            throw ValidationException::withMessages([
                'photo' => 'The photo could not be compressed. Please try another image.',
            ]);
        }

        $path = 'team/'.Str::random(40).'.jpg';

        try {
            $stored = Storage::disk('public')->put($path, $contents);

            if (! $stored || ! Storage::disk('public')->exists($path)) {
                throw new RuntimeException('The optimised member photo was not written to the public disk.');
            }
        } catch (Throwable $exception) {
            Log::error('Member photo optimisation failed.', [
                'disk_root' => config('filesystems.disks.public.root'),
                'app_url' => config('app.url'),
                'error' => $exception->getMessage(),
            ]);

            throw ValidationException::withMessages([
                'photo' => 'The photo could not be saved on the server. Check storage permissions and try again.',
            ]);
        }

        if ($oldPath && ! Str::startsWith($oldPath, ['http://', 'https://', '/'])) {
            Storage::disk('public')->delete($oldPath);
        }

        return $path;
    }
}

if (! function_exists('optimise_existing_team_photo')) {
    function optimise_existing_team_photo(
        ?string $path,
        int $maxWidth = 1000,
        int $maxHeight = 1250,
        int $quality = 82,
        bool $crop = false
    ): ?string {
        if (! $path || Str::startsWith($path, ['http://', 'https://', '/'])) {
            return null;
        }

        $disk = Storage::disk('public');

        if (! $disk->exists($path)) {
            return null;
        }

        $absolutePath = $disk->path($path);

        if (! is_file($absolutePath)) {
            return null;
        }

        $mime = @mime_content_type($absolutePath) ?: 'image/jpeg';
        $upload = new UploadedFile($absolutePath, basename($absolutePath), $mime, null, true);

        return store_optimised_team_photo($upload, $path, $maxWidth, $maxHeight, $quality, $crop);
    }
}

if (! function_exists('delete_media')) {
    function delete_media(?string $path): void
    {
        if ($path && ! Str::startsWith($path, ['http://', 'https://', '/'])) {
            Storage::disk('public')->delete($path);
        }
    }
}

if (! function_exists('unique_slug')) {
    function unique_slug(string $modelClass, string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'item';
        $slug = $base;
        $i = 2;

        while ($modelClass::query()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}

if (! function_exists('simple_pdf')) {
    /**
     * Build a small, valid PDF document without external dependencies.
     */
    function simple_pdf(string $title, array $paragraphs = []): string
    {
        $escape = fn (string $value): string => str_replace(
            ['\\', '(', ')'],
            ['\\\\', '\\(', '\\)'],
            Str::ascii(strip_tags($value))
        );

        $titleLines = explode("\n", wordwrap($escape($title), 44, "\n", false));

        $bodyLines = [];
        foreach ($paragraphs as $paragraph) {
            if (trim($paragraph) === '') {
                continue;
            }

            foreach (explode("\n", wordwrap($escape($paragraph), 92, "\n", false)) as $line) {
                $bodyLines[] = $line;
            }
            $bodyLines[] = '';
        }
        $bodyLines = array_slice($bodyLines, 0, 28);

        $content = "0.02 0.15 0.12 rg\n0 750 595 92 re f\n";
        $content .= "BT\n1 1 1 rg\n/F1 9 Tf\n60 808 Td\n(NATIONAL ADDRESSING COUNCIL   |   FEDERAL REPUBLIC OF NIGERIA) Tj\nET\n";

        $content .= "BT\n0.05 0.23 0.18 rg\n/F1 21 Tf\n60 706 Td\n";
        foreach ($titleLines as $i => $line) {
            $content .= ($i === 0 ? '' : '0 -26 Td\n')."({$line}) Tj\n";
        }
        $content .= "ET\n";

        $content .= "0.78 0.64 0.29 rg\n60 676 90 3 re f\n";

        $content .= "BT\n0.24 0.29 0.27 rg\n/F1 11 Tf\n60 646 Td\n";
        foreach ($bodyLines as $line) {
            $content .= "0 -17 Td\n({$line}) Tj\n";
        }
        $content .= "ET\n";

        $content .= "BT\n0.55 0.6 0.58 rg\n/F1 8 Tf\n60 42 Td\n(National Addressing Council  -  info@nac.gov.ng  -  nac.gov.ng) Tj\nET\n";

        $objects = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            3 => '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
            4 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
            5 => '<< /Length '.strlen($content)." >>\nstream\n".$content.'endstream',
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [];

        foreach ($objects as $number => $object) {
            $offsets[$number] = strlen($pdf);
            $pdf .= "{$number} 0 obj\n{$object}\nendobj\n";
        }

        $xref = strlen($pdf);
        $pdf .= "xref\n0 6\n0000000000 65535 f \n";

        foreach ($offsets as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }

        $pdf .= "trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF";

        return $pdf;
    }
}
