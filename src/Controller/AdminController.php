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
use App\Repository\UserRepository;
use App\Utility\TimeSpec;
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
        $users = $usersRepo->findAll();

        return $this->render('admin/admin_user_list.html.twig', array(
            'users'     => $users,
            'doctrine'  => $doctrine,
        ));
    }

    /**
     * @Route("/all-users/update", name="admin_all_user_update")
     * @param UserRepository $userRepository
     */
    public function allUserUpdate(UserRepository $userRepository)
    {
        $users = $userRepository->findAll();
        $em = $this->getDoctrine()->getManager();

        foreach ($users as $user) {
            $em->persist($user);

            $user->setMtet1($this->addSpecEvent($user, '08:00:00', 'Morning'));
            $user->setMtet2($this->addSpecEvent($user, '12:00:00', 'Noon'));
            $user->setMtet3($this->addSpecEvent($user, '17:00:00', 'Evening'));
            $user->setMtet4($this->addSpecEvent($user, '20:00:00', 'Night'));

            $em->persist($user);
        }

        $em->flush();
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
            $user->setRegisteredUtcOffset("-700");
            $user->setLastLoginLocal(new DateTime("now"));
            $user->setLastLoginUtcOffset("-700");
            $user->setLastUpdatedLocal(new DateTime("now"));
            $user->setLastUpdatedUtcOffset("-700");

            if($request->request->get('user')['program'] === 'davis') {
                $user->setGolPEX(150);
                $user->setGolMEX(12);
                $user->setGolWEX(3);
            }

            $em->persist($user);

			$user->setMtet1($this->addSpecEvent($user, '08:00:00', 'Morning'));
			$user->setMtet2($this->addSpecEvent($user, '12:00:00', 'Noon'));
			$user->setMtet3($this->addSpecEvent($user, '17:00:00', 'Evening'));
			$user->setMtet4($this->addSpecEvent($user, '20:00:00', 'Night'));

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
	
	public function addSpecEvent($user, $startTime, $title)
	{
		$token =  self::guidv4();
		
		// add the event:
		self::addSpecEventGuts($token, $user, $startTime, $title, "create");
		
		// delete the event to effectively disable it:
		self::addSpecEventGuts($token, $user, $startTime, $title, "delete");
		
		return $token;
	}
	
	public function addSpecEventGuts($token, $user, $startTime, $title, $action)
	{
		$doctrine = $this->getDoctrine();
		
		$em = $doctrine->getManager();

		// set the special events to start at some special early date:
		$timeSpecDate = new TimeSpec('2019-06-03 00:00:00');
		
		$startTimeSpec = new TimeSpec($startTime, TimeSpec::timeFormat);
		
		$event = new Event($user);
		
		$event->setStartTime($startTimeSpec->dateTime);
		
		$endTimeSpec = $startTimeSpec->getThirtyMinLater();
		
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
		$event->setIsHealthTrack(true);
		$event->setRecurringHide(true);
		
		$event->setEventToken($token);
		
		$em->persist($event);
		$em->flush();
		
		return $token;
	}
	
	public static function guidv4($data = null)
	{
		// Generate 16 bytes (128 bits) of random data or use the data passed into the function.
		$data = $data ?? random_bytes(16);
		assert(strlen($data) == 16);
		
		// Set version to 0100
		$data[6] = chr(ord($data[6]) & 0x0f | 0x40);
		// Set bits 6-7 to 10
		$data[8] = chr(ord($data[8]) & 0x3f | 0x80);
		
		// Output the 36 character UUID.
		return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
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