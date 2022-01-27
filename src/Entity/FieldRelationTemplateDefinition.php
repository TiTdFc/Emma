<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\FieldRelationTemplateDefinitionRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=FieldRelationTemplateDefinitionRepository::class)
 * @ORM\Table(name="fld_rel_tpl_defs")
 */
class FieldRelationTemplateDefinition
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(name="fld_def_id", type="integer")
     */
    private $fieldDefinitionId;

    /**
     * @ORM\Column(name="tpl_def_id", type="integer")
     */
    private $templateDefinitionId;

    /**
     * @ORM\Column(type="integer")
     */
    private $sequence;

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

    public function getSequence(): ?int
    {
        return $this->sequence;
    }

    public function setSequence(int $sequence): self
    {
        $this->sequence = $sequence;

        return $this;
    }
}
