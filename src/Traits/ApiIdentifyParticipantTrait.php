<?php

declare(strict_types=1);

namespace App\Traits;

/**
 * ApiIdentifyParticipantTrait provided a participantId and their token to identify a user in the database.
 * The old API provided this data in its requests to identify what user each request was for.
 */
trait ApiIdentifyParticipantTrait
{
    /** @var int|null */
    protected $participantId;

    /** @var string|null */
    protected $token;

    /**
     * @return int|null
     */
    public function getParticipantId(): ?int
    {
        return $this->participantId;
    }

    public function setParticipantId(?int $participantId): self
    {
        $this->participantId = $participantId;
        return $this;
    }

    public function getToken(): ?string
    {
        return $this->token;
    }

    public function setToken(?string $token): self
    {
        $this->token = $token;
        return $this;
    }

    protected function initializeApiParticipantTrait()
    {
        $this->participantId = null;
        $this->token = null;
    }
}
