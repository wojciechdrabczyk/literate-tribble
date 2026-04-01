<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-white dark:bg-zinc-800">
    <flux:sidebar sticky collapsible="mobile"
                  class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
        <flux:sidebar.header>
            <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
            <flux:sidebar.collapse class="lg:hidden" />
        </flux:sidebar.header>

        <flux:sidebar.nav>
            <flux:sidebar.group :heading="__('Platform')" class="grid">
                <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')"
                                   wire:navigate>
                    {{ __('Dashboard') }}
                </flux:sidebar.item>
                <flux:sidebar.item icon="users" :href="route('post.create')" :current="request()->routeIs('post.create')"
                    wire:navigate>
                    {{ __('Create Post') }}
                </flux:sidebar.item>
            </flux:sidebar.group>
        </flux:sidebar.nav>

        <flux:spacer />

        <flux:sidebar.nav>
            <flux:sidebar.item icon="folder-git-2" href="https://github.com/laravel/livewire-starter-kit"
                               target="_blank">
                {{ __('Repository') }}
            </flux:sidebar.item>

            <flux:sidebar.item icon="book-open-text" href="https://laravel.com/docs/starter-kits#livewire"
                               target="_blank">
                {{ __('Documentation') }}
            </flux:sidebar.item>
        </flux:sidebar.nav>

        <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
    </flux:sidebar>

    <!-- Mobile User Menu -->
    <flux:header class="lg:hidden">
        <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

        <flux:spacer />

        <flux:dropdown position="top" align="end">
            <flux:profile
                          :initials="auth()->user()->initials()"
                          icon-trailing="chevron-down" />

            <flux:menu>
                <flux:menu.radio.group>
                    <div class="p-0 text-sm font-normal">
                        <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                            <flux:avatar
                                         :name="auth()->user()->name"
                                         :initials="auth()->user()->initials()" />

                            <div class="grid flex-1 text-start text-sm leading-tight">
                                <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                            </div>
                        </div>
                    </div>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <flux:menu.radio.group>
                    <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                        {{ __('Settings') }}
                    </flux:menu.item>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf

                    <head>
                        <!-- ... -->

                        @fluxAppearance
                    </head>

                    <body class="min-h-screen bg-white antialiased dark:bg-zinc-800">
                        <flux:sidebar sticky collapsible
                                      class="border-r border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
                            <flux:sidebar.header>
                                <flux:sidebar.brand
                                                    href="#"
                                                    logo="https://fluxui.dev/img/demo/logo.png"
                                                    logo:dark="https://fluxui.dev/img/demo/dark-mode-logo.png"
                                                    name="Acme Inc." />

                                <flux:sidebar.collapse
                                                       class="in-data-flux-sidebar-on-desktop:not-in-data-flux-sidebar-collapsed-desktop:-mr-2" />
                            </flux:sidebar.header>

                            <flux:sidebar.nav>
                                <flux:sidebar.item icon="home" href="#" current>Home</flux:sidebar.item>
                                <flux:sidebar.item icon="inbox" badge="12" href="#">Inbox
                                </flux:sidebar.item>
                                <flux:sidebar.item icon="document-text" href="#">Documents</flux:sidebar.item>
                                <flux:sidebar.item icon="calendar" href="#">Calendar</flux:sidebar.item>

                                <flux:sidebar.group expandable icon="star" heading="Favorites" class="grid">
                                    <flux:sidebar.item href="#">Marketing site</flux:sidebar.item>
                                    <flux:sidebar.item href="#">Android app</flux:sidebar.item>
                                    <flux:sidebar.item href="#">Brand guidelines</flux:sidebar.item>
                                </flux:sidebar.group>
                            </flux:sidebar.nav>

                            <flux:sidebar.spacer />

                            <flux:sidebar.nav>
                                <flux:sidebar.item icon="cog-6-tooth" href="#">Settings</flux:sidebar.item>
                                <flux:sidebar.item icon="information-circle" href="#">Help</flux:sidebar.item>
                            </flux:sidebar.nav>

                            <flux:dropdown position="top" align="start" class="max-lg:hidden">
                                <flux:sidebar.profile avatar="https://fluxui.dev/img/demo/user.png"
                                                      name="Olivia Martin" />

                                <flux:menu>
                                    <flux:menu.radio.group>
                                        <flux:menu.radio checked>Olivia Martin</flux:menu.radio>
                                        <flux:menu.radio>Truly Delta</flux:menu.radio>
                                    </flux:menu.radio.group>

                                    <flux:menu.separator />

                                    <flux:menu.item icon="arrow-right-start-on-rectangle">Logout</flux:menu.item>
                                </flux:menu>
                            </flux:dropdown>
                        </flux:sidebar>

                        <flux:header class="lg:hidden">
                            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

                            <flux:spacer />

                            <flux:dropdown position="top" align="start">
                                <flux:profile avatar="/img/demo/user.png" />

                                <flux:menu>
                                    <flux:menu.radio.group>
                                        <flux:menu.radio checked>Olivia Martin</flux:menu.radio>
                                        <flux:menu.radio>Truly Delta</flux:menu.radio>
                                    </flux:menu.radio.group>

                                    <flux:menu.separator />

                                    <flux:menu.item icon="arrow-right-start-on-rectangle">Logout</flux:menu.item>
                                </flux:menu>
                            </flux:dropdown>
                        </flux:header>

                        <flux:main>
                            <flux:heading size="xl" level="1">Good afternoon, Olivia</flux:heading>

                            <flux:text class="mb-6 mt-2 text-base">Here's what's new today</flux:text>

                            <flux:separator variant="subtle" />
                        </flux:main>

                        @fluxScripts
                    </body>
                    <flux:menu.item
                                    as="button"
                                    type="submit"
                                    icon="arrow-right-start-on-rectangle"
                                    class="w-full cursor-pointer"
                                    data-test="logout-button">
                        {{ __('Log out') }}
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    </flux:header>

    {{ $slot }}

    @fluxScripts
</body>

</html>
