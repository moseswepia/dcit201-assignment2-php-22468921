<?php
declare(strict_types=1);
// Aberiyele Moses Wepia | Student ID: 22468921 | Question 1

final class StudentRecord
{
    /** @var array<string, float> */
    private array $scores = [];

    public function __construct(public readonly string $studentId, private string $name)
    {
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

    public function getName(): string { return $this->name; }

    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode) || $score < 0 || $score > 100 || array_key_exists($courseCode, $this->scores)) {
            return false;
        }
        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float { return $this->scores[$courseCode] ?? null; }
    public function getCourseCount(): int { return count($this->scores); }
    public function getAverage(): float { return $this->scores === [] ? 0.0 : round(array_sum($this->scores) / count($this->scores), 2); }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);
        if ($score === null) return 'N/A';
        return match (true) {
            $score >= 80 => 'A', $score >= 75 => 'B+', $score >= 70 => 'B',
            $score >= 65 => 'C+', $score >= 60 => 'C', $score >= 55 => 'D+',
            $score >= 50 => 'D', $score >= 45 => 'E', default => 'F',
        };
    }
}

function showAttempt(string $label, callable $attempt): void
{
    try { $attempt(); }
    catch (Throwable $error) { echo $label . ': rejected (' . $error->getMessage() . ")\n"; }
}

$record = new StudentRecord('22468921', '  Aberiyele Moses Wepia  ');
echo "Student: {$record->getName()} ({$record->studentId})\n";
foreach ([['DCIT 201', 82.0], ['DCIT 202', 76.0], ['DCIT 203', 68.0]] as [$course, $score]) {
    echo "Add {$course}: " . ($record->addScore($course, $score) ? 'accepted' : 'rejected') . "\n";
}
echo 'Above 100: ' . ($record->addScore('DCIT 204', 101.0) ? 'accepted' : 'rejected') . "\n";
echo 'Duplicate DCIT 201: ' . ($record->addScore('DCIT 201', 90.0) ? 'accepted' : 'rejected') . "\n";
echo 'Bad course code: ' . ($record->addScore('dcit201', 70.0) ? 'accepted' : 'rejected') . "\n";
echo 'Course count: ' . $record->getCourseCount() . "\nAverage: " . number_format($record->getAverage(), 2) . "\n";
foreach (['DCIT 201', 'DCIT 202', 'DCIT 203', 'DCIT 299'] as $course) echo "Grade {$course}: {$record->getGrade($course)}\n";
showAttempt('Empty name', fn() => $record->setName('   '));
showAttempt('Access private scores', fn() => var_dump($record->scores));
showAttempt('Change readonly studentId', function () use ($record): void { $record->studentId = '12345678'; });
