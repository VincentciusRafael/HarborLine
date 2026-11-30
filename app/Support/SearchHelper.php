<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;

/**
 * One place for keyword search across the app (standard §8/§10.5) — never raw `LIKE` built by
 * string concatenation. Values are always bound through the query builder (so SQL injection
 * isn't possible), and `%`/`_`/`\` inside the user's keyword are escaped so they're treated as
 * literal characters rather than LIKE wildcards.
 */
class SearchHelper
{
    public static function normalizeKeyword(?string $keyword): ?string
    {
        $keyword = trim((string) $keyword);

        return $keyword === '' ? null : $keyword;
    }

    /**
     * Case-insensitive OR-match across the given columns. No-op (returns the query untouched)
     * for null/empty/whitespace-only keywords (spec 8.3 E5).
     */
    public static function applyKeywordSearch(Builder $query, array $columns, ?string $keyword): Builder
    {
        $keyword = self::normalizeKeyword($keyword);

        if ($keyword === null || $columns === []) {
            return $query;
        }

        $pattern = '%'.self::escapeLikeWildcards($keyword).'%';

        return $query->where(function (Builder $q) use ($columns, $pattern) {
            foreach ($columns as $index => $column) {
                $index === 0
                    ? $q->where($column, 'like', $pattern)
                    : $q->orWhere($column, 'like', $pattern);
            }
        });
    }

    private static function escapeLikeWildcards(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);
    }
}
