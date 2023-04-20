<?php
/**
 * Created by PhpStorm.
 * User: jamespettit
 * Date: 5/10/21
 * Time: 3:59 PM
 */

namespace App\Controller;

use App\Entity\AccessLog;
use App\Entity\Event;
use App\Entity\User;
use App\Form\UserType;
use App\Repository\AccessLogRepository;
use App\Repository\EntryRepository;
use App\Repository\UserRepository;
use App\Utility\AccessLogTracker;
use App\Utility\TimeSpec;
use App\Utility\Uuid;
use DateTime;
use Symfony\Component\Finder\Finder;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\Encoder\UserPasswordEncoderInterface;


/**
 * Class AdminController
 * @package App\Controller
 * @Route("/admin")
 */
class AdminController extends BaseController
{
    /**
     * @Route("/", name="admin_home")
     */
    public function adminHome(
        Request $request,
        UserRepository $userRepository,
        AccessLogRepository $accessLogRepository): Response
    {
        $users = $userRepository->findBy(array('deactivated' => null));

        $userIds = array_map(function(User $user) {
            return $user->getId();
        }, $users);

        $accessLogCounts = $accessLogRepository->countByUser($userIds);

        // Map the userId to the count for easy access
        $userIdToAccessLogCount = [];
        foreach ($accessLogCounts as $accessLogCount) {
            $userId = $accessLogCount["userId"];
            $count = $accessLogCount["count"];
            $userIdToAccessLogCount[$userId] = $count;
        }

        // If a user has no access log entries, set the value to 0
        foreach ($users as $user) {
            if ($user->getId() === null) {
                continue;
            }

            if (!array_key_exists($user->getId(), $userIdToAccessLogCount)) {
                $userIdToAccessLogCount[$user->getId()] = 0;
            }
        }

        return $this->render('admin/admin_user_list.html.twig', array(
            'users' => $users,
            'userIdToAccessLogCount' => $userIdToAccessLogCount
        ));
    }

	/**
	 * @Route("/user/goal-setting-lessons/{id}", name="goal_setting_lessons")
	 * @param $id
	 * @return Response
	 */
	public function listLessonsForGoalSetting($id)
	{
		return $this->render('admin/goal_setting_lessons.html.twig', array(
			'userId' => $id
		));
	}

	/**
	 * @Route("/user/access-logs/{id}", name="admin_user_access_log", methods="GET|POST")
	 * @param Request $request
	 * @param $id
	 * @param UserRepository $userRepository
	 * @return Response
	 */
	public function adminAccessLogsByUser(Request $request, $id, UserRepository $userRepository): Response
	{
		$user = $userRepository->find($id);
		$doctrine = $this->getDoctrine();

		$logRepo = $doctrine->getRepository(AccessLog::class);
		$logs = $logRepo->findBy(array('userId' => $user->getId()));

		return $this->render('user/access_logs.html.twig', [
			'user' => $user,
			'logs' => $logs,
		]);
	}

    /**
     * @Route("/view-files", name="admin_view_files")
     */
    public function adminViewFiles()
    {
        $finder = new Finder();

        // find the csv directory
        $dir = $_SERVER["DOCUMENT_ROOT"] . '/csv';

        // find all files in the csv directory
        $finder->files()->in($dir);

		// sort by name
	    $finder->sortByName();

        return $this->render('admin/admin_files_list.html.twig', array(
            'finder'     => $finder,
        ));
    }

    /**
     * @Route("/users/delete/{id}", name="admin_user_delete", methods="GET|POST")
     * @param Request $request
     * @param $id
     * @param UserRepository $userRepository
     * @param UserPasswordEncoderInterface $encoder
     * @return Response
     */
    public function adminDeactivateUser(
        Request $request,
        $id,
        UserRepository $userRepository,
        UserPasswordEncoderInterface $encoder,
        AccessLogTracker $accessLogTracker): Response
    {
        $user = $userRepository->findOrException($id);
        $em = $this->getDoctrine()->getManager();

        $date = new DateTime();
        $newPassword = $user->getUsername() . $date->format('Y-m-d H:i:s');
        $encoded = $encoder->encodePassword($user, $newPassword);
        $user->setPassword($encoded);
        $user->setDeactivated(1);

        $em->persist($user);

        $accessLog = $accessLogTracker->trackWeb('delete', "Delete user: " . $user->getUserIdentifier());

        $em->persist($accessLog);
        $em->flush();

        return $this->redirectToRoute('admin_home');
    }

    /**
     * @Route("/users/add", name="admin_user_add", methods="GET|POST")
     * @param Request $request
     * @param UserPasswordEncoderInterface $encoder
     * @return Response
     * @throws \Exception
     */
    public function adminUserAdd(
        Request $request,
        UserPasswordEncoderInterface $encoder,
        UserRepository $userRepository,
        AccessLogTracker $accessLogTracker): Response
    {
        $user = new User();
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em = $this->getDoctrine()->getManager();

            $plainPassword = $request->request->get('user')['password'];
            $encoded = $encoder->encodePassword($user, $plainPassword);
            $user->setPassword($encoded);

            $user->setToken(md5(rand()));
            $user->setRegisteredLocal(new DateTime("now"));
            $user->setRegisteredUtcOffset("-0800");
            $user->setLastLoginLocal(new DateTime("now"));
            $user->setLastLoginUtcOffset("-0800");
            $user->setLastUpdatedLocal(new DateTime("now"));
            $user->setLastUpdatedUtcOffset("-0800");

            if($request->request->get('user')['program'] === 'davis') {
                $user->setGolPEX(150);
                $user->setGolMEX(12);
                $user->setGolWEX(3);
            }

            // Check if the username is already taken
            if ($userRepository->findOneBy(['username' => $user->getUsername()])) {
                $this->addFlash('danger', "Can not create user. User with username '{$user->getUsername()}' already exists");
            } else {
                $accessLog = $accessLogTracker->trackWeb('admin_create_user', "Adding user: " . $user->getUserIdentifier());

                $em->persist($user);
                $em->persist($accessLog);
                $em->flush();
            }

			return $this->redirectToRoute('admin_home');
        }

        return $this->render('user/new.html.twig', [
            'user' => $user,
            'form' => $form->createView(),
        ]);
    }
	
	public function addSpecEvent($user, $startTime, $title, $slot)
	{
		$token =  Uuid::guidv4();
		
		// add the event:
		self::addSpecEventGuts($token, $user, $startTime, $title, "create", $slot);
		
		// delete the event to effectively disable it:
		self::addSpecEventGuts($token, $user, $startTime, $title, "delete", $slot);
		
		return $token;
	}
	
	public function addSpecEventGuts($token, $user, $startTime, $title, $action, $slot)
	{
		$doctrine = $this->getDoctrine();
		
		$em = $doctrine->getManager();

		$todayDate = new DateTime();
		
		$todayDateString = $todayDate->format(TimeSpec::dateAtMidnightFormat);
		
		$timeSpecDate = new TimeSpec($todayDateString);
		
		$startTimeSpec = new TimeSpec($startTime, TimeSpec::timeFormat);
		
		$event = new Event($user);
		
		$event->setStartTime($startTimeSpec->dateTime);
		
		// 18 minutes for optimal event height:
		$endTimeSpec = $startTimeSpec->getEighteenMinLater();
		
		$event->setEndTime($endTimeSpec->dateTime);
		
		$event->setTaskTitle($title);
		
		$event->setTaskDescription('');
		
		$event->setReminderAtEvent(true);
		$event->setRecurring(true);
		$event->setRecurringFrequency(Event::RECURRING_DAILY);
		$event->setAction($action);
		$event->setRecurringStartDate($timeSpecDate->dateTime);
		$event->setEventDate($timeSpecDate->dateTime);
		$event->setTimestampLocal($timeSpecDate->dateTime);
		$event->setEventType(Event::EVENT_TYPE_SCHEDULED);
		$event->setTimestampUtcOffset('-0800');
		$event->setHealthTrackType(Event::TRACK_TYPE_MEDICATION);
		$event->setHealthTrackGoal($slot);
		$event->setIsHealthTrack(true);
		$event->setRecurringHide(true);
		
		$event->setEventToken($token);
		
		$em->persist($event);
		$em->flush();
		
		return $token;
	}

    /**
     * @Route("/user/edit/{id}", name="admin_user_edit", methods="GET|POST")
     * @param Request $request
     * @param $id
     * @param UserRepository $userRepository
     * @param UserPasswordEncoderInterface $encoder
     * @return Response
     */
    public function adminUserEdit(
        Request $request,
        $id,
        UserRepository $userRepository,
        UserPasswordEncoderInterface $encoder,
        AccessLogTracker $accessLogTracker): Response
    {
        $user = $userRepository->find($id);

        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em = $this->getDoctrine()->getManager();

//            if ($request->request->get('user')['password']) {
                $plainPassword = $request->request->get('user')['password'];
                $encoded = $encoder->encodePassword($user, $plainPassword);
                $user->setPassword($encoded);
//            }

            $em->persist($user);


            $accessLog = $accessLogTracker->trackWeb('admin_user_edit', "Edit user: " . $user->getUserIdentifier());

            $em->persist($accessLog);
            $em->flush();

            return $this->redirectToRoute('admin_home');
        }

        return $this->render('user/edit.html.twig', [
            'user' => $user,
            'form' => $form->createView(),
        ]);
    }

    /**
     * @Route("/user/show-orphans/{id}", name="admin_user_orphan_list", methods="GET|POST")
     * @param Request $request
     * @param $id
     * @param UserRepository $userRepository
     * @return Response
     */
    public function adminUserOrphanList(
        Request $request,
        $id,
        UserRepository $userRepository,
        EntryRepository $entryRepository): Response
    {
        $user = $userRepository->find($id);

        $queryBuilder = $entryRepository->createQueryBuilder('e');

        $orphans =
            $queryBuilder
                ->andWhere("e.entryType = 'note'")
                ->andWhere(
                    $queryBuilder->expr()->orX(
                        $queryBuilder->expr()->isNull('e.folderToken'),
                        $queryBuilder->expr()->eq('e.folderToken', ':empty')
                    )
                )
                ->andWhere('e.user = :participant')
                ->setParameter('participant', $user)
                ->setParameter('empty', '')
                ->orderBy('e.entryId', 'ASC')
                ->getQuery()
                ->getResult();

        return $this->render('entry/orphaned_notes_by_user.html.twig', [
            'user' => $user,
            'entries' => $orphans,
        ]);
    }

    /**
     * @Route("/reports", name="admin_reports", methods="GET|POST")
     * @return Response
     */
    public function reportsPage(): Response
    {
        return $this->render('admin/reports.html.twig', []);
    }

    /**
     * @Route("/download/full-table", name="admin_download_full_table", methods="GET|POST")
     * @return Response
     */
    public function tableDownloadFullTable(): Response
    {
        return $this->render('admin/download_full_table.html.twig', []);
    }

    /**
     * @Route("/download/table", name="admin_download_table", methods="GET|POST")
     * @return Response
     */
    public function tableDownloadPage(): Response
    {
        return $this->render('admin/download_table.html.twig', []);
    }

    /**
     * @Route("/download/taps", name="admin_download_taps", methods="GET|POST")
     * @return Response
     */
    public function tapsDownloadPage()
    {
        return $this->render('admin/download_taps.html.twig');
    }
}