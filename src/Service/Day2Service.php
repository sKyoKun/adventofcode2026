<?php

declare(strict_types=1);

namespace App\Service;

final class Day2Service
{
    public const PATTERN = 'roygbv';

    public function calculateDistance(string $startLetter, string $endLetter): int
    {
        $endPos = strpos(self::PATTERN, $endLetter);
        $startPos = strpos(self::PATTERN, $startLetter);
        if ($endPos > $startPos) {
            return $endPos - $startPos;
        } else {
            $totalPatternLength = strlen(self::PATTERN);
            return $totalPatternLength - $startPos + $endPos;
        }
    }

}
