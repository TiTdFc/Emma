<?php

declare(strict_types=1);

namespace App\Utility;

use App\Repository\EntryRepository;

class NoteService extends BaseNoteService
{
    /**
     * @var EntryRepository
     */
    private $entryRepository;

    public function __construct(EntryRepository $entryRepository)
    {
        $this->entryRepository = $entryRepository;
    }

    protected function getRepository(): NoteRepositoryInterface
    {
        return $this->entryRepository;
    }
}
