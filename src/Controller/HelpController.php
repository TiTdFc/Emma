<?php

declare(strict_types=1);

namespace App\Controller;

use App\Utility\ElementReference;
use App\Utility\InteractionService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HelpController extends BaseController
{
    /**
     * @Route("/help", name="help-view")
     */
    public function helpView(Request $request, InteractionService $interactionService): Response
    {
        // When navigating back from a help page, we don't want to record the help events
        // this mimics the iPad app.
        if ($request->query->get("back-navigation", "false") !== "true") {
            $interaction = $interactionService->tapWeb($this->getUser(), ElementReference::buttonMainHelp);
            $presentInteraction = $interactionService->presentWeb($this->getUser(), ElementReference::viewHelp);

            $this->persist($interaction);
            $this->persist($presentInteraction, true);
        }

        return $this->render('help/index.html.twig');
    }

    /**
     * @Route("/help/create-event", name="help-create-event")
     */
    public function createEvent(): Response
    {
        return $this->render('help/create-event.html.twig');
    }

    /**
     * @Route("/help/cognitive-testing", name="help-cognitive-testing")
     */
    public function cognitiveTesting(): Response
    {
        return $this->render('help/cognitive-testing.html.twig');
    }

    /**
     * @Route("/help/setting-reminders", name="help-setting-reminders")
     */
    public function settingReminders(): Response
    {
        return $this->render('help/setting-reminders.html.twig');
    }

    /**
     * @Route("/help/adding-and-tracking-health-activities", name="help-adding-and-tracking-health-activities")
     */
    public function addingAndTrackingHealthActivities(): Response
    {
        return $this->render('help/adding-and-tracking-health-activities.html.twig');
    }

    /**
     * @Route("/help/repeating-events", name="help-repeating-events")
     */
    public function repeatingEvents(): Response
    {
        return $this->render('help/repeating-events.html.twig');
    }

    /**
     * @Route("/help/calendar-page", name="help-calendar-page")
     */
    public function calendarPage(): Response
    {
        return $this->render('help/calendar-page.html.twig');
    }

    /**
     * @Route("/help/viewing-health-activity-graphs", name="help-viewing-health-activity-graphs")
     */
    public function viewingHealthActivityGraphs(): Response
    {
        return $this->render('help/viewing-health-activity-graphs.html.twig');
    }

    /**
     * @Route("/help/editing-event", name="help-editing-event")
     */
    public function editingEvent(): Response
    {
        return $this->render('help/editing-event.html.twig');
    }

    /**
     * @Route("/help/notes", name="help-notes")
     */
    public function notes(): Response
    {
        return $this->render('help/notes.html.twig');
    }

    /**
     * @Route("/help/medical-information", name="help-medical-information")
     */
    public function medicalInformation(): Response
    {
        return $this->render('help/medical-information.html.twig');
    }

    /**
     * @Route("/help/well-being-journal", name="help-well-being-journal")
     */
    public function wellbeingJournal(): Response
    {
        return $this->render('help/well-being-journal.html.twig');
    }
}
