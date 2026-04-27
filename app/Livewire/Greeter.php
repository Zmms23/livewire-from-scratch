<?php

namespace App\Livewire;

use App\Models\Greeting;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Greeter extends Component
{
    public string $name = 'friend';

    #[Validate('required|min:2')]
    public string $newName = '';

    public Collection $greetings;
    public string $greeting = 'Hello';
    public string $greetingMessage = '';

    public function mount(): void
    {
        if (Schema::hasTable('greetings')) {
            $this->greetings = Greeting::query()
                ->select('id', 'greeting')
                ->whereNotNull('greeting')
                ->get();
        }

        if (! isset($this->greetings) || $this->greetings->isEmpty()) {
            $this->greetings = collect([
                (object) ['id' => 1, 'greeting' => 'Hello'],
                (object) ['id' => 2, 'greeting' => 'Hi'],
                (object) ['id' => 3, 'greeting' => 'Hey'],
                (object) ['id' => 4, 'greeting' => 'Howdy'],
            ]);
        }

        $this->greeting = $this->greetings->first()->greeting;

        $this->greetingMessage = "{$this->greeting}, {$this->name}!";
    }

    public function useGreeting(string $greeting): void
    {
        $this->greeting = $greeting;
        $this->greetingMessage = "{$this->greeting}, {$this->name}!";
    }

    public function changeGreeting(): void
    {
        $this->validate();

        $this->name = trim($this->newName);
        $this->greetingMessage = "{$this->greeting}, {$this->name}!";
    }

    public function render()
    {
        return view('livewire.greeter');
    }
}
