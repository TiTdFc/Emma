<?php

declare(strict_types=1);

namespace App\Utility;

use App\Entity\Entry;
use App\Entity\User;
use Doctrine\ORM\QueryBuilder;

/**
 * NoteRepositoryInterface represents the methods any repository that works with note-like entities should have
 */
interface NoteRepositoryInterface
{
    function createDefaultQueryBuilder(): QueryBuilder;
    function forLikeQuery(QueryBuilder $queryBuilder, string $query): QueryBuilder;
    function forFolder(QueryBuilder $queryBuilder, string $folderToken): QueryBuilder;
    function forFolders(QueryBuilder $queryBuilder): QueryBuilder;
    function forUser(?QueryBuilder $queryBuilder, User $user, bool $allowNoUser = true): QueryBuilder;
    function createNotesForUserQueryBuilder(User $user, bool $allowNoUser = true, ?string $query = null): QueryBuilder;
    function forCategoryProgram(QueryBuilder $queryBuilder, string $category, string $program): QueryBuilder;

    /**
     * @param string[] $tokens
     * @return array
     */
    public function findByTokens(array $tokens): array;
}
