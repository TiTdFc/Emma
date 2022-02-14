<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\User;
use App\Traits\DatabaseUtilitiesTrait;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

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
}