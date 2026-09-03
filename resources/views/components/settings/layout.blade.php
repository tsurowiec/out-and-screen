<div class="flex items-start max-md:flex-col">
    <div class="mr-10 w-full pb-4 md:w-[220px]">
        <flux:navlist>
            <flux:navlist.item href="{{ route('settings.screen-time') }}" wire:navigate>Screen time</flux:navlist.item>
            <flux:navlist.item href="{{ route('settings.profile') }}" wire:navigate>Profile</flux:navlist.item>
            <flux:navlist.item href="{{ route('settings.password') }}" wire:navigate>Password</flux:navlist.item>
            <flux:navlist.item href="{{ route('settings.appearance') }}" wire:navigate>Appearance</flux:navlist.item>
            <flux:navlist.item href="{{ route('settings.notifications') }}" wire:navigate>Notifications</flux:navlist.item>
        </flux:navlist>
    </div>

    <flux:separator class="md:hidden" />

    <div class="flex-1 self-stretch max-md:pt-6">
        @if ($heading ?? false)
            <flux:heading>{{ $heading }}</flux:heading>
        @endif

        @if ($subheading ?? false)
            <flux:subheading>{{ $subheading }}</flux:subheading>
        @endif

        <div @class(['w-full max-w-lg', 'mt-5' => ($heading ?? false) || ($subheading ?? false)])>
            {{ $slot }}
        </div>
    </div>
</div>
