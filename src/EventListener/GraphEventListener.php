<?php

namespace App\EventListener;

use App\Entity\Event;
use App\Events\GraphEvent;
use App\Tracking\InteractionTracker;

class GraphEventListener
{
    private $interactionTracker;

    public function __construct(InteractionTracker $interactionTracker)
    {
        $this->interactionTracker = $interactionTracker;
    }

    public function onGraph(GraphEvent $graphEvent)
    {
        $routeName = $graphEvent->getRequest()->attributes->get('_route');
        if (null === $routeName) {
            return;
        }

        $user = $graphEvent->getLoadedUser();
        switch($routeName) {
            case "app_graph_physical_weekly":
            case "app_api_graph_physical_progress":
            case "app_api_graph_physical_weekly":
                $this->interactionTracker->trackGraphVisitForLoadedUser($user, Event::TRACK_TYPE_PHYSICAL);
                break;
            case "app_graph_mental_weekly":
            case "app_api_graph_mental_progress":
            case "app_api_graph_mental_weekly":
                $this->interactionTracker->trackGraphVisitForLoadedUser($user, Event::TRACK_TYPE_MENTAL);
                break;
            case "app_graph_wellbeing_weekly":
            case "app_api_graph_wellbeing_progress":
            case "app_api_graph_wellbeing_weekly":
                $this->interactionTracker->trackGraphVisitForLoadedUser($user, Event::TRACK_TYPE_WELLBEING);
                break;
            case "app_graph_weight_progress":
            case "app_graph_weight_weekly":
            case "app_api_graph_weight_progress":
            case "app_api_graph_weight_weekly":
                $this->interactionTracker->trackGraphVisitForLoadedUser($user, Event::TRACK_TYPE_WEIGHT);
                break;
            case "app_graph_blood_pressure_progress":
            case "app_graph_blood_pressure_weekly":
            case "app_api_graph_blood_pressure_progress":
            case "app_api_graph_blood_pressure_weekly":
                $this->interactionTracker->trackGraphVisitForLoadedUser($user, Event::TRACK_TYPE_BLOOD_PRESSURE);
                break;
            case "app_graph_medication_month":
            case "app_graph_medication_progress":
            case "app_graph_medication_weekly":
            case "app_api_graph_medication_progress":
            case "app_api_graph_medication_month":
            case "app_api_graph_medication_weekly":
                $this->interactionTracker->trackGraphVisitForLoadedUser($user, Event::TRACK_TYPE_MEDICATION);
                break;
            case "app_graph_cognitive_test_progress":
            case "app_graph_cognitive_test_month":
            case "app_api_graph_cognitive_testing_progress":
            case "app_api_graph_cognitive_testing_month":
                $this->interactionTracker->trackGraphVisitForLoadedUser($user, Event::TRACK_TYPE_COGNITIVE);
                break;
            case "app_graph_health_progress":
            case "app_graph_health_weekly":
            case "app_api_graph_health_progress":
            case "app_api_graph_health_weekly":
                $this->interactionTracker->trackGraphVisitForLoadedUser($user, Event::TRACK_TYPE_HEALTH);
                break;
            case "app_graph_emotion_progress":
            case "app_graph_emotion_weekly":
            case "app_api_graph_emotion_progress":
            case "app_api_graph_emotion_weekly":
                $this->interactionTracker->trackGraphVisitForLoadedUser($user, Event::TRACK_TYPE_EMOTION);
                break;
            // TODO-Andrey create an event listener for this in the services and then emit these events in the base  controlller
        }
    }
}