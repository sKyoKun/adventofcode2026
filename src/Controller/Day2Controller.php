<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\Day2Service;
use App\Service\InputParser;
use App\Service\InputReader;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/day2', name: 'day2_', methods: ['GET'])]
final class Day2Controller extends AbstractController
{
    public function __construct(
        private readonly InputReader $inputReader,
        private readonly InputParser $inputParser,
        private readonly Day2Service $day2Service,
    ) {
    }

    #[Route('/1/{file}', name: 'part1', requirements: ['file' => '\w+'], defaults: ['file' => 'day2'])]
    public function part1(string $file): JsonResponse
    {
        $lines = $this->inputReader->getInput($file.'.txt');
        $program = $this->inputParser->splitLinesIntoCharacters($lines)[0];
        $totalDistance = $this->day2Service->calculateDistance('r', $program[0]);
        for($i=1; $i < count($program); $i++)
        {
            $totalDistance+= $this->day2Service->calculateDistance($program[$i-1], $program[$i]);
        }

        return new JsonResponse($totalDistance);
    }

    #[Route('/2/{file}', name: 'part2', requirements: ['file' => '\w+'], defaults: ['file' => 'day2'])]
    public function part2(string $file): JsonResponse
    {
        $lines = $this->inputReader->getInput($file.'.txt');
        $program = $this->inputParser->splitLinesIntoCharacters($lines)[0];
        $totalDistance = $this->day2Service->calculateFurthestDistance('r', $program);

        return new JsonResponse($totalDistance);
    }
}
