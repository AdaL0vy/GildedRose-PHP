<?php

declare(strict_types=1);

namespace GildedRose;

/**
 * Chooses the {@see ItemUpdater} matching an item.
 */
final class ItemUpdaterFactory
{
    private const AGED_BRIE = 'Aged Brie';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';
    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';

    private readonly ItemUpdater $agedBrieUpdater;
    private readonly ItemUpdater $sulfurasUpdater;
    private readonly ItemUpdater $backstagePassUpdater;
    private readonly ItemUpdater $defaultUpdater;

    public function __construct()
    {
        $this->agedBrieUpdater = new AgedBrieUpdater();
        $this->sulfurasUpdater = new SulfurasUpdater();
        $this->backstagePassUpdater = new BackstagePassUpdater();
        $this->defaultUpdater = new DegradingItemUpdater(1);
    }

    public function updaterFor(Item $item): ItemUpdater
    {
        return match ($item->name) {
            self::AGED_BRIE => $this->agedBrieUpdater,
            self::SULFURAS => $this->sulfurasUpdater,
            self::BACKSTAGE_PASSES => $this->backstagePassUpdater,
            default => $this->defaultUpdater,
        };
    }
}
