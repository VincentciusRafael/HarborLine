<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

/**
 * Compares every lang/id/*.php file against its lang/en/*.php counterpart (and vice versa) for
 * key parity. A new translation key added to one locale and forgotten in the other is exactly
 * the kind of drift this project cannot ship with (standard §8/§14): "Kunci baru wajib ada di
 * kedua bahasa."
 */
class CheckI18n extends Command
{
    protected $signature = 'i18n:check';

    protected $description = 'Verify that lang/id and lang/en have matching keys in every file';

    public function handle(): int
    {
        $base = lang_path();
        $locales = ['id', 'en'];
        $filesByLocale = [];

        foreach ($locales as $locale) {
            $dir = $base.'/'.$locale;
            $filesByLocale[$locale] = [];

            if (! is_dir($dir)) {
                continue;
            }

            foreach (glob($dir.'/*.php') as $file) {
                $filesByLocale[$locale][basename($file, '.php')] = $file;
            }
        }

        $allFileNames = array_unique(array_merge(
            array_keys($filesByLocale['id']),
            array_keys($filesByLocale['en']),
        ));

        $hasErrors = false;

        foreach ($allFileNames as $fileName) {
            // auth/validation/passwords/pagination are Laravel's own framework files; we only
            // require content parity for files this project actually authored custom keys in —
            // but we still check every file that exists in at least one locale.
            foreach ($locales as $locale) {
                if (! isset($filesByLocale[$locale][$fileName])) {
                    $this->error("Missing lang/{$locale}/{$fileName}.php");
                    $hasErrors = true;
                }
            }

            if (! isset($filesByLocale['id'][$fileName]) || ! isset($filesByLocale['en'][$fileName])) {
                continue;
            }

            $idKeys = $this->flattenKeys(require $filesByLocale['id'][$fileName]);
            $enKeys = $this->flattenKeys(require $filesByLocale['en'][$fileName]);

            $missingInEn = array_diff($idKeys, $enKeys);
            $missingInId = array_diff($enKeys, $idKeys);

            foreach ($missingInEn as $key) {
                $this->error("lang/en/{$fileName}.php missing key: {$key}");
                $hasErrors = true;
            }

            foreach ($missingInId as $key) {
                $this->error("lang/id/{$fileName}.php missing key: {$key}");
                $hasErrors = true;
            }
        }

        if ($hasErrors) {
            return self::FAILURE;
        }

        $this->info('i18n:check clean — id and en have matching keys in every file.');

        return self::SUCCESS;
    }

    private function flattenKeys(array $array, string $prefix = ''): array
    {
        $keys = [];

        foreach ($array as $key => $value) {
            $fullKey = $prefix === '' ? (string) $key : "{$prefix}.{$key}";

            if (is_array($value)) {
                $keys = array_merge($keys, $this->flattenKeys($value, $fullKey));
            } else {
                $keys[] = $fullKey;
            }
        }

        return $keys;
    }
}
