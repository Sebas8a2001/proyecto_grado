<?php

namespace App\Livewire\Study;

use App\Models\Flashcard;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.study')]
#[Title('Tarjetas')]
class Flashcards extends Component
{
    public string $new_front = '';

    public string $new_back = '';

    public ?string $new_subject_id = null;

    public ?Flashcard $active = null;

    public bool $show_back = false;

    public function mount(): void
    {
        $this->loadNext();
    }

    public function loadNext(): void
    {
        $user = auth()->user();

        $this->active = $user->flashcards()
            ->with('subject')
            ->where(function ($q) {
                $q->whereNull('next_review_at')
                    ->orWhere('next_review_at', '<=', now());
            })
            ->orderByRaw('next_review_at is null desc')
            ->orderBy('next_review_at')
            ->first();

        $this->show_back = false;
    }

    public function addCard(): void
    {
        $this->validate([
            'new_front' => 'required|string|max:500',
            'new_back' => 'required|string|max:2000',
        ]);

        $subjectId = $this->new_subject_id === '' || $this->new_subject_id === null ? null : (int) $this->new_subject_id;

        if ($subjectId && ! auth()->user()->subjects()->whereKey($subjectId)->exists()) {
            $this->addError('new_subject_id', 'Asignatura no válida.');

            return;
        }

        auth()->user()->flashcards()->create([
            'subject_id' => $subjectId,
            'front' => $this->new_front,
            'back' => $this->new_back,
            'box' => 1,
            'next_review_at' => null,
        ]);

        $this->reset('new_front', 'new_back', 'new_subject_id');
        $this->loadNext();
    }

    public function flip(): void
    {
        $this->show_back = true;
    }

    public function rateHard(): void
    {
        if (! $this->active) {
            return;
        }

        $card = $this->active;
        $card->box = 1;
        $card->next_review_at = now()->addMinutes(10);
        $card->save();

        $this->loadNext();
    }

    public function rateGood(): void
    {
        if (! $this->active) {
            return;
        }

        $card = $this->active;
        $card->box = min(5, $card->box + 1);

        $minutesByBox = [60, 240, 720, 2880, 10080];
        $idx = max(0, min(count($minutesByBox) - 1, $card->box - 1));
        $card->next_review_at = now()->addMinutes($minutesByBox[$idx]);
        $card->save();

        $this->loadNext();
    }

    public function deleteCard(int $id): void
    {
        auth()->user()->flashcards()->whereKey($id)->delete();
        $this->loadNext();
    }

    public function render()
    {
        $subjects = auth()->user()->subjects()->orderBy('name')->get();

        $all = auth()->user()->flashcards()->with('subject')->latest()->limit(40)->get();

        return view('livewire.study.flashcards', [
            'subjects' => $subjects,
            'all' => $all,
        ]);
    }
}
