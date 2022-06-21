<?php

namespace App\Entity;

use App\Repository\GoalSettingPreviewRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=GoalSettingPreviewRepository::class)
 */
class GoalSettingPreview
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $header;

    /**
     * @ORM\Column(type="text", nullable=true)
     */
    private $content_one;

    /**
     * @ORM\Column(type="text", nullable=true)
     */
    private $content_two;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getHeader(): ?string
    {
        return $this->header;
    }

    public function setHeader(?string $header): self
    {
        $this->header = $header;

        return $this;
    }

    public function getContentOne(): ?string
    {
        return $this->content_one;
    }

    public function setContentOne(?string $content_one): self
    {
        $this->content_one = $content_one;

        return $this;
    }

    public function getContentTwo(): ?string
    {
        return $this->content_two;
    }

    public function setContentTwo(?string $content_two): self
    {
        $this->content_two = $content_two;

        return $this;
    }
}
