<?php

namespace App\Utility;

use App\Entity\User;
use function in_array;

class LoadedUser
{
    const SOURCE_POST = 'source_post';
    const SOURCE_SESSION = 'source_session';
    const SOURCE_WEB = 'source_web';

    /** @var User */
    private $user;

    /** @var string */
    private $source;

    public static function fromWeb(User $user) {
        return new LoadedUser($user, self::SOURCE_WEB);
    }

    /**
     * @param User $user
     * @param string $source
     */
    public function __construct(User $user, string $source)
    {
        if (!in_array($source, [self::SOURCE_POST, self::SOURCE_SESSION, self::SOURCE_WEB])) {
            throw new \LogicException("Unknown user loaded source '$source'");
        }

        $this->user = $user;
        $this->source = $source;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function loadedFromSession(): bool
    {
        return $this->source === self::SOURCE_SESSION;
    }

    public function fromMobileApp(): bool
    {
        return $this->source !== self::SOURCE_WEB;
    }
}
