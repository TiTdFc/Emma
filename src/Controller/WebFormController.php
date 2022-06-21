<?php

namespace App\Controller;

use App\Entity\Page;
use App\Entity\SkillsQuizPreview;
use App\Entity\WebFormOne;
use App\Entity\WebFormSeven;
use App\Entity\WebFormSix;
use App\Entity\WebFormThree;
use App\Entity\WebFormTwo;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

/**
 * Created by PhpStorm.
 * User: jamespettit
 * Date: 3/10/21
 * Time: 11:58 AM
 */

/**
 * Class WebFormController
 * @package App\Controller
 */
class WebFormController extends AbstractController
{
	/**
	 * @Route("/web/form-one", name="web_form_one")
	 *
	 * @return Response
	 */
	public function webFormOne()
	{
		$user = $this->getUser();

		$question = "Choose the areas most important to you (up to 4):";
		$options = array(
			1 => "Scheduling and keeping appointments",
			2 => "Scheduling time to work towards goals",
			3 => "Managing medications",
			4 => "Managing finances",
			5 => "Keeping track of conversations, movies, and books",
			6 => "Planning steps to accomplish a task",
			7 => "Remembering day to day things",
			8 => "Remembering important events",
		);

		$hint = 'Please select at least one area the time schedule can help you with.';

//        $entityManager = $this->getDoctrine()->getManager();
//
//        $wf1 = new WebFormOne();
//
//        $wf1->setHint($hint);
//        $wf1->setOptions($options);
//        $wf1->setQuestion($question);
//
//        $entityManager->persist($wf1);
//        $entityManager->flush();


		return $this->render('web_views/web1_template.html.twig', array(
			'user'      => $user,
			'question'  => $question,
			'options'   => $options,
			'hint'      => $hint,
		));
	}

	/**
	 * @Route("/web/form-two/{id}", name="web_form_two")
	 * @param $id
	 *
	 * @return Response
	 */
	public function webFormTwo($id)
	{
		$user = $this->getUser();

		$doctrine = $this->getDoctrine();

		$webFormRepo = $doctrine->getRepository(WebFormTwo::class);
		$wf2 = $webFormRepo->findOneBy(array('id' => $id));

		return $this->render('web_views/web2_template.html.twig', array(
			'user'  => $user,
			'wf2'   => $wf2,
		));
	}

	/**
	 * @Route("/web/form-three/{id}", name="web_form_three")
	 * @param $id
	 *
	 * @return Response
	 */
	public function webFormThree($id)
	{
		$user = $this->getUser();

		$doctrine = $this->getDoctrine();

		$webFormRepo = $doctrine->getRepository(WebFormThree::class);
		$wf3 = $webFormRepo->findOneBy(array('id' => $id));

		return $this->render('web_views/web3_template.html.twig', array(
			'user'      => $user,
			'wf3'       => $wf3,
		));
	}

	/**
	 * @Route("/web/form-four", name="web_form_four")
	 *
	 * @return Response
	 */
	public function webFormFour()
	{
		$user = $this->getUser();

		return $this->render('web_views/web4_template.html.twig', array(
			'user' => $user,
		));
	}

    /**
     * @Route("/web/form-five/{id}", name="web_form_five")
     *
     * @param $id
     * @return Response
     */
    public function webFormFive($id)
    {
        $user = $this->getUser();

        $doctrine = $this->getDoctrine();

        $webFormRepo = $doctrine->getRepository(WebFormThree::class);
        $wf5 = $webFormRepo->findOneBy(array('id' => $id));

        return $this->render('web_views/web5_template.html.twig', array(
            'user'  => $user,
            'model' => $wf5,
        ));
    }

    /**
     * @Route("/web/form-six/{id}", name="web_form_six")
     * @param $id
     *
     * @return Response
     */
    public function webFormSix($id)
    {
        $user = $this->getUser();

        $doctrine = $this->getDoctrine();

        $webFormRepo = $doctrine->getRepository(WebFormSix::class);
        $wf6 = $webFormRepo->findOneBy(array('id' => $id));

        return $this->render('web_views/web6_template.html.twig', array(
            'user'  => $user,
            'model' => $wf6,
        ));
    }

    /**
     * @Route("/web/form-seven/{id}", name="web_form_seven")
     * @param $id
     *
     * @return Response
     */
    public function webFormSeven($id): Response
    {
        $user = $this->getUser();

        $doctrine = $this->getDoctrine();

        $pageRepo = $doctrine->getRepository(Page::class);
        $page = $pageRepo->findOneBy(array('id' => 253));

        $webFormRepo = $doctrine->getRepository(WebFormSeven::class);
        $wf7 = $webFormRepo->findOneBy(array('id' => $id));

        return $this->render('pages/web_form_seven.html.twig', array(
            'user'  => $user,
            'model' => $wf7,
            'page'  => $page,
        ));
    }

    /**
     * @Route("/web/tech-quiz-1", name="web_tech_quiz_1")
     *
     * @return Response
     */
    public function webTechQuiz(): Response
    {
        $user = $this->getUser();

        return $this->render('pages/tech_comfort_1.html.twig', array(
            'user'  => $user,
        ));
    }

    /**
     * @Route("/web/tech-quiz-2", name="web_tech_quiz_2")
     *
     * @return Response
     */
    public function webTechQuizTwo(): Response
    {
        $user = $this->getUser();

        return $this->render('pages/tech_comfort_2.html.twig', array(
            'user'  => $user,
        ));
    }

    /**
     * @Route("/web/skills-preview/{id}", name="web_skills_preview")
     * @param $id
     *
     * @return Response
     */
    public function webSkillsQuizPreview($id): Response
    {
        $user = $this->getUser();

        $doctrine = $this->getDoctrine();

        $sqRepo = $doctrine->getRepository(SkillsQuizPreview::class);
        $sqp = $sqRepo->findOneBy(array('id' => $id));

        return $this->render('pages/skills_quiz_preview.html.twig', array(
            'user'  => $user,
            'model' => $sqp,
        ));
    }
}