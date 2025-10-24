<div>
    <livewire:adverties>
    <livewire:top-nav>
    <div class="w-full flex justify-center items-center">
        <x-form wire:submit="login" class="w-[90%] lg:w-[45%]">
            <x-input label="Username" wire:model="username" />
            <x-password label="Password" wire:model="password" right />
        
            <x-slot:actions>
                <x-button label="Register" />
                <x-button label="Login" class="btn-primary" type="submit" spinner="save" />
            </x-slot:actions>
        </x-form>
    </div>
</div>
