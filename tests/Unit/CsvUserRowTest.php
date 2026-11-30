<?php

namespace Tests\Unit;

use App\Support\CsvUserRow;
use PHPUnit\Framework\TestCase;

class CsvUserRowTest extends TestCase
{
    public function test_valid_row_parses_cleanly(): void
    {
        $row = CsvUserRow::fromRow([
            'name' => 'Budi Santoso',
            'email' => 'Budi@Example.TEST',
            'major' => 'Teknik Informatika',
            'year' => '2',
            'program_track' => 'xcel_3_1',
        ]);

        $this->assertTrue($row->isValid());
        $this->assertSame('Budi Santoso', $row->name);
        $this->assertSame('budi@example.test', $row->email);
        $this->assertSame('Teknik Informatika', $row->major);
        $this->assertSame(2, $row->yearOfStudy);
        $this->assertSame('xcel_3_1', $row->programTrack);
    }

    public function test_missing_name_is_invalid(): void
    {
        $row = CsvUserRow::fromRow(['email' => 'a@b.id']);

        $this->assertFalse($row->isValid());
        $this->assertContains('name_required', $row->errors);
    }

    public function test_missing_email_is_invalid(): void
    {
        $row = CsvUserRow::fromRow(['name' => 'Budi']);

        $this->assertFalse($row->isValid());
        $this->assertContains('email_required', $row->errors);
    }

    public function test_malformed_email_is_invalid(): void
    {
        $row = CsvUserRow::fromRow(['name' => 'Budi', 'email' => 'not-an-email']);

        $this->assertFalse($row->isValid());
        $this->assertContains('email_invalid', $row->errors);
    }

    public function test_year_outside_1_to_4_is_invalid(): void
    {
        $row = CsvUserRow::fromRow(['name' => 'Budi', 'email' => 'b@x.id', 'year' => '5']);

        $this->assertFalse($row->isValid());
        $this->assertContains('year_invalid', $row->errors);
    }

    public function test_non_numeric_year_is_invalid(): void
    {
        $row = CsvUserRow::fromRow(['name' => 'Budi', 'email' => 'b@x.id', 'year' => 'two']);

        $this->assertFalse($row->isValid());
        $this->assertContains('year_invalid', $row->errors);
    }

    public function test_unknown_program_track_is_invalid(): void
    {
        $row = CsvUserRow::fromRow(['name' => 'Budi', 'email' => 'b@x.id', 'program_track' => 'super_track']);

        $this->assertFalse($row->isValid());
        $this->assertContains('program_track_invalid', $row->errors);
    }

    public function test_program_track_with_space_is_normalized(): void
    {
        $row = CsvUserRow::fromRow(['name' => 'Budi', 'email' => 'b@x.id', 'program_track' => 'xcel 3 1']);

        // "xcel 3 1" normalizes to "xcel_3_1" which IS allowed.
        $this->assertTrue($row->isValid());
        $this->assertSame('xcel_3_1', $row->programTrack);
    }

    public function test_empty_major_and_track_are_optional(): void
    {
        $row = CsvUserRow::fromRow(['name' => 'Budi', 'email' => 'b@x.id', 'major' => '', 'program_track' => '']);

        $this->assertTrue($row->isValid());
        $this->assertNull($row->major);
        $this->assertNull($row->programTrack);
    }

    public function test_utf8_bom_is_stripped_from_first_cell(): void
    {
        $row = CsvUserRow::fromRow(["name" => "\u{FEFF}Budi", 'email' => 'b@x.id']);

        $this->assertSame('Budi', $row->name);
    }

    public function test_names_with_diacritics_and_emoji_are_preserved(): void
    {
        $row = CsvUserRow::fromRow(['name' => 'Étienne 🎓', 'email' => 'e@x.id']);

        $this->assertTrue($row->isValid());
        $this->assertSame('Étienne 🎓', $row->name);
    }

    public function test_alternate_column_names_are_recognized(): void
    {
        $row = CsvUserRow::fromRow(['name' => 'Budi', 'campus email' => 'b@x.id', 'jurusan' => 'Akuntansi', 'angkatan' => '3']);

        $this->assertTrue($row->isValid());
        $this->assertSame('b@x.id', $row->email);
        $this->assertSame('Akuntansi', $row->major);
        $this->assertSame(3, $row->yearOfStudy);
    }

    public function test_whitespace_only_fields_are_trimmed_to_null_or_invalid(): void
    {
        $row = CsvUserRow::fromRow(['name' => '   ', 'email' => '   ']);

        $this->assertFalse($row->isValid());
        $this->assertContains('name_required', $row->errors);
        $this->assertContains('email_required', $row->errors);
    }
}
