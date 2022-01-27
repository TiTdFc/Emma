<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\FieldRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * Note: As far as I can tell, this table isn't used for anything.
 *
 * @ORM\Entity(repositoryClass=FieldRepository::class)
 * @ORM\Table(name="flds")
 */
class Field
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     * @var int
     */
    private $id;

    /**
     * @ORM\Column(name="fld_grp_id", type="integer", nullable=false)
     * @var int
     */
    private $fieldGroupId;

    /**
     * @ORM\Column(name="fld_def_id", type="integer", nullable=false)
     * @var int
     */
    private $fieldDefinitionId;

    /**
     * @ORM\Column(type="text", nullable=true)
     * @var string
     */
    private $value;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFieldGroupId(): int
    {
        return $this->fieldGroupId;
    }

    public function setFieldGroupId(int $fieldGroupId): self
    {
        $this->fieldGroupId = $fieldGroupId;
        return $this;
    }

    public function getFieldDefinitionId(): int
    {
        return $this->fieldDefinitionId;
    }

    public function setFieldDefinitionId(int $fieldDefinitionId): self
    {
        $this->fieldDefinitionId = $fieldDefinitionId;
        return $this;
    }

    public function getValue(): ?string
    {
        return $this->value;
    }

    public function setValue(?string $value): self
    {
        $this->value = $value;

        return $this;
    }
}
