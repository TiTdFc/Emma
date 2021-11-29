<?php

namespace App\Controller;

use App\Entity\Event;
use App\Entity\User;
use App\Form\DateRangeFormType;
use App\Form\Model\DateRangeModel;
use App\Report\ReportService;
use App\Repository\EventRepository;
use App\Repository\UserRepository;
use App\Tracking\InteractionTracker;
use App\Utility\DateRange;
use App\Utility\UserService;
use DateTime;
use LogicException;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class GraphController extends BaseController
{
    /**
     * @var InteractionTracker
     */
    private $interactionTracker;

    /**
     * @var UserService
     */
    private $userService;

    /**
     * @var FormFactoryInterface
     */
    private $formFactory;

    public function __construct(
        InteractionTracker $interactionTracker,
        FormFactoryInterface $formFactory,
        UserService $userService)
    {
        $this->interactionTracker = $interactionTracker;
        $this->formFactory = $formFactory;
        $this->userService = $userService;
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

    private function createDateRangeForm(FormFactoryInterface $formFactory, string $method = 'POST', string $action = null): FormInterface {
        $options = [
            'csrf_protection' => false,
            'method' => $method,
            'allow_extra_fields' => true,
        ];

        if (null !== $action) {
            $options['action'] = $action;
        }

        return $formFactory->createNamed(
            '',
            DateRangeFormType::class,
            new DateRangeModel(),
            $options
        );
    }

    private function createAndSubmitDateRangeForm(Request $request, ?string $route = null): FormInterface
    {
        $action = null === $route ? null : $this->generateUrl($route, [], UrlGeneratorInterface::ABSOLUTE_URL);

        $form = $this->createDateRangeForm(
            $this->formFactory,
            $request->getMethod(),
            $action
        );

        if ($request->getContentType() === 'json') {
            $this->submitJsonForm($request, $form);
        } else {
            $form->handleRequest($request);
        }

        return $form;
    }

    private function getDateRangeFromForm(FormInterface $form, ?string $timeRange = null): ?DateRange
    {
        if ($form->isSubmitted() && $form->isValid()) {
            /** @var DateRangeModel $data */
            $data = $form->getData();

            if ($data->allFieldsSet()) {
                return $data->toDateRange();
            }
        }

        if (null === $timeRange) {
            return null;
        } elseif($timeRange === 'week') {
            return DateRange::weekFromDateTime(new DateTime());
        } elseif($timeRange === 'month') {
            return DateRange::monthFromDateTime(new DateTime());
        } elseif($timeRange === 'year') {
            return DateRange::yearFromDateTime(new DateTime());
        }

        throw new LogicException("Unknown state or time range '{$timeRange}'");
    }

    private function getUserFromPostOrCurrentUser(Request $request): User
    {
        $session = $request->getSession();

        $user = $this->userService->getUserFromPostData();
        if (null !== $user) {
            // Getting the user from POST data means it's from the mobile app.
            // Any future requests (to update date range for example) happen inside the webview
            // so we do not get the credentials again. To keep the same user, we store the token in the session
            // and recall it when needed if there is no post data
            $session->set('api_user', $user->getToken());
            return $user;
        }

        $apiUserToken = $session->get('api_user');
        if ($apiUserToken) {
            // No POST data, but we do have a user stored in the session, use it.
            $user = $this->userService->getUserByToken($apiUserToken);
            if (null !== $user) {
                return $user;
            }
        }

        return $this->getUser();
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
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($form, 'week');

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->physicalExerciseReport($user, $start, $end);

        return $this->renderForm('graph/physical.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => true,
            'show_form' => true
        ]);
    }

    /**
     * @Route("/api/graph/physical", name="app_api_graph_physical_back", methods={"GET", "POST"})
     * @Route("/api/graph/physical/graph", name="app_api_graph_physical_graph", methods={"GET", "POST"})
     * @Route("/api/graph/physical/single_week", name="app_api_graph_physical", methods={"GET", "POST"})
     */
    public function apiPhysicalReport(
        Request $request,
        ReportService $reportService): Response
    {
        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_physical');
        $dateRange = $this->getDateRangeFromForm($form, 'week');

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $user = $this->getUserFromPostOrCurrentUser($request);

        $report = $reportService->physicalExerciseReport($user, $start, $end);

        return $this->renderForm('graph/physical.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => false,
            'show_form' => true
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/mental", name="app_graph_mental")
     */
    public function mentalReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($form, 'week');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->mentalExerciseReport($user, $start, $end);

        return $this->renderForm('graph/mental.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => true,
            'show_form' => true
        ]);
    }

    /**
     * @Route("/api/graph/mental", name="app_api_graph_mental_back", methods={"GET", "POST"})
     * @Route("/api/graph/mental/graph", name="app_api_graph_mental_graph", methods={"GET", "POST"})
     * @Route("/api/graph/mental/single_week", name="app_api_graph_mental", methods={"GET", "POST"})
     */
    public function apiMentalReport(
        Request $request,
        ReportService $reportService): Response
    {
        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_mental');
        $dateRange = $this->getDateRangeFromForm($form, 'week');

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $user = $this->getUserFromPostOrCurrentUser($request);

        $report = $reportService->mentalExerciseReport($user, $start, $end);

        return $this->renderForm('graph/mental.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => false,
            'show_form' => true,
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/wellbeing", name="app_graph_wellbeing")
     */
    public function wellbeingReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($form, 'week');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->wellbeingExerciseReport($user, $start, $end);

        return $this->renderForm('graph/wellbeing.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => true,
            'show_form' => true
        ]);
    }

    /**
     * @Route("/api/graph/wellbeing", name="app_api_graph_wellbeing_back", methods={"GET", "POST"})
     * @Route("/api/graph/wellbeing/graph", name="app_api_graph_wellbeing_graph", methods={"GET", "POST"})
     * @Route("/api/graph/wellbeing/single_week", name="app_api_graph_wellbeing", methods={"GET", "POST"})
     */
    public function apiWellbeingReport(
        Request $request,
        ReportService $reportService): Response
    {
        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_wellbeing');
        $dateRange = $this->getDateRangeFromForm($form, 'week');

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $user = $this->getUserFromPostOrCurrentUser($request);
        $report = $reportService->wellbeingExerciseReport($user, $start, $end);

        return $this->renderForm('graph/wellbeing.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => false,
            'show_form' => true
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/physical/weekly", name="app_graph_physical_weekly")
     */
    public function weeklyPhysicalReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($form, 'year');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->physicalExerciseWeeklyReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_PHYSICAL);

        return $this->renderForm('graph/physical-weekly.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => true,
            'show_form' => true
        ]);
    }

    /**
     * @Route("/api/graph/physical/progress", name="app_api_graph_physical_progress", methods={"GET", "POST"})
     * @Route("/api/graph/physical/weekly", name="app_api_graph_physical_weekly", methods={"GET", "POST"})
     */
    public function apiWeeklyPhysicalReport(
        Request $request,
        ReportService $reportService,
        EventRepository $eventRepository): Response
    {
        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_physical_weekly');
        $dateRange = $this->getDateRangeFromForm($form);
        $user = $this->getUserFromPostOrCurrentUser($request);

        if (null === $dateRange) {
            $newStart = $eventRepository->getFirstActivity($user, Event::TRACK_TYPE_PHYSICAL);
            $dateRange = DateRange::fromInterval($newStart, 'P18M');
        }

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->physicalExerciseWeeklyReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_PHYSICAL);

        return $this->renderForm('graph/physical-weekly.html.twig', [
            'form' => $form,
            'report' => $report,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => false,
            'show_form' => true
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/mental/weekly", name="app_graph_mental_weekly")
     */
    public function weeklyMentalReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($form, 'year');

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->mentalExerciseWeeklyReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_MENTAL);

        return $this->renderForm('graph/mental-weekly.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/api/graph/mental/progress", name="app_api_graph_mental_progress", methods={"GET", "POST"})
     * @Route("/api/graph/mental/weekly", name="app_api_graph_mental_weekly", methods={"GET", "POST"})
     */
    public function apiWeeklyMentalReport(
        Request $request,
        ReportService $reportService,
        EventRepository $eventRepository): Response
    {
        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_mental_weekly');
        $dateRange = $this->getDateRangeFromForm($form);
        $user = $this->getUserFromPostOrCurrentUser($request);

        if (null === $dateRange) {
            $newStart = $eventRepository->getFirstActivity($user, Event::TRACK_TYPE_MENTAL);
            $dateRange = DateRange::fromInterval($newStart, 'P18M');
        }

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->mentalExerciseWeeklyReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_MENTAL);

        return $this->renderForm('graph/mental-weekly.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => false,
            'show_form' => true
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
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($form, 'year');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->wellbeingExerciseWeeklyReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_WELLBEING);

        return $this->renderForm('graph/wellbeing-weekly.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => true,
            'show_form' => true
        ]);
    }

    /**
     * @Route("/api/graph/wellbeing/progress", name="app_api_graph_wellbeing_progress", methods={"GET", "POST"})
     * @Route("/api/graph/wellbeing/weekly", name="app_api_graph_wellbeing_weekly", methods={"GET", "POST"})
     */
    public function apiWeeklyWellbeingReport(
        Request $request,
        ReportService $reportService,
        EventRepository $eventRepository): Response
    {
        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_wellbeing_weekly');
        $dateRange = $this->getDateRangeFromForm($form);
        $user = $this->getUserFromPostOrCurrentUser($request);

        if (null === $dateRange) {
            $newStart = $eventRepository->getFirstActivity($user, Event::TRACK_TYPE_WELLBEING);
            $dateRange = DateRange::fromInterval($newStart, 'P18M');
        }

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->wellbeingExerciseWeeklyReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_WELLBEING);

        return $this->renderForm('graph/wellbeing-weekly.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => false,
            'show_form' => true
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/weight/graph", name="app_graph_weight_graph", methods={"GET", "POST"})
     * @Route("/downloads/graph/{userId}/weight/single_week", name="app_graph_weight_single_week", methods={"GET", "POST"})
     */
    public function weightSingleWeekReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($form, 'week');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->weightSingleWeekReport($user, $start, $end);
        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_WEIGHT);

        return $this->renderForm('graph/weight-single-week.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => true,
            'show_form' => true,
            'user' => $user,
        ]);
    }

    /**
     * @Route("/api/graph/weight/graph", name="app_api_graph_weight_graph", methods={"GET", "POST"})
     * @Route("/api/graph/weight/single_week", name="app_api_graph_weight_single_week", methods={"GET", "POST"})
     */
    public function apiWeightWeeklyReport(
        Request $request,
        ReportService $reportService): Response
    {
        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_weight_single_week');
        $dateRange = $this->getDateRangeFromForm($form, 'week');
        $user = $this->getUserFromPostOrCurrentUser();

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->weightSingleWeekReport($user, $start, $end);
        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_WEIGHT);

        return $this->renderForm('graph/weight-single-week.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => false,
            'show_form' => true,
            'user' => $user
        ]);
    }

    /**
     * @Route("/partial/graph/weight/graph", name="app_partial_graph_weight_graph", methods={"GET"})
     */
    public function weightGraphContent(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository): Response
    {
        $userId = $request->query->get('userId', -1);

        $user = $userRepository->findOrException($userId);
        $start = new DateTime($request->query->get('startTime'));
        $end = new DateTime($request->query->get('endTime'));

        $report = $reportService->weightSingleWeekReport($user, $start, $end);
        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_WEIGHT);

        return $this->render('graph/partials/_weight_graph.html.twig', [
            'report' => $report,
            'user' => $user
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/weight/progress", name="app_graph_weight_progress")
     * @Route("/downloads/graph/{userId}/weight/weekly", name="app_graph_weight_weekly")
     * @return Response
     */
    public function weeklyWeightReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($form, 'year');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->weightWeeklyReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_WEIGHT);

        return $this->renderForm('graph/weight-weekly.html.twig', [
            'show_breadcrumbs' => true,
            'show_form' => true,
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/api/graph/weight/progress", name="app_api_graph_weight_progress", methods={"GET", "POST"})
     * @Route("/api/graph/weight/weekly", name="app_api_graph_weight_weekly", methods={"GET", "POST"})
     */
    public function apiWeeklyWeightReport(
        Request $request,
        ReportService $reportService,
        EventRepository $eventRepository): Response
    {
        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_weight_weekly');
        $dateRange = $this->getDateRangeFromForm($form);
        $user = $this->getUserFromPostOrCurrentUser($request);
        // TODO

        if (null === $dateRange) {
            $newStart = $eventRepository->getFirstActivity($user, Event::TRACK_TYPE_WEIGHT);
            $dateRange = DateRange::fromInterval($newStart, 'P12M');
        }

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->weightWeeklyReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_WEIGHT);

        return $this->renderForm('graph/weight-weekly.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => false,
            'show_form' => true
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/blood_pressure/graph", name="app_graph_blood_pressure_graph")
     * @Route("/downloads/graph/{userId}/blood_pressure/single_week", name="app_graph_blood_pressure_single_week")
     */
    public function bloodPressureSingleWeekReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($form, 'week');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->bloodPressureSingleWeekReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_BLOOD_PRESSURE);

        return $this->renderForm('graph/blood-pressure-single-week.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => true,
            'show_form' => true,
        ]);
    }

    /**
     * @Route("/api/graph/blood_pressure/graph", name="app_api_graph_blood_pressure_graph", methods={"GET", "POST"})
     * @Route("/api/graph/blood_pressure/single_week", name="app_api_graph_blood_pressure_single_week", methods={"GET", "POST"})
     */
    public function apiBloodPressureSingleWeekReport(
        Request $request,
        ReportService $reportService): Response
    {
        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_blood_pressure_single_week');
        $dateRange = $this->getDateRangeFromForm($form, 'week');
        $user = $this->getUserFromPostOrCurrentUser($request);

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->bloodPressureSingleWeekReport($user, $start, $end);
        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_BLOOD_PRESSURE);

        return $this->renderForm('graph/blood-pressure-single-week.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => false,
            'show_form' => true,
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/blood_pressure/progress", name="app_graph_blood_pressure_progress")
     * @Route("/downloads/graph/{userId}/blood_pressure/weekly", name="app_graph_blood_pressure_weekly")
     */
    public function weeklyBloodPressureReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($form, 'month');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->bloodPressureWeeklyReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_BLOOD_PRESSURE);

        return $this->renderForm('graph/blood-pressure-weekly.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => true,
            'show_form' => true,
        ]);
    }

    /**
     * @Route("/api/graph/blood_pressure/progress", name="app_api_graph_blood_pressure_progress", methods={"GET", "POST"})
     * @Route("/api/graph/blood_pressure/weekly", name="app_api_graph_blood_pressure_weekly", methods={"GET", "POST"})
     */
    public function apiWeeklyBloodPressureReport(
        Request $request,
        ReportService $reportService,
        EventRepository $eventRepository): Response
    {
        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_blood_pressure_weekly');
        $dateRange = $this->getDateRangeFromForm($form);
        $user = $this->getUserFromPostOrCurrentUser($request);

        if (null === $dateRange) {
            $newStart = $eventRepository->getFirstActivity($user, Event::TRACK_TYPE_BLOOD_PRESSURE);
            $dateRange = DateRange::fromInterval($newStart, 'P1M');
        }

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->bloodPressureWeeklyReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_BLOOD_PRESSURE);

        return $this->renderForm('graph/blood-pressure-weekly.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => false,
            'show_form' => true,
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/medication/graph", name="app_graph_medication_single_week")
     * @Route("/downloads/graph/{userId}/medication/single_week", name="app_graph_medication_single_week")
     * @return Response
     */
    public function medicationSingleWeekReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($form, 'week');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->medicationSingleWeekReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_MEDICATION);

        return $this->renderForm('graph/medication-single-week.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => true,
            'show_form' => true
        ]);
    }

    /**
     * @Route("/api/graph/medication/graph", name="app_api_graph_medication_graph", methods={"GET", "POST"})
     * @Route("/api/graph/medication/single_week", name="app_api_graph_medication_single_week", methods={"GET", "POST"})
     */
    public function apiMedicationSingleWeekReport(
        Request $request,
        ReportService $reportService): Response
    {
        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_medication_single_week');
        $dateRange = $this->getDateRangeFromForm($form, 'week');
        $user = $this->getUserFromPostOrCurrentUser($request);

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->medicationSingleWeekReport($user, $start, $end);
        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_MEDICATION);

        return $this->renderForm('graph/medication-single-week.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => false,
            'show_form' => false
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/medication/month", name="app_graph_medication_month")
     */
    public function medicationMonthReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($form, 'month');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->medicationMonthReport($user, $start);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_MEDICATION);

        return $this->renderForm('graph/medication-month.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => true,
            'show_form' => true
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/medication/progress", name="app_graph_medication_progress")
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

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($form, 'year');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->medicationWeeklyReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_MEDICATION);

        return $this->renderForm('graph/medication-weekly.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => true,
            'show_form' => true
        ]);
    }

    /**
     * // This name was changed to /weekly from /month to accomodate a request - it should be switched back eventually.
     * @Route("/api/graph/medication/progress", name="app_api_graph_medication_progress", methods={"GET", "POST"})
     * @Route("/api/graph/medication/weekly", name="app_api_graph_medication_month", methods={"GET", "POST"})
     */
    public function apiMedicationMonthReport(
        Request $request,
        ReportService $reportService): Response
    {
        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_medication_month');
        $dateRange = $this->getDateRangeFromForm($form, 'month');
        $user = $this->getUserFromPostOrCurrentUser($request);

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->medicationMonthReport($user, $start);
        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_MEDICATION);

        return $this->renderForm('graph/medication-month.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => false,
            'show_form' => true,
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/cognitive_test/progress", name="app_graph_cognitive_test_progress")
     * @Route("/downloads/graph/{userId}/cognitive_test/weekly", name="app_graph_cognitive_test_month")
     */
    public function cognitiveTestDayReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($form, 'month');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->cognitiveDayReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_COGNITIVE);

        return $this->renderForm('graph/cognitive-day.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => true,
            'show_form' => true
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/cognitive_testing/graph", name="app_graph_cognitive_testing_graph")
     * @Route("/downloads/graph/{userId}/cognitive_testing/single_week", name="app_graph_cognitive_testing_single_week")
     */
    public function cognitiveTestingSingleWeekReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($form, 'week');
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
            'show_form' => true,
        ]);
    }

    /**
     * @Route("/api/graph/cognitive_testing/graph", name="app_api_graph_cognitive_testing_graph", methods={"GET", "POST"})
     * @Route("/api/graph/cognitive_testing/single_week", name="app_api_graph_cognitive_testing_single_week", methods={"GET", "POST"})
     */
    public function apiCognitiveTestingSingleWeekReport(
        Request $request,
        ReportService $reportService): Response
    {
        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_cognitive_testing_single_week');
        $dateRange = $this->getDateRangeFromForm($form, 'week');
        $user = $this->getUserFromPostOrCurrentUser($request);

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->cognitiveSingleWeekReport($user, $start, $end);
        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_COGNITIVE);

        return $this->renderForm('graph/cognitive-single-week.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => false,
            'show_form' => true
        ]);
    }

    /**
     * @Route("/api/graph/cognitive_testing/progress", name="app_api_graph_cognitive_testing_progress", methods={"GET", "POST"})
     * @Route("/api/graph/cognitive_testing/weekly", name="app_api_graph_cognitive_testing_month", methods={"GET", "POST"})
     */
    public function apiCognitiveTestingWeeklyReport(
        Request $request,
        ReportService $reportService,
        EventRepository $eventRepository): Response
    {
        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_cognitive_testing_progress');
        $dateRange = $this->getDateRangeFromForm($form);
        $user = $this->getUserFromPostOrCurrentUser($request);

        if (null === $dateRange) {
            $newStart = $eventRepository->getFirstActivity($user, Event::TRACK_TYPE_COGNITIVE);
            $dateRange = DateRange::fromInterval($newStart, 'P1M');
        }

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->cognitiveDayReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_COGNITIVE);

        return $this->renderForm('graph/cognitive-day.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => false,
            'show_form' => true
        ]);
    }

    /**
     * @Route("/api/graph/medication/month", name="app_api_graph_medication_weekly", methods={"POST"})
     */
    public function apiWeeklyMedicationsReport(
        Request $request,
        ReportService $reportService,
        EventRepository $eventRepository): Response
    {
        $user = $this->getUserFromPostOrCurrentUser($request);
        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_medication_weekly');
        $dateRange = $this->getDateRangeFromForm($form);
        if (null === $dateRange) {
            $newStart = $eventRepository->getFirstActivity($user, Event::TRACK_TYPE_MEDICATION);
            $dateRange = DateRange::fromInterval($newStart, 'P12M');
        }

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->medicationWeeklyReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_MEDICATION);

        return $this->renderForm('graph/medication-weekly.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => false,
            'show_form' => true
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/health/graph", name="app_graph_health_graph", methods={"GET", "POST"})
     * @Route("/downloads/graph/{userId}/health/single_week", name="app_graph_health_single_week", methods={"GET", "POST"})
     */
    public function healthGraph(
        Request $request,
        UserRepository $userRepository,
        ReportService $reportService,
        int $userId
    ): Response {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($form, 'week');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->healthSingleWeekReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_HEALTH);

        return $this->renderForm('graph/health-single-week.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => true,
            'show_form' => true,
        ]);
    }

    /**
     * @Route("/api/graph/health/graph", name="app_api_graph_health_graph", methods={"GET", "POST"})
     * @Route("/api/graph/health/single_week", name="app_api_graph_health_single_week", methods={"GET", "POST"})
     */
    public function apiHealthGraph(
        Request $request,
        ReportService $reportService,
        EventRepository $eventRepository): Response
    {
        $user = $this->getUserFromPostOrCurrentUser($request);
        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_health_graph');
        $dateRange = $this->getDateRangeFromForm($form);
        if (null === $dateRange) {
            $newStart = $eventRepository->getFirstActivity($user, Event::TRACK_TYPE_HEALTH);
            $dateRange = DateRange::fromInterval($newStart, 'P1W');
        }

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->healthSingleWeekReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_HEALTH);

        return $this->renderForm('graph/health-single-week.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => false,
            'show_form' => true
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/health/progress", name="app_graph_health_progress", methods={"GET", "POST"})
     * @Route("/downloads/graph/{userId}/health/weekly", name="app_graph_health_weekly", methods={"GET", "POST"})
     */
    public function healthProgress(
        Request $request,
        UserRepository $userRepository,
        ReportService $reportService,
        int $userId
    ) {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($form, 'year');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->healthWeeklyReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_HEALTH);

        return $this->renderForm('graph/health-weekly.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => true,
            'show_form' => true,
        ]);
    }

    /**
     * @Route("/api/graph/health/progress", name="app_api_graph_health_progress", methods={"GET", "POST"})
     * @Route("/api/graph/health/weekly", name="app_api_graph_health_weekly", methods={"GET", "POST"})
     */
    public function apiHealthProgress(
        Request $request,
        EventRepository $eventRepository,
        ReportService $reportService
    ): Response {
        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_cognitive_testing_progress');
        $dateRange = $this->getDateRangeFromForm($form);
        $user = $this->getUserFromPostOrCurrentUser($request);

        if (null === $dateRange) {
            $newStart = $eventRepository->getFirstActivity($user, Event::TRACK_TYPE_HEALTH);
            $dateRange = DateRange::fromInterval($newStart, 'P12M');
        }

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->healthWeeklyReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_HEALTH);

        return $this->renderForm('graph/health-weekly.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => false,
            'show_form' => true
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/emotion/graph", name="app_graph_emotion_graph", methods={"GET", "POST"})
     * @Route("/downloads/graph/{userId}/emotion/single_week", name="app_graph_emotion_single_week", methods={"GET", "POST"})
     */
    public function emotionGraph(
        Request $request,
        UserRepository $userRepository,
        ReportService $reportService,
        int $userId): Response {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($form, 'week');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->emotionSingleWeekReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_EMOTION);

        return $this->renderForm('graph/emotion-single-week.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => true,
            'show_form' => true,
        ]);
    }

    /**
     * @Route("/api/graph/emotion/graph", name="app_api_graph_emotion_graph", methods={"GET", "POST"})
     * @Route("/api/graph/emotion/single_week", name="app_api_graph_emotion_single_week", methods={"GET", "POST"})
     */
    public function apiEmotionGraph(
        Request $request,
        ReportService $reportService,
        EventRepository $eventRepository): Response
    {
        $user = $this->getUserFromPostOrCurrentUser($request);
        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_emotion_graph');
        $dateRange = $this->getDateRangeFromForm($form);
        if (null === $dateRange) {
            $newStart = $eventRepository->getFirstActivity($user, Event::TRACK_TYPE_EMOTION);
            $dateRange = DateRange::fromInterval($newStart, 'P1W');
        }

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->emotionSingleWeekReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_EMOTION);

        return $this->renderForm('graph/emotion-single-week.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => false,
            'show_form' => true
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/emotion/progress", name="app_graph_emotion_progress", methods={"GET", "POST"})
     * @Route("/downloads/graph/{userId}/emotion/weekly", name="app_graph_emotion_weekly", methods={"GET", "POST"})
     */
    public function emotionProgress(
        Request $request,
        UserRepository $userRepository,
        ReportService $reportService,
        int $userId
    ) {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($form, 'year');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->emotionWeeklyReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_EMOTION);

        return $this->renderForm('graph/emotion-weekly.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => true,
            'show_form' => true,
        ]);
    }

    /**
     * @Route("/api/graph/emotion/progress", name="app_api_graph_emotion_progress", methods={"GET", "POST"})
     * @Route("/api/graph/emotion/weekly", name="app_api_graph_emotion_weekly", methods={"GET", "POST"})
     */
    public function apiEmotionProgress(
        Request $request,
        EventRepository $eventRepository,
        ReportService $reportService
    ): Response {
        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_emotion_graph');
        $dateRange = $this->getDateRangeFromForm($form);
        $user = $this->getUserFromPostOrCurrentUser($request);

        if (null === $dateRange) {
            $newStart = $eventRepository->getFirstActivity($user, Event::TRACK_TYPE_EMOTION);
            $dateRange = DateRange::fromInterval($newStart, 'P12M');
        }

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->healthWeeklyReport($user, $start, $end);

        $this->interactionTracker->trackGraphVisit($user, Event::TRACK_TYPE_EMOTION);

        return $this->renderForm('graph/emotion-weekly.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => false,
            'show_form' => true
        ]);
    }
}
