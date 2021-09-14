<?php

namespace App\Controller;

use App\Form\DateRangeFormType;
use App\Form\Model\DateRangeModel;
use App\Report\ReportService;
use App\Repository\ParticipantRepository;
use App\Util\DateRange;
use DateTime;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class GraphController extends AbstractController
{
    private function createDateRangeForm(FormFactoryInterface $formFactory): FormInterface {
        return $formFactory->createNamed(
            '',
            DateRangeFormType::class,
            new DateRangeModel(),
            [
                'csrf_protection' => false,
                'method' => 'GET',
            ]
        );
    }

    private function getDateRangeFromRequest(Request $request, FormInterface $form, bool $useYear = false): DateRange
    {
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            /** @var DateRangeModel $data */
            $data = $form->getData();

            $start = $data->getStart();
            $end = $data->getEnd();
        } elseif(!$useYear) {
            $range = DateRange::weekFromDateTime(new DateTime());
            $start = $range->getStart();
            $end = $range->getEnd();
        } else {
            $range = DateRange::yearFromDateTime(new DateTime());
            $start = $range->getStart();
            $end = $range->getEnd();
        }

        return new DateRange($start, $end);
    }

    /**
     * @Route("/downloads/graph", name="app_graph_index")
     * @return Response
     */
    public function index() {
        return $this->renderForm('graph/index.html.twig');
    }

    /**
     * @Route("/downloads/graph/{participantId}/physical", name="app_graph_physical")
     * @return Response
     */
    public function physicalReport(
        Request $request,
        ReportService $reportService,
        ParticipantRepository $participantRepository,
        FormFactoryInterface $formFactory,
        int $participantId): Response
    {
        $participant = $participantRepository->findOrException($participantId);

        $form = $this->createDateRangeForm($formFactory);
        $dateRange = $this->getDateRangeFromRequest($request, $form);
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->physicalExerciseReport($participant, $start, $end);

        return $this->renderForm('graph/physical.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/downloads/graph/{participantId}/mental", name="app_graph_mental")
     * @return Response
     */
    public function mentalReport(
        Request $request,
        ReportService $reportService,
        ParticipantRepository $participantRepository,
        FormFactoryInterface $formFactory,
        int $participantId): Response
    {
        $participant = $participantRepository->findOrException($participantId);

        $form = $this->createDateRangeForm($formFactory);
        $dateRange = $this->getDateRangeFromRequest($request, $form);
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->mentalExerciseReport($participant, $start, $end);

        return $this->renderForm('graph/mental.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/downloads/graph/{participantId}/wellbeing", name="app_graph_wellbeing")
     * @return Response
     */
    public function wellbeingReport(
        Request $request,
        ReportService $reportService,
        ParticipantRepository $participantRepository,
        FormFactoryInterface $formFactory,
        int $participantId): Response
    {
        $participant = $participantRepository->findOrException($participantId);

        $form = $this->createDateRangeForm($formFactory);
        $dateRange = $this->getDateRangeFromRequest($request, $form);
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->wellbeingExerciseReport($participant, $start, $end);

        return $this->renderForm('graph/wellbeing.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/downloads/graph/{participantId}/physical/weekly", name="app_graph_physical_weekly")
     * @return Response
     */
    public function weeklyPhysicalReport(
        Request $request,
        ReportService $reportService,
        ParticipantRepository $participantRepository,
        FormFactoryInterface $formFactory,
        int $participantId): Response
    {
        $participant = $participantRepository->findOrException($participantId);

        $form = $this->createDateRangeForm($formFactory);
        $dateRange = $this->getDateRangeFromRequest($request, $form, true);
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->physicalExerciseWeeklyReport($participant, $start, $end);
        $report->setRoundTo(40);
        $report->setYAxisIncrement(40);

        return $this->renderForm('graph/physical-weekly.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/downloads/graph/{participantId}/mental/weekly", name="app_graph_mental_weekly")
     * @return Response
     */
    public function weeklyMentalReport(
        Request $request,
        ReportService $reportService,
        ParticipantRepository $participantRepository,
        FormFactoryInterface $formFactory,
        int $participantId): Response
    {
        $participant = $participantRepository->findOrException($participantId);

        $form = $this->createDateRangeForm($formFactory);
        $dateRange = $this->getDateRangeFromRequest($request, $form, true);
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->mentalExerciseWeeklyReport($participant, $start, $end);
        $report->setRoundTo(8);
        $report->setYAxisIncrement(8);

        return $this->renderForm('graph/mental-weekly.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/downloads/graph/{participantId}/wellbeing/weekly", name="app_graph_wellbeing_weekly")
     * @return Response
     */
    public function weeklyWellbeingReport(
        Request $request,
        ReportService $reportService,
        ParticipantRepository $participantRepository,
        FormFactoryInterface $formFactory,
        int $participantId): Response
    {
        $participant = $participantRepository->findOrException($participantId);

        $form = $this->createDateRangeForm($formFactory);
        $dateRange = $this->getDateRangeFromRequest($request, $form, true);
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->wellbeingExerciseWeeklyReport($participant, $start, $end);
        $report->setRoundTo(4);
        $report->setYAxisIncrement(4);

        return $this->renderForm('graph/wellbeing-weekly.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }
}
