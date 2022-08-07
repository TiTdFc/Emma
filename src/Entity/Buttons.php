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
}