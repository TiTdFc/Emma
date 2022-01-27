<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\FieldGroupRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * Note: As far as I can tell, this table is not used for anything.
 *
 * @ORM\Entity(repositoryClass=FieldGroupRepository::class)
 * @ORM\Table(name="fld_grps")
 */
class FieldGroup
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(name="tpl_def_id", type="integer")
     */
    private $templateDefinitionId;

    /**
     * @ORM\Column(name="nte_id", type="integer")
     */
    private $noteId;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFieldDefinitionId(): ?int
    {
        return $this->fieldDefinitionId;
    }

    public function setFieldDefinitionId(int $fieldDefinitionId): self
    {
        $this->fieldDefinitionId = $fieldDefinitionId;

        return $this;
    }

    public function getTemplateDefinitionId(): ?int
    {
        return $this->templateDefinitionId;
    }

    public function setTemplateDefinitionId(int $templateDefinitionId): self
    {
        $this->templateDefinitionId = $templateDefinitionId;

        return $this;
    }

    public function getNoteId(): ?int
    {
        return $this->noteId;
    }

    public function setNoteId(int $noteId): self
    {
        $this->noteId = $noteId;

        return $this;
    }
}
