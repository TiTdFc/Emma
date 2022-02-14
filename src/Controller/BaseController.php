<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\User;
use App\Traits\DatabaseUtilitiesTrait;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

/**
 * Class BaseController.
 *
 * Provides convenience methods and annotations for child controllers.
 *
 *  The annotation below provides a typehint to PHPStorm and others so it can identify the correct user class
 *  when calling $this->getUser();
 * @method User getUser()
 */
class BaseController extends AbstractController
{
    use DatabaseUtilitiesTrait;

    /**
     * Checks if the currently logged in user is allowed a general action.
     * This is true if the currently logged in user is an admin (ROLE_ADMIN),
     * or, if the currently logged in user is the same as the passed in user.
     *
     * Typically you would call this by passing in the resource's user.
     * Something like: $this->isAllowed($event->getUser()).
     *
     * Note: this is just a generic check. If you have to check a specific role, or action, like can I edit this event,
     * you need to write your own check.
     *
     * @param User $user
     * @return bool
     */
    public function isAllowed(User $user): bool
    {
        $currentUser = $this->getUser();
        if ($currentUser->hasRole('ROLE_ADMIN')) {
            return true;
        }

        return $user->hasSameId($currentUser);
    }

    /**
     * Uses the isAllowed method to check if the currently logged in user is allowed to perform the action.
     *
     * If they are not, an AccessDeniedException is thrown.
     */
    public function isAllowedOrException(User $user)
    {
        if (!$this->isAllowed($user)) {
            throw new AccessDeniedException();
        }
    }
}