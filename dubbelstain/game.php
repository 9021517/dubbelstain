<?php
require_once "dice.php";

class Game {

    private $dice = [];
    private $throwCount = 0;

    public function __construct() {
        for ($i = 0; $i < 5; $i++) {
            $this->dice[] = new Dice();
        }
    }

    public function throw() {
        if ($this->throwCount >= 3) {
            return ["error" => "Je hebt al 3x gegooid."];
        }

        $this->throwCount++;

        $values = [];
        foreach ($this->dice as $die) {
            $die->throwDice();
            $values[] = $die->getFaceValue();
        }

        return $values;
    }

    public function getThrowCount() {
        return $this->throwCount;
    }

    // kleine extra functionaliteit
    public function checkSpecial($values) {
        if (count(array_unique($values)) === 1) {
            return " Alle dobbelstenen tonen hetzelfde!";
        }
        return "";
    }

    // simpele SVG generator
    public function svg($value) {
        $spots = [
            1 => [[50,50]],
            2 => [[30,30],[70,70]],
            3 => [[30,30],[50,50],[70,70]],
            4 => [[30,30],[30,70],[70,30],[70,70]],
            5 => [[30,30],[30,70],[50,50],[70,30],[70,70]],
            6 => [[30,30],[30,50],[30,70],[70,30],[70,50],[70,70]],
        ];

        $svg = "<svg width='60' height='60' viewBox='0 0 100 100' 
                style='border:1px solid #000; margin:5px;'>
                <rect width='100' height='100' fill='white'/>";

        foreach ($spots[$value] as $p) {
            $svg .= "<circle cx='{$p[0]}' cy='{$p[1]}' r='8'/>";
        }

        return $svg . "</svg>";
    }
}
