<div class=" max-h96 flex flex-col">
    <div class="flex w-full items-center border-b-2 border-neutral-100 p-2">
        <h1 class="text-lg font-bold text-center pb-2 grow">{{ __('Followers') }}</h1>
        <button wire:click="$dispatch('closeModal')" ></button>
    </div>
    <ul class="overflow-y-auto">
        @forelse ($this->followerList as $follower)
            <li class="flex flex-row w-full p-3 items-center text-sm gap-2" wire:key="user-{{ $follower->id }}">
                <div>
                    <img src="{{ Str::startsWith($follower->image, 'https') ? $follower->image : asset('storage/' . $follower->image) }}"
                        class="w-10 h-9 ltr:mr-2 rtl:ml-2 rounded-full border border-neutral-300" alt="">
                </div>
                <div class="flex flex-col grow rtl:text-right">
                    <div class="font-bold">
                        <a href="{{ route('user.profile', $follower->username) }}">{{ $follower->username }}</a>
                    </div>
                    <div class="text-sm text-neutral-200">{{ $follower->name }}</div>
                </div>
                @auth
                    @if (auth()->id() == $this->user->id)
                        <div>
                            <button class="border border-gray-500 py-1 px-2 rounded"
                                wire:click="removeFollower({{ $follower->id }})">{{ __('Remove') }}</button>
                        </div>
                    @endif

                @endauth

            </li>
        @empty
            <li class="w-full text-center p-3">{{ __('you dont have any followers.') }}</li>
        @endforelse
    </ul>
</div>
