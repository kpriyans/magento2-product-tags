<?php
declare(strict_types=1);

namespace MageKraft\ProductTags\Test\Unit\Model;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use MageKraft\ProductTags\Model\TagNormalizer;

class TagNormalizerTest extends TestCase
{
    private TagNormalizer $normalizer;

    protected function setUp(): void
    {
        $this->normalizer = new TagNormalizer();
    }

    public function testTrimsAndCollapsesWhitespace(): void
    {
        self::assertSame('Office Wear', $this->normalizer->normalizeDisplayName('  Office   Wear '));
    }

    public function testStripsLeadingHash(): void
    {
        self::assertSame('gym', $this->normalizer->normalizeDisplayName('#gym'));
    }

    public function testNormalizedKeyIsCaseInsensitive(): void
    {
        self::assertSame(
            $this->normalizer->normalizedKey('Office Wear'),
            $this->normalizer->normalizedKey('OFFICE WEAR')
        );
    }

    public function testRejectsEmptyName(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->normalizer->normalizeDisplayName('   ');
    }

    public function testRejectsTooLongName(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->normalizer->normalizeDisplayName(str_repeat('a', 33), 32);
    }

    public function testRejectsUnsafeCharacters(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->normalizer->normalizeDisplayName('<script>alert(1)</script>');
    }

    public function testAllowsDashUnderscoreAndNumbers(): void
    {
        self::assertSame(
            'winter-2026_sale',
            $this->normalizer->normalizeDisplayName('winter-2026_sale')
        );
    }
}
