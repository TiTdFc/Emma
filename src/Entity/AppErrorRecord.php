<?php

namespace App\Entity;

use DateTime;
use Doctrine\ORM\Mapping as ORM;

/**
 * AppErrorRecord keeps track of errors that occur app-side and are uploaded to the server.
 *
 * @ORM\Table(name="app_error_record")
 * @ORM\Entity
 */
class AppErrorRecord {
    /**
     * @var int|null
     *
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $id;

    /**
     * @var DateTime
     *
     * @ORM\Column(name="created_at", type="datetime", nullable=false)
     */
    private $createdAt;

    /**
     * @var DateTime
     *
     * @ORM\Column(name="app_created_at", type="datetime", nullable=false)
     */
    private $appCreatedAt;

    /**
     * @var string
     *
     * @ORM\Column(name="title", type="string", length="255")
     */
    private $title;

    /**
     * @var string
     *
     * @ORM\Column(name="message", type="text")
     */
    private $message;

    /**
     * @var User|null
     * @ORM\ManyToOne(targetEntity=User::class, inversedBy="appErrorRecords")
     * @ORM\JoinColumn(name="user_id", nullable=false, referencedColumnName="participantId")
     */
    private $user;

    public function __construct(User $user, string $title, string $message, DateTime $appCreatedAt) {
        $this->createdAt = new DateTime();
        $this->user = $user;
        $this->title = $title;
        $this->message = $message;
        $this->appCreatedAt = $appCreatedAt;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCreatedAt(): DateTime
    {
        return $this->createdAt;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getMessage(): string
    {
        return $this->message;
    }
}