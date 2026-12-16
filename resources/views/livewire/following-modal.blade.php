<div class=" max-h96 flex flex-col">
    <div class="flex w-full items-center border-b-2 border-neutral-100 p-2">
        <h1 class="text-lg font-bold text-center pb-2 grow">{{ __('Following') }}</h1>
        <button wire:click="$dispatch('closeModal')" class=""></button>
    </div>
    <ul class="overflow-y-auto">
        @forelse ($this->followingList as $following)
            <li class="flex flex-row w-full p-3 items-center text-sm gap-2" wire:key="user-{{ $following->id }}">
                <div>
                    <img src="{{ Str::startsWith($following->image, 'https') ? $following->image : asset('storage/' . $following->image) }}"
                        class="w-10 h-9 ltr:mr-2 rtl:ml-2 rounded-full border border-neutral-300" alt="">
                </div>
                <div class="flex flex-col grow rtl:text-right">
                    <div class="font-bold">
                        <a href="{{ route('user.profile', $following->username) }}">{{ $following->username }}</a>
                    </div>
                    <div class="text-sm text-neutral-200">{{ $following->name }}</div>
                </div>
                @auth
                    @if (auth()->id() == $this->user->id)
                        <a wire:click="unfollow({{ $following->id }})"
                            class="w-30 bg-red-500 px-3 py-1 text-white rounded text-center mt-2 cursor-pointer">{{ __('Unfollow') }}</a>
                    @endif
                @endauth
            </li>
        @empty
            <li class="w-full text-center p-3">{{ __('you are not following anyone.') }}</li>
        @endforelse

    </ul>

</div>
