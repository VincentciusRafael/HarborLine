<?php

namespace App\Jobs;

use App\Models\Invitation;
use App\Models\Major;
use App\Models\User;
use App\Models\UserImport;
use App\Notifications\AccountInvited;
use App\Support\CsvUserRow;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Large imports are processed through the queue and may be delayed a few minutes (spec 8.1 E5).
 * Bad rows are reported by row number and never block good rows in the same file.
 */
class ProcessUserImport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(private readonly int $userImportId, private readonly string $storedPath)
    {
    }

    public function handle(): void
    {
        $import = UserImport::find($this->userImportId);

        if (! $import) {
            return;
        }

        $import->update(['status' => 'processing']);

        $raw = Storage::disk('local')->get($this->storedPath);
        $rows = $this->splitRows($raw);

        if ($rows === []) {
            $import->update(['status' => 'done', 'total_rows' => 0]);

            return;
        }

        $delimiter = str_contains($rows[0], ';') && ! str_contains($rows[0], ',') ? ';' : ',';
        $header = array_map(fn ($h) => strtolower(trim($h)), str_getcsv($rows[0], $delimiter));

        $seenEmails = [];
        $majorNames = Major::pluck('name')->map(fn ($name) => strtolower($name))->all();

        $successCount = 0;
        $failureCount = 0;

        for ($i = 1; $i < count($rows); $i++) {
            if (trim($rows[$i]) === '') {
                continue;
            }

            $rowNumber = $i + 1; // 1-based, header is row 1
            $values = str_getcsv($rows[$i], $delimiter);
            $assoc = array_combine($header, array_pad($values, count($header), null)) ?: [];

            $parsed = CsvUserRow::fromRow($assoc);

            $error = $this->validateAgainstState($parsed, $seenEmails, $majorNames);

            if ($error !== null) {
                $failureCount++;
                $import->rows()->create([
                    'row_number' => $rowNumber,
                    'email' => $parsed->email,
                    'status' => 'error',
                    'message' => $error,
                ]);

                continue;
            }

            $seenEmails[$parsed->email] = true;

            DB::transaction(function () use ($parsed, $import) {
                $user = User::create([
                    'name' => $parsed->name,
                    'email' => $parsed->email,
                    'password' => bin2hex(random_bytes(32)),
                    'major' => $parsed->major,
                    'year_of_study' => $parsed->yearOfStudy,
                    'program_track' => $parsed->programTrack,
                ]);

                $user->assignRole('member');

                $token = Invitation::issueFor($user, $import->importedBy);
                $user->notify(new AccountInvited($token));
            });

            $successCount++;
            $import->rows()->create([
                'row_number' => $rowNumber,
                'email' => $parsed->email,
                'status' => 'ok',
                'message' => null,
            ]);
        }

        $import->update([
            'status' => 'done',
            'total_rows' => count($rows) - 1,
            'success_count' => $successCount,
            'failure_count' => $failureCount,
        ]);

        Storage::disk('local')->delete($this->storedPath);
    }

    /**
     * @return string|null error code, or null if the row is clean
     */
    private function validateAgainstState(CsvUserRow $parsed, array $seenEmails, array $majorNames): ?string
    {
        if (! $parsed->isValid()) {
            return $parsed->errors[0];
        }

        if (isset($seenEmails[$parsed->email])) {
            return 'email_duplicate_in_file';
        }

        if (User::withTrashed()->where('email', $parsed->email)->exists()) {
            return 'email_already_exists';
        }

        if ($parsed->major !== null && ! in_array(strtolower($parsed->major), $majorNames, true)) {
            return 'major_unknown';
        }

        return null;
    }

    private function splitRows(string $raw): array
    {
        $raw = str_replace(["\r\n", "\r"], "\n", $raw);

        return array_values(array_filter(explode("\n", $raw), fn ($line) => $line !== ''));
    }
}
