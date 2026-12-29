<?php
declare(strict_types=1);
// Name: Jephate Akroma Sam
// Student ID: 22486950
// Question 1: Encapsulation

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException(
                "Student ID must contain exactly 8 digits."
            );
        }
    }

    public function setName(string $name): void
    {
        $name = trim($name);

        if ($name === '') {
            throw new InvalidArgumentException("Name cannot be empty.");
        }

        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode)) {
            return false;
        }

        if ($score < 0 || $score > 100) {
            return false;
        }

        if (isset($this->scores[$courseCode])) {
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
        if (count($this->scores) === 0) {
            return 0.0;
        }

        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        if (!isset($this->scores[$courseCode])) {
            return "N/A";
        }

        return match (true) {
            $this->scores[$courseCode] >= 80 => "A",
            $this->scores[$courseCode] >= 75 => "B+",
            $this->scores[$courseCode] >= 70 => "B",
            $this->scores[$courseCode] >= 65 => "C+",
            $this->scores[$courseCode] >= 60 => "C",
            $this->scores[$courseCode] >= 55 => "D+",
            $this->scores[$courseCode] >= 50 => "D",
            $this->scores[$courseCode] >= 45 => "E",
            default => "F",
        };
    }
}
