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

    public function calculateFurthestDistance(string $startLetter, array $letters)
    {
        $countPerLetter = array_count_values($letters);
        $distancePerLetter = $this->calculateDistancePerLetter($countPerLetter);
        $totalDistance = 0;

        while(count($letters) > 0) 
        {
            $furthestDistance = max($distancePerLetter[$startLetter]);
            $totalDistance += $furthestDistance;
            $furthestLetter = array_search($furthestDistance, $distancePerLetter[$startLetter]);

            $countPerLetter[$furthestLetter]--;
            // cleaning the distances of letters that we do not have anymore
            if (0 === $countPerLetter[$furthestLetter]) {
                $this->resetDistancePerLetter($distancePerLetter, $furthestLetter);
            }
            // remove the first occurence of the letter from our program
            $firstLetterPos = array_search($furthestLetter, $letters);
            unset($letters[$firstLetterPos]);

            $startLetter = $furthestLetter;
        }

        return $totalDistance;
    }

    private function calculateDistancePerLetter(array $countPerLetter): array
    {
        $letters = array_keys($countPerLetter);
        $distancePerLetter = [];
        for($i = 0; $i < count($letters); $i++) 
        {
            for ($j=0; $j < count($letters); $j++)
            {
                $distancePerLetter[$letters[$i]][$letters[$j]] = $this->calculateDistance($letters[$i], $letters[$j]);
            }
        }

        return $distancePerLetter;
    }

    private function resetDistancePerLetter(array &$distancePerLetter, string $letter)
    {
        unset($distancePerLetter['r'][$letter]);
        unset($distancePerLetter['o'][$letter]);
        unset($distancePerLetter['y'][$letter]);
        unset($distancePerLetter['g'][$letter]);
        unset($distancePerLetter['b'][$letter]);
        unset($distancePerLetter['v'][$letter]);
    }
}
