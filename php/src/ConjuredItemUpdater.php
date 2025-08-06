<?php
declare(strict_types=1);
namespace GildedRose;

class ConjuredItemUpdater extends ItemUpdater
{
    public function update(Item $item): void {
        $this->decrementSellIn($item);
        
        if ($item->sellIn < 0) {
            $item->quality -= 4;
            $this->clampQuality($item);
            return;
        }

        $item->quality -= 2;
        $this->clampQuality($item);
    }
}