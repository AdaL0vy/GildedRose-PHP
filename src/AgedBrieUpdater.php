<?php

declare(strict_types=1);

namespace GildedRose;

/**
 * Aged Brie gets better with age: +1 per day, +2 once expired.
 */
final class AgedBrieUpdater extends BaseItemUpdater
{
    protected function updateQualityForTheDay(Item $item): void
    {
        $this->increaseQuality($item);
    }

    protected function updateQualityOnceExpired(Item $item): void
    {
        $this->increaseQuality($item);
    }
}
