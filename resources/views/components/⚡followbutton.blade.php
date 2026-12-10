<?php

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

new class extends Component {
    public $userFriend;
    public $isFollowing;
    public $isPending;
    public $classes;
    public $showbg;

    public function mount($userFriend, $showbg = false)
    {
        $this->userFriend = $userFriend;
        $this->updatefollowstatus();
        $this->showbg = $showbg;
    }

    public function toggle_follow()
    {
        $user = Auth::user();

        if ($this->isFollowing) {
            $user->unfollow($this->userFriend);
        } elseif (!$this->isPending) {
            $user->follow($this->userFriend);
        }

        $this->updatefollowstatus();
    }

    public function updatefollowstatus()
    {
        $this->isFollowing = Auth::user()->isFollowing($this->userFriend);
        $this->isPending = Auth::user()->isPending($this->userFriend);
    }
};
?>

<div>
    @if ($isFollowing)
        <a wire:click="toggle_follow"
            class="w-30 text-sm font-bold cursor-pointer text-red-500 py-1 px-3 rounded text-center {{ $showbg ? 'bg-red-400' : '' }} {{ $classes }}">{{ __('Unfollow') }}</a>
    @elseif ($isPending)
        <span
            class="w-30 text-sm font-bold text-center bg-gray-400 text-white rounded cursor-pointer py-1 px-3 ">{{ __('pending') }}</span>
    @else
        <a wire:click="toggle_follow"
            class="w-30 text-sm font-bold cursor-pointer text-blue-500 py-1 px-3 rounded text-center {{ $showbg ? 'bg-blue-400' : '' }} {{ $classes }}">{{ __('Follow') }}
        </a>
    @endif
</div>
