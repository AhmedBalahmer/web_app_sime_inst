<?php

namespace App\Livewire;

use LivewireUI\Modal\ModalComponent;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class FollowingModal extends ModalComponent
{
    public $userId;
    protected $user;
    public function getFollowingListProperty()
    {
        $this->user = User::find($this->userId);
        return $this->user->following()->wherePivot('confirmed', true)->get();
    }
    public function unfollow($userId)
    {
        $following_list = User::find($userId);
        Auth::user()->unfollow($following_list);
        $this->dispatch('unfollowuser');
    }
    public function render()
    {
        return view('livewire.following-modal');
    }
}
