<?php

namespace App\Form\Model;

use DateTime;

class UserDateRangeModel
{
    private $start;
    private $end;
    private $username;
    private $password;

    public function __construct(?DateTime $start = null, ?DateTime $end = null) {
        $this->start = $start;
        $this->end = $end;
        $this->username = '';
        $this->password = '';
    }

    public function getStart(): ?DateTime
    {
        return $this->start;
    }

    public function setStart(?DateTime $start): self
    {
        $this->start = $start;
        return $this;
    }

    public function hasStart(): bool
    {
        return null !== $this->start;
    }

    public function getEnd(): ?DateTime
    {
        return $this->end;
    }

    public function hasEnd(): bool
    {
        return null !== $this->end;
    }

    public function setEnd(?DateTime $end): self
    {
        $this->end = $end;
        return $this;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function setUsername(string $username): self
    {
        $this->username = $username;
        return $this;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): self
    {
        $this->password = $password;

        return $this;
    }
}
