<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

/**
 * Class PagesController
 * @package App\Controller
 * @Route("/lessons")
 */
class LessonsController extends AbstractController
{
    /**
     * @Route("/list", name="lesson_list")
     *
     * @return Response
     */
    public function lessonList()
    {
        $user = $this->getUser();
        $doctrine = $this->getDoctrine();

        return $this->render("pages/lesson_list.html.twig", array(
            'user'      => $user,
            'doctrine'  => $doctrine
        ));
    }
}