<?php

namespace App\Utility;

class ButtonItem
{
	public $image;
	public $name;
	public $address;
	public $enabled;

    static function Note($enabled) {
        return new ButtonItem(
            'note',
            'NOTES',
            '/notes',
            $enabled
        );
    }

    static function Heart($enabled) {
        return new ButtonItem(
            'heart-icon',
            'HEALTH',
            '/health',
            $enabled
        );
    }

    static function Calendar($enabled) {
        return new ButtonItem(
            'calendar',
            'CALENDAR',
            '/calendar',
            $enabled
        );
    }

    static function Home($enabled) {
        return new ButtonItem(
            'home',
            'TODAY',
            '/',
            $enabled
        );
    }

    static function Help($enabled) {
        return new ButtonItem(
            'circle-question',
            '',
            '/help',
            $enabled
        );
    }

	public function __construct(
		$image,
		$name,
		$address,
		$enabled)
	{
		$this->image = $image;
		$this->name = $name;
		$this->address = $address;
		$this->enabled = $enabled;
	}
}