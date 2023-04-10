<?php

declare(strict_types=1);

namespace App\Entity;

use DateTime;
use DateTimeZone;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\AccessLogRepository;

/**
 * AccessLog
 *
 * @ORM\Table(name="access_log")
 * @ORM\Entity(repositoryClass=AccessLogRepository::class)
 */
class AccessLog
{
    /**
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $id;

    /**
     * @var DateTime
     * @ORM\Column(name="timestamp", type="datetime", nullable=false)
     */
    private $timestamp;

    /**
     * The action being performed, like "login", or "edit". Optional.
     *
     * @var string|null
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $action;

    /**
     * @var string
     * @ORM\Column(name="description", type="text", nullable=true)
     */
    private $description;

    /**
     * Additional data to store with the log. In the case of app login, it might be
     * the app version being used, os version, etc.
     *
     * @var array|null
     * @ORM\Column(type="json", nullable=true)
     */
    private $data;

    /**
     * @var int
     * @ORM\Column(name="userId", type="integer", nullable=false)
     */
    private $userId;

    public static function fromUserAction(User $user, string $action, string $description, ?array $data = null)
    {
        $entity = new AccessLog();
        $entity->setUserId($user->getId());
        $entity->setAction($action);
        $entity->setDescription($description);
        $entity->setData($data);

        return $entity;
    }

    /**
     * Set the timestamp to object initialization time
     */
    public function __construct()
    {
        $this->timestamp = new DateTime('now', new DateTimeZone('UTC'));
        $this->action = null;
        $this->description = null;
        $this->data = null;
        $this->userId = 0;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getTimestamp(): DateTime
    {
        return $this->timestamp;
    }

    public function setTimestamp(DateTime $timestamp): self
    {
        $this->timestamp = $timestamp;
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

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function setUserId(int $userId): self
    {
        $this->userId = $userId;
        return $this;
    }

    public function getAction(): ?string
    {
        return $this->action;
    }

    public function setAction(?string $action): self
    {
        $this->action = $action;
        return $this;
    }

    public function getData(): ?array
    {
        return $this->data;
    }

    public function setData(?array $data): self
    {
        $this->data = $data;
        return $this;
    }

    /**
     * If a key exists in the source array, it's value will be added to the AccessLog Data.
     * If we call: addDataIfExists(['source' => 'web', 'priority' => 5], 'source', 'when')
     * then only 'source' will be added to this object's data.
     */
    public function addDataIfExists(array $source, string... $keys): self
    {
        if (null === $this->data) {
            $this->data = [];
        }

        foreach($keys as $key) {
            if (array_key_exists($key, $source)) {
                $this->data[$key] = $source[$key];
            }
        }

        return $this;
    }
}