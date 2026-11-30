<?php

namespace Tests\Unit;

use App\Models\Opportunity;
use App\Support\SearchHelper;
use Tests\TestCase;

/**
 * Builds queries via Opportunity::query() but never executes them (only inspects SQL/bindings),
 * so this stays a fast unit test despite needing the Eloquent connection resolver booted.
 */
class SearchHelperTest extends TestCase
{
    public function test_null_keyword_leaves_query_untouched(): void
    {
        $query = Opportunity::query();
        $before = $query->toSql();

        SearchHelper::applyKeywordSearch($query, ['title', 'description'], null);

        $this->assertSame($before, $query->toSql());
    }

    public function test_whitespace_only_keyword_behaves_like_no_search(): void
    {
        $query = Opportunity::query();
        $before = $query->toSql();

        SearchHelper::applyKeywordSearch($query, ['title', 'description'], '   ');

        $this->assertSame($before, $query->toSql());
    }

    public function test_keyword_is_bound_not_concatenated_into_sql(): void
    {
        $query = Opportunity::query();

        SearchHelper::applyKeywordSearch($query, ['title', 'description'], "x' OR '1'='1");

        $this->assertStringNotContainsString("OR '1'='1", $query->toSql());
        $this->assertContains("%x' OR '1'='1%", $query->getBindings());
    }

    public function test_script_tag_keyword_is_just_a_bound_value(): void
    {
        $query = Opportunity::query();

        SearchHelper::applyKeywordSearch($query, ['title'], '<script>alert(1)</script>');

        $this->assertStringNotContainsString('<script>', $query->toSql());
        $this->assertContains('%<script>alert(1)</script>%', $query->getBindings());
    }

    public function test_percent_and_underscore_are_escaped_as_literals(): void
    {
        $query = Opportunity::query();

        SearchHelper::applyKeywordSearch($query, ['title'], '100%_test');

        $this->assertContains('%100\\%\\_test%', $query->getBindings());
    }

    public function test_searches_across_all_given_columns_with_or(): void
    {
        $query = Opportunity::query();

        SearchHelper::applyKeywordSearch($query, ['title', 'description'], 'beasiswa');

        $sql = $query->toSql();
        $this->assertStringContainsString('`title` like ?', $sql);
        $this->assertStringContainsString('`description` like ?', $sql);
        $this->assertStringContainsString(' or ', $sql);
    }
}
