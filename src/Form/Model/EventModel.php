<?php

declare(strict_types=1);

namespace App\Form\Model;

use App\Entity\Event;
use App\Utility\DateUtil;
use DateTime;
use Symfony\Component\Validator\Constraints as Assert;

class EventModel
{
    /** @var DateTime */
    private $date;

    /** @var DateTime|null*/
    private $startTime;

    /** @var DateTime|null */
    private $endTime;

    /**
     * @Assert\NotBlank()
     * @var string
     */
    private $title;

    /**
     * @Assert\NotBlank()
     * @var string
     */
    private $description;

    /** @var bool */
    private $highPriority;

    /** @var string[]  */
    private $reminders;

    /** @var string */
    private $healthTrackType;

    public function __construct(?DateTime $when = null)
    {
        if (null === $when) {
            $when = new DateTime();
        }

        $this->date = DateUtil::removeSecondsFromDate($when);
        $this->title = '';
        $this->description = '';
        $this->highPriority = false;
        $this->startTime = null;
        $this->endTime = null;
        $this->reminders = [];
        $this->healthTrackType = Event::TRACK_TYPE_NONE;

        // TODO from event method
        // TODO - update event method,
    }

    public function getDate(): DateTime
    {
        return $this->date;
    }

    public function setDate(DateTime $date): self
    {
        $this->date = $date;
        return $this;
    }

    public function getStartTime(): ?DateTime
    {
        return $this->startTime;
    }

    public function setStartTime(?DateTime $startTime): self
    {
        $this->startTime = $startTime;
        return $this;
    }

    public function getEndTime(): ?DateTime
    {
        return $this->endTime;
    }

    public function setEndTime(?DateTime $endTime): self
    {
        $this->endTime = $endTime;
        return $this;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): self
    {
        $this->title = $title;
        return $this;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;
        return $this;
    }

    public function isHighPriority(): bool
    {
        return $this->highPriority;
    }

    public function setHighPriority(bool $highPriority): self
    {
        $this->highPriority = $highPriority;
        return $this;
    }

    public function getReminders(): array
    {
        return $this->reminders;
    }

    public function setReminders($reminders): self
    {
        $this->reminders = $reminders;
        return $this;
    }

    public function getHealthTrackType(): string
    {
        return $this->healthTrackType;
    }

    public function setHealthTrackType(string $healthTrackType): self
    {
        $this->healthTrackType = $healthTrackType;
        return $this;
    }
}
