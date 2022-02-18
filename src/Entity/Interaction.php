<?php

namespace App\Entity;

use App\Repository\StaticEntryRepository;
use App\Utility\DateUtil;
use DateInterval;
use DateTime;
use DateTimeZone;
use Doctrine\ORM\Mapping as ORM;

/**
 * Interaction
 *
 * @ORM\Table(name="interactions")
 * @ORM\Entity
 */
class Interaction
{
    const INTERACTION_TAPPED = 'tapped';
    const INTERACTION_TAP = 'tap';
    const INTERACTION_PRESENT = 'present';

    const SOURCE_APP = 'app';
    const SOURCE_WEB = 'web';

    /**
     * @var int|null
     *
     * @ORM\Column(name="interactionId", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $interactionId;

    /**
     * @var DateTime
     *
     * @ORM\Column(name="timestamp_local", type="datetime", nullable=false)
     */
    private $timestampLocal;

    /**
     * @var string
     *
     * @ORM\Column(name="timestamp_utcoffset", type="string", length=5, nullable=false)
     */
    private $timestampUtcOffset;

    /**
     * @var string|null
     *
     * @ORM\Column(name="interaction", type="text", nullable=true)
     */
    private $interaction;

    /**
     * @var string|null
     *
     * @ORM\Column(name="token", type="text", nullable=true)
     */
    private $token;

    /**
     * @var string|null
     *
     * @ORM\Column(name="type", type="text", nullable=true)
     */
    private $type;

    /**
     * The source of the interaction, it could be from the iPad app, or from the web.
     * Older interactions did not have this and all came from the app.
     *
     * @var string|null
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $source;

    /**
     * @var User
     * @ORM\ManyToOne(targetEntity=User::class, inversedBy="interactions")
     * @ORM\JoinColumn(name="participantId", nullable=false, referencedColumnName="participantId")
     */
    private $user;

    /**
     * @var Element|null
     * @ORM\ManyToOne(targetEntity=Element::class, inversedBy="interactions")
     * @ORM\JoinColumn(name="elementId", nullable=true, referencedColumnName="elementId")
     */
    private $element;

    public function __construct()
    {
        $now = new DateTime('now', new DateTimeZone('utc'));
        $this->setTimestampLocal($now);
        $this->setTimestampUtcOffset(DateUtil::formatAppTimezone($now));
    }

    public function getInteractionId(): int
    {
        return $this->interactionId;
    }

    public function getTimestampLocal(): DateTime
    {
        return $this->timestampLocal;
    }

    /**
     * Returns the timestamp adjusted by the utc offset.
     * This means that the DateTime returned is as though it was in "UTC" timezone.
     *
     * @return DateTime
     */
    public function getTimestampLocalWithTimeZone(): DateTime
    {
        $result = clone $this->timestampLocal;

        $defaultTimeZone = new DateTimeZone(date_default_timezone_get());
        $offsetFromUtc = -$defaultTimeZone->getOffset($this->timestampLocal) / 3600;

        $offsetHours = intval($this->timestampUtcOffset) / 100;

        $offsetHours = $offsetFromUtc + $offsetHours;

        if ($offsetHours > 0) {
            $result->sub(new DateInterval("PT{$offsetHours}H"));
        } else if ($offsetHours < 0) {
            $offsetHours = -$offsetHours;
            $result->add(new DateInterval("PT{$offsetHours}H"));
        }

        $result->setTimezone(new DateTimeZone('UTC'));

        return $result;
    }

    public function setTimestampLocal(DateTime $timestampLocal): self
    {
        $this->timestampLocal = $timestampLocal;
        return $this;
    }

    public function getTimestampUtcOffset(): string
    {
        return $this->timestampUtcOffset;
    }

    public function setTimestampUtcOffset(string $timestampUtcOffset): self
    {
        $this->timestampUtcOffset = $timestampUtcOffset;

        return $this;
    }

    public function getInteraction(): string
    {
        return $this->interaction;
    }

    public function setInteraction(string $interaction): self
    {
        $this->interaction = $interaction;

        return $this;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function setUser(User $user): self
    {
        $this->user = $user;
        return $this;
    }

    public function getElement(): ?Element
    {
        return $this->element;
    }

    public function setElement(Element $element): self
    {
        $this->element = $element;
        return $this;
    }

    public function getToken(): ?string
    {
        return $this->token;
    }

    public function setToken(string $token): self
    {
        $this->token = $token;
        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): self
    {
        $this->type = $type;
        return $this;
    }

    public function getSource(): ?string
    {
        return $this->source;
    }

    public function setSource(?string $source): self
    {
        $this->source = $source;
        return $this;
    }

    public function getStaticEntryByToken($doctrine): ?StaticEntries
    {
        /** @var StaticEntryRepository $staticEntriesRepo */
        $staticEntriesRepo = $doctrine->getRepository(StaticEntries::class);

        return $staticEntriesRepo->findOneBy(array('entryToken' => $this->token));
    }
}