<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

/**
 * Characterization tests: they freeze the behavior of GildedRose::updateQuality()
 * so that the code can be refactored without regressions.
 *
 * Every data set reads: [sellIn, quality, expected sellIn, expected quality].
 */
final class GildedRoseTest extends TestCase
{
    private const AGED_BRIE = 'Aged Brie';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';
    private const BACKSTAGE = 'Backstage passes to a TAFKAL80ETC concert';
    private const NORMAL = '+5 Dexterity Vest';
    private const CONJURED = 'Conjured Mana Cake';

    /**
     * @dataProvider normalItemCases
     */
    public function testNormalItem(int $sellIn, int $quality, int $expectedSellIn, int $expectedQuality): void
    {
        $this->assertItemUpdatesTo(self::NORMAL, $sellIn, $quality, $expectedSellIn, $expectedQuality);
    }

    /**
     * @return iterable<string, array{int, int, int, int}>
     */
    public static function normalItemCases(): iterable
    {
        yield 'loses 1 quality per day' => [10, 20, 9, 19];
        yield 'loses 2 quality once the sell-by date has passed' => [0, 20, -1, 18];
        yield 'keeps losing 2 quality when already expired' => [-5, 20, -6, 18];
        yield 'quality is never negative' => [5, 0, 4, 0];
        yield 'quality is never negative on the sell-by date' => [0, 1, -1, 0];
        yield 'quality is never negative when expired' => [-1, 0, -2, 0];
    }

    /**
     * @dataProvider agedBrieCases
     */
    public function testAgedBrie(int $sellIn, int $quality, int $expectedSellIn, int $expectedQuality): void
    {
        $this->assertItemUpdatesTo(self::AGED_BRIE, $sellIn, $quality, $expectedSellIn, $expectedQuality);
    }

    /**
     * @return iterable<string, array{int, int, int, int}>
     */
    public static function agedBrieCases(): iterable
    {
        yield 'gains 1 quality per day' => [5, 10, 4, 11];
        yield 'gains 2 quality once the sell-by date has passed' => [0, 10, -1, 12];
        yield 'quality never exceeds 50' => [5, 50, 4, 50];
        yield 'quality never exceeds 50 on the sell-by date' => [0, 49, -1, 50];
        yield 'quality never exceeds 50 when expired' => [-1, 50, -2, 50];
    }

    /**
     * @dataProvider sulfurasCases
     */
    public function testSulfuras(int $sellIn, int $quality, int $expectedSellIn, int $expectedQuality): void
    {
        $this->assertItemUpdatesTo(self::SULFURAS, $sellIn, $quality, $expectedSellIn, $expectedQuality);
    }

    /**
     * @return iterable<string, array{int, int, int, int}>
     */
    public static function sulfurasCases(): iterable
    {
        yield 'never changes' => [0, 80, 0, 80];
        yield 'never changes even with a negative sell-in' => [-1, 80, -1, 80];
    }

    /**
     * @dataProvider backstagePassCases
     */
    public function testBackstagePass(int $sellIn, int $quality, int $expectedSellIn, int $expectedQuality): void
    {
        $this->assertItemUpdatesTo(self::BACKSTAGE, $sellIn, $quality, $expectedSellIn, $expectedQuality);
    }

    /**
     * @return iterable<string, array{int, int, int, int}>
     */
    public static function backstagePassCases(): iterable
    {
        yield '+1 with more than 10 days left' => [15, 20, 14, 21];
        yield '+1 with 11 days left' => [11, 20, 10, 21];
        yield '+2 with 10 days left' => [10, 20, 9, 22];
        yield '+2 with 6 days left' => [6, 20, 5, 22];
        yield '+3 with 5 days left' => [5, 20, 4, 23];
        yield '+3 with 1 day left' => [1, 20, 0, 23];
        yield 'worthless after the concert' => [0, 20, -1, 0];
        yield 'stays worthless after the concert' => [-1, 20, -2, 0];
        yield 'quality never exceeds 50 (+1)' => [15, 50, 14, 50];
        yield 'quality never exceeds 50 (+2)' => [10, 49, 9, 50];
        yield 'quality never exceeds 50 (+3)' => [5, 48, 4, 50];
    }

    /**
     * @dataProvider conjuredItemCases
     */
    public function testConjuredItem(int $sellIn, int $quality, int $expectedSellIn, int $expectedQuality): void
    {
        $this->assertItemUpdatesTo(self::CONJURED, $sellIn, $quality, $expectedSellIn, $expectedQuality);
    }

    /**
     * @return iterable<string, array{int, int, int, int}>
     */
    public static function conjuredItemCases(): iterable
    {
        yield 'loses 2 quality per day' => [10, 20, 9, 18];
        yield 'loses 4 quality once the sell-by date has passed' => [0, 20, -1, 16];
        yield 'keeps losing 4 quality when already expired' => [-3, 20, -4, 16];
        yield 'quality is never negative (1 left)' => [5, 1, 4, 0];
        yield 'quality is never negative (0 left)' => [5, 0, 4, 0];
        yield 'quality is never negative on the sell-by date' => [0, 3, -1, 0];
    }

    public function testAnyItemWhoseNameStartsWithConjuredWordIsConjured(): void
    {
        $this->assertItemUpdatesTo('Conjured Elixir of the Mongoose', 5, 10, 4, 8);
    }

    public function testANameMerelyStartingWithTheSameLettersIsNotConjured(): void
    {
        $this->assertItemUpdatesTo('Conjuredxyz', 5, 10, 4, 9);
    }

    public function testEachItemOfTheInventoryIsUpdatedIndependently(): void
    {
        $items = [
            new Item(self::NORMAL, 10, 20),
            new Item(self::AGED_BRIE, 2, 0),
            new Item(self::SULFURAS, 0, 80),
        ];

        (new GildedRose($items))->updateQuality();

        $this->assertSame(
            [[9, 19], [1, 1], [0, 80]],
            array_map(static fn (Item $item): array => [$item->sellIn, $item->quality], $items),
        );
    }

    public function testNormalItemKeepsDegradingAcrossTheSellByDateOverSeveralDays(): void
    {
        $item = new Item(self::NORMAL, 2, 10);
        $shop = new GildedRose([$item]);

        $shop->updateQuality();
        $shop->updateQuality();
        $this->assertSame([0, 8], [$item->sellIn, $item->quality]);

        $shop->updateQuality();
        $this->assertSame([-1, 6], [$item->sellIn, $item->quality]);
    }

    public function testAnEmptyInventoryIsSupported(): void
    {
        $this->expectNotToPerformAssertions();

        (new GildedRose([]))->updateQuality();
    }

    public function testANullItemIsRejected(): void
    {
        $this->expectException(\TypeError::class);

        // @phpstan-ignore-next-line (invalid input on purpose)
        (new GildedRose([null]))->updateQuality();
    }

    public function testAnInventoryThatIsNotAnArrayIsRejected(): void
    {
        $this->expectException(\TypeError::class);

        // @phpstan-ignore-next-line (invalid input on purpose)
        new GildedRose(null);
    }

    private function assertItemUpdatesTo(
        string $name,
        int $sellIn,
        int $quality,
        int $expectedSellIn,
        int $expectedQuality,
    ): void {
        $item = new Item($name, $sellIn, $quality);

        (new GildedRose([$item]))->updateQuality();

        $this->assertSame([$expectedSellIn, $expectedQuality], [$item->sellIn, $item->quality]);
    }
}
