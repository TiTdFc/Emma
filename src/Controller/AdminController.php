<?php
/**
 * Created by PhpStorm.
 * User: jamespettit
 * Date: 5/10/21
 * Time: 3:59 PM
 */

namespace App\Controller;

use App\Entity\User;
use App\Form\UserType;
use DateTime;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\Encoder\MessageDigestPasswordEncoder;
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
    public function adminHome()
    {
        $doctrine = $this->getDoctrine();

        $usersRepo = $doctrine->getRepository(User::class);
        $users = $usersRepo->findAll();

        return $this->render('admin/admin_user_list.html.twig', array(
            'users'     => $users,
            'doctrine'  => $doctrine,
        ));
    }


    /**
     * @Route("/users/add", name="admin_user_add", methods="GET|POST")
     * @param Request $request
     * @param UserPasswordEncoderInterface $encoder
     * @return Response
     * @throws \Exception
     */
    public function adminUserAdd(Request $request, UserPasswordEncoderInterface $encoder)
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
            $user->setRegisteredUtcoffset("-700");
            $user->setLastLoginLocal(new DateTime("now"));
            $user->setLastLoginUtcoffset("-700");
            $user->setLastUpdatedLocal(new DateTime("now"));
            $user->setLastUpdatedUtcoffset("-700");

            if($request->request->get('user')['program'] === 'davis') {
                $user->setGolPEX(150);
                $user->setGolMEX(12);
                $user->setGolWEX(3);
            }

            $em->persist($user);
            $em->flush();

            return $this->redirectToRoute('admin_home');
        }

        return $this->render('user/new.html.twig', [
            'user' => $user,
            'form' => $form->createView(),
        ]);
    }


    /**
     * @Route("/user/edit/{id}", name="admin_user_edit", methods="GET|POST")
     * @param Request $request
     * @param $id
     * @param UserPasswordEncoderInterface $encoder
     * @return Response
     */
    public function adminUserEdit(Request $request, $id, UserPasswordEncoderInterface $encoder)
    {
        $doctrine = $this->getDoctrine();

        $usersRepo = $doctrine->getRepository(User::class);
        $user = $usersRepo->findOneBy(array('id' => $id));

        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em = $this->getDoctrine()->getManager();

            $plainPassword = $request->request->get('user')['password'];
            $encoded = $encoder->encodePassword($user, $plainPassword);
            $user->setPassword($encoded);

            $em->persist($user);
            $em->flush();

            return $this->redirectToRoute('admin_home');
        }

        return $this->render('user/new.html.twig', [
            'user' => $user,
            'form' => $form->createView(),
        ]);
    }

    /**
     * @Route("/reports", name="admin_reports", methods="GET|POST")
     * @return Response
     */
    public function reportsPage()
    {
        return $this->render('admin/reports.html.twig', []);
    }

    /**
     * @Route("/download/table", name="admin_download_table", methods="GET|POST")
     * @return Response
     */
    public function tableDownloadPage()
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