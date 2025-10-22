<ul class="gap-6 hidden lg:flex xl:flex 2xl:flex lg:justify-center lg:items-center">
    @foreach ($menuItems as $item)
        <li class="{{ $item->haveChilds() ? 'flex lg:justify-center lg:items-center gap-1 relative' : ''}}">
            <span 
                class="cursor-pointer" 
                wire:click='showChilds({{ $item->id }})'                
            >{{ $item->title }}</span>
            @if ($item->haveChilds())
                @if ($childs && $currentCategoryId == $item->id)
                    <div 
                        x-data="{ open: @entangle('showMenu') }"
                        x-show="open"
                        @keydown.escape.window="open = false"
                        @click.self="open = false"
                        class="bg-gray-200 absolute top-6 right-0 p-4 w-48">
                        @foreach ($childs as $child)
                            <p>{{ $child->title }}</p>
                        @endforeach
                    </div>
                @endif
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-8 w-2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
            @endif
        </li>
    @endforeach
</ul>
