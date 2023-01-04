<?php

namespace App\Entity;

class Buttons
{
    public $items;
    public $navs;
    public $others;

    public function __construct() {
        $this->items = [];
        $this->navs = [];
        $this->others = [];
    }

    public function addItem($item) {
        $this->items[] = $item;
    }

    public function addNav($nav) {
        $this->navs[] = $nav;
    }

    public function addOther($other) {
        $this->others[] = $other;
    }
}