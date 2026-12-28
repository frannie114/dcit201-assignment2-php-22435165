<?php
declare(strict_types=1);
// Name: Wilson Francisca Naa Ayorkor
// Student ID:22435165
//Question 1: Encapsulation

class StudentRecord
{
    private string $name;
    private array $scores = [];

    public function __construct(public readonly string $studentId, string $name)
    {
        if (!preg_match('/^\d{8}$/D', $studentId)) {
            throw new InvalidArgumentException('ID must be 8 digits');
        }
        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException('Name cannot be empty');
        }
        $this->name = $name;
    }

    public function getName(): string { return $this->name; }

    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} \d{3}$/D', $courseCode) || $score < 0 || $score > 100
            || isset($this->scores[$courseCode])) {
            return false;
        }
        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float { return $this->scores[$courseCode] ?? null; }
    public function getCourseCount(): int { return count($this->scores); }

    public function getAverage(): float
    {
        return $this->scores ? round(array_sum($this->scores) / count($this->scores), 2) : 0.0;
    }

    public function getGrade(string $courseCode): string
    {
        $s = $this->getScore($courseCode);
        return match (true) {
            $s === null => 'N/A',
            $s >= 80 => 'A',
            $s >= 75 => 'B+',
            $s >= 70 => 'B',
            $s >= 65 => 'C+',
            $s >= 60 => 'C',
            $s >= 55 => 'D+',
            $s >= 50 => 'D',
            $s >= 45 => 'E',
            default => 'F',
        };
    }
}
