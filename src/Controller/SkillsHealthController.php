<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("skills", name="sq_")
 */
class SkillsHealthController extends BaseController
{
    /**
     * @Route("/health", name="health")
     */
    public function index(): Response
    {
        return $this->render('skills/health/index.html.twig');
    }

    /**
     * @Route("/health/weight/graph/report", name="app_health_weight_graph_report")
     */
    public function weightGraphReport(Request $request): Response
    {
        return $this->render('skills/health/weight_report.html.twig');
    }

    /**
     * @Route("/health/physical_exercise/graph/report", name="app_health_physical_exercise_graph_report")
     */
    public function physicalExerciseGraphReport(Request $request): Response
    {
        return $this->render('skills/health/physical_exercise_report.html.twig');
    }

    /**
     * @Route("/health/cognitive_exercise/graph/report", name="app_health_cognitive_exercise_graph_report")
     */
    public function cognitiveExerciseGraphReport(): Response
    {
        return $this->render('skills/health/cognitive_exercise_report.html.twig');
    }

    /**
     * @Route("/health/blood_pressure/graph/report", name="app_health_blood_pressure_graph_report")
     */
    public function bloodPressureGraphReport(): Response
    {
        return $this->render('skills/health/blood_pressure_report.html.twig');
    }

    /**
     * @Route("/health/wellbeing_exercise/graph/report", name="app_health_wellbeing_exercise_graph_report")
     */
    public function wellbeingExerciseGraphReport(): Response
    {
        return $this->render('skills/health/wellbeing_exercise_report.html.twig');
    }

    /**
     * @Route("/health/medication/graph/report", name="app_health_medication_graph_report")
     */
    public function medicationGraphReport(): Response
    {
        return $this->render('skills/health/medication_report.html.twig');
    }

    /**
     * @Route("/health/cognitive_testing/graph/report", name="app_health_cognitive_testing_graph_report")
     */
    public function cognitiveTestingGraphReport(): Response
    {
        return $this->render('skills/health/cognitive_testing_report.html.twig');
    }

    /**
     * @Route("/health/health/graph/report", name="app_health_health_graph_report")
     */
    public function healthGraphReport(): Response
    {
        return $this->render('skills/health/health_report.html.twig');
    }

    /**
     * @Route("/health/emotion/graph/report", name="app_health_emotion_graph_report")
     */
    public function emotionGraphReport(): Response
    {
        return $this->render('skills/health/emotion_report.html.twig');
    }

    /**
     * @Route("/health/weight/progress/report", name="app_health_weight_progress_report")
     */
    public function weightProgressReport(Request $request): Response
    {
        return $this->render('skills/health/weight_progress_report.html.twig');
    }

    /**
     * @Route("/health/physical_exercise/progress/report", name="app_health_physical_exercise_progress_report")
     */
    public function physicalExerciseProgressReport(Request $request): Response
    {
        return $this->render('skills/health/physical_exercise_progress_report.html.twig');
    }

    /**
     * @Route("/health/cognitive_exercise/progress/report", name="app_health_cognitive_exercise_progress_report")
     */
    public function cognitiveExerciseProgressReport(Request $request): Response
    {
        return $this->render('skills/health/cognitive_exercise_progress_report.html.twig');
    }

    /**
     * @Route("/health/wellbeing_exercise/progress/report", name="app_health_wellbeing_exercise_progress_report")
     */
    public function wellbeingExerciseProgressReport(Request $request): Response
    {
        return $this->render('skills/health/wellbeing_exercise_progress_report.html.twig');
    }

    /**
     * @Route("/health/blood_pressure/progress/report", name="app_health_blood_pressure_progress_report")
     */
    public function bloodPressureExerciseProgressReport(Request $request): Response
    {
        return $this->render('skills/health/blood_pressure_progress_report.html.twig');
    }

    /**
     * @Route("/health/medication/progress/report", name="app_health_medication_progress_report")
     */
    public function medicationProgressReport(Request $request): Response
    {
        return $this->render('skills/health/medication_progress_report.html.twig');
    }

    /**
     * @Route("/health/cognitive_testing/progress/report", name="app_health_cognitive_testing_progress_report")
     */
    public function cognitiveTestingProgressReport(Request $request): Response
    {
        return $this->render('skills/health/cognitive_testing_progress_report.html.twig');
    }

    /**
     * @Route("/health/health/progress/report", name="app_health_health_progress_report")
     */
    public function healthProgressReport(Request $request): Response
    {
        return $this->render('skills/health/health_progress_report.html.twig');
    }

    /**
     * @Route("/health/emotion/progress/report", name="app_health_emotion_progress_report")
     */
    public function emotionProgressReport(Request $request): Response
    {
        return $this->render('skills/health/emotion_progress_report.html.twig');
    }
}