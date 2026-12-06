<?php

declare(strict_types=1);

namespace GildedRose;

/**
 * Backstage passes gain value as the concert approaches:
 * +1 per day, +2 with 10 days or less, +3 with 5 days or less,
 * and they are worthless once the concert is over.
 */
final class BackstagePassUpdater extends BaseItemUpdater
{
    private const DOUBLE_INCREASE_DAYS = 10;
    private const TRIPLE_INCREASE_DAYS = 5;

    protected function updateQualityForTheDay(Item $item): void
    {
        $this->increaseQuality($item);

        if ($item->sellIn <= self::DOUBLE_INCREASE_DAYS) {
            $this->increaseQuality($item);
        }

        if ($item->sellIn <= self::TRIPLE_INCREASE_DAYS) {
            $this->increaseQuality($item);
        }
    }

    protected function updateQualityOnceExpired(Item $item): void
    {
        $this->resetQuality($item);
    }
}
