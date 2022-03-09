<?php

namespace App\Tracking;

use App\Entity\Event;
use App\Entity\Interaction;
use App\Entity\User;
use App\Repository\ElementRepository;
use App\Utility\DateUtil;
use App\Utility\ElementReference;
use DateTime;
use DateTimeZone;
use Doctrine\ORM\EntityManagerInterface;
use InvalidArgumentException;

class InteractionTracker
{
    /**
     * @var EntityManagerInterface
     */
    private $entityManager;

    /**
     * @var ElementRepository
     */
    private $elementRepository;

    public function __construct(
        EntityManagerInterface $entityManager,
        ElementRepository $elementRepository)
    {
        $this->entityManager = $entityManager;
        $this->elementRepository = $elementRepository;
    }

    public function trackGraphVisit(User $user, string $graphType, DateTime $when = null): Interaction
    {
        if (!Event::isValidTrackType($graphType)) {
            throw new InvalidArgumentException("graphType must be a valid event tracking type. '$graphType' received");
        }

        if (null === $when) {
            $when = new DateTime();
        }

        $element = $this->elementRepository->find(ElementReference::buttonShowProgress);

        $interaction = new Interaction();
        $interaction->setUser($user);
        $interaction->setElement($element);
        $interaction->setTimestampLocal($when);
        $interaction->setTimestampUtcOffset(DateUtil::formatAppTimezone($when));
        $interaction->setInteraction(Interaction::INTERACTION_TAP);
        $interaction->setToken($graphType);
        $interaction->setType('track');
        $interaction->setSource('web');

        $this->entityManager->persist($interaction);
        $this->entityManager->flush();

        return $interaction;
    }
}
