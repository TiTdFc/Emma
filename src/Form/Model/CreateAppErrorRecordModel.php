<?php

declare(strict_types=1);

namespace App\Form\Model;

use App\Entity\AppErrorRecord;
use App\Entity\User;
use App\Utility\DateUtil;
use DateTime;

class CreateAppErrorRecordModel
{
    /** @var string */
    private $createdAt;

    /** @var string */
    private $utcOffset;

    /** @var string */
    private $title;

    /** @var string */
    private $message;

    /** @var int */
    private $userId;

    public function __construct()
    {
        $this->createdAt = '';
        $this->utcOffset = '000';
        $this->title = '';
        $this->message = '';
        $this->userId = 0;
    }

    public function getCreatedAt()
    {
        return $this->createdAt;
    }

    public function setCreatedAt($createdAt)
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function getUtcOffset(): string
    {
        return $this->utcOffset;
    }

    public function setUtcOffset(string $utcOffset): CreateAppErrorRecordModel
    {
        $this->utcOffset = $utcOffset;
        return $this;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): CreateAppErrorRecordModel
    {
        $this->title = $title;
        return $this;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function setMessage(string $message): CreateAppErrorRecordModel
    {
        $this->message = $message;
        return $this;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function setUserId(int $userId): CreateAppErrorRecordModel
    {
        $this->userId = $userId;
        return $this;
    }

    public function toEntity(User $user): AppErrorRecord {
        $appCreatedAt = DateUtil::dateTimeWithTimezoneOffset(
            new DateTime($this->createdAt),
            $this->utcOffset
        );

        return new AppErrorRecord($user, $this->title, $this->message, $appCreatedAt);
    }
}