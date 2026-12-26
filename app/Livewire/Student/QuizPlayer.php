<?php

namespace App\Livewire\Student;

use Livewire\Component;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Services\GamificationService;
use Illuminate\Support\Facades\Auth;

class QuizPlayer extends Component
{
    public $quiz;
    public $current = 0;
    public $answers = [];
    public $finished = false;
    public $score = 0;

    public function mount($quizId = null)
    {
        $this->quiz = $quizId
            ? Quiz::with('questions')->findOrFail($quizId)
            : Quiz::with('questions')->first();
    }

    public function selectAnswer($questionIndex, $answer)
    {
        $this->answers[$questionIndex] = $answer;
    }

    public function next()
    {
        if ($this->current < $this->quiz->questions->count() - 1) {
            $this->current++;
        }
    }

    public function finish()
    {
        $correct = 0;
        foreach ($this->quiz->questions as $i => $q) {
            if (($this->answers[$i] ?? null) === $q->correct_answer) {
                $correct++;
            }
        }
        $this->score = $correct;
        $this->finished = true;

        QuizAttempt::create([
            'user_id' => Auth::id(),
            'quiz_id' => $this->quiz->id,
            'score' => $correct,
            'total' => $this->quiz->questions->count(),
            'answers' => $this->answers,
        ]);

        // Points selon le score
        $points = $correct * 5;
        GamificationService::awardPoints(Auth::user(), $points, 'Quiz terminé : ' . $this->quiz->title);
    }

    public function render()
    {
        return view('livewire.student.quiz-player');
    }
}
