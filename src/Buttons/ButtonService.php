<?php

namespace App\Buttons;

use App\Utility\ButtonItem;
use Symfony\Component\Routing\RouterInterface;

class ButtonService
{
    const BUTTON_TODAY = 'TODAY';
    const BUTTON_HOME = self::BUTTON_TODAY;
    const BUTTON_CALENDAR = 'CALENDAR';
    const BUTTON_HEALTH = 'HEALTH';
    const BUTTON_NOTES = 'NOTES';

    /**
     * @var RouterInterface
     */
    private $router;

    public function __construct(RouterInterface $router) {
        $this->router = $router;
    }

    public function createHomeButton(bool $enabled = true): ButtonItem
    {
        return new ButtonItem(
            'home',
            self::BUTTON_TODAY,
            $this->router->generate('home'),
            $enabled
        );
    }

    public function createCalendarButton(bool $enabled = true): ButtonItem
    {
        return new ButtonItem(
            'calendar',
            self::BUTTON_CALENDAR,
            $this->router->generate('calendar'),
            $enabled
        );
    }

    public function createHealthButton(bool $enabled = true): ButtonItem
    {
        return new ButtonItem(
            'heart-icon',
            self::BUTTON_HEALTH,
            $this->router->generate('health'),
            $enabled
        );
    }

    public function createNoteButton(bool $enabled = true): ButtonItem
    {
        return new ButtonItem(
            'note',
            self::BUTTON_NOTES,
            $this->router->generate('notes'),
            $enabled
        );
    }

    public function createHelpButton(bool $enabled = true): ButtonItem
    {
        return new ButtonItem(
            'circle-question',
            '',
            $this->router->generate('help-view'),
            $enabled
        );
    }

    /**
     * @param string $disableName the name of the button to disable. Omit if none should be disabled.
     * Possible values are the constants with BUTTON_ prefix in this class.
     * @return ButtonItem[]
     */
    public function createNavigationButtons(string $disableName = '')
    {
        $buttonItems = [];

        $buttonItems[] = $this->createHomeButton(self::BUTTON_TODAY !== $disableName);
        $buttonItems[] = $this->createCalendarButton(self::BUTTON_CALENDAR !== $disableName);
        $buttonItems[] = $this->createHealthButton(self::BUTTON_HEALTH !== $disableName);
        $buttonItems[] = $this->createNoteButton(self::BUTTON_NOTES !== $disableName);

        return $buttonItems;
    }

    /**
     * Finds, and returns, a button with the input name in the array of ButtonItems.
     *
     * @param string $name one of the BUTTON_ constants in this class.
     * @param ButtonItem[] $buttons
     * @return ButtonItem|null
     */
    public function findButtonByName(string $name, array $buttons): ?ButtonItem
    {
        foreach($buttons as $button) {
            if ($button->name === $name) {
                return $button;
            }
        }

        return null;
    }
}