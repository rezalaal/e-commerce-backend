<!-- Top Advertise -->
    <div class="bg-black text-gray-50 w-screen flex justify-center items-center relative p-2 {{ $showAd ? '':'hidden' }}">
      <p wire:poll.600s='changeContent' class="text-xs font-roboto">{{ $ad->content }}<a href="#">Sign Up Now</a></p>
      <svg wire:click='closeAd' xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 cursor-pointer w-4 absolute right-4 hidden md:block lg:block xl:block 2xl:block">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
      </svg>
    </div>