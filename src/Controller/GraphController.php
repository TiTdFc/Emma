<?php

namespace App\Controller;

use App\Entity\Event;
use App\Entity\User;
use App\Form\DateRangeFormType;
use App\Form\Model\DateRangeModel;
use App\Form\Model\UserDateRangeModel;
use App\Form\UserDateRangeFormType;
use App\Report\ReportService;
use App\Repository\EventRepository;
use App\Repository\UserRepository;
use App\Tracking\InteractionTracker;
use App\Utility\DateRange;
use DateInterval;
use DateTime;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Encoder\UserPasswordEncoderInterface;

class GraphController extends BaseController
{
    /**
     * @var InteractionTracker
     */
    private $interactionTracker;

    public function __construct(InteractionTracker $interactionTracker)
    {
        $this->interactionTracker = $interactionTracker;
    }

    private function createDateRangeForm(FormFactoryInterface $formFactory, string $method = 'GET'): FormInterface {
        return $formFactory->createNamed(
            '',
            DateRangeFormType::class,
            new DateRangeModel(),
            [
                'csrf_protection' => false,
                'method' => $method,
            ]
        );
    }

    private function createUserDateRangeForm(FormFactoryInterface $formFactory, string $method = 'POST', string $action = null): FormInterface {
        $options = [
            'csrf_protection' => false,
            'method' => $method,
        ];

        if (null !== $action) {
            $options['action'] = $action;
        }

        return $formFactory->createNamed(
            '',
            UserDateRangeFormType::class,
            new UserDateRangeModel(),
            $options
        );
    }

    private function getDateRangeFromRequest(Request $request, FormInterface $form, string $timeRange = 'week'): DateRange
    {
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            /** @var DateRangeModel $data */
            $data = $form->getData();

            $start = $data->getStart();
            $end = $data->getEnd();
        } elseif($timeRange === 'week') {
            $range = DateRange::weekFromDateTime(new DateTime());
            $start = $range->getStart();
            $end = $range->getEnd();
        } elseif($timeRange === 'month') {
            $range = DateRange::monthFromDateTime(new DateTime());
            $start = $range->getStart();
            $end = $range->getEnd();
        } elseif($timeRange === 'year') {
            $range = DateRange::yearFromDateTime(new DateTime());
            $start = $range->getStart();
            $end = $range->getEnd();
        }

        return new DateRange($start, $end);
    }

    private function submitJsonForm(Request $request, FormInterface $form): FormInterface
    {
        $data = json_decode($request->getContent(), true);
        $form->submit($data);
        if (!$form->isSubmitted()) {
            throw new BadRequestHttpException('No form data provided');
        }

        if (!$form->isValid()) {
            throw new BadRequestHttpException('Form data is not valid');
        }

        return $form;
    }

    private function getUserFromCredentials(
        UserRepository $userRepository,
        UserPasswordEncoderInterface $userPasswordEncoder,
        string $username,
        string $password): User
    {
        $user = $userRepository->findOneBy(['username' => $username]);
        if (null === $user) {
            throw new NotFoundHttpException("username '$username' not found");
        }

        $valid = $userPasswordEncoder->isPasswordValid($user, $password);
        if (!$valid) {
            throw new BadRequestHttpException('Invalid user credentials');
        }

        return $user;
    }

    /**
     * @Route("/downloads/graph", name="app_graph_index")
     */
    public function index(): Response {
        return $this->render('graph/index.html.twig');
    }

    /**
     * @Route("/downloads/graph/{userId}/physical", name="app_graph_physical")
     */
    public function physicalReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        FormFactoryInterface $formFactory,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createDateRangeForm($formFactory);
        $dateRange = $this->getDateRangeFromRequest($request, $form, 'week');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->physicalExerciseReport($user, $start, $end);

        return $this->renderForm('graph/physical.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
        ]);
    }

    /**
     * @Route("/api/graph/physical/single_week", name="app_api_graph_physical", methods={"GET", "POST"})
     */
    public function apiPhysicalReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        FormFactoryInterface $formFactory,
        UserPasswordEncoderInterface $userPasswordEncoder): Response
    {
        $form = $this->createUserDateRangeForm(
            $formFactory,
            $request->getMethod(),
            $this->generateUrl('app_api_graph_physical', [], UrlGeneratorInterface::ABSOLUTE_URL)
        );

        if ($request->getContentType() === 'json') {
            $this->submitJsonForm($request, $form);
        } else {
            $form->handleRequest($request);
        }

        $start = null;
        $end = null;

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UserDateRangeModel $data */
            $data = $form->getData();
            $user = $this->getUserFromCredentials($userRepository, $userPasswordEncoder, $data->getUsername(), $data->getPassword());
            $start = $data->getStart();
            $end = $data->getEnd();
        } else {
            $user = $this->getUser();
        }

        if (null === $start || null === $end) {
            $range = DateRange::weekFromDateTime(new DateTime());
            $start = $range->getStart();
            $end = $range->getEnd();
        }

        $report = $reportService->physicalExerciseReport($user, $start, $end);

        return $this->renderForm('graph/physical-raw.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/mental", name="app_graph_mental")
     */
    public function mentalReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        FormFactoryInterface $formFactory,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createDateRangeForm($formFactory);
        $dateRange = $this->getDateRangeFromRequest($request, $form, 'week');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->mentalExerciseReport($user, $start, $end);

        return $this->renderForm('graph/mental.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/api/graph/mental/single_week", name="app_api_graph_mental", methods={"GET", "POST"})
     */
    public function apiMentalReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        FormFactoryInterface $formFactory,
        UserPasswordEncoderInterface $userPasswordEncoder): Response
    {
        $form = $this->createUserDateRangeForm(
            $formFactory,
            $request->getMethod(),
            $this->generateUrl('app_api_graph_mental', [], UrlGeneratorInterface::ABSOLUTE_URL)
        );

        if ($request->getContentType() === 'json') {
            $this->submitJsonForm($request, $form);
        } else {
            $form->handleRequest($request);
        }

        $start = null;
        $end = null;

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UserDateRangeModel $data */
            $data = $form->getData();
            $user = $this->getUserFromCredentials($userRepository, $userPasswordEncoder, $data->getUsername(), $data->getPassword());
            $start = $data->getStart();
            $end = $data->getEnd();
        } else {
            $user = $this->getUser();
        }

        if (null === $start || null === $end) {
            $range = DateRange::weekFromDateTime(new DateTime());
            $start = $range->getStart();
            $end = $range->getEnd();
        }

        $report = $reportService->mentalExerciseReport($user, $start, $end);

        return $this->renderForm('graph/mental-raw.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/wellbeing", name="app_graph_wellbeing")
     * @return Response
     */
    public function wellbeingReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        FormFactoryInterface $formFactory,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createDateRangeForm($formFactory);
        $dateRange = $this->getDateRangeFromRequest($request, $form, 'week');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->wellbeingExerciseReport($user, $start, $end);

        return $this->renderForm('graph/wellbeing.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/api/graph/wellbeing/single_week", name="app_api_graph_wellbeing", methods={"GET", "POST"})
     */
    public function apiWellbeingReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        FormFactoryInterface $formFactory,
        UserPasswordEncoderInterface $userPasswordEncoder): Response
    {
        $form = $this->createUserDateRangeForm(
            $formFactory,
            $request->getMethod(),
            $this->generateUrl('app_api_graph_wellbeing', [], UrlGeneratorInterface::ABSOLUTE_URL)
        );

        if ($request->getContentType() === 'json') {
            $this->submitJsonForm($request, $form);
        } else {
            $form->handleRequest($request);
        }

        $start = null;
        $end = null;

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UserDateRangeModel $data */
            $data = $form->getData();
            $user = $this->getUserFromCredentials($userRepository, $userPasswordEncoder, $data->getUsername(), $data->getPassword());
            $start = $data->getStart();
            $end = $data->getEnd();
        } else {
            $user = $this->getUser();
        }

        if (null === $start || null === $end) {
            $range = DateRange::weekFromDateTime(new DateTime());
            $start = $range->getStart();
            $end = $range->getEnd();
        }

        $report = $reportService->wellbeingExerciseReport($user, $start, $end);

        return $this->renderForm('graph/wellbeing-raw.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/physical/weekly", name="app_graph_physical_weekly")
     */
    public function weeklyPhysicalReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        FormFactoryInterface $formFactory,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createDateRangeForm($formFactory);
        $dateRange = $this->getDateRangeFromRequest($request, $form, 'year');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->physicalExerciseWeeklyReport($user, $start, $end);
        $report->setRoundTo(40);
        $report->setYAxisIncrement(40);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_PHYSICAL);

        return $this->renderForm('graph/physical-weekly.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/api/graph/physical/weekly", name="app_api_graph_physical_weekly", methods={"GET", "POST"})
     */
    public function apiWeeklyPhysicalReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        UserPasswordEncoderInterface $userPasswordEncoder,
        EventRepository $eventRepository,
        FormFactoryInterface $formFactory): Response
    {
        $form = $this->createUserDateRangeForm(
            $formFactory,
            $request->getMethod(),
            $this->generateUrl('app_api_graph_physical_weekly', [], UrlGeneratorInterface::ABSOLUTE_URL)
        );

        if ($request->getContentType() === 'json') {
            $this->submitJsonForm($request, $form);
        } else {
            $form->handleRequest($request);
            if (!$form->isSubmitted() || !$form->isValid()) {
                throw new BadRequestHttpException('Form is not submitted or valid');
            }
        }

        /** @var UserDateRangeModel $data */
        $data = $form->getData();
        $user = $this->getUserFromCredentials($userRepository, $userPasswordEncoder, $data->getUsername(), $data->getPassword());

        $start = $data->getStart();
        $end = $data->getEnd();

        if (!$data->hasStart() || !$data->hasEnd()) {
            $newStart = $eventRepository->getFirstActivity($user, Event::TRACK_TYPE_PHYSICAL);
            if (null === $newStart) {
                $newStart = new DateTime();
            }
            $start = $newStart;

            $end = clone $newStart;
            $end->add(new DateInterval('P18M'));
        }

        $report = $reportService->physicalExerciseWeeklyReport($user, $start, $end);
        $report->setRoundTo(40);
        $report->setYAxisIncrement(40);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_PHYSICAL);

        return $this->renderForm('graph/physical-weekly-raw.html.twig', [
            'form' => $form,
            'report' => $report,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/mental/weekly", name="app_graph_mental_weekly")
     */
    public function weeklyMentalReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        FormFactoryInterface $formFactory,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createDateRangeForm($formFactory);
        $dateRange = $this->getDateRangeFromRequest($request, $form, 'year');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->mentalExerciseWeeklyReport($user, $start, $end);
        $report->setRoundTo(8);
        $report->setYAxisIncrement(8);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_MENTAL);

        return $this->renderForm('graph/mental-weekly.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/api/graph/mental/weekly", name="app_api_graph_mental_weekly", methods={"POST"})
     */
    public function apiWeeklyMentalReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        UserPasswordEncoderInterface $userPasswordEncoder,
        EventRepository $eventRepository,
        FormFactoryInterface $formFactory): Response
    {
        $form = $this->createUserDateRangeForm(
            $formFactory,
            $request->getMethod(),
            $this->generateUrl('app_api_graph_mental_weekly', [], UrlGeneratorInterface::ABSOLUTE_URL)
        );

        if ($request->getContentType() === 'json') {
            $this->submitJsonForm($request, $form);
        } else {
            $form->handleRequest($request);
            if (!$form->isSubmitted() || !$form->isValid()) {
                throw new BadRequestHttpException('Form is not submitted or valid');
            }
        }

        /** @var UserDateRangeModel $data */
        $data = $form->getData();
        $user = $this->getUserFromCredentials($userRepository, $userPasswordEncoder, $data->getUsername(), $data->getPassword());

        $start = $data->getStart();
        $end = $data->getEnd();

        if (!$data->hasStart() || !$data->hasEnd()) {
            $newStart = $eventRepository->getFirstActivity($user, Event::TRACK_TYPE_MENTAL);
            if (null === $newStart) {
                $newStart = new DateTime();
            }
            $start = $newStart;

            $end = clone $newStart;
            $end->add(new DateInterval('P18M'));
        }

        $report = $reportService->mentalExerciseWeeklyReport($user, $start, $end);
        $report->setRoundTo(8);
        $report->setYAxisIncrement(8);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_MENTAL);

        return $this->renderForm('graph/mental-weekly-raw.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/wellbeing/weekly", name="app_graph_wellbeing_weekly")
     * @return Response
     */
    public function weeklyWellbeingReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        FormFactoryInterface $formFactory,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createDateRangeForm($formFactory);
        $dateRange = $this->getDateRangeFromRequest($request, $form, 'year');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->wellbeingExerciseWeeklyReport($user, $start, $end);
        $report->setRoundTo(4);
        $report->setYAxisIncrement(4);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_WELLBEING);

        return $this->renderForm('graph/wellbeing-weekly.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/api/graph/wellbeing/weekly", name="app_api_graph_wellbeing_weekly", methods={"POST"})
     */
    public function apiWeeklyWellbeingReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        UserPasswordEncoderInterface $userPasswordEncoder,
        EventRepository $eventRepository,
        FormFactoryInterface $formFactory): Response
    {
        $form = $this->createUserDateRangeForm(
            $formFactory,
            $request->getMethod(),
            $this->generateUrl('app_api_graph_wellbeing_weekly', [], UrlGeneratorInterface::ABSOLUTE_URL)
        );

        if ($request->getContentType() === 'json') {
            $this->submitJsonForm($request, $form);
        } else {
            $form->handleRequest($request);
            if (!$form->isSubmitted() || !$form->isValid()) {
                throw new BadRequestHttpException('Form is not submitted or valid');
            }
        }

        /** @var UserDateRangeModel $data */
        $data = $form->getData();
        $user = $this->getUserFromCredentials($userRepository, $userPasswordEncoder, $data->getUsername(), $data->getPassword());
        
        $start = $data->getStart();
        $end = $data->getEnd();

        if (!$data->hasStart() || !$data->hasEnd()) {
            $newStart = $eventRepository->getFirstActivity($user, Event::TRACK_TYPE_WELLBEING);
            if (null === $newStart) {
                $newStart = new DateTime();
            }
            $start = $newStart;

            $end = clone $newStart;
            $end->add(new DateInterval('P18M'));
        }

        $report = $reportService->wellbeingExerciseWeeklyReport($user, $start, $end);
        $report->setRoundTo(4);
        $report->setYAxisIncrement(4);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_WELLBEING);

        return $this->renderForm('graph/wellbeing-weekly-raw.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/weight/single_week", name="app_graph_weight_single_week", methods={"GET", "POST"})
     */
    public function weightSingleWeekReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        FormFactoryInterface $formFactory,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createDateRangeForm($formFactory);
        $dateRange = $this->getDateRangeFromRequest($request, $form, 'week');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->weightSingleWeekReport($user, $start, $end);
        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_WEIGHT);

        return $this->renderForm('graph/weight-single-week.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/api/graph/weight/single_week", name="app_api_graph_weight_single_week", methods={"GET", "POST"})
     */
    public function apiWeightWeeklyReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        UserPasswordEncoderInterface $userPasswordEncoder,
        FormFactoryInterface $formFactory): Response
    {
        $form = $this->createUserDateRangeForm(
            $formFactory,
            $request->getMethod(),
            $this->generateUrl('app_api_graph_weight_single_week', [], UrlGeneratorInterface::ABSOLUTE_URL)
        );

        if ($request->getContentType() === 'json') {
            $this->submitJsonForm($request, $form);
        } else {
            $form->handleRequest($request);
            if (!$form->isSubmitted() || !$form->isValid()) {
                throw new BadRequestHttpException('Form is not submitted or valid');
            }
        }

        /** @var UserDateRangeModel $data */
        $data = $form->getData();
        $user = $this->getUserFromCredentials($userRepository, $userPasswordEncoder, $data->getUsername(), $data->getPassword());

        $start = $data->getStart();
        $end = $data->getEnd();

        if (!$data->hasStart() || !$data->hasEnd()) {
            $dateRange = DateRange::weekFromDateTime();
            $start = $dateRange->getStart();
            $end = $dateRange->getEnd();
        }

        $report = $reportService->weightSingleWeekReport($user, $start, $end);
        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_WEIGHT);

        return $this->renderForm('graph/weight-single-week-raw.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/weight/weekly", name="app_graph_weight_weekly")
     * @return Response
     */
    public function weeklyWeightReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        FormFactoryInterface $formFactory,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createDateRangeForm($formFactory);
        $dateRange = $this->getDateRangeFromRequest($request, $form, 'year');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->weightWeeklyReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_WEIGHT);

        return $this->renderForm('graph/weight-weekly.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/api/graph/weight/weekly", name="app_api_graph_weight_weekly", methods={"POST"})
     */
    public function apiWeeklyWeightReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        UserPasswordEncoderInterface $userPasswordEncoder,
        EventRepository $eventRepository,
        FormFactoryInterface $formFactory): Response
    {
        $form = $this->createUserDateRangeForm(
            $formFactory,
            $request->getMethod(),
            $this->generateUrl('app_api_graph_weight_weekly', [], UrlGeneratorInterface::ABSOLUTE_URL)
        );

        if ($request->getContentType() === 'json') {
            $this->submitJsonForm($request, $form);
        } else {
            $form->handleRequest($request);
            if (!$form->isSubmitted() || !$form->isValid()) {
                throw new BadRequestHttpException('Form is not submitted or valid');
            }
        }

        /** @var UserDateRangeModel $data */
        $data = $form->getData();
        $user = $this->getUserFromCredentials($userRepository, $userPasswordEncoder, $data->getUsername(), $data->getPassword());

        $start = $data->getStart();
        $end = $data->getEnd();

        if (!$data->hasStart() || !$data->hasEnd()) {
            $newStart = $eventRepository->getFirstActivity($user, Event::TRACK_TYPE_WEIGHT);
            if (null === $newStart) {
                $newStart = new DateTime();
            }
            $start = $newStart;

            $end = clone $newStart;
            $end->add(new DateInterval('P12M'));
        }

        $report = $reportService->weightWeeklyReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_WEIGHT);

        return $this->renderForm('graph/weight-weekly-raw.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/blood_pressure/single_week", name="app_graph_blood_pressure_single_week")
     * @return Response
     */
    public function bloodPressureSingleWeekReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        FormFactoryInterface $formFactory,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createDateRangeForm($formFactory);
        $dateRange = $this->getDateRangeFromRequest($request, $form, 'week');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->bloodPressureSingleWeekReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_BLOOD_PRESSURE);

        return $this->renderForm('graph/blood-pressure-single-week.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/api/graph/blood_pressure/single_week", name="app_api_graph_blood_pressure_single_week", methods={"GET", "POST"})
     */
    public function apiBloodPressureSingleWeekReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        UserPasswordEncoderInterface $userPasswordEncoder,
        FormFactoryInterface $formFactory): Response
    {
        $form = $this->createUserDateRangeForm(
            $formFactory,
            $request->getMethod(),
            $this->generateUrl('app_api_graph_blood_pressure_single_week', [], UrlGeneratorInterface::ABSOLUTE_URL)
        );

        if ($request->getContentType() === 'json') {
            $this->submitJsonForm($request, $form);
        } else {
            $form->handleRequest($request);
            if (!$form->isSubmitted() || !$form->isValid()) {
                throw new BadRequestHttpException('Form is not submitted or valid');
            }
        }

        /** @var UserDateRangeModel $data */
        $data = $form->getData();
        $user = $this->getUserFromCredentials($userRepository, $userPasswordEncoder, $data->getUsername(), $data->getPassword());

        $start = $data->getStart();
        $end = $data->getEnd();

        if (!$data->hasStart() || !$data->hasEnd()) {
            $dateRange = DateRange::weekFromDateTime();
            $start = $dateRange->getStart();
            $end = $dateRange->getEnd();
        }

        $report = $reportService->bloodPressureSingleWeekReport($user, $start, $end);
        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_BLOOD_PRESSURE);

        return $this->renderForm('graph/blood-pressure-single-week.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/blood_pressure/weekly", name="app_graph_blood_pressure_weekly")
     * @return Response
     */
    public function weeklyBloodPressureReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        FormFactoryInterface $formFactory,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createDateRangeForm($formFactory);
        $dateRange = $this->getDateRangeFromRequest($request, $form, 'month');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->bloodPressureWeeklyReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_BLOOD_PRESSURE);

        return $this->renderForm('graph/blood-pressure-weekly.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/api/graph/blood_pressure/weekly", name="app_api_graph_blood_pressure_weekly", methods={"POST"})
     */
    public function apiWeeklyBloodPressureReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        UserPasswordEncoderInterface $userPasswordEncoder,
        EventRepository $eventRepository,
        FormFactoryInterface $formFactory): Response
    {
        $form = $this->createUserDateRangeForm(
            $formFactory,
            $request->getMethod(),
            $this->generateUrl('app_api_graph_blood_pressure_weekly', [], UrlGeneratorInterface::ABSOLUTE_URL)
        );

        if ($request->getContentType() === 'json') {
            $this->submitJsonForm($request, $form);
        } else {
            $form->handleRequest($request);
            if (!$form->isSubmitted() || !$form->isValid()) {
                throw new BadRequestHttpException('Form is not submitted or valid');
            }
        }

        /** @var UserDateRangeModel $data */
        $data = $form->getData();
        $user = $this->getUserFromCredentials($userRepository, $userPasswordEncoder, $data->getUsername(), $data->getPassword());

        $start = $data->getStart();
        $end = $data->getEnd();

        if (!$data->hasStart() || !$data->hasEnd()) {
            $newStart = $eventRepository->getFirstActivity($user, Event::TRACK_TYPE_BLOOD_PRESSURE);
            if (null === $newStart) {
                $newStart = new DateTime();
            }
            $start = $newStart;

            $end = clone $newStart;
            $end->add(new DateInterval('P1M'));
        }

        $report = $reportService->bloodPressureWeeklyReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_BLOOD_PRESSURE);

        return $this->renderForm('graph/blood-pressure-weekly-raw.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/medication/single_week", name="app_graph_medication_single_week")
     * @return Response
     */
    public function medicationSingleWeekReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        FormFactoryInterface $formFactory,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createDateRangeForm($formFactory);
        $dateRange = $this->getDateRangeFromRequest($request, $form, 'week');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->medicationSingleWeekReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_MEDICATION);

        return $this->renderForm('graph/medication-single-week.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/api/graph/medication/single_week", name="app_api_graph_medication_single_week", methods={"GET", "POST"})
     */
    public function apiMedicationSingleWeekReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        UserPasswordEncoderInterface $userPasswordEncoder,
        FormFactoryInterface $formFactory): Response
    {
        $form = $this->createUserDateRangeForm(
            $formFactory,
            $request->getMethod(),
            $this->generateUrl('app_api_graph_medication_single_week', [], UrlGeneratorInterface::ABSOLUTE_URL)
        );

        if ($request->getContentType() === 'json') {
            $this->submitJsonForm($request, $form);
        } else {
            $form->handleRequest($request);
            if (!$form->isSubmitted() || !$form->isValid()) {
                throw new BadRequestHttpException('Form is not submitted or valid');
            }
        }

        /** @var UserDateRangeModel $data */
        $data = $form->getData();
        $user = $this->getUserFromCredentials($userRepository, $userPasswordEncoder, $data->getUsername(), $data->getPassword());

        $start = $data->getStart();
        $end = $data->getEnd();

        if (!$data->hasStart() || !$data->hasEnd()) {
            $dateRange = DateRange::weekFromDateTime();
            $start = $dateRange->getStart();
            $end = $dateRange->getEnd();
        }

        $report = $reportService->medicationSingleWeekReport($user, $start, $end);
        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_MEDICATION);

        return $this->renderForm('graph/medication-single-week-raw.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/medication/month", name="app_graph_medication_month")
     * @return Response
     */
    public function medicationMonthReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        FormFactoryInterface $formFactory,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createDateRangeForm($formFactory);
        $dateRange = $this->getDateRangeFromRequest($request, $form, 'month');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->medicationMonthReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_MEDICATION);

        return $this->renderForm('graph/medication-month.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/medication/weekly", name="app_graph_medication_weekly")
     * @return Response
     */
    public function medicationWeeklyReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        FormFactoryInterface $formFactory,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createDateRangeForm($formFactory);
        $dateRange = $this->getDateRangeFromRequest($request, $form, 'year');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->medicationWeeklyReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_MEDICATION);

        return $this->renderForm('graph/medication-weekly.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * // This name was changed to /weekly from /month to accomodate a request - it should be switched back eventually.
     * @Route("/api/graph/medication/weekly", name="app_api_graph_medication_month", methods={"GET", "POST"})
     */
    public function apiMedicationMonthReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        UserPasswordEncoderInterface $userPasswordEncoder,
        FormFactoryInterface $formFactory): Response
    {
        $form = $this->createUserDateRangeForm(
            $formFactory,
            $request->getMethod(),
            $this->generateUrl('app_api_graph_medication_month', [], UrlGeneratorInterface::ABSOLUTE_URL)
        );

        if ($request->getContentType() === 'json') {
            $this->submitJsonForm($request, $form);
        } else {
            $form->handleRequest($request);
            if (!$form->isSubmitted() || !$form->isValid()) {
                throw new BadRequestHttpException('Form is not submitted or valid');
            }
        }

        /** @var UserDateRangeModel $data */
        $data = $form->getData();
        $user = $this->getUserFromCredentials($userRepository, $userPasswordEncoder, $data->getUsername(), $data->getPassword());

        $start = $data->getStart();
        $end = $data->getEnd();

        if (!$data->hasStart()) {
            $start = new DateTime();
        }

        $report = $reportService->medicationMonthReport($user, $start);
        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_MEDICATION);

        return $this->renderForm('graph/medication-month-raw.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/cognitive_test/weekly", name="app_graph_cognitive_test_month")
     * @return Response
     */
    public function cognitiveTestDayReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        FormFactoryInterface $formFactory,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createDateRangeForm($formFactory);
        $dateRange = $this->getDateRangeFromRequest($request, $form, 'month');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->cognitiveDayReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_COGNITIVE);

        return $this->renderForm('graph/cognitive-day.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/cognitive_testing/single_week", name="app_graph_cognitive_testing_single_week")
     */
    public function cognitiveTestingSingleWeekReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        FormFactoryInterface $formFactory,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createDateRangeForm($formFactory);
        $dateRange = $this->getDateRangeFromRequest($request, $form, 'week');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->cognitiveSingleWeekReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_COGNITIVE);

        return $this->renderForm('graph/cognitive-single-week.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => true,
        ]);
    }

    /**
     * @Route("/api/graph/cognitive_testing/single_week", name="app_api_graph_cognitive_testing_single_week", methods={"POST"})
     */
    public function apiCognitiveTestingSingleWeekReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        UserPasswordEncoderInterface $userPasswordEncoder,
        EventRepository $eventRepository,
        FormFactoryInterface $formFactory): Response
    {
        $form = $this->createUserDateRangeForm(
            $formFactory,
            $request->getMethod(),
            $this->generateUrl('app_api_graph_cognitive_testing_single_week', [], UrlGeneratorInterface::ABSOLUTE_URL)
        );

        if ($request->getContentType() === 'json') {
            $this->submitJsonForm($request, $form);
        } else {
            $form->handleRequest($request);
        }

        $start = null;
        $end = null;

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UserDateRangeModel $data */
            $data = $form->getData();
            $user = $this->getUserFromCredentials($userRepository, $userPasswordEncoder, $data->getUsername(), $data->getPassword());
            $start = $data->getStart();
            $end = $data->getEnd();
        } else {
            $user = $this->getUser();
        }

        if (null === $start || null === $end) {
            $range = DateRange::weekFromDateTime(new DateTime());
            $start = $range->getStart();
            $end = $range->getEnd();
        }

        $report = $reportService->cognitiveSingleWeekReport($user, $start, $end);
        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_COGNITIVE);

        return $this->renderForm('graph/cognitive-single-week.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => false,
        ]);
    }

    /**
     * @Route("/api/graph/cognitive_testing/weekly", name="app_api_graph_cognitive_testing_month", methods={"POST"})
     */
    public function apiCognitiveTestingWeeklyReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        UserPasswordEncoderInterface $userPasswordEncoder,
        EventRepository $eventRepository,
        FormFactoryInterface $formFactory): Response
    {
        $form = $this->createUserDateRangeForm(
            $formFactory,
            $request->getMethod(),
            $this->generateUrl('app_api_graph_cognitive_testing_month', [], UrlGeneratorInterface::ABSOLUTE_URL)
        );

        if ($request->getContentType() === 'json') {
            $this->submitJsonForm($request, $form);
        } else {
            $form->handleRequest($request);
            if (!$form->isSubmitted() || !$form->isValid()) {
                throw new BadRequestHttpException('Form is not submitted or valid');
            }
        }

        /** @var UserDateRangeModel $data */
        $data = $form->getData();
        $user = $this->getUserFromCredentials($userRepository, $userPasswordEncoder, $data->getUsername(), $data->getPassword());

        $start = $data->getStart();
        $end = $data->getEnd();

        if (!$data->hasStart() || !$data->hasEnd()) {
            $newStart = $eventRepository->getFirstActivity($user, Event::TRACK_TYPE_COGNITIVE);
            if (null === $newStart) {
                $newStart = new DateTime();
            }
            $start = $newStart;

            $end = clone $newStart;
            $end->add(new DateInterval('P1M'));
        }

        $report = $reportService->cognitiveDayReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_COGNITIVE);

        return $this->renderForm('graph/cognitive-day-raw.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/api/graph/medication/month", name="app_api_graph_medication_weekly", methods={"POST"})
     */
    public function apiWeeklyMedicationsReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        UserPasswordEncoderInterface $userPasswordEncoder,
        EventRepository $eventRepository,
        FormFactoryInterface $formFactory): Response
    {
        $form = $this->createUserDateRangeForm(
            $formFactory,
            $request->getMethod(),
            $this->generateUrl('app_api_graph_medication_weekly', [], UrlGeneratorInterface::ABSOLUTE_URL)
        );

        if ($request->getContentType() === 'json') {
            $this->submitJsonForm($request, $form);
        } else {
            $form->handleRequest($request);
            if (!$form->isSubmitted() || !$form->isValid()) {
                throw new BadRequestHttpException('Form is not submitted or valid');
            }
        }

        /** @var UserDateRangeModel $data */
        $data = $form->getData();
        $user = $this->getUserFromCredentials($userRepository, $userPasswordEncoder, $data->getUsername(), $data->getPassword());

        $start = $data->getStart();
        $end = $data->getEnd();

        if (!$data->hasStart() || !$data->hasEnd()) {
            $newStart = $eventRepository->getFirstActivity($user, Event::TRACK_TYPE_MEDICATION);
            if (null === $newStart) {
                $newStart = new DateTime();
            }
            $start = $newStart;

            $end = clone $newStart;
            $end->add(new DateInterval('P12M'));
        }

        $report = $reportService->medicationWeeklyReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_MEDICATION);

        return $this->renderForm('graph/medication-weekly-raw.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }
}
