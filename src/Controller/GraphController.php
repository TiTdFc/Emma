<?php

namespace App\Controller;

use App\Form\DateRangeFormType;
use App\Form\Model\DateRangeModel;
use App\Form\Model\UserDateRangeModel;
use App\Form\UserDateRangeFormType;
use App\Report\ReportService;
use App\Repository\UserRepository;
use App\Util\DateRange;
use DateTime;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\Encoder\UserPasswordEncoderInterface;

class GraphController extends AbstractController
{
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
        $dateRange = $this->getDateRangeFromRequest($request, $form);
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->physicalExerciseReport($user, $start, $end);

        return $this->renderForm('graph/physical.html.twig', [
            'report' => $report,
            'form' => $form,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/mental", name="app_graph_mental")
     * @return Response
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
        $dateRange = $this->getDateRangeFromRequest($request, $form);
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
        $dateRange = $this->getDateRangeFromRequest($request, $form);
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
        $dateRange = $this->getDateRangeFromRequest($request, $form, true);
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->physicalExerciseWeeklyReport($user, $start, $end);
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
     * @Route("/api/graph/physical/weekly", name="app_api_graph_physical_weekly", methods={"POST"})
     */
    public function apiWeeklyPhysicalReport(
        Request $request,
        ReportService $reportService,
        UserRepository $userRepository,
        UserPasswordEncoderInterface $userPasswordEncoder,
        FormFactoryInterface $formFactory): Response
    {
        $form = $formFactory->createNamed(
            '',
            UserDateRangeFormType::class,
            new UserDateRangeModel(),
            [
                'csrf_protection' => false,
                'method' => 'POST',
            ]
        );

        $data = json_decode($request->getContent(), true);
        $form->submit($data);
        if (!$form->isSubmitted()) {
            throw new BadRequestHttpException('No form data provided');
        }

        if (!$form->isValid()) {
            throw new BadRequestHttpException('Form data is not valid');
        }

        /** @var UserDateRangeModel $data */
        $data = $form->getData();

        $user = $userRepository->findOneBy(['username' => $data->getUsername()]);
        if (null === $user) {
            throw new NotFoundHttpException("username '{$data->getUsername()}' not found");
        }

        $valid = $userPasswordEncoder->isPasswordValid($user, $data->getPassword());
        if (!$valid) {
            throw new BadRequestHttpException('Invalid user credentials');
        }

        $start = $data->getStart();
        $end = $data->getEnd();

        $report = $reportService->physicalExerciseWeeklyReport($user, $start, $end);
        $report->setRoundTo(40);
        $report->setYAxisIncrement(40);

        return $this->renderForm('graph/physical-weekly-raw.html.twig', [
            'report' => $report,
            'start' => $start,
            'end' => $end
        ]);
    }

    /**
     * @Route("/downloads/graph/{userId}/mental/weekly", name="app_graph_mental_weekly")
     * @return Response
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
        $dateRange = $this->getDateRangeFromRequest($request, $form, true);
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->mentalExerciseWeeklyReport($user, $start, $end);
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
        $dateRange = $this->getDateRangeFromRequest($request, $form, true);
        $start = $dateRange->getStart();
        $end = $dateRange->getEnd();

        $report = $reportService->wellbeingExerciseWeeklyReport($user, $start, $end);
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
