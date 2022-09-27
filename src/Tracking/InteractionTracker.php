<?php

namespace App\Tracking;

use App\Entity\Event;
use App\Entity\Interaction;
use App\Entity\User;
use App\Repository\ElementRepository;
use App\Utility\DateUtil;
use App\Utility\ElementReference;
use App\Utility\LoadedUser;
use DateTime;
use DateTimeZone;
use Doctrine\ORM\EntityManagerInterface;
use InvalidArgumentException;

class InteractionTracker
{
    public const SOURCE_WEB = 'web';
    public const SOURCE_APP = 'app';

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

    /**
     * @param LoadedUser $loadedUser
     * @param string $graphType
     * @param DateTime|null $when
     * @return Interaction|null
     */
    public function trackGraphVisitForLoadedUser(LoadedUser $loadedUser, string $graphType, DateTime $when = null)
    {
        if ($loadedUser->loadedFromSession()) {
            return null;
        }

        $user = $loadedUser->getUser();

        if ($loadedUser->fromMobileApp()) {
            return $this->trackGraphVisit($user, $graphType, InteractionTracker::SOURCE_APP);
        } else {
            return $this->trackGraphVisit($user, $graphType, InteractionTracker::SOURCE_WEB);
        }
    }

    /**
     * @param User $user
     * @param string $graphType
     * @param string $source either 'web' or 'app'
     * @param DateTime|null $when
     * @return Interaction|null
     */
    public function trackGraphVisit(User $user, string $graphType, string $source = self::SOURCE_WEB, DateTime $when = null): Interaction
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
        $interaction->setSource($source);

        $this->entityManager->persist($interaction);
        $this->entityManager->flush();

        return $interaction;
    }
}
