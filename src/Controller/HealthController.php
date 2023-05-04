<?php

declare(strict_types=1);

namespace App\Controller;

use App\Utility\ElementReference;
use App\Utility\InteractionService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HealthController extends BaseController
{
    /**
     * @Route("/health", name="health")
     */
    public function index(InteractionService $interactionService): Response
    {
        $tap = $interactionService->tapWeb($this->getUser(), ElementReference::buttonMainHealthGoals);
        $this->persist($tap, true);

        return $this->render('health/index.html.twig');
    }

    /**
     * @Route("/health/weight/graph/report", name="app_health_weight_graph_report")
     */
    public function weightGraphReport(Request $request, InteractionService $interactionService): Response
    {
        return $this->render('health/weight_report.html.twig');
    }

    /**
     * @Route("/health/physical_exercise/graph/report", name="app_health_physical_exercise_graph_report")
     */
    public function physicalExerciseGraphReport(Request $request, InteractionService $interactionService): Response
    {
        return $this->render('health/physical_exercise_report.html.twig');
    }

    /**
     * @Route("/health/cognitive_exercise/graph/report", name="app_health_cognitive_exercise_graph_report")
     */
    public function cognitiveExerciseGraphReport(Request $request, InteractionService $interactionService): Response
    {
        return $this->render('health/cognitive_exercise_report.html.twig');
    }

    /**
     * @Route("/health/blood_pressure/graph/report", name="app_health_blood_pressure_graph_report")
     */
    public function bloodPressureGraphReport(Request $request, InteractionService $interactionService): Response
    {
        return $this->render('health/blood_pressure_report.html.twig');
    }

    /**
     * @Route("/health/wellbeing_exercise/graph/report", name="app_health_wellbeing_exercise_graph_report")
     */
    public function wellbeingExerciseGraphReport(Request $request, InteractionService $interactionService): Response
    {
        return $this->render('health/wellbeing_exercise_report.html.twig');
    }

    /**
     * @Route("/health/medication/graph/report", name="app_health_medication_graph_report")
     */
    public function medicationGraphReport(Request $request, InteractionService $interactionService): Response
    {
        return $this->render('health/medication_report.html.twig');
    }

    /**
     * @Route("/health/cognitive_testing/graph/report", name="app_health_cognitive_testing_graph_report")
     */
    public function cognitiveTestingGraphReport(Request $request, InteractionService $interactionService): Response
    {
        return $this->render('health/cognitive_testing_report.html.twig');
    }

    /**
     * @Route("/health/health/graph/report", name="app_health_health_graph_report")
     */
    public function healthGraphReport(Request $request, InteractionService $interactionService): Response
    {
        return $this->render('health/health_report.html.twig');
    }

    /**
     * @Route("/health/emotion/graph/report", name="app_health_emotion_graph_report")
     */
    public function emotionGraphReport(Request $request, InteractionService $interactionService): Response
    {
        return $this->render('health/emotion_report.html.twig');
    }

    /**
     * @Route("/health/weight/progress/report", name="app_health_weight_progress_report")
     */
    public function weightProgressReport(Request $request): Response
    {
        return $this->render('health/weight_progress_report.html.twig');
    }

    /**
     * @Route("/health/physical_exercise/progress/report", name="app_health_physical_exercise_progress_report")
     */
    public function physicalExerciseProgressReport(Request $request): Response
    {
        return $this->render('health/physical_exercise_progress_report.html.twig');
    }

    /**
     * @Route("/health/cognitive_exercise/progress/report", name="app_health_cognitive_exercise_progress_report")
     */
    public function cognitiveExerciseProgressReport(Request $request): Response
    {
        return $this->render('health/cognitive_exercise_progress_report.html.twig');
    }

    /**
     * @Route("/health/wellbeing_exercise/progress/report", name="app_health_wellbeing_exercise_progress_report")
     */
    public function wellbeingExerciseProgressReport(Request $request): Response
    {
        return $this->render('health/wellbeing_exercise_progress_report.html.twig');
    }

    /**
     * @Route("/health/blood_pressure/progress/report", name="app_health_blood_pressure_progress_report")
     */
    public function bloodPressureExerciseProgressReport(Request $request): Response
    {
        return $this->render('health/blood_pressure_progress_report.html.twig');
    }

    /**
     * @Route("/health/medication/progress/report", name="app_health_medication_progress_report")
     */
    public function medicationProgressReport(Request $request): Response
    {
        return $this->render('health/medication_progress_report.html.twig');
    }

    /**
     * @Route("/health/cognitive_testing/progress/report", name="app_health_cognitive_testing_progress_report")
     */
    public function cognitiveTestingProgressReport(Request $request): Response
    {
        return $this->render('health/cognitive_testing_progress_report.html.twig');
    }

    /**
     * @Route("/health/health/progress/report", name="app_health_health_progress_report")
     */
    public function healthProgressReport(Request $request): Response
    {
        return $this->render('health/health_progress_report.html.twig');
    }

    /**
     * @Route("/health/emotion/progress/report", name="app_health_emotion_progress_report")
     */
    public function emotionProgressReport(Request $request): Response
    {
        return $this->render('health/emotion_progress_report.html.twig');
    }
}