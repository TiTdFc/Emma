<?php

namespace App\Controller;

use App\Entity\Interaction;
use App\Entity\User;
use App\Repository\EventRepository;
use App\Repository\InteractionRepository;
use App\Repository\StaticEntryRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Class ReportsController
 * @package App\Controller
 * @Route("/reports")
 */
class ReportsController extends AbstractController
{
    /**
     * @Route("/interactions", name="interactions_user_list")
     * @param UserRepository $userRepository
     * @return Response
     */
    public function interactionUserList(UserRepository $userRepository)
    {
        $users = $userRepository->findAll();

        return $this->render('reports/interaction_user_list.html.twig',
            array(
                'users' => $users
            ));
    }

    /**
     * @Route("/interactions/{userId}", name="interactions_by_user")
     * @param UserRepository $userRepository
     * @param InteractionRepository $interactionRepository
     * @param int $userId
     * @return Response
     */
    public function interactionsByUser(UserRepository $userRepository, InteractionRepository $interactionRepository, int $userId, StaticEntryRepository $staticEntryRepository): Response
    {
        $user = $userRepository->findOrException($userId);

        $staticEntry = $staticEntryRepository->find(1);

//        dd($staticEntry);

        $interactions = $interactionRepository->findBy(array('participantId' => $userId, 'token' => 'BE3D7B47-50CE-42F2-B97F-E325FF011DB0'));

//        foreach($interactions as $interaction) {
//            foreach($interaction->getStaticEntry() as $staticEntry) {
//                dump($staticEntry);
//            }
//            die;
//        }
//
//        dd($interactions);

        return $this->render('reports/interactions_by_user.html.twig',
            array(
                'user'          => $user,
                'interactions'  => $interactions
            ));
    }

    /**
     * @Route("/events/{userId}", name="events_by_user")
     * @param UserRepository $userRepository
     * @param EventRepository $eventRepository
     * @param int $userId
     * @return Response
     */
    public function eventsByUser(UserRepository $userRepository, EventRepository $eventRepository, int $userId): Response
    {
        $user = $userRepository->findOrException($userId);
        $events = $eventRepository->findBy(array('participantId' => $userId));

        return $this->render('reports/events_by_user.html.twig',
            array(
                'user'      => $user,
                'events'    => $events
            ));
    }

}