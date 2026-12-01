<?php

declare(strict_types=1);

namespace App\Service;

final class Day1Service
{
    public function returnCountIdsOrdered(array $input, string $direction = 'max', int $count=3): array
    {
        $countPerValue = array_count_values($input);
        $ids = [];
        
        for ($i=0; $i<$count; $i++)
        {
            $id = array_search($direction($countPerValue), $countPerValue);
            $ids[] = $id;
            unset($countPerValue[$id]);
        }
        
        return $ids;
    }
}
