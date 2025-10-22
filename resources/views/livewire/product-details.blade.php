<div>
    <livewire:adverties>
    <livewire:top-nav>
    <h1 class="flex px-8"><a href="/">Home</a>
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
        </svg>
        {{$product->title}}</h1>
    <div class="flex w-full gap-8 flex-col lg:flex-row p-8" dir="rtl">
        
        <div class="w-[40%]">
            <img src="{{ $product->getFirstMediaUrl('images') }}" alt="{{ $product->title }}" class="w-full">
        </div>
        <div class="w-[60%] flex flex-col justify-around bg-sky-200 p-4">
            <div class="flex flex-col">
                <h3 class="text-2xl font-bold">{{ $product->title }}</h3>
                <p>{{ $product->description }}</p>
            </div>
            <div class="flex justify-start text-xl py-2 gap-4 font-bold">            
                <span>        
                    @if ($product->discount > 0)            
                        ${{$product->price - ($product->price * $product->discount/100)}}  
                    @else
                        ${{ $product->price }}
                    @endif                                      
                </span>
                @if ($product->discount > 0)
                    <span class="text-gray-500 line-through">${{ $product->price }}</span>
                    <span  class="bg-red-300 text-red-600 text-xs flex justify-center items-center px-4 py-1 rounded-2xl">{{ $product->discount }}%</span>
                @endif
            
            </div>
        </div>
    </div>
</div>
