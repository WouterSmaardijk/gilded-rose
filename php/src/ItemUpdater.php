<?php
declare(strict_types=1);
namespace GildedRose;

abstract class ItemUpdater {
    /**
     * Updates the quality of the given item.
     *
     * @param Item $item The item to update.
     *
     * @return void
     */
    public abstract function update(Item $item): void;

    /**
     * Clamps the quality of the item to be within the valid range.
     *
     * @param Item $item The item whose quality needs to be clamped.
     *
     * @return void
     */
    protected function clampQuality(Item $item): void {
        $item->quality = max(0, min(50, $item->quality));
    }

    /**
     * Decrements the sell-in value of the item.
     *
     * @param Item $item The item whose sell-in value needs to be decremented.
     *
     * @return void
     */
    protected function decrementSellIn(Item $item): void {
        $item->sellIn--;
    }
}

?>