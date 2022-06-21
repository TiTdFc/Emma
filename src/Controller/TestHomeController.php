<?php

namespace App\Controller;

use App\Entity\TrainingEvent;
use DateTime;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Finder\Finder;

/**
 * Created by PhpStorm.
 * User: jamespettit
 * Date: 9/22/20
 * Time: 2:47 PM
 */

/**
 * Class TestHomeController
 * @package App\Controller
 */
class TestHomeController extends AbstractController
{
	/**
	 * @Route("/test", name="test_home")
	 *
	 * @return Response
	 */
	public function test()
	{
		return $this->render(
			'home/test.framer.html.twig',
			array(
				'navs' => 'empty'));
	}

    /**
     * @Route("/test-video", name="test_video")
     *
     * @return Response
     */
    public function testVideo()
    {
        return $this->render('home/test-video.html.twig', array());
    }
}