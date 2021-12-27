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
use App\Repository\EntryRepository;
use App\Repository\UserRepository;
use App\Utility\TimeSpec;
use App\Utility\Uuid;
use DateTime;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\Encoder\UserPasswordEncoderInterface;


/**
 * Class AdminController
 * @package App\Controller
 * @Route("/admin")
 */
class AdminController extends AbstractController
{
    /**
     * @Route("/", name="admin_home")
     */
    public function adminHome(): Response
    {
        $em = $this->getDoctrine()->getManager();

        $accessLog = new AccessLog();
        $accessLog->setUserId($this->getUser()->getId());
        $accessLog->setDescription("Admin Home: " . $this->getUser()->getUserIdentifier());

        $em->persist($accessLog);
        $em->flush();

        $doctrine = $this->getDoctrine();

        $usersRepo = $doctrine->getRepository(User::class);
        $users = $usersRepo->findBy(array('deactivated' => null));

        return $this->render('admin/admin_user_list.html.twig', array(
            'users'     => $users,
            'doctrine'  => $doctrine,
        ));
    }

    /**
     * @Route("/all-users/update", name="admin_all_user_update")
     * @param UserRepository $userRepository
     */
//    public function allUserUpdate(UserRepository $userRepository)
//    {
//        $users = $userRepository->findAll();
//        $em = $this->getDoctrine()->getManager();
//
//        foreach ($users as $user) {
//            $em->persist($user);
//
//            $user->setMtet1($this->addSpecEvent($user, '08:00:00', 'Morning'));
//            $user->setMtet2($this->addSpecEvent($user, '12:00:00', 'Noon'));
//            $user->setMtet3($this->addSpecEvent($user, '17:00:00', 'Evening'));
//            $user->setMtet4($this->addSpecEvent($user, '20:00:00', 'Night'));
//
//            $em->persist($user);
//        }
//
//        $em->flush();
//    }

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
        UserPasswordEncoderInterface $encoder): Response
    {
        $user = $userRepository->findOrException($id);
        $em = $this->getDoctrine()->getManager();

        $date = new DateTime();
        $newPassword = $user->getUsername() . $date->format('Y-m-d H:i:s');
        $encoded = $encoder->encodePassword($user, $newPassword);
        $user->setPassword($encoded);
        $user->setDeactivated(1);

        $em->persist($user);

        $accessLog = new AccessLog();
        $accessLog->setUserId($this->getUser()->getId());
        $accessLog->setDescription("Delete user: " . $user->getUserIdentifier());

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
    public function adminUserAdd(Request $request, UserPasswordEncoderInterface $encoder): Response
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
            $user->setRegisteredUtcOffset("-0700");
            $user->setLastLoginLocal(new DateTime("now"));
            $user->setLastLoginUtcOffset("-0700");
            $user->setLastUpdatedLocal(new DateTime("now"));
            $user->setLastUpdatedUtcOffset("-0700");

            if($request->request->get('user')['program'] === 'davis') {
                $user->setGolPEX(150);
                $user->setGolMEX(12);
                $user->setGolWEX(3);
            }

            $em->persist($user);

			$user->setMtet1($this->addSpecEvent($user, '08:00:00', 'Morning', 	'1'));
			$user->setMtet2($this->addSpecEvent($user, '12:00:00', 'Noon', 		'2'));
			$user->setMtet3($this->addSpecEvent($user, '17:00:00', 'Evening', 	'3'));
			$user->setMtet4($this->addSpecEvent($user, '20:00:00', 'Night', 		'4'));

            $accessLog = new AccessLog();
            $accessLog->setUserId($this->getUser()->getId());
            $accessLog->setDescription("Adding user: " . $user->getUserIdentifier());

            $em->persist($accessLog);
            $em->flush();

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
		$event->setTimestampUtcOffset('-0700');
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
        UserPasswordEncoderInterface $encoder): Response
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

            $accessLog = new AccessLog();
            $accessLog->setUserId($this->getUser()->getId());
            $accessLog->setDescription("Edit user: " . $user->getUserIdentifier());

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