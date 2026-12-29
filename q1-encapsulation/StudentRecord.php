<?php
declare(strict_types=1);

/**
 * Name: Tindan Godfred
 * Student ID: 22446349
 * Question: 1 - Encapsulation
 */

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException('Student ID must be exactly 8 digits.');
        }
        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException('Name cannot be empty.');
        }
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        // Course code must be 4 capital letters, space, 3 digits (e.g. DCIT 201)
        if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode)) {
            return false;
        }
        if ($score < 0 || $score > 100) {
            return false;
        }
        if (array_key_exists($courseCode, $this->scores)) {
            return false;
        }
        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if (empty($this->scores)) {
            return 0.0;
        }
        $avg = array_sum($this->scores) / count($this->scores);
        return round($avg, 2);
    }

    public function getGrade(string $courseCode): string
    {
        if (!array_key_exists($courseCode, $this->scores)) {
            return 'N/A';
        }
        $score = $this->scores[$courseCode];
        return match (true) {
            $score >= 80 && $score <= 100 => 'A',
            $score >= 75 && $score <= 79  => 'B+',
            $score >= 70 && $score <= 74  => 'B',
            $score >= 65 && $score <= 69  => 'C+',
            $score >= 60 && $score <= 64  => 'C',
            $score >= 55 && $score <= 59  => 'D+',
            $score >= 50 && $score <= 54  => 'D',
            $score >= 45 && $score <= 49  => 'E',
            $score >= 0  && $score <= 44  => 'F',
            default => 'N/A',
        };
    }
}
