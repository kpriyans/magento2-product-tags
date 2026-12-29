<?php
declare(strict_types=1);

namespace MageKraft\ProductTags\Model;

use InvalidArgumentException;

/**
 * Framework-independent tag name handling, unit tested in isolation.
 *
 * "  Office   Wear " -> display "Office Wear", normalized "office wear",
 * so "office wear" / "OFFICE WEAR" reuse the same tag instead of duplicating.
 */
class TagNormalizer
{
    public function normalizeDisplayName(string $rawName, int $maxLength = 32): string
    {
        $name = trim((string)preg_replace('/\s+/u', ' ', $rawName));
        $name = trim($name, " \t\n\r\0\x0B#");

        if ($name === '') {
            throw new InvalidArgumentException('Tag name cannot be empty.');
        }
        if (mb_strlen($name) > $maxLength) {
            throw new InvalidArgumentException(
                sprintf('Tag name cannot be longer than %d characters.', $maxLength)
            );
        }
        // Keep tags readable: letters, numbers, spaces, dash, underscore, apostrophe.
        if (!preg_match('/^[\p{L}\p{N}][\p{L}\p{N} \-_\\\']*$/u', $name)) {
            throw new InvalidArgumentException(
                'Tag name can contain only letters, numbers, spaces, dash and underscore.'
            );
        }

        return $name;
    }

    public function normalizedKey(string $displayName): string
    {
        return mb_strtolower($displayName);
    }
}
