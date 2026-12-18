<div wire:pool.2s>
    @if ($unreadCount > 0)
        <span
            class="bg-red-500 text-white items-center rounded-full text-xs absolute w-5 h-5 p-0.5 bottom-3 left-4 ">{{ $unreadCount }}</span>
    @endif
</div>
