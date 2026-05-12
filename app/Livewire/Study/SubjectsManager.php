<?php

namespace App\Livewire\Study;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts.study')]
#[Title('Asignaturas')]
class SubjectsManager extends Component
{
    #[Validate('required|string|min:2|max:120')]
    public string $name = '';

    public function add(): void
    {
        $this->validate();

        auth()->user()->subjects()->create([
            'name' => trim($this->name),
            'color' => 'teal',
        ]);

        $this->reset('name');
    }

    public function delete(int $id): void
    {
        auth()->user()->subjects()->whereKey($id)->delete();
    }

    public function render()
    {
        $subjects = auth()->user()->subjects()->withCount(['flashcards', 'studySessions'])->orderBy('name')->get();

        return view('livewire.study.subjects-manager', compact('subjects'));
    }
}
