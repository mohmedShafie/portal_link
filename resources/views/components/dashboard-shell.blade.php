<x-layouts.app :title="$title ?? 'Dashboard'">
    <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 py-6 sm:px-6 lg:flex-row lg:items-start">
        <aside class="overflow-x-auto rounded-2xl border border-white/10 bg-[#0b1224]/90 p-3 shadow-2xl shadow-black/20 backdrop-blur-xl lg:sticky lg:top-24 lg:w-64 lg:shrink-0">
            <div class="mb-3 hidden px-3 pt-2 lg:block"><p class="text-xs font-bold uppercase tracking-widest text-slate-400">Workspace</p><p class="mt-1 truncate font-extrabold">{{ auth()->user()->name }}</p></div>
            <nav class="flex min-w-max gap-2 lg:grid lg:min-w-0">
                @foreach ([['dashboard', 'Overview', '⌂'], ['dashboard.profile', 'Profile & page', '◎'], ['dashboard.products', 'Products & sections', '▦'], ['dashboard.orders', 'Orders', '☷']] as [$routeName, $label, $icon])
                    <a href="{{ route($routeName) }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-bold {{ request()->routeIs($routeName) ? 'bg-linear-to-r from-blue-600 to-violet-600 text-white shadow-lg shadow-blue-950/50' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}"><span class="text-lg">{{ $icon }}</span>{{ __($label) }}</a>
                @endforeach
                <a target="_blank" href="{{ route('public.profile', auth()->user()) }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-bold text-cyan-300 hover:bg-cyan-400/10"><span class="text-lg">↗</span>{{ __('View public page') }}</a>
            </nav>
        </aside>
        <section class="min-w-0 flex-1">{{ $slot }}</section>
    </div>
</x-layouts.app>
