<?php

namespace App\Entity;

use App\Repository\GoalSettingTwoRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=GoalSettingTwoRepository::class)
 */
class GoalSettingTwo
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
    private $header;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $option_one;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $option_two;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $option_three;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $option_four;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $option_five;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $option_six;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $option_seven;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $option_eight;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $hint;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getHeader(): ?string
    {
        return $this->header;
    }

    public function setHeader(string $header): self
    {
        $this->header = $header;

        return $this;
    }

    public function getOptionOne(): ?string
    {
        return $this->option_one;
    }

    public function setOptionOne(string $option_one): self
    {
        $this->option_one = $option_one;

        return $this;
    }

    public function getOptionTwo(): ?string
    {
        return $this->option_two;
    }

    public function setOptionTwo(string $option_two): self
    {
        $this->option_two = $option_two;

        return $this;
    }

    public function getOptionThree(): ?string
    {
        return $this->option_three;
    }

    public function setOptionThree(string $option_three): self
    {
        $this->option_three = $option_three;

        return $this;
    }

    public function getOptionFour(): ?string
    {
        return $this->option_four;
    }

    public function setOptionFour(string $option_four): self
    {
        $this->option_four = $option_four;

        return $this;
    }

    public function getOptionFive(): ?string
    {
        return $this->option_five;
    }

    public function setOptionFive(string $option_five): self
    {
        $this->option_five = $option_five;

        return $this;
    }

    public function getOptionSix(): ?string
    {
        return $this->option_six;
    }

    public function setOptionSix(?string $option_six): self
    {
        $this->option_six = $option_six;

        return $this;
    }

    public function getOptionSeven(): ?string
    {
        return $this->option_seven;
    }

    public function setOptionSeven(?string $option_seven): self
    {
        $this->option_seven = $option_seven;

        return $this;
    }

    public function getOptionEight(): ?string
    {
        return $this->option_eight;
    }

    public function setOptionEight(?string $option_eight): self
    {
        $this->option_eight = $option_eight;

        return $this;
    }

    public function getHint(): ?string
    {
        return $this->hint;
    }

    public function setHint(?string $hint): self
    {
        $this->hint = $hint;

        return $this;
    }
}
