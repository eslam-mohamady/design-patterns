<?php

/**
 * The classic hand-written Singleton. Shown only as the thing to avoid in Laravel.
 */
final class HandRolledCounter
{
    private static ?self $instance = null;

    public int $count = 0;

    private function __construct() {}

    public static function instance(): self
    {
        return self::$instance ??= new self();
    }
}
