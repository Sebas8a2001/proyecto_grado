<?php

namespace App\Livewire\Study;

use App\Models\StudySession;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts.study')]
#[Title('Pomodoro')]
class PomodoroTimer extends Component
{
    #[Validate('integer|min:1|max:120')]
    public int $work_minutes = 25;

    /** Minutos de descanso (nombre evita prefijo reservado "break" en Livewire/JS). */
    #[Validate('integer|min:1|max:45')]
    public int $rest_minutes = 5;

    public ?string $subject_id = null;

    #[Validate('nullable|string|max:200')]
    public string $goal_title = '';

    public ?string $toast = null;

    public function mount(): void
    {
        if ($this->goal_title === '') {
            $this->goal_title = 'Bloque de estudio';
        }
    }

    public function recordPomodoro(int $completedWorkSeconds): void
    {
        try {
            $this->validate([
                'work_minutes' => 'integer|min:1|max:120',
                'rest_minutes' => 'integer|min:1|max:45',
                'goal_title' => 'nullable|string|max:200',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->toast = 'No se guardó la sesión: '.collect($e->errors())->flatten()->first();

            return;
        }

        if ($this->subject_id && ! auth()->user()->subjects()->whereKey((int) $this->subject_id)->exists()) {
            $this->addError('subject_id', 'Asignatura no válida.');
            $this->toast = 'Asignatura no válida; revisa la lista de temas.';

            return;
        }

        $planned = max(1, $this->work_minutes);
        $completedMinutes = (int) max(1, (int) round($completedWorkSeconds / 60));
        $title = trim($this->goal_title) !== '' ? $this->goal_title : 'Bloque de estudio';

        StudySession::create([
            'user_id' => auth()->id(),
            'subject_id' => $this->subject_id ? (int) $this->subject_id : null,
            'technique' => 'pomodoro',
            'planned_minutes' => $planned,
            'completed_minutes' => min($completedMinutes, $planned * 2),
            'started_at' => now()->subSeconds($completedWorkSeconds),
            'ended_at' => now(),
            'goal_title' => $title,
        ]);

        $this->toast = 'Sesión guardada. Buen trabajo.';
    }

    public function dismissToast(): void
    {
        $this->toast = null;
    }

    public function render()
    {
        $subjects = auth()->user()->subjects()->orderBy('name')->get();

        return view('livewire.study.pomodoro-timer', [
            'subjects' => $subjects,
            'work_seconds' => max(1, $this->work_minutes) * 60,
            'break_seconds' => max(1, $this->rest_minutes) * 60,
        ]);
    }
}
