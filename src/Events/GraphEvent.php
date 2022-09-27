<?php

namespace App\Events;

use App\Utility\LoadedUser;
use Symfony\Component\HttpFoundation\Request;

class GraphEvent
{
    const GRAPH = "graph";

    private $loadedUser;
    private $request;

    public function __construct(Request $request, LoadedUser $loadedUser) {
        $this->request = $request;
        $this->loadedUser = $loadedUser;
    }

    public function getLoadedUser(): LoadedUser
    {
        return $this->loadedUser;
    }

    public function getRequest(): Request
    {
        return $this->request;
    }
}
