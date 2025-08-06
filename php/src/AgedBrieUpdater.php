<?php
declare(strict_types=1);
namespace GildedRose;

class AgedBrieUpdater extends ItemUpdater
{
    public function update(Item $item): void {
        $this->decrementSellIn($item);

        $item->quality++;

        if ($item->sellIn < 0) {
            $item->quality++;
        }
        
        $this->clampQuality($item);
    }
}