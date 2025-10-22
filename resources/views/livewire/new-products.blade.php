<!--section new arrivals -->
<section class="flex flex-col items-center pb-20 mx-1 ">
    <h2 class="font-archivo text-3xl lg:text-5xl xl:text-5xl  2xl:text-5xl mt-20">New arrivals</h2>
    <div class="grid grid-cols-1 lg:grid-cols-4 w-[80%] justify-evenly gap-8 mt-10">
    @foreach ($products as $product)
        <div class="border border-gray-200 p-4">
            
            <img src="{{ $product->getFirstMediaUrl('images') }}" alt="" class="rounded-xl h-[300px] fit-cover">
            <h3 class="font-roboto font-bold mt-2">
                <a href="/products/{{ $product->id }}" wire:navigate>
                    {{ $product->title }}
                </a>
            </h3>
            <img src="/starts.png" alt="">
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
    @endforeach
    </div>
    @if ($count < $allProducts)
        <button wire:click='showMore' class="border-1 rounded-3xl lg:px-18 px-12 w-96 mx-4 xl:px-18 2xl:px-18 py-3 mt-20 border-gray-300 text-red-600 hover:bg-gray-200 cursor-pointer">View more</button>
    @endif
    
</section>