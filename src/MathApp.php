<?php

namespace LabComposer;

class MathApp {

    public function sum($a, $b) {
        return $a + $b;
    }

    public function factorial($n) {

        if ($n < 0) {
            return "Число повинно бути невід'ємним";
        }

        return $n <= 1 ? 1 : $n * $this->factorial($n - 1);
    }

}
