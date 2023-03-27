<?php

namespace App\Controller;

use App\Entity\Event;
use App\Entity\User;
use App\Events\GraphEvent;
use App\Form\DateRangeFormType;
use App\Form\Model\DateRangeModel;
use App\Report\ReportService;
use App\Repository\BaseEventRepository;
use App\Repository\UserRepository;
use App\Utility\DateRange;
use App\Utility\LoadedUser;
use App\Utility\UserService;
use DateTime;
use LogicException;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

abstract class BaseGraphController extends BaseController
{
    /**
     * @var UserService
     */
    protected $userService;

    /**
     * @var FormFactoryInterface
     */
    protected $formFactory;

    /**
     * @var EventDispatcherInterface
     */
    protected $eventDispatcher;

    public function __construct(
        FormFactoryInterface $formFactory,
        EventDispatcherInterface $eventDispatcher,
        UserService $userService)
    {
        $this->formFactory = $formFactory;
        $this->userService = $userService;
        $this->eventDispatcher = $eventDispatcher;
    }

    protected abstract function getEventRepository(): BaseEventRepository;

    protected function getReportService(): ReportService {
        return new ReportService($this->getEventRepository());
    }

    protected function submitJsonForm(Request $request, FormInterface $form): FormInterface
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

    protected function createDateRangeForm(FormFactoryInterface $formFactory, string $method = 'POST', ?string $action = null, ?string $timezone = null): FormInterface {
        $options = [
            'csrf_protection' => false,
            'method' => $method,
            'allow_extra_fields' => true,
        ];

        if (null !== $action) {
            $options['action'] = $action;
        }

        if (null === $timezone) {
            $timezone = 'America/Los_Angeles';
        }

        $options['timezone'] = $timezone;

        return $formFactory->createNamed(
            '',
            DateRangeFormType::class,
            new DateRangeModel(),
            $options
        );
    }

    protected function createAndSubmitDateRangeForm(Request $request, ?string $route = null, ?string $timezone = null): FormInterface
    {
        $action = null === $route ? null : $this->generateUrl($route, [], UrlGeneratorInterface::ABSOLUTE_URL);

        $form = $this->createDateRangeForm(
            $this->formFactory,
            $request->getMethod(),
            $action,
            $timezone
        );

        if ($request->getContentType() === 'json') {
            $this->submitJsonForm($request, $form);
        } else {
            $form->handleRequest($request);
        }

        return $form;
    }

    protected function getDateRangeFromForm(Request $request, User $user, FormInterface $form, ?string $timeRange = null): ?DateRange
    {
        $timezone = null;

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var DateRangeModel $data */
            $data = $form->getData();

            $timezone = $data->getTimezone();

            if ($data->allFieldsSet()) {
                return $data->toDateRange();
            }
        }

        if (null === $timezone) {
            $now = new DateTime();
        } else {
            $now = new DateTime('now', new \DateTimeZone($timezone));
        }

        if (null === $timeRange) {
            return null;
        } elseif($timeRange === 'week') {
            return DateRange::weekFromDateTime($now);
        } elseif($timeRange === 'month') {
            return DateRange::monthFromDateTime($now);
        } elseif($timeRange === 'year') {
            return DateRange::yearFromDateTime($now);
        }

        throw new LogicException("Unknown state or time range '{$timeRange}'");
    }

    protected function getUserFromPostOrCurrentUser(Request $request): LoadedUser
    {
        $session = $request->getSession();

        $user = $this->userService->getUserFromPostData();
        if (null !== $user) {
            // Getting the user from POST data means it's from the mobile app.
            // Any future requests (to update date range for example) happen inside the webview
            // so we do not get the credentials again. To keep the same user, we store the token in the session
            // and recall it when needed if there is no post data
            $session->set('api_user', $user->getToken());
            return new LoadedUser($user, LoadedUser::SOURCE_POST);
        }

        $apiUserToken = $session->get('api_user');
        if ($apiUserToken) {
            // No POST data, but we do have a user stored in the session, use it.
            $user = $this->userService->getUserByToken($apiUserToken);
            if (null !== $user) {
                return new LoadedUser($user, LoadedUser::SOURCE_SESSION);
            }
        }

        if (null === $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        return new LoadedUser($this->getUser(), LoadedUser::SOURCE_WEB);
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
        UserRepository $userRepository,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($request, $user, $form, 'week');

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->physicalExerciseReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, LoadedUser::fromWeb($this->getUser())), GraphEvent::GRAPH);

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
    public function apiPhysicalReport(Request $request): Response
    {
        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_physical');
        $loadedUser = $this->getUserFromPostOrCurrentUser($request);
        $user = $loadedUser->getUser();

        $dateRange = $this->getDateRangeFromForm($request, $user, $form, 'week');

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->physicalExerciseReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, $loadedUser), GraphEvent::GRAPH);

        return $this->renderForm('graph/physical.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => false,
            'show_form' => false
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/mental", name="app_graph_mental")
     */
    public function mentalReport(
        Request $request,
        UserRepository $userRepository,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($request, $user, $form, 'week');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->mentalExerciseReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, LoadedUser::fromWeb($this->getUser())), GraphEvent::GRAPH);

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
    public function apiMentalReport(Request $request): Response
    {
        $loadedUser = $this->getUserFromPostOrCurrentUser($request);
        $user = $loadedUser->getUser();

        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_mental');
        $dateRange = $this->getDateRangeFromForm($request, $user, $form, 'week');

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->mentalExerciseReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, $loadedUser), GraphEvent::GRAPH);

        return $this->renderForm('graph/mental.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => false,
            'show_form' => false,
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/wellbeing", name="app_graph_wellbeing")
     */
    public function wellbeingReport(
        Request $request,
        UserRepository $userRepository,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($request, $user, $form, 'week');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->wellbeingExerciseReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, LoadedUser::fromWeb($this->getUser())), GraphEvent::GRAPH);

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
    public function apiWellbeingReport(Request $request): Response
    {
        $loadedUser = $this->getUserFromPostOrCurrentUser($request);
        $user = $loadedUser->getUser();

        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_wellbeing');
        $dateRange = $this->getDateRangeFromForm($request, $user, $form, 'week');

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->wellbeingExerciseReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, $loadedUser), GraphEvent::GRAPH);

        return $this->renderForm('graph/wellbeing.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => false,
            'show_form' => false
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/physical/weekly", name="app_graph_physical_weekly")
     */
    public function weeklyPhysicalReport(
        Request $request,
        UserRepository $userRepository,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($request, $user, $form, 'year');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->physicalExerciseWeeklyReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, LoadedUser::fromWeb($this->getUser())), GraphEvent::GRAPH);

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
    public function apiWeeklyPhysicalReport(Request $request): Response
    {
        $loadedUser = $this->getUserFromPostOrCurrentUser($request);
        $user = $loadedUser->getUser();

        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_physical_weekly');
        $dateRange = $this->getDateRangeFromForm($request, $user, $form);

        if (null === $dateRange) {
            $newStart = $this->getEventRepository()->getFirstActivity($user, Event::TRACK_TYPE_PHYSICAL);
            $dateRange = DateRange::fromInterval($newStart, 'P18M');
        }

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->physicalExerciseWeeklyReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, $loadedUser), GraphEvent::GRAPH);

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
        UserRepository $userRepository,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($request, $user, $form, 'year');

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->mentalExerciseWeeklyReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, LoadedUser::fromWeb($this->getUser())), GraphEvent::GRAPH);

        return $this->renderForm('graph/mental-weekly.html.twig', [
            'show_breadcrumbs' => true,
            'show_form' => true,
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
    public function apiWeeklyMentalReport(Request $request): Response
    {
        $loadedUser = $this->getUserFromPostOrCurrentUser($request);
        $user = $loadedUser->getUser();

        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_mental_weekly');
        $dateRange = $this->getDateRangeFromForm($request, $user, $form);

        if (null === $dateRange) {
            $newStart = $this->getEventRepository()->getFirstActivity($user, Event::TRACK_TYPE_MENTAL);
            $dateRange = DateRange::fromInterval($newStart, 'P18M');
        }

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->mentalExerciseWeeklyReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, $loadedUser), GraphEvent::GRAPH);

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
     */
    public function weeklyWellbeingReport(
        Request $request,
        UserRepository $userRepository,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($request, $user, $form, 'year');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->wellbeingExerciseWeeklyReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, LoadedUser::fromWeb($this->getUser())), GraphEvent::GRAPH);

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
    public function apiWeeklyWellbeingReport(Request $request): Response
    {
        $loadedUser = $this->getUserFromPostOrCurrentUser($request);
        $user = $loadedUser->getUser();

        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_wellbeing_weekly');
        $dateRange = $this->getDateRangeFromForm($request, $user, $form);

        if (null === $dateRange) {
            $newStart = $this->getEventRepository()->getFirstActivity($user, Event::TRACK_TYPE_WELLBEING);
            $dateRange = DateRange::fromInterval($newStart, 'P18M');
        }

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->wellbeingExerciseWeeklyReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, $loadedUser), GraphEvent::GRAPH);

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
        UserRepository $userRepository,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($request, $user, $form, 'week');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->weightSingleWeekReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, LoadedUser::fromWeb($this->getUser())), GraphEvent::GRAPH);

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
    public function apiWeightWeeklyReport(Request $request): Response
    {
        $loadedUser = $this->getUserFromPostOrCurrentUser($request);
        $user = $loadedUser->getUser();

        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_weight_single_week');
        $dateRange = $this->getDateRangeFromForm($request, $user, $form, 'week');

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->weightSingleWeekReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, $loadedUser), GraphEvent::GRAPH);

        return $this->renderForm('graph/weight-single-week.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => false,
            'show_form' => false,
            'user' => $user
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/weight/progress", name="app_graph_weight_progress")
     * @Route("/downloads/graph/{userId}/weight/weekly", name="app_graph_weight_weekly")
     */
    public function weeklyWeightReport(Request $request, UserRepository $userRepository, int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($request, $user, $form, 'year');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->weightWeeklyReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, LoadedUser::fromWeb($this->getUser())), GraphEvent::GRAPH);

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
    public function apiWeeklyWeightReport(Request $request): Response
    {
        $loadedUser = $this->getUserFromPostOrCurrentUser($request);
        $user = $loadedUser->getUser();

        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_weight_weekly');
        $dateRange = $this->getDateRangeFromForm($request, $user, $form);

        if (null === $dateRange) {
            $newStart = $this->getEventRepository()->getFirstActivity($user, Event::TRACK_TYPE_WEIGHT);
            $dateRange = DateRange::fromInterval($newStart, 'P12M');
        }

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->weightWeeklyReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, $loadedUser), GraphEvent::GRAPH);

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
    public function bloodPressureSingleWeekReport(Request $request, UserRepository $userRepository, int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($request, $user, $form, 'week');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->bloodPressureSingleWeekReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, LoadedUser::fromWeb($this->getUser())), GraphEvent::GRAPH);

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
    public function apiBloodPressureSingleWeekReport(Request $request): Response
    {
        $loadedUser = $this->getUserFromPostOrCurrentUser($request);
        $user = $loadedUser->getUser();

        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_blood_pressure_single_week');
        $dateRange = $this->getDateRangeFromForm($request, $user, $form, 'week');

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->bloodPressureSingleWeekReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, $loadedUser), GraphEvent::GRAPH);

        return $this->renderForm('graph/blood-pressure-single-week.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => false,
            'show_form' => false,
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/blood_pressure/progress", name="app_graph_blood_pressure_progress")
     * @Route("/downloads/graph/{userId}/blood_pressure/weekly", name="app_graph_blood_pressure_weekly")
     */
    public function weeklyBloodPressureReport(Request $request, UserRepository $userRepository, int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($request, $user, $form, 'month');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->bloodPressureWeeklyReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, LoadedUser::fromWeb($this->getUser())), GraphEvent::GRAPH);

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
    public function apiWeeklyBloodPressureReport(Request $request): Response
    {
        $loadedUser = $this->getUserFromPostOrCurrentUser($request);
        $user = $loadedUser->getUser();

        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_blood_pressure_weekly');
        $dateRange = $this->getDateRangeFromForm($request, $user, $form);

        if (null === $dateRange) {
            $newStart = $this->getEventRepository()->getFirstActivity($user, Event::TRACK_TYPE_BLOOD_PRESSURE);
            $dateRange = DateRange::fromInterval($newStart, 'P1M');
        }

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->bloodPressureWeeklyReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, $loadedUser), GraphEvent::GRAPH);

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
    public function medicationSingleWeekReport(Request $request, UserRepository $userRepository, int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($request, $user, $form, 'week');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->medicationSingleWeekReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, LoadedUser::fromWeb($this->getUser())), GraphEvent::GRAPH);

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
    public function apiMedicationSingleWeekReport(Request $request): Response
    {
        $loadedUser = $this->getUserFromPostOrCurrentUser($request);
        $user = $loadedUser->getUser();

        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_medication_single_week');
        $dateRange = $this->getDateRangeFromForm($request, $user, $form, 'week');

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->medicationSingleWeekReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, $loadedUser), GraphEvent::GRAPH);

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
    public function medicationMonthReport(Request $request, UserRepository $userRepository, int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($request, $user, $form, 'month');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->medicationMonthReport($user, $start);

        $this->eventDispatcher->dispatch(new GraphEvent($request, LoadedUser::fromWeb($this->getUser())), GraphEvent::GRAPH);

        return $this->renderForm('graph/medication-month.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => true,
            'show_form' => true,
            'user' => $user
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/medication/progress", name="app_graph_medication_progress")
     * @Route("/downloads/graph/{userId}/medication/weekly", name="app_graph_medication_weekly")
     */
    public function medicationWeeklyReport(
        Request $request,
        UserRepository $userRepository,
        FormFactoryInterface $formFactory,
        int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($request, $user, $form, 'year');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->medicationWeeklyReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, LoadedUser::fromWeb($this->getUser())), GraphEvent::GRAPH);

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
     * // This name was changed to /weekly from /month to accommodate a request - it should be switched back eventually.
     * @Route("/api/graph/medication/progress", name="app_api_graph_medication_progress", methods={"GET", "POST"})
     * @Route("/api/graph/medication/weekly", name="app_api_graph_medication_month", methods={"GET", "POST"})
     */
    public function apiMedicationMonthReport(Request $request): Response
    {
        $loadedUser = $this->getUserFromPostOrCurrentUser($request);
        $user = $loadedUser->getUser();
        $data = json_decode($request->getContent(), true);
        if (null !== $data && array_key_exists('timezone', $data)) {
            $timezone = $data['timezone'];
        } elseif($user) {
            $timezone = $user->getRegisteredUtcOffset();
        }

        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_medication_month', $timezone);
        $dateRange = $this->getDateRangeFromForm($request, $user, $form, 'month');

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->medicationMonthReport($user, $start);

        $this->eventDispatcher->dispatch(new GraphEvent($request, $loadedUser), GraphEvent::GRAPH);

        return $this->renderForm('graph/medication-month.html.twig', [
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
     * @Route("/downloads/graph/{userId}/cognitive_test/progress", name="app_graph_cognitive_test_progress")
     * @Route("/downloads/graph/{userId}/cognitive_test/weekly", name="app_graph_cognitive_test_month")
     */
    public function cognitiveTestDayReport(Request $request, UserRepository $userRepository, int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($request, $user, $form, 'month');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->cognitiveDayReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, LoadedUser::fromWeb($this->getUser())), GraphEvent::GRAPH);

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
    public function cognitiveTestingSingleWeekReport(Request $request, UserRepository $userRepository, int $userId): Response
    {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($request, $user, $form, 'week');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->cognitiveSingleWeekReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, LoadedUser::fromWeb($user)), GraphEvent::GRAPH);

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
    public function apiCognitiveTestingSingleWeekReport(Request $request): Response
    {
        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_cognitive_testing_single_week');
        $user = $this->getUserFromPostOrCurrentUser($request)->getUser();
        $dateRange = $this->getDateRangeFromForm($request, $user, $form, 'week');

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->cognitiveSingleWeekReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, LoadedUser::fromWeb($user)), GraphEvent::GRAPH);

        return $this->renderForm('graph/cognitive-single-week.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => false,
            'show_form' => false
        ]);
    }

    /**
     * @Route("/api/graph/cognitive_testing/progress", name="app_api_graph_cognitive_testing_progress", methods={"GET", "POST"})
     * @Route("/api/graph/cognitive_testing/weekly", name="app_api_graph_cognitive_testing_month", methods={"GET", "POST"})
     */
    public function apiCognitiveTestingWeeklyReport(Request $request): Response
    {
        $loadedUser = $this->getUserFromPostOrCurrentUser($request);
        $user = $loadedUser->getUser();

        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_cognitive_testing_progress');
        $dateRange = $this->getDateRangeFromForm($request, $user, $form);

        if (null === $dateRange) {
            $newStart = $this->getEventRepository()->getFirstActivity($user, Event::TRACK_TYPE_COGNITIVE);
            $dateRange = DateRange::fromInterval($newStart, 'P1M');
        }

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->cognitiveDayReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, $loadedUser), GraphEvent::GRAPH);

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
    public function apiWeeklyMedicationsReport(Request $request): Response
    {
        $loadedUser = $this->getUserFromPostOrCurrentUser($request);
        $user = $loadedUser->getUser();
        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_medication_weekly');
        $dateRange = $this->getDateRangeFromForm($request, $user, $form);
        if (null === $dateRange) {
            $newStart = $this->getEventRepository()->getFirstActivity($user, Event::TRACK_TYPE_MEDICATION);
            $dateRange = DateRange::fromInterval($newStart, 'P12M');
        }

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->medicationWeeklyReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, $loadedUser), GraphEvent::GRAPH);

        return $this->renderForm('graph/medication-weekly.html.twig', [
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
     * @Route("/downloads/graph/{userId}/health/graph", name="app_graph_health_graph", methods={"GET", "POST"})
     * @Route("/downloads/graph/{userId}/health/single_week", name="app_graph_health_single_week", methods={"GET", "POST"})
     */
    public function healthGraph(Request $request, UserRepository $userRepository, int $userId): Response {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($request, $user, $form, 'week');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->healthSingleWeekReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, LoadedUser::fromWeb($this->getUser())), GraphEvent::GRAPH);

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
    public function apiHealthGraph(Request $request): Response
    {
        $loadedUser = $this->getUserFromPostOrCurrentUser($request);
        $user = $loadedUser->getUser();
        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_health_graph');
        $dateRange = $this->getDateRangeFromForm($request, $user, $form, 'week');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->healthSingleWeekReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, $loadedUser), GraphEvent::GRAPH);

        return $this->renderForm('graph/health-single-week.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => false,
            'show_form' => false
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/health/progress", name="app_graph_health_progress", methods={"GET", "POST"})
     * @Route("/downloads/graph/{userId}/health/weekly", name="app_graph_health_weekly", methods={"GET", "POST"})
     */
    public function healthProgress(Request $request, UserRepository $userRepository, int $userId) {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($request, $user, $form, 'year');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->healthWeeklyReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, LoadedUser::fromWeb($this->getUser())), GraphEvent::GRAPH);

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
    public function apiHealthProgress(Request $request): Response {
        $loadedUser = $this->getUserFromPostOrCurrentUser($request);
        $user = $loadedUser->getUser();

        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_health_progress');
        $dateRange = $this->getDateRangeFromForm($request, $user, $form);

        if (null === $dateRange) {
            $newStart = $this->getEventRepository()->getFirstActivity($user, Event::TRACK_TYPE_HEALTH);
            $dateRange = DateRange::fromInterval($newStart, 'P12M');
        }

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->healthWeeklyReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, $loadedUser), GraphEvent::GRAPH);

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
    public function emotionGraph(Request $request, UserRepository $userRepository, int $userId): Response {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($request, $user, $form, 'week');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->emotionSingleWeekReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, LoadedUser::fromWeb($this->getUser())), GraphEvent::GRAPH);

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
    public function apiEmotionGraph(Request $request): Response
    {
        $loadedUser = $this->getUserFromPostOrCurrentUser($request);
        $user = $loadedUser->getUser();

        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_emotion_graph');
        $dateRange = $this->getDateRangeFromForm($request, $user, $form, 'week');

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->emotionSingleWeekReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, $loadedUser), GraphEvent::GRAPH);

        return $this->renderForm('graph/emotion-single-week.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end,
            'show_breadcrumbs' => false,
            'show_form' => false
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/emotion/progress", name="app_graph_emotion_progress", methods={"GET", "POST"})
     * @Route("/downloads/graph/{userId}/emotion/weekly", name="app_graph_emotion_weekly", methods={"GET", "POST"})
     */
    public function emotionProgress(Request $request, UserRepository $userRepository, int $userId) {
        $user = $userRepository->findOrException($userId);

        $form = $this->createAndSubmitDateRangeForm($request);
        $dateRange = $this->getDateRangeFromForm($request, $user, $form, 'year');
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->emotionWeeklyReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, LoadedUser::fromWeb($this->getUser())), GraphEvent::GRAPH);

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
    public function apiEmotionProgress(Request $request): Response {
        $loadedUser = $this->getUserFromPostOrCurrentUser($request);
        $user = $loadedUser->getUser();

        $form = $this->createAndSubmitDateRangeForm($request, 'app_api_graph_emotion_progress');
        $dateRange = $this->getDateRangeFromForm($request, $user, $form);

        if (null === $dateRange) {
            $newStart = $this->getEventRepository()->getFirstActivity($user, Event::TRACK_TYPE_EMOTION);
            $dateRange = DateRange::fromInterval($newStart, 'P12M');
        }

        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $this->getReportService()->emotionWeeklyReport($user, $start, $end);

        $this->eventDispatcher->dispatch(new GraphEvent($request, $loadedUser), GraphEvent::GRAPH);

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
