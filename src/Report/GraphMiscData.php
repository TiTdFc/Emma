<?php

declare(strict_types=1);

namespace App\Report;

class GraphMiscData
{
    private $data;

    public function __construct(){
        $this->data = [];
    }

    /**
     * @param $row
     * @param string $type either 'data' or 'legend'
     * @return $this
     */
    public function addRow($row): self
    {
        $this->data[] = $row;

        return $this;
    }

    public function getRows()
    {
        return $this->data;
    }
}