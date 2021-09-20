<?php

namespace App\Entity;

use App\Utility\ButtonItem;

// TODO remove
class Buttons
{
    public $items;
    public $navs;
    public $others;

    public function __construct()
    {
        $this->items = [];
        $this->navs = [];
        $this->others = [];
    }

    public function setNavs(array $buttonItems): self
    {
        $this->navs = $buttonItems;
        return $this;
    }

    public function addNav(ButtonItem $buttonItem): self
    {
        $this->navs[] = $buttonItem;
        return $this;
    }

    public function setItems(array $buttonItems): self
    {
        $this->items = $buttonItems;
        return $this;
    }

    public function addItem(ButtonItem $buttonItem): self
    {
        $this->items[] = $buttonItem;
        return $this;
    }

    public function setOthers(array $buttonItems): self
    {
        $this->others = $buttonItems;
        return $this;
    }

    public function addOther(ButtonItem $buttonItem): self
    {
        $this->others[] = $buttonItem;
        return $this;
    }
}