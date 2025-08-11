@php
$groups = [
    'Platform' => [
        [
            'name' => 'Dashboard',
            'icon' => 'home', // heroicon: home
            'url' => route('dashboard'),
            'current' => request()->routeIs('dashboard'),
        ],
        [
            'name' => 'Categorias',
            'icon' => 'rectangle-group', // heroicon: rectangle-group
            'url' => route('admin.categories.index'),
            'current' => request()->routeIs('admin.categories.*'),
        ],
        [
            'name' => 'Articulos',
            'icon' => 'document-text', // heroicon: document-text
            'url' => route('admin.posts.index'),
            'current' => request()->routeIs('admin.posts.*'),
        ],
        [
            'name' => 'Baners',
            'icon' => 'photo', // heroicon: photo
            'url' => route('admin.baner.index'),
            'current' => request()->routeIs('admin.baner.*'),
        ],
        [
            'name' => 'Comentarios',
            'icon' => 'chat-bubble-left-ellipsis', // heroicon: chat-bubble-left-ellipsis
            'url' => route('admin.comentarios.index'),
            'current' => request()->routeIs('admin.comentarios.*'),
        ],
         [
            'name' => 'Servicios',
            'icon' => 'users', // heroicon: users
            'url' => route('admin.servicios.index'),
            'current' => request()->routeIs('admin.servicios.*'),
        ],
        [
            'name' => 'Nosotros',
            'icon' => 'users', // heroicon: users
            'url' => route('admin.nosotros.index'),
            'current' => request()->routeIs('admin.nosotros.*'),
        ],
        [
            'name' => 'Contacto',
            'icon' => 'envelope', // heroicon: envelope
            'url' => route('admin.contacto.index'),
            'current' => request()->routeIs('admin.contacto.*'),
        ],
        [
            'name' => 'Horarios',
            'icon' => 'clock', // heroicon: clock
            'url' => route('admin.horarios.index'),
            'current' => request()->routeIs('admin.horarios.*'),
        ],
        [
            'name' => 'Configuracion Web',
            'icon' => 'cog-6-tooth', // heroicon: cog-6-tooth
            'url' => route('admin.configuracion.index'),
            'current' => request()->routeIs('admin.configuracion.*'),
        ],
    ]
];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky stashable class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

            <a href="{{ route('dashboard') }}" class="me-5 flex items-center space-x-2 rtl:space-x-reverse" wire:navigate>
                <x-app-logo /> 
            </a>

            <flux:navlist variant="outline">
              @foreach ($groups as $group => $links)
    <flux:navlist.group :heading="$group" class="grid">
        @foreach ($links as $link)
            <flux:navlist.item icon="{{$link['icon']}}" :href="$link['url']" :current="$link['current']" wire:navigate>
                {{ $link['name'] }}
            </flux:navlist.item>
        @endforeach
    </flux:navlist.group>
@endforeach
                
            </flux:navlist>

            <flux:spacer />

           

            <!-- Desktop User Menu -->
            <flux:dropdown class="hidden lg:block" position="bottom" align="start">
                <flux:profile
                    :name="auth()->user()->name"
                    :initials="auth()->user()->initials()"
                    icon:trailing="chevrons-up-down"
                />

                <flux:menu class="w-[220px]">
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('settings.profile')" icon="cog" wire:navigate>{{ __('Settings') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('settings.profile')" icon="cog" wire:navigate>{{ __('Settings') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @fluxScripts
    </body>
</html>
