<?php
declare(strict_types=1);
namespace GildedRose;

class BackstagePassesUpdater extends ItemUpdater
{
    public function update(Item $item): void {
        $this->decrementSellIn($item);
        $item->quality++;

        switch (true) {
            case $item->sellIn < 0:
            $item->quality = 0;
            break;
            case $item->sellIn <= 5:
            $item->quality += 2;
            break;
            case $item->sellIn <= 10:
            $item->quality++;
            break;
        }
        $this->clampQuality($item);
    }
}