<div>
    <svg wire:click='toggleDrawer' xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 block lg:hidden xl:hidden 2xl:hidden h-6 cursor-pointer">
        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
    </svg>

    
    <div class="bg-black/95 fixed top-0 left-0 z-40 w-[80%] h-screen {{ $isDrawerOpen ? '' : 'hidden'}}">
        
            <svg wire:click='toggleDrawer' xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-8  relative fill-white text-white top-8 left-8 z-50 cursor-pointer {{ $isDrawerOpen ? '' : 'hidden'}}">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
            <h3 class="text-6xl text-white text-center font-extrabold">Menu</h3>

            <ul class="text-white flex flex-col mt-24 justify-center items-center">
                @foreach ($menuItems as $item)
                    <li class="p-2 flex flex-col  justify-center items-center">
                        <span
                            @if ($item->haveChilds())
                                wire:click='showChilds({{ $item->id }})'
                            @endif 
                            
                        >{{ $item->title }}</span>
                        @if ($item->haveChilds())
                            @if ($childs && $currentCategoryId == $item->id)
                                <ul class="flex flex-col justify-center items-center text-sky-400 mt-4">
                                    @foreach ($childs as $child)
                                        <li class="text-sky-400">{{ $child->title }}</li>
                                    @endforeach
                                </ul>
                            @endif
                            {{-- <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg> --}}

                        @endif
                    </li>
                @endforeach
            </ul>
        
    </div>
</div>
