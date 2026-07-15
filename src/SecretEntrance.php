<?php declare(strict_types=1);

namespace App;

class SecretEntrance
{
    private const array DIRECTIONS = [
        'L' => -1,
        'R' => 1,
    ];

    public function __construct(
        private readonly int $maxRange = 100,
        public int           $dial = 50 {
            get {
                return $this->dial;
            }
        },
        public int           $password = 0 {
            get {
                return $this->password;
            }
        },
    ) {
    }

    public function rotateL(int $positions): void
    {
        $this->rotateR(-$positions);
    }

    public function rotateR(int $positions): void
    {
        $this->dial = (($this->dial + $positions) % $this->maxRange + $this->maxRange) % $this->maxRange;

        if ($this->dial === 0) {
            $this->password++;
        }
    }

    public function parseRotation(string $rotation): void
    {
        foreach (explode("\n", $rotation) as $rotationValue) {
            [$direction, $quantity] = sscanf($rotationValue, '%c%d');
            $this->rotateR(self::DIRECTIONS[$direction] * $quantity);
        }
    }

}

