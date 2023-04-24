<?php
/**
 * Created by PhpStorm.
 * User: jamespettit
 * Date: 5/18/21
 * Time: 3:29 PM
 */

namespace App\Controller;

use App\Entity\GoalSettingData;
use App\Entity\GoalSettingDataExample;
use App\Entity\GoalSettingPlan;
use App\Entity\GoalSettingStrategies;
use App\Entity\GoalSettingTwo;
use App\Entity\Page;
use App\Entity\User;
use App\Entity\WebFormOneData;
use App\Repository\UserRepository;
use App\Utility\UserService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Security\Core\Encoder\UserPasswordEncoderInterface;

/**
 * Class GoalSettingController
 * @package App\Controller
 */
class GoalSettingController extends AbstractController
{
	/**
	 * @Route("/api/goal/plan-template/{lessonId}", name="goal_plan_template", methods={"POST"})
	 *
	 * @param Request $request
	 * @return Response
	 */
	public function goalSettingPlanTemplate(
        Request $request,
        UserService $userService,
        int $lessonId)
	{
        $doctrine = $this->getDoctrine();

        $user = $userService->getUserFromPostData();

		$gsRepo = $doctrine->getRepository(GoalSettingData::class);
		$gsd = $gsRepo->findOneBy(array('userId' => $user->getId(), 'lessonId' => $lessonId));

		return $this->render('web_views/goals_plan_template.html.twig', array(
			'user'  => $user,
			'model' => $gsd,
		));
	}

	/**
	 * @Route("/goal/plan-template/{lessonId}/{userId}", name="goal_plan_template_by_lesson")
	 *
	 * @return Response
	 */
	public function goalSettingPlanTemplateByLesson(
		int $lessonId,
		int $userId,
		UserRepository $userRepository)
	{
		$doctrine = $this->getDoctrine();

		$user = $userRepository->findOneBy(array('id' => $userId));

		$gsRepo = $doctrine->getRepository(GoalSettingData::class);
		$gsd = $gsRepo->findOneBy(array('userId' => $user->getId(), 'lessonId' => $lessonId));

		return $this->render('web_views/goals_plan_template_admin.html.twig', array(
			'user'  => $user,
			'model' => $gsd,
		));
	}

	/**
	 * @Route("/goal/form-one", name="goal_form_one")
	 *
	 * @return Response
	 */
	public function goalSettingOne()
	{
		$user = $this->getUser();

		$doctrine = $this->getDoctrine();

		$wfRepo = $doctrine->getRepository(WebFormOneData::class);
		$wf1 = $wfRepo->findOneBy(array('userId' => $user->getId()));

		return $this->render('web_views/goals1_template.html.twig', array(
			'user'  => $user,
			'model' => $wf1,
		));
	}

	/**
	 * @Route("/goal/form-two", name="goal_form_two")
	 *
	 * @return Response
	 */
	public function goalSettingTwo()
	{
		$user = $this->getUser();

		return $this->render('web_views/goals2_template.html.twig', array(
			'user' => $user,
		));
	}

	/**
	 * @Route("/goal/form-three", name="goal_form_three")
	 *
	 * @return Response
	 */
	public function goalSettingThree()
	{
		$user = $this->getUser();

        $doctrine = $this->getDoctrine();

        $gsRepo = $doctrine->getRepository(GoalSettingStrategies::class);
        $gs3 = $gsRepo->findOneBy(array('userId' => $user->getId()));

		return $this->render('web_views/goals3_template.html.twig', array(
			'user'  => $user,
			'model' => $gs3,
		));
	}

	/**
	 * @Route("/goal/form-four", name="goal_form_four")
	 *
	 * @return Response
	 */
	public function goalSettingFour()
	{
		$user = $this->getUser();

        $doctrine = $this->getDoctrine();

        $gsRepo = $doctrine->getRepository(GoalSettingStrategies::class);
        $gs4 = $gsRepo->findOneBy(array('userId' => $user->getId()));

		return $this->render('web_views/goals4_template.html.twig', array(
			'user'  => $user,
			'model' => $gs4,
		));
	}

	/**
	 * @Route("/goal/form-five/{id}", name="goal_form_five")
	 *
	 * @return Response
	 */
	public function goalSettingFive($id)
	{
		$user = $this->getUser();

        $doctrine = $this->getDoctrine();

        $gsRepo = $doctrine->getRepository(GoalSettingDataExample::class);
        $model = $gsRepo->findOneBy(array('id' => $id));

		return $this->render('web_views/goals5_template.html.twig', array(
			'user'  => $user,
			'model' => $model,
		));
	}

	/**
	 * @Route("/goal/form-six/{id}", name="goal_form_six")
	 *
	 * @return Response
	 */
	public function goalSettingSix($id)
	{
		$user = $this->getUser();

		$doctrine = $this->getDoctrine();

		$gsRepo = $doctrine->getRepository(GoalSettingPlan::class);
		$gs6 = $gsRepo->findOneBy(array('id' => $id));

		return $this->render('web_views/goals6_template.html.twig', array(
			'user'  => $user,
			'model' => $gs6,
		));
	}

	/**
	 * @Route("/goal/form-seven", name="goal_form_seven")
	 *
	 * @return Response
	 */
	public function goalSettingSeven()
	{
		$user = $this->getUser();

		return $this->render('web_views/goals7_template.html.twig', array(
			'user' => $user,
		));
	}

	/**
	 * @Route("/goal/form-eight", name="goal_form_eight")
	 *
	 * @return Response
	 */
	public function goalSettingEight()
	{
		$user = $this->getUser();

		return $this->render('web_views/goals8_template.html.twig', array(
			'user' => $user,
		));
	}

	/**
	 * @Route("/goal/form-nine", name="goal_form_nine")
	 *
	 * @return Response
	 */
	public function goalSettingNine()
	{
		$user = $this->getUser();

		return $this->render('web_views/goals9_template.html.twig', array(
			'user' => $user,
		));
	}

	/**
	 * @Route("/goal/form-how", name="goal_form_how")
	 *
	 * @return Response
	 */
	public function goalSettingHow()
	{
		$user = $this->getUser();

		return $this->render('web_views/goals_how_template.html.twig', array(
			'user' => $user,
		));
	}

	/**
	 * @Route("/goal/form-plan", name="goal_form_plan")
	 *
	 * @return Response
	 */
	public function goalSettingPlan()
	{
		$user = $this->getUser();

		$doctrine = $this->getDoctrine();

		$gsRepo = $doctrine->getRepository(GoalSettingData::class);
		$gsd = $gsRepo->findOneBy(array('id' => 1));

		return $this->render('web_views/goals_plan_template.html.twig', array(
			'user'  => $user,
			'model' => $gsd,
		));
	}

    /**
     * @Route("/goal/form-summary-one", name="goal_form_summary_one")
     *
     * @return Response
     */
    public function goalSettingSummaryOne()
    {
        $user = $this->getUser();

        return $this->render('web_views/goals_summary_one.html.twig', array(
            'user'  => $user,
        ));
    }

    /**
     * @Route("/goal/form-summary-two", name="goal_form_summary_two")
     *
     * @return Response
     */
    public function goalSettingSummaryTwo()
    {
        $user = $this->getUser();

        $doctrine = $this->getDoctrine();

        $wfRepo = $doctrine->getRepository(WebFormOneData::class);
        $wf1 = $wfRepo->findOneBy(array('userId' => $user->getId()));

        return $this->render('web_views/goals_summary_two.html.twig', array(
            'user'  => $user,
            'model' => $wf1,
        ));
    }

    /**
     * @Route("/goal/form-summary-three", name="goal_form_summary_three")
     *
     * @return Response
     */
    public function goalSettingSummaryThree()
    {
        $user = $this->getUser();

        $doctrine = $this->getDoctrine();

        $gsRepo = $doctrine->getRepository(GoalSettingStrategies::class);
        $gsSummary = $gsRepo->findOneBy(array('userId' => $user->getId()));

        return $this->render('web_views/goals_summary_three.html.twig', array(
            'user'  => $user,
            'model' => $gsSummary,
        ));
    }


	/**
	 * @Route("/goal/form-two-dynamic/{id}", name="goal_form_two_dynamic")
	 *
	 * @return Response
	 */
	public function goalSettingTwoDynamic($id)
	{
		$user = $this->getUser();

		$doctrine = $this->getDoctrine();

		$gsRepo = $doctrine->getRepository(GoalSettingTwo::class);
		$gs = $gsRepo->findOneBy(array('id' => $id));

		return $this->render('web_views/goal_setting_two_dynamic.html.twig', array(
			'user'  => $user,
			'model' => $gs,
		));
	}

    /**
     * @Route("/goal/form-five-highlight/{id}", name="goal_form_five_highlight")
     *
     * @return Response
     */
    public function goalSettingFiveHighlight($id)
    {
        $user = $this->getUser();

        $doctrine = $this->getDoctrine();

        $pageRepo = $doctrine->getRepository(Page::class);
        $page = $pageRepo->findOneBy(array('id' => $id));

        $gsRepo = $doctrine->getRepository(GoalSettingDataExample::class);
        $gs = $gsRepo->findOneBy(array('id' => 4));

        return $this->render('pages/goal_setting_five_highlight.html.twig', array(
            'user'  => $user,
            'model' => $gs,
            'page'  => $page,
        ));
    }

}