<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items
    ) {
    }

    /**
     * Returns an ItemUpdater instance based on the item's name.
     * 
     * @param Item $item
     * 
     * @return ItemUpdater
     */
    private static function getUpdaterFor(Item $item): ItemUpdater
    {
        return match(true) {
            $item->name === 'Aged Brie' => new AgedBrieUpdater(),
            $item->name === 'Sulfuras, Hand of Ragnaros' => new SulfurasUpdater(),
            $item->name === 'Backstage passes to a TAFKAL80ETC concert' => new BackstagePassesUpdater(),
            str_starts_with($item->name, 'Conjured') => new ConjuredItemUpdater(),
            default => new NormalItemUpdater(),
        };
    }

    /**
     * Updates the quality of all items
     * 
     * @return void
     */
    public function updateQuality(): void
    {
        foreach($this->items as $item) {
            self::getUpdaterFor($item)->update($item);
        }
    }    
}
