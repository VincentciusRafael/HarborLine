<?php

namespace App\Support;

/**
 * Pure, DB-free normalization + validation of a single CSV row for the superadmin bulk user
 * import (spec 8.1 columns: name, campus email, major, year, program_track). Kept free of I/O
 * so it's cheap to unit test every edge case (duplicate emails and major existence are checked
 * by the caller, since those need the DB/whole-file state).
 */
class CsvUserRow
{
    private const ALLOWED_TRACKS = ['regular', 'xcel_3_1'];

    public readonly ?string $name;

    public readonly ?string $email;

    public readonly ?string $major;

    public readonly ?int $yearOfStudy;

    public readonly ?string $programTrack;

    /** @var string[] */
    public readonly array $errors;

    private function __construct(
        ?string $name,
        ?string $email,
        ?string $major,
        ?int $yearOfStudy,
        ?string $programTrack,
        array $errors,
    ) {
        $this->name = $name;
        $this->email = $email;
        $this->major = $major;
        $this->yearOfStudy = $yearOfStudy;
        $this->programTrack = $programTrack;
        $this->errors = $errors;
    }

    /**
     * @param  array<string, string|null>  $row  keyed by lowercase header name
     */
    public static function fromRow(array $row): self
    {
        $errors = [];

        $name = self::clean($row['name'] ?? null);
        $email = self::clean($row['email'] ?? $row['campus email'] ?? $row['campus_email'] ?? null);
        $major = self::clean($row['major'] ?? $row['jurusan'] ?? null);
        $yearRaw = self::clean($row['year'] ?? $row['angkatan'] ?? $row['year_of_study'] ?? null);
        $track = self::clean($row['program_track'] ?? $row['program track'] ?? null);

        if ($name === null || $name === '') {
            $errors[] = 'name_required';
        }

        if ($email === null || $email === '') {
            $errors[] = 'email_required';
        } else {
            $email = strtolower($email);

            if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'email_invalid';
            }
        }

        $year = null;
        if ($yearRaw !== null && $yearRaw !== '') {
            if (! ctype_digit($yearRaw) || (int) $yearRaw < 1 || (int) $yearRaw > 4) {
                $errors[] = 'year_invalid';
            } else {
                $year = (int) $yearRaw;
            }
        }

        if ($track !== null && $track !== '') {
            $track = strtolower(str_replace(' ', '_', $track));

            if (! in_array($track, self::ALLOWED_TRACKS, true)) {
                $errors[] = 'program_track_invalid';
            }
        } else {
            $track = null;
        }

        return new self($name, $email, $major ?: null, $year, $track, $errors);
    }

    public function isValid(): bool
    {
        return $this->errors === [];
    }

    private static function clean(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        // Strip a UTF-8 BOM that Excel exports commonly leave on the first cell.
        $value = preg_replace('/^\x{FEFF}/u', '', $value) ?? $value;

        return trim($value);
    }
}
