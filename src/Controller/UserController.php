<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class UserController extends BaseController
{
    /**
     * @Route("api/user/update_goal", name="app_update_user_goal", methods={"POST"})
     */
    public function updateGoal(Request $request): Response
    {
        $data = json_decode($request->getContent(), true);

        $healthTrackType = $data['healthTrackType'];
        $value = $data['value'];

        $this->getUser()->setGoal($healthTrackType, $value);

        $this->getDoctrine()->getManager()->flush();

        return $this->json(null);
    }
}