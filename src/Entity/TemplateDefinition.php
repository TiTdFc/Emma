<?php

namespace App\Entity;

use App\Repository\TemplateDefinitionRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=TemplateDefinitionRepository::class)
 * @ORM\Table(name="tpl_defs")
 */
class TemplateDefinition
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $name;

    /**
     * @ORM\Column(type="text")
     */
    private $title;

    /**
     * @ORM\Column(name="key_fld_id", type="integer")
     */
    private $keyFieldId;

    /**
     * @ORM\Column(name="x_factor", type="integer")
     */
    private $xFactor;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): self
    {
        $this->title = $title;

        return $this;
    }

    public function getKeyFieldId(): ?int
    {
        return $this->keyFieldId;
    }

    public function setKeyFieldId(int $keyFieldId): self
    {
        $this->keyFieldId = $keyFieldId;

        return $this;
    }

    public function getXFactor(): ?int
    {
        return $this->xFactor;
    }

    public function setXFactor(int $xFactor): self
    {
        $this->xFactor = $xFactor;

        return $this;
    }
}
