<?php

use App\Exceptions\IncompleteException;
use App\Solver\Day;
use App\Solver\SampleAnswer;
use Illuminate\Support\Collection;

return new class ('Dusty Shed') extends Day {
    private function input(): Collection
    {
        return $this->getFileLines();
    }

    #[SampleAnswer(186276)]
    public function part1()
    {
        $top3 = $this->input()
            ->countBy()
            ->sortDesc()
            ->take(3)
            ->keys()
            ->all();

        return array_product($top3);
    }

    #[SampleAnswer(193050)]
    public function part2()
    {
        $bottom3 = $this->input()
            ->countBy()
            ->sort()
            ->take(3)
            ->keys()
            ->all();

        return array_product($bottom3);
    }
};
