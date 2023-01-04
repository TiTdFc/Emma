<?php

namespace App\Controller;

use App\Entity\BaseEvent;
use App\Entity\User;
use App\Repository\BaseEventRepository;
use App\Repository\EventRepository;
use App\Repository\TrainingEventRepository;
use App\Repository\UserRepository;
use App\Utility\DateRange;
use App\Utility\UserService;
use DateTime;
use LogicException;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/skills", name="sq_")
 */
class SkillsQuizGraphController extends BaseGraphController
{
    protected function createAndSubmitDateRangeForm(Request $request, ?string $route = null, ?string $timezone = null): FormInterface
    {
        $updatedRoute = null === $route ? null : "sq_" . $route;

        return parent::createAndSubmitDateRangeForm($request, $updatedRoute, $timezone);
    }

    /**
     * @var EventRepository
     */
    private $eventRepository;

    public function __construct(
        FormFactoryInterface $formFactory,
        EventDispatcherInterface $eventDispatcher,
        UserService $userService,
        TrainingEventRepository $eventRepository)
    {
        parent::__construct($formFactory, $eventDispatcher, $userService);
        $this->eventRepository = $eventRepository;
    }

    protected function getEventRepository(): BaseEventRepository
    {
        return $this->eventRepository;
    }

    private function firstEventForRoute(User $user, string $routeName): ?DateTime {
        switch ($routeName) {
            case "sq_app_graph_physical_weekly":
            case "sq_app_api_graph_physical_progress":
            case "sq_app_api_graph_physical_weekly":
            case "sq_app_api_graph_physical_back":
            case "sq_app_api_graph_physical_graph":
            case "sq_app_api_graph_physical":
                return $this->eventRepository->getFirstActivity($user, BaseEvent::TRACK_TYPE_PHYSICAL);
            case "sq_app_graph_mental_weekly":
            case "sq_app_api_graph_mental_progress":
            case "sq_app_api_graph_mental_weekly":
            case "sq_app_graph_mental":
            case "sq_app_api_graph_mental_back":
            case "sq_app_api_graph_mental_graph":
            case "sq_app_api_graph_mental":
                return $this->eventRepository->getFirstActivity($user, BaseEvent::TRACK_TYPE_MENTAL);
            case "sq_app_graph_wellbeing_weekly":
            case "sq_app_api_graph_wellbeing_progress":
            case "sq_app_api_graph_wellbeing_weekly":
            case "sq_app_graph_wellbeing":
            case "sq_app_api_graph_wellbeing_back":
            case "sq_app_api_graph_wellbeing_graph":
            case "sq_app_api_graph_wellbeing":
                return $this->eventRepository->getFirstActivity($user, BaseEvent::TRACK_TYPE_WELLBEING);
            case "sq_app_graph_weight_progress":
            case "sq_app_graph_weight_weekly":
            case "sq_app_api_graph_weight_progress":
            case "sq_app_api_graph_weight_weekly":
            case "sq_app_graph_weight_graph":
            case "sq_app_graph_weight_single_week":
            case "sq_app_api_graph_weight_graph":
            case "sq_app_api_graph_weight_single_week":
                return $this->eventRepository->getFirstActivity($user, BaseEvent::TRACK_TYPE_WEIGHT);
            case "sq_app_graph_blood_pressure_progress":
            case "sq_app_graph_blood_pressure_weekly":
            case "sq_app_api_graph_blood_pressure_progress":
            case "sq_app_api_graph_blood_pressure_weekly":
            case "sq_app_graph_blood_pressure_graph":
            case "sq_app_graph_blood_pressure_single_week":
            case "sq_app_api_graph_blood_pressure_graph":
            case "sq_app_api_graph_blood_pressure_single_week":
                return $this->eventRepository->getFirstActivity($user, BaseEvent::TRACK_TYPE_BLOOD_PRESSURE);
            case "sq_app_graph_medication_month":
            case "sq_app_graph_medication_progress":
            case "sq_app_graph_medication_weekly":
            case "sq_app_api_graph_medication_progress":
            case "sq_app_api_graph_medication_month":
            case "sq_app_api_graph_medication_weekly":
            case "sq_app_graph_medication_single_week":
            case "sq_app_api_graph_medication_graph":
            case "sq_app_api_graph_medication_single_week":
                return $this->eventRepository->getFirstActivity($user, BaseEvent::TRACK_TYPE_MEDICATION);
            case "sq_app_graph_cognitive_test_progress":
            case "sq_app_graph_cognitive_test_month":
            case "sq_app_api_graph_cognitive_testing_progress":
            case "sq_app_api_graph_cognitive_testing_month":
            case "sq_app_graph_cognitive_testing_graph":
            case "sq_app_graph_cognitive_testing_single_week":
            case "sq_app_api_graph_cognitive_testing_graph":
            case "sq_app_api_graph_cognitive_testing_single_week":
                return $this->eventRepository->getFirstActivity($user, BaseEvent::TRACK_TYPE_COGNITIVE);
            case "sq_app_graph_health_progress":
            case "sq_app_graph_health_weekly":
            case "sq_app_api_graph_health_progress":
            case "sq_app_api_graph_health_weekly":
            case "sq_app_graph_health_graph":
            case "sq_app_graph_health_single_week":
            case "sq_app_api_graph_health_graph":
            case "sq_app_api_graph_health_single_week":
                return $this->eventRepository->getFirstActivity($user, BaseEvent::TRACK_TYPE_HEALTH);
            case "sq_app_graph_emotion_progress":
            case "sq_app_graph_emotion_weekly":
            case "sq_app_api_graph_emotion_progress":
            case "sq_app_api_graph_emotion_weekly":
            case "sq_app_api_graph_emotion_graph":
            case "sq_app_graph_emotion_graph":
            case "sq_app_graph_emotion_single_week":
            case "sq_app_api_graph_emotion_single_week":
                return $this->eventRepository->getFirstActivity($user, BaseEvent::TRACK_TYPE_EMOTION);
            default:
                return null;
        }
    }

    protected function getDateRangeFromForm(Request $request, User $user, FormInterface $form, ?string $timeRange = null): ?DateRange
    {
        // For the SkillsQuizGraph controller, there will only be a few events for a specified time.
        // This will get the first event based on the route name and create a date range from that.
        $routeName = $request->attributes->get('_route');

        $now = $this->firstEventForRoute($user, $routeName);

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

    /**
     * @Route("/api/graph/physical", name="app_api_graph_physical_back", methods={"GET", "POST"})
     * @Route("/api/graph/physical/graph", name="app_api_graph_physical_graph", methods={"GET", "POST"})
     * @Route("/api/graph/physical/single_week", name="app_api_graph_physical", methods={"GET", "POST"})
     */
    public function apiPhysicalReport(Request $request): Response
    {
        return parent::apiPhysicalReport($request);
    }

    /**
     * @Route("/downloads/graph/{userId}/mental", name="app_graph_mental")
     */
    public function mentalReport(Request $request, UserRepository $userRepository, int $userId): Response
    {
        return parent::mentalReport($request, $userRepository, $userId);
    }

    /**
     * @Route("/api/graph/mental", name="app_api_graph_mental_back", methods={"GET", "POST"})
     * @Route("/api/graph/mental/graph", name="app_api_graph_mental_graph", methods={"GET", "POST"})
     * @Route("/api/graph/mental/single_week", name="app_api_graph_mental", methods={"GET", "POST"})
     */
    public function apiMentalReport(Request $request): Response
    {
        return parent::apiMentalReport($request);
    }

    /**
     * @Route("/downloads/graph/{userId}/wellbeing", name="app_graph_wellbeing")
     */
    public function wellbeingReport(Request $request, UserRepository $userRepository, int $userId): Response
    {
        return parent::wellbeingReport($request, $userRepository, $userId);
    }

    /**
     * @Route("/api/graph/wellbeing", name="app_api_graph_wellbeing_back", methods={"GET", "POST"})
     * @Route("/api/graph/wellbeing/graph", name="app_api_graph_wellbeing_graph", methods={"GET", "POST"})
     * @Route("/api/graph/wellbeing/single_week", name="app_api_graph_wellbeing", methods={"GET", "POST"})
     */
    public function apiWellbeingReport(Request $request): Response
    {
        return parent::apiWellbeingReport($request);
    }

    /**
     * @Route("/downloads/graph/{userId}/physical/weekly", name="app_graph_physical_weekly")
     */
    public function weeklyPhysicalReport(Request $request, UserRepository $userRepository, int $userId): Response
    {
        return parent::weeklyPhysicalReport($request, $userRepository, $userId);
    }

    /**
     * @Route("/api/graph/physical/progress", name="app_api_graph_physical_progress", methods={"GET", "POST"})
     * @Route("/api/graph/physical/weekly", name="app_api_graph_physical_weekly", methods={"GET", "POST"})
     */
    public function apiWeeklyPhysicalReport(Request $request): Response
    {
        return parent::apiWeeklyPhysicalReport($request);
    }

    /**
     * @Route("/downloads/graph/{userId}/mental/weekly", name="app_graph_mental_weekly")
     */
    public function weeklyMentalReport(Request $request, UserRepository $userRepository, int $userId): Response
    {
        return parent::weeklyMentalReport($request, $userRepository, $userId);
    }

    /**
     * @Route("/api/graph/mental/progress", name="app_api_graph_mental_progress", methods={"GET", "POST"})
     * @Route("/api/graph/mental/weekly", name="app_api_graph_mental_weekly", methods={"GET", "POST"})
     */
    public function apiWeeklyMentalReport(Request $request): Response
    {
        return parent::apiWeeklyMentalReport($request);
    }

    /**
     * @Route("/downloads/graph/{userId}/wellbeing/weekly", name="app_graph_wellbeing_weekly")
     */
    public function weeklyWellbeingReport(
        Request $request,
        UserRepository $userRepository,
        int $userId): Response
    {
        return parent::weeklyWellbeingReport($request, $userRepository, $userId);
    }

    /**
     * @Route("/api/graph/wellbeing/progress", name="app_api_graph_wellbeing_progress", methods={"GET", "POST"})
     * @Route("/api/graph/wellbeing/weekly", name="app_api_graph_wellbeing_weekly", methods={"GET", "POST"})
     */
    public function apiWeeklyWellbeingReport(Request $request): Response
    {
        return parent::apiWeeklyWellbeingReport($request);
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
        return parent::weightSingleWeekReport($request, $userRepository, $userId);
    }

    /**
     * @Route("/api/graph/weight/graph", name="app_api_graph_weight_graph", methods={"GET", "POST"})
     * @Route("/api/graph/weight/single_week", name="app_api_graph_weight_single_week", methods={"GET", "POST"})
     */
    public function apiWeightWeeklyReport(Request $request): Response
    {
        return parent::apiWeightWeeklyReport($request);
    }

    /**
     * @Route("/downloads/graph/{userId}/weight/progress", name="app_graph_weight_progress")
     * @Route("/downloads/graph/{userId}/weight/weekly", name="app_graph_weight_weekly")
     */
    public function weeklyWeightReport(
        Request $request,
        UserRepository $userRepository,
        int $userId): Response
    {
        return parent::weeklyWeightReport($request, $userRepository, $userId);
    }

    /**
     * @Route("/api/graph/weight/progress", name="app_api_graph_weight_progress", methods={"GET", "POST"})
     * @Route("/api/graph/weight/weekly", name="app_api_graph_weight_weekly", methods={"GET", "POST"})
     */
    public function apiWeeklyWeightReport(Request $request): Response
    {
        return parent::apiWeeklyWeightReport($request);
    }

    /**
     * @Route("/downloads/graph/{userId}/blood_pressure/graph", name="app_graph_blood_pressure_graph")
     * @Route("/downloads/graph/{userId}/blood_pressure/single_week", name="app_graph_blood_pressure_single_week")
     */
    public function bloodPressureSingleWeekReport(
        Request $request,
        UserRepository $userRepository,
        int $userId): Response
    {
        return parent::bloodPressureSingleWeekReport($request, $userRepository, $userId);
    }

    /**
     * @Route("/api/graph/blood_pressure/graph", name="app_api_graph_blood_pressure_graph", methods={"GET", "POST"})
     * @Route("/api/graph/blood_pressure/single_week", name="app_api_graph_blood_pressure_single_week", methods={"GET", "POST"})
     */
    public function apiBloodPressureSingleWeekReport(Request $request): Response
    {
        return parent::apiBloodPressureSingleWeekReport($request);
    }

    /**
     * @Route("/downloads/graph/{userId}/blood_pressure/progress", name="app_graph_blood_pressure_progress")
     * @Route("/downloads/graph/{userId}/blood_pressure/weekly", name="app_graph_blood_pressure_weekly")
     */
    public function weeklyBloodPressureReport(Request $request, UserRepository $userRepository, int $userId): Response
    {
        return parent::weeklyBloodPressureReport($request, $userRepository, $userId);
    }

    /**
     * @Route("/api/graph/blood_pressure/progress", name="app_api_graph_blood_pressure_progress", methods={"GET", "POST"})
     * @Route("/api/graph/blood_pressure/weekly", name="app_api_graph_blood_pressure_weekly", methods={"GET", "POST"})
     */
    public function apiWeeklyBloodPressureReport(Request $request): Response
    {
        return parent::apiWeeklyBloodPressureReport($request);
    }

    /**
     * @Route("/downloads/graph/{userId}/medication/graph", name="app_graph_medication_single_week")
     * @Route("/downloads/graph/{userId}/medication/single_week", name="app_graph_medication_single_week")
     * @return Response
     */
    public function medicationSingleWeekReport(Request $request, UserRepository $userRepository, int $userId): Response
    {
        return parent::medicationSingleWeekReport($request, $userRepository, $userId);
    }

    /**
     * @Route("/api/graph/medication/graph", name="app_api_graph_medication_graph", methods={"GET", "POST"})
     * @Route("/api/graph/medication/single_week", name="app_api_graph_medication_single_week", methods={"GET", "POST"})
     */
    public function apiMedicationSingleWeekReport(Request $request): Response
    {
        return parent::apiMedicationSingleWeekReport($request);
    }

    /**
     * @Route("/downloads/graph/{userId}/medication/month", name="app_graph_medication_month")
     */
    public function medicationMonthReport(Request $request, UserRepository $userRepository, int $userId): Response
    {
        return parent::medicationMonthReport($request, $userRepository, $userId);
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
        return parent::medicationWeeklyReport($request, $userRepository, $formFactory, $userId);
    }

    /**
     * // This name was changed to /weekly from /month to accommodate a request - it should be switched back eventually.
     * @Route("/api/graph/medication/progress", name="app_api_graph_medication_progress", methods={"GET", "POST"})
     * @Route("/api/graph/medication/weekly", name="app_api_graph_medication_month", methods={"GET", "POST"})
     */
    public function apiMedicationMonthReport(Request $request): Response
    {
        return parent::apiMedicationMonthReport($request);
    }

    /**
     * @Route("/downloads/graph/{userId}/cognitive_test/progress", name="app_graph_cognitive_test_progress")
     * @Route("/downloads/graph/{userId}/cognitive_test/weekly", name="app_graph_cognitive_test_month")
     */
    public function cognitiveTestDayReport(Request $request, UserRepository $userRepository, int $userId): Response
    {
        return parent::cognitiveTestDayReport($request, $userRepository, $userId);
    }

    /**
     * @Route("/downloads/graph/{userId}/cognitive_testing/graph", name="app_graph_cognitive_testing_graph")
     * @Route("/downloads/graph/{userId}/cognitive_testing/single_week", name="app_graph_cognitive_testing_single_week")
     */
    public function cognitiveTestingSingleWeekReport(Request $request, UserRepository $userRepository, int $userId): Response
    {
        return parent::cognitiveTestingSingleWeekReport($request, $userRepository, $userId);
    }

    /**
     * @Route("/api/graph/cognitive_testing/graph", name="app_api_graph_cognitive_testing_graph", methods={"GET", "POST"})
     * @Route("/api/graph/cognitive_testing/single_week", name="app_api_graph_cognitive_testing_single_week", methods={"GET", "POST"})
     */
    public function apiCognitiveTestingSingleWeekReport(Request $request): Response
    {
        return parent::apiCognitiveTestingSingleWeekReport($request);
    }

    /**
     * @Route("/api/graph/cognitive_testing/progress", name="app_api_graph_cognitive_testing_progress", methods={"GET", "POST"})
     * @Route("/api/graph/cognitive_testing/weekly", name="app_api_graph_cognitive_testing_month", methods={"GET", "POST"})
     */
    public function apiCognitiveTestingWeeklyReport(Request $request): Response
    {
        return parent::apiCognitiveTestingWeeklyReport($request);
    }

    /**
     * @Route("/api/graph/medication/month", name="app_api_graph_medication_weekly", methods={"POST"})
     */
    public function apiWeeklyMedicationsReport(Request $request): Response
    {
        return parent::apiWeeklyMedicationsReport($request);
    }

    /**
     * @Route("/downloads/graph/{userId}/health/graph", name="app_graph_health_graph", methods={"GET", "POST"})
     * @Route("/downloads/graph/{userId}/health/single_week", name="app_graph_health_single_week", methods={"GET", "POST"})
     */
    public function healthGraph(Request $request, UserRepository $userRepository, int $userId): Response {
        return parent::healthGraph($request, $userRepository, $userId);
    }

    /**
     * @Route("/api/graph/health/graph", name="app_api_graph_health_graph", methods={"GET", "POST"})
     * @Route("/api/graph/health/single_week", name="app_api_graph_health_single_week", methods={"GET", "POST"})
     */
    public function apiHealthGraph(Request $request): Response
    {
        return parent::apiHealthGraph($request);
    }

    /**
     * @Route("/downloads/graph/{userId}/health/progress", name="app_graph_health_progress", methods={"GET", "POST"})
     * @Route("/downloads/graph/{userId}/health/weekly", name="app_graph_health_weekly", methods={"GET", "POST"})
     */
    public function healthProgress(Request $request, UserRepository $userRepository, int $userId) {
        return parent::healthProgress($request, $userRepository, $userId);
    }

    /**
     * @Route("/api/graph/health/progress", name="app_api_graph_health_progress", methods={"GET", "POST"})
     * @Route("/api/graph/health/weekly", name="app_api_graph_health_weekly", methods={"GET", "POST"})
     */
    public function apiHealthProgress(Request $request): Response {
        return parent::apiHealthProgress($request);
    }

    /**
     * @Route("/downloads/graph/{userId}/emotion/graph", name="app_graph_emotion_graph", methods={"GET", "POST"})
     * @Route("/downloads/graph/{userId}/emotion/single_week", name="app_graph_emotion_single_week", methods={"GET", "POST"})
     */
    public function emotionGraph(Request $request, UserRepository $userRepository, int $userId): Response {
        return parent::emotionGraph($request, $userRepository, $userId);
    }

    /**
     * @Route("/api/graph/emotion/graph", name="app_api_graph_emotion_graph", methods={"GET", "POST"})
     * @Route("/api/graph/emotion/single_week", name="app_api_graph_emotion_single_week", methods={"GET", "POST"})
     */
    public function apiEmotionGraph(Request $request): Response
    {
        return parent::apiEmotionGraph($request);
    }

    /**
     * @Route("/downloads/graph/{userId}/emotion/progress", name="app_graph_emotion_progress", methods={"GET", "POST"})
     * @Route("/downloads/graph/{userId}/emotion/weekly", name="app_graph_emotion_weekly", methods={"GET", "POST"})
     */
    public function emotionProgress(Request $request, UserRepository $userRepository, int $userId) {
        return parent::emotionProgress($request, $userRepository, $userId);
    }

    /**
     * @Route("/api/graph/emotion/progress", name="app_api_graph_emotion_progress", methods={"GET", "POST"})
     * @Route("/api/graph/emotion/weekly", name="app_api_graph_emotion_weekly", methods={"GET", "POST"})
     */
    public function apiEmotionProgress(Request $request): Response {
        return parent::apiEmotionProgress($request);
    }
}