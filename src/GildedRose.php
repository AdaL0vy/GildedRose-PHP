<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    /**
     * @param Item[] $items
     */
    public function __construct(
        private readonly array $items,
        private readonly ItemUpdaterFactory $updaterFactory = new ItemUpdaterFactory(),
    ) {
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $this->updaterFactory->updaterFor($item)->update($item);
        }
    }
}
