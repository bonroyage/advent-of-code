<?php

use App\Solver\Day;
use App\Solver\SampleAnswer;

return new class ('Fulminating Farmland') extends Day {
    private const array WAYPOINTS = ['r' => 0, 'o' => 1, 'y' => 2, 'g' => 3, 'b' => 4, 'v' => 5];

    private function input(): array
    {
        return str_split($this->getFile());
    }

    #[SampleAnswer(16, 'obbvb')]
    #[SampleAnswer(11, 'roygbv')]
    #[SampleAnswer(30, 'vbgyor')]
    #[SampleAnswer(35, 'vvvvvv')]
    public function part1()
    {
        $program = $this->input();

        $distance = 0;
        $from = 'r';

        foreach ($program as $waypoint) {
            $distance += $this->distanceToNext(
                from: $from,
                to: $from = $waypoint,
            );
        }

        return $distance;
    }

    #[SampleAnswer(32, 'rybryb')]
    #[SampleAnswer(33, 'vrvbvg')]
    #[SampleAnswer(55, 'groovyyoyo')]
    #[SampleAnswer(103, 'roygbvroygbvroygbv')]
    public function part2()
    {
        $program = $this->input();

        $visitedWaypoints = array_count_values($program);

        // Start with counting all jumps within a waypoint. That is simply the number of steps in the program
        // minus the number of different waypoints we have because we have to jump between them.
        $distance = (count($program) - count($visitedWaypoints)) * 6;

        $from = 'r';

        while ($visitedWaypoints !== []) {
            $bestWaypoint = null;
            $bestDist = null;

            foreach ($visitedWaypoints as $visitedWaypoint => $_) {
                $dist = $this->distanceToNext($from, $visitedWaypoint);

                if ($bestWaypoint === null || $dist > $bestDist) {
                    [$bestWaypoint, $bestDist] = [$visitedWaypoint, $dist];
                }
            }

            unset($visitedWaypoints[$bestWaypoint]);
            $distance += $this->distanceToNext(
                from: $from,
                to: $from = $bestWaypoint,
            );
        }

        return $distance;
    }

    private function distanceToNext(string $from, string $to): int
    {
        return (self::WAYPOINTS[$to] - self::WAYPOINTS[$from] + 5) % 6 + 1;
    }
};
