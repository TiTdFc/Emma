<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\FieldDefinitionRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=FieldDefinitionRepository::class)
 * @ORM\Table(name="fld_defs")
 */
class FieldDefinition
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * ascii_string maps to mysql tinytext - which is what we have in the database.
     * @ORM\Column(type="text", nullable=true)
     * @var string
     */
    private $name;

    /**
     * @ORM\Column(type="text", nullable=true)
     * @var string
     */
    private $title;

    /**
     * @ORM\Column(name="dat_typ_id", type="integer", nullable=false)
     * @var int
     */
    private $dataTypeId;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): self
    {
        $this->title = $title;

        return $this;
    }

    public function getDataTypeId(): ?int
    {
        return $this->dataTypeId;
    }

    public function setDataTypeId(int $dataTypeId): self
    {
        $this->dataTypeId = $dataTypeId;

        return $this;
    }
}
