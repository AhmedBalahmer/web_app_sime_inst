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
