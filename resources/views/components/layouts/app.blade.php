<!doctype html><html lang="{{ app()->getLocale() }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}" class="dark"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="color-scheme" content="dark"><title>{{ $title ?? 'Portaweb' }}</title>@vite(['resources/css/app.css','resources/js/app.js'])</head><body class="min-h-screen bg-[#030712] text-slate-100"><div class="pointer-events-none fixed inset-0 -z-10 bg-radial-[at_15%_0%] from-blue-900/35 via-transparent to-transparent"></div><nav class="sticky top-0 z-40 border-b border-white/10 bg-[#030712]/80 backdrop-blur-xl"><div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6"><x-brand /><div class="flex items-center gap-3">
@auth
<a href="{{ route('dashboard') }}" class="hidden text-sm font-semibold text-slate-300 hover:text-white sm:block">{{ __('Dashboard') }}</a>
@if(auth()->user()->is_admin)
<a href="{{ route('admin.fields.index') }}" class="hidden text-sm font-semibold text-slate-300 hover:text-white sm:block">{{ __('Admin fields') }}</a>
@endif
<a href="{{ route('language.switch', app()->isLocale('ar') ? 'en' : 'ar') }}" class="rounded-lg border border-white/10 bg-white/5 px-3 py-2 text-sm font-bold text-cyan-300">{{ app()->isLocale('ar') ? 'EN' : 'العربية' }}</a><form method="POST" action="{{ route('logout') }}">@csrf<button class="rounded-lg bg-white/10 px-3 py-2 text-sm text-white hover:bg-white/15">{{ __('Logout') }}</button></form>
@else
<a href="{{ route('language.switch', app()->isLocale('ar') ? 'en' : 'ar') }}" class="rounded-lg border border-white/10 px-3 py-2 text-sm font-bold text-cyan-300">{{ app()->isLocale('ar') ? 'EN' : 'العربية' }}</a><a href="{{ route('login') }}" class="text-sm font-semibold text-slate-300">{{ __('Login') }}</a><a href="{{ route('register') }}" class="rounded-lg bg-linear-to-r from-[#2563eb] to-[#7c3aed] px-4 py-2 text-sm font-bold text-white">{{ __('Get started') }}</a>
@endauth
</div></div></nav><main>
@if(session('success'))
<div class="mx-auto mt-4 max-w-6xl rounded-xl border border-emerald-400/20 bg-emerald-400/10 px-4 py-3 text-emerald-300">{{ session('success') }}</div>
@endif
@if($errors->any())
<div class="mx-auto mt-4 max-w-6xl rounded-xl border border-red-400/20 bg-red-400/10 px-4 py-3 text-red-300"><ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
{{ $slot }}</main></body></html>
