<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\Routing\Annotation\Route;

class UserDownloadController extends AbstractController
{
	/**
	 * @Route("/user-download", name="user-download")
	 */
	public function userDownloadView(): Response
	{
		return $this->render('user/app_download.html.twig');
	}

}