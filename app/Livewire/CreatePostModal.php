<?php

namespace App\Livewire;

use Livewire\Component;
use LivewireUI\Modal\ModalComponent;
use Livewire\WithFileUploads;
use Override;

class CreatePostModal extends ModalComponent
{
    use WithFileUploads;
    public $image;

    public static function modalMaxWidth(): string
    {
        return '5xl';
    }
    public function save_temp()
    {
        $this->validate(['image' => 'required|image|max:2048',]);
        $image = $this->image->store('temp', 'public');
        $this->dispatch('openModal', 'filter-modal', ['image' => $image]);
    }
    public function render()
    {
        return view('livewire.create-post-modal');
    }
}
