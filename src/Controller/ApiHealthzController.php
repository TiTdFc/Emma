<?php

namespace App\Controller;

use Symfony\Component\Routing\Annotation\Route;
class ApiHealthzController extends APIController {
    /**
     * @Route("/api/healthz", name="api_healthz", methods={"GET"})
     */
    public function healthz() {
        return $this->json([]);
    }
}