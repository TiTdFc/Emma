<?php

declare(strict_types=1);

namespace App\Utility;

use App\Repository\TrainingEntryRepository;

class SkillsNoteService extends BaseNoteService
{
    /**
     * @var TrainingEntryRepository
     */
    private $skillsEntryRepository;

    public function __construct(TrainingEntryRepository $entryRepository)
    {
        $this->skillsEntryRepository = $entryRepository;
    }

    protected function getRepository(): NoteRepositoryInterface
    {
        return $this->skillsEntryRepository;
    }
}
