@extends('layouts.app')

@section('title', config('app.name').' — Steam Mobil & Motor Hidrolik')

@php
    $nav = ['layanan' => 'Layanan', 'proses' => 'Cara Kerja', 'harga' => 'Harga', 'testimoni' => 'Testimoni', 'faq' => 'FAQ'];
    $waNumber = config('services.whatsapp.number');
    $waLink = 'https://wa.me/'.$waNumber.'?text='.rawurlencode('Halo '.config('app.name').', saya ingin booking steam kendaraan.');
    $rupiah = fn (int $value) => 'Rp'.number_format($value, 0, ',', '.');
    $initials = fn (string $name) => collect(explode(' ', $name))->map(fn ($part) => $part[0])->take(2)->implode('');
    $ratingText = number_format($reviews['rating'], 1);
    $ratingCaption = $reviews['total'] ? number_format($reviews['total'], 0, ',', '.').' ulasan Google' : 'ulasan pelanggan';
@endphp

@section('content')
    {{-- Header: navbar kapsul mengambang --}}
    <header data-header class="group/header fixed inset-x-0 top-0 z-50 px-3 pt-3 sm:px-6 sm:pt-4">
        <nav class="mx-auto flex h-16 max-w-6xl items-center justify-between rounded-full border border-white/10 bg-night/60 pr-2 pl-2 shadow-2xl shadow-black/20 backdrop-blur-xl transition duration-300 group-[.is-scrolled]/header:bg-night/85 sm:pr-2.5">
            <a href="#" class="flex items-center gap-2.5 pr-2">
                <img src="{{ asset('images/soraya-logo-sm.jpg') }}" alt="Logo {{ config('app.name') }}" width="48" height="48" class="size-12 rounded-full object-cover ring-2 ring-sun/60">
                <span class="font-brand text-xl leading-none tracking-wide text-white">SORAYA <span class="text-sun">STEAM</span></span>
            </a>

            <div class="hidden items-center gap-1 lg:flex">
                @foreach ($nav as $id => $label)
                    <a href="#{{ $id }}" class="rounded-full px-4 py-2 text-sm font-medium text-white/70 transition hover:bg-white/10 hover:text-white">{{ $label }}</a>
                @endforeach
            </div>

            <div class="flex items-center gap-2">
                <a href="#booking" class="btn-primary hidden !px-5 !py-2.5 text-sm sm:inline-flex">Booking</a>
                <button type="button" data-menu-toggle aria-expanded="false" aria-label="Buka menu" class="grid size-11 place-items-center rounded-full bg-white/10 text-white transition hover:bg-white/20 lg:hidden">
                    <x-icon name="menu" class="size-5" />
                </button>
            </div>
        </nav>

        <div data-mobile-menu class="mx-auto mt-2 hidden max-w-6xl rounded-3xl border border-white/10 bg-night/90 p-3 shadow-2xl backdrop-blur-xl lg:hidden">
            @foreach ($nav as $id => $label)
                <a href="#{{ $id }}" class="block rounded-2xl px-4 py-3 font-medium text-white/80 hover:bg-white/10 hover:text-white">{{ $label }}</a>
            @endforeach
            <a href="#booking" class="btn-primary mt-2 w-full">Booking Sekarang</a>
        </div>
    </header>

    <main class="overflow-x-clip">
        {{-- Hero --}}
        <section class="relative isolate overflow-hidden bg-night pt-36 pb-16 sm:pt-44">
            <div class="animate-glow absolute -top-40 -left-32 -z-10 size-[36rem] rounded-full bg-tomato/25 blur-[120px]"></div>
            <div class="animate-glow absolute top-20 -right-40 -z-10 size-[32rem] rounded-full bg-sky/20 blur-[120px] [animation-delay:-4s]"></div>
            <div class="absolute bottom-0 left-1/3 -z-10 size-80 rounded-full bg-sun/15 blur-[100px]"></div>
            <div class="absolute inset-0 -z-10 bg-[linear-gradient(to_right,rgba(255,255,255,.05)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,.05)_1px,transparent_1px)] bg-[size:64px_64px] [mask-image:radial-gradient(ellipse_70%_60%_at_50%_30%,black,transparent)]"></div>

            <div class="mx-auto grid max-w-7xl items-center gap-16 px-4 sm:px-6 lg:grid-cols-[1.1fr_0.9fr] lg:px-8">
                <div class="reveal text-center lg:text-left">
                    {{-- <span class="eyebrow-dark">
                        <span class="relative flex size-2"><span class="absolute inline-flex size-full animate-ping rounded-full bg-emerald-400 opacity-75"></span><span class="relative inline-flex size-2 rounded-full bg-emerald-400"></span></span>
                        Buka hari ini · 08.00 – 21.00
                    </span> --}}

                    <h1 class="mt-7 text-5xl leading-[1.02] font-bold text-white sm:text-6xl lg:text-7xl">
                        Kendaraan kinclong,<br>
                        <span class="text-gradient">tanpa antre.</span>
                    </h1>

                    <p class="mx-auto mt-6 max-w-xl text-lg leading-relaxed text-white/60 lg:mx-0">
                        <span class="font-semibold text-white">Soraya Steam</span> — steam mobil &amp; motor hidrolik dengan snow wash. Bersih sampai ke kolong, aman untuk cat, dan bisa booking online.
                    </p>

                    <div class="mt-9 flex flex-col justify-center gap-3 sm:flex-row lg:justify-start">
                        <a href="#booking" class="btn-primary group">
                            Booking Sekarang
                            <x-icon name="arrow-right" class="size-5 transition group-hover:translate-x-1" />
                        </a>
                        <a href="#harga" class="btn-glass">Lihat Harga</a>
                    </div>

                    <div class="mt-10 flex flex-col items-center gap-4 sm:flex-row lg:justify-start">
                        <div class="flex -space-x-3">
                            @foreach (['RP' => 'bg-sun', 'DA' => 'bg-sky', 'AS' => 'bg-tomato', 'MN' => 'bg-emerald-400'] as $text => $color)
                                <span class="grid size-10 place-items-center rounded-full {{ $color }} text-xs font-bold text-night ring-4 ring-night">{{ $text }}</span>
                            @endforeach
                        </div>
                        <div class="text-sm">
                            <div class="flex items-center justify-center gap-1 text-sun sm:justify-start">
                                @for ($i = 0; $i < 5; $i++) <x-icon name="star" class="size-4" /> @endfor
                                <span class="ml-1 font-semibold text-white">{{ $ratingText }}</span>
                            </div>
                            <p class="text-white/50">dari {{ $ratingCaption }}</p>
                        </div>
                    </div>
                </div>

                {{-- Logo / maskot --}}
                <div class="reveal relative mx-auto w-full max-w-md lg:max-w-none">
                    <div class="absolute inset-6 rounded-[2.5rem] bg-gradient-to-tr from-tomato via-sun to-sky opacity-60 blur-3xl"></div>
                    <div class="animate-float relative rounded-[2.5rem] border border-white/15 bg-white/5 p-3 backdrop-blur-md">
                        <img src="{{ asset('images/soraya-logo.jpg') }}" alt="Maskot {{ config('app.name') }} — steam mobil dan motor hidrolik" width="720" height="720"
                             class="w-full rounded-[2rem]">
                    </div>

                    <div class="absolute -bottom-5 -left-2 flex items-center gap-3 rounded-2xl border border-white/10 bg-night/80 p-3 pr-5 shadow-2xl backdrop-blur-xl sm:-left-10">
                        <span class="grid size-11 place-items-center rounded-xl bg-sky/15 text-sky"><x-icon name="shield" /></span>
                        <div>
                            <p class="text-sm font-semibold text-white">Aman untuk cat</p>
                            <p class="text-xs text-white/50">Sabun pH-balanced</p>
                        </div>
                    </div>
                    <div class="absolute top-10 -right-2 flex items-center gap-3 rounded-2xl border border-white/10 bg-night/80 p-3 pr-5 shadow-2xl backdrop-blur-xl sm:-right-8">
                        <span class="grid size-11 place-items-center rounded-xl bg-sun/15 text-sun"><x-icon name="clock" /></span>
                        <div>
                            <p class="text-sm font-semibold text-white">Motor 20 menit</p>
                            <p class="text-xs text-white/50">Langsung bisa jalan</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Statistik --}}
            {{-- <div class="mx-auto mt-24 max-w-7xl px-4 sm:px-6 lg:px-8">
                <dl class="reveal grid grid-cols-2 divide-white/10 overflow-hidden rounded-3xl border border-white/10 bg-white/[.03] backdrop-blur md:grid-cols-4 md:divide-x">
                    @foreach ([['12K+', 'Kendaraan dicuci'], [$ratingText, 'Rating Google'], ['6 th', 'Pengalaman'], ['100%', 'Garansi puas']] as [$value, $label])
                        <div class="p-6 text-center sm:p-8">
                            <dt class="text-sm text-white/50">{{ $label }}</dt>
                            <dd class="mt-1 font-display text-3xl font-bold text-white sm:text-4xl">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div> --}}
        </section>

        {{-- Marquee layanan --}}
        <div class="border-y border-black/5 bg-white py-5" aria-hidden="true">
            <div class="flex overflow-hidden [mask-image:linear-gradient(to_right,transparent,black_10%,black_90%,transparent)]">
                <div class="animate-marquee flex w-max shrink-0 items-center gap-12 pr-12 font-display text-lg font-semibold whitespace-nowrap text-night/40">
                    @for ($i = 0; $i < 2; $i++)
                        @foreach (['Cuci Steam Hidrolik', 'Snow Wash', 'Cuci Kolong', 'Cuci Karpet', 'Cuci Mesin', 'Steam Motor Kecil/Besar', 'Semir Ban'] as $item)
                            <span class="flex items-center gap-12">{{ $item }} <span class="size-1.5 rounded-full bg-sun"></span></span>
                        @endforeach
                    @endfor
                </div>
            </div>
        </div>

        {{-- Layanan: bento grid --}}
        <section id="layanan" class="py-24 sm:py-32">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="reveal flex flex-col items-start justify-between gap-6 md:flex-row md:items-end">
                    <div class="max-w-2xl">
                        <span class="eyebrow">Layanan</span>
                        <h2 class="mt-5 text-4xl font-bold text-night sm:text-5xl">Satu tempat untuk semua perawatan kendaraan.</h2>
                    </div>
                    <p class="max-w-sm text-lg">Dari cuci cepat sampai detailing menyeluruh — dikerjakan teliti dengan produk premium.</p>
                </div>

                <div class="mt-14 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($services as $service)
                        @if ($loop->first)
                            <article class="reveal spotlight relative flex min-h-80 flex-col justify-between overflow-hidden rounded-3xl bg-night p-8 text-white md:col-span-2 lg:row-span-1">
                                <div class="absolute -right-20 -bottom-24 size-80 rounded-full bg-tomato/30 blur-3xl"></div>
                                <div class="absolute top-0 right-0 h-full w-1/2 bg-[radial-gradient(rgba(255,255,255,.12)_1px,transparent_1px)] bg-[size:18px_18px] [mask-image:linear-gradient(to_left,black,transparent)]"></div>
                                <span class="relative grid size-14 place-items-center rounded-2xl bg-gradient-to-br from-sun to-tomato text-night">
                                    <x-icon :name="$service['icon']" class="size-7" />
                                </span>
                                <div class="relative mt-10 max-w-md">
                                    <span class="text-xs font-bold tracking-[0.18em] text-sun uppercase">Layanan Unggulan</span>
                                    <h3 class="mt-2 text-3xl font-bold">{{ $service['title'] }}</h3>
                                    <p class="mt-3 leading-relaxed text-white/60">{{ $service['desc'] }}</p>
                                </div>
                            </article>
                        @else
                            <article class="reveal spotlight card group flex flex-col p-8 transition duration-300 hover:-translate-y-1">
                                <span class="grid size-12 place-items-center rounded-2xl bg-cream text-tomato ring-1 ring-tomato/10 transition duration-300 group-hover:bg-gradient-to-br group-hover:from-sun group-hover:to-tomato group-hover:text-night">
                                    <x-icon :name="$service['icon']" />
                                </span>
                                <h3 class="mt-8 text-xl font-bold text-night">{{ $service['title'] }}</h3>
                                <p class="mt-2 leading-relaxed">{{ $service['desc'] }}</p>
                            </article>
                        @endif
                    @endforeach

                    {{-- <a href="{{ $waLink }}" target="_blank" rel="noopener" class="reveal group flex flex-col justify-between rounded-3xl bg-gradient-to-br from-sun to-tomato p-8 text-night transition duration-300 hover:-translate-y-1 lg:col-span-2">
                        <x-icon name="whatsapp" class="size-10" />
                        <div class="mt-10">
                            <h3 class="text-2xl font-bold">Butuh paket khusus?</h3>
                            <p class="mt-2 font-medium text-night/70">Fleet, armada kantor, atau langganan bulanan — chat kami.</p>
                            <span class="mt-5 inline-flex items-center gap-2 font-semibold">Chat sekarang <x-icon name="arrow-right" class="size-5 transition group-hover:translate-x-1" /></span>
                        </div>
                    </a> --}}
                </div>
            </div>
        </section>

        {{-- Cara kerja --}}
        <section id="proses" class="bg-white py-24 sm:py-32">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="reveal mx-auto max-w-2xl text-center">
                    <span class="eyebrow">Cara Kerja</span>
                    <h2 class="mt-5 text-4xl font-bold text-night sm:text-5xl">Empat langkah menuju kinclong.</h2>
                </div>

                <ol class="relative mt-16 grid gap-10 md:grid-cols-4 md:gap-6">
                    <div class="absolute top-7 right-[12.5%] left-[12.5%] hidden h-px bg-gradient-to-r from-sun via-tomato to-sky md:block" aria-hidden="true"></div>
                    @foreach ($steps as $step)
                        <li class="reveal relative text-center">
                            <span class="relative mx-auto grid size-14 place-items-center rounded-full bg-night font-display text-lg font-bold text-sun ring-8 ring-white">0{{ $loop->iteration }}</span>
                            <h3 class="mt-6 text-xl font-bold text-night">{{ $step['title'] }}</h3>
                            <p class="mx-auto mt-2 max-w-60">{{ $step['desc'] }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        {{-- Harga --}}
        <section id="harga" class="py-24 sm:py-32">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="reveal mx-auto max-w-2xl text-center">
                    <span class="eyebrow">Harga</span>
                    <h2 class="mt-5 text-4xl font-bold text-night sm:text-5xl">Harga jelas, tanpa kejutan.</h2>
                    <p class="mt-4 text-lg">Pilih jenis kendaraan dan paket yang pas untukmu.</p>
                </div>

                <div class="mt-10 flex justify-center" role="tablist" aria-label="Jenis kendaraan">
                    <div class="inline-flex rounded-full bg-night/5 p-1.5 ring-1 ring-black/5">
                        @foreach (['mobil' => 'car', 'motor' => 'bike'] as $type => $icon)
                            <button type="button" role="tab" data-price-tab="{{ $type }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                    class="inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-sm font-semibold text-slate-500 transition aria-selected:bg-night aria-selected:text-white aria-selected:shadow-lg">
                                <x-icon :name="$icon" class="size-5" /> {{ ucfirst($type) }}
                            </button>
                        @endforeach
                    </div>
                </div>

                @foreach ($packages as $type => $items)
                    <div data-price-panel="{{ $type }}" class="mt-14 flex flex-wrap items-stretch justify-center gap-6 {{ $loop->first ? '' : 'hidden' }}">
                        @foreach ($items as $package)
                            @php $featured = $package['popular'] || count($items) === 1; @endphp
                            <div @class([
                                'reveal group relative w-full max-w-sm rounded-[2rem] p-px transition duration-500 hover:-translate-y-1.5',
                                'bg-gradient-to-b from-sun via-tomato to-tomato/30 shadow-2xl shadow-tomato/25' => $featured,
                                'bg-gradient-to-b from-black/10 to-black/[.03] shadow-[0_12px_40px_-12px_rgba(13,16,19,.15)] hover:from-sun hover:to-tomato/40 hover:shadow-2xl hover:shadow-tomato/15' => ! $featured,
                            ])>
                                <div @class([
                                    'relative flex h-full flex-col overflow-hidden rounded-[calc(2rem-1px)] p-8 sm:p-9',
                                    'bg-night text-white' => $featured,
                                    'bg-white' => ! $featured,
                                ])>
                                    <div @class(['absolute -top-24 -right-24 size-64 rounded-full blur-3xl transition duration-500', 'bg-tomato/30' => $featured, 'bg-sun/0 group-hover:bg-sun/20' => ! $featured])></div>

                                    <div class="relative flex items-start justify-between gap-4">
                                        <span @class(['grid size-14 place-items-center rounded-2xl', 'bg-gradient-to-br from-sun to-tomato text-night' => $featured, 'bg-cream text-tomato ring-1 ring-tomato/10' => ! $featured])>
                                            <x-icon :name="$type === 'mobil' ? 'car' : 'bike'" class="size-7" />
                                        </span>
                                        @if ($package['popular'])
                                            <span class="rounded-full bg-gradient-to-r from-sun to-tomato px-3 py-1 text-xs font-bold text-night">Paling Laris</span>
                                        @else
                                            <span @class(['inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold', 'bg-white/10 text-white/70' => $featured, 'bg-night/5 text-slate-500' => ! $featured])>
                                                <x-icon name="clock" class="size-3.5" /> ± {{ $package['duration'] }}
                                            </span>
                                        @endif
                                    </div>

                                    <h3 @class(['relative mt-6 text-2xl font-bold', 'text-night' => ! $featured])>{{ $package['name'] }}</h3>
                                    <p class="relative mt-4 flex items-end gap-2">
                                        <span @class(['font-display text-5xl font-bold tracking-tight', 'text-night' => ! $featured])>{{ $rupiah($package['price']) }}</span>
                                        <span @class(['pb-1.5 text-sm', 'text-white/50' => $featured])>/ {{ $type }}</span>
                                    </p>

                                    <ul @class(['relative mt-8 flex-1 space-y-3.5 border-t pt-8', 'border-white/10' => $featured, 'border-black/5' => ! $featured])>
                                        @foreach ($package['features'] as $feature)
                                            <li @class(['flex items-center gap-3', 'text-white/80' => $featured])>
                                                <span @class(['grid size-5 shrink-0 place-items-center rounded-full', 'bg-sun text-night' => $featured, 'bg-sun/20 text-sun-dark' => ! $featured])><x-icon name="check" class="size-3" /></span>
                                                {{ $feature }}
                                            </li>
                                        @endforeach
                                    </ul>

                                    <a href="#booking" data-choose-package="{{ $package['name'] }}" data-vehicle="{{ $type }}"
                                       class="{{ $featured ? 'btn-primary' : 'btn-dark' }} relative mt-10 w-full">
                                        Pilih Paket <x-icon name="arrow-right" class="size-5 transition group-hover:translate-x-1" />
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Testimoni (ulasan Google Maps) --}}
        <section id="testimoni" class="bg-white py-24 sm:py-32">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="reveal flex flex-col items-start justify-between gap-6 md:flex-row md:items-end">
                    <div class="max-w-2xl">
                        <span class="eyebrow">Testimoni</span>
                        <h2 class="mt-5 text-4xl font-bold text-night sm:text-5xl">Kata mereka tentang Soraya Steam.</h2>
                    </div>
                    <div class="flex items-center gap-4">
                        <p class="font-display text-5xl font-bold text-night">{{ $ratingText }}</p>
                        <div>
                            <div class="flex text-sun">
                                @for ($i = 1; $i <= 5; $i++)
                                    <x-icon name="star" @class(['size-5', 'opacity-25' => $i > round($reviews['rating'])]) />
                                @endfor
                            </div>
                            <p class="text-sm">{{ ucfirst($ratingCaption) }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-14 gap-5 md:columns-2 lg:columns-3">
                    @foreach ($reviews['reviews'] as $review)
                        @php $dark = $loop->index === 1; @endphp
                        <figure @class(['reveal spotlight mb-5 flex break-inside-avoid flex-col rounded-3xl p-8', 'bg-night text-white' => $dark, 'bg-cream' => ! $dark])>
                            <div class="flex items-center justify-between">
                                <div class="flex text-sun">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <x-icon name="star" @class(['size-4', 'opacity-25' => $i > $review['rating']]) />
                                    @endfor
                                </div>
                                @if ($reviews['source'] === 'google')
                                    <x-google-logo class="size-5" />
                                @endif
                            </div>
                            <blockquote @class(['mt-5 text-lg leading-relaxed line-clamp-[8]', 'text-white/80' => $dark, 'text-night/80' => ! $dark])>{{ $review['text'] }}</blockquote>
                            <figcaption class="mt-8 flex items-center gap-3">
                                @if ($review['photo'])
                                    <img src="{{ $review['photo'] }}" alt="" width="44" height="44" loading="lazy" referrerpolicy="no-referrer" class="size-11 rounded-full object-cover">
                                @else
                                    <span class="grid size-11 place-items-center rounded-full bg-gradient-to-br from-sun to-tomato text-sm font-bold text-night">{{ $initials($review['name']) }}</span>
                                @endif
                                <span class="min-w-0">
                                    @if ($review['url'])
                                        <a href="{{ $review['url'] }}" target="_blank" rel="noopener nofollow" @class(['block truncate font-semibold hover:underline', 'text-white' => $dark, 'text-night' => ! $dark])>{{ $review['name'] }}</a>
                                    @else
                                        <span @class(['block truncate font-semibold', 'text-white' => $dark, 'text-night' => ! $dark])>{{ $review['name'] }}</span>
                                    @endif
                                    @if ($review['meta'])
                                        <span @class(['block text-sm', 'text-white/50' => $dark])>{{ $review['meta'] }}</span>
                                    @endif
                                </span>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>

                @if ($reviews['url'])
                    <div class="reveal mt-10 flex flex-col items-center gap-3 sm:flex-row sm:justify-center">
                        <a href="{{ $reviews['url'] }}" target="_blank" rel="noopener" class="btn-dark"><x-google-logo class="size-5 rounded-full bg-white p-0.5" /> Lihat atau tulis ulasan di Google</a>
                        {{-- <a href="{{ $reviews['url'] }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-full px-7 py-3.5 font-semibold text-night ring-1 ring-black/10 transition hover:bg-night/5">Tulis ulasan</a> --}}
                    </div>
                @endif
            </div>
        </section>

        {{-- FAQ --}}
        <section id="faq" class="py-24 sm:py-32">
            <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-[0.8fr_1.2fr] lg:px-8">
                <div class="reveal">
                    <span class="eyebrow">FAQ</span>
                    <h2 class="mt-5 text-4xl font-bold text-night sm:text-5xl">Ada pertanyaan?</h2>
                    <p class="mt-4 text-lg">Belum menemukan jawabannya? Tim kami siap membantu lewat WhatsApp.</p>
                    <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn-dark mt-8"><x-icon name="whatsapp" class="size-5 text-emerald-400" /> Tanya via WhatsApp</a>
                </div>
                <div class="divide-y divide-black/10 border-y border-black/10">
                    @foreach ($faqs as $faq)
                        <details class="reveal group py-6" @if ($loop->first) open @endif>
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-6 text-lg font-semibold text-night [&::-webkit-details-marker]:hidden">
                                {{ $faq['q'] }}
                                <span class="relative grid size-9 shrink-0 place-items-center rounded-full bg-night/5 transition group-open:bg-sun">
                                    <span class="absolute h-0.5 w-3.5 rounded bg-night"></span>
                                    <span class="absolute h-3.5 w-0.5 rounded bg-night transition group-open:rotate-90 group-open:opacity-0"></span>
                                </span>
                            </summary>
                            <p class="mt-4 max-w-2xl leading-relaxed">{{ $faq['a'] }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Booking --}}
        <section id="booking" class="px-3 pb-3 sm:px-6 sm:pb-6">
            <div class="relative isolate mx-auto max-w-[90rem] overflow-hidden rounded-[2.5rem] bg-night px-4 py-20 sm:px-6 sm:py-28 lg:px-8">
                <div class="animate-glow absolute -top-32 -right-32 -z-10 size-[30rem] rounded-full bg-tomato/25 blur-[120px]"></div>
                <div class="absolute -bottom-40 -left-20 -z-10 size-[28rem] rounded-full bg-sky/15 blur-[120px]"></div>

                <div class="mx-auto grid max-w-7xl gap-14 lg:grid-cols-2 lg:items-center">
                    <div class="reveal">
                        <span class="eyebrow-dark">Booking Online</span>
                        <h2 class="mt-5 text-4xl font-bold text-white sm:text-5xl">Pesan jadwal, <span class="text-gradient">datang langsung dikerjakan.</span></h2>
                        <p class="mt-5 max-w-lg text-lg text-white/60">Isi form, lalu kirim detailnya ke WhatsApp kami untuk konfirmasi dalam hitungan menit.</p>

                        <ul class="mt-10 space-y-4">
                            @foreach ([['map', 'Alamat', 'Jl. Raya Kinclong No. 88, Jakarta Selatan'], ['clock', 'Jam operasional', 'Senin – Minggu, 08.00 – 21.00'], ['phone', 'Telepon / WhatsApp', '+'.$waNumber]] as [$icon, $title, $text])
                                <li class="flex items-center gap-4 rounded-2xl border border-white/10 bg-white/[.03] p-4 backdrop-blur">
                                    <span class="grid size-12 shrink-0 place-items-center rounded-xl bg-sun/10 text-sun"><x-icon :name="$icon" class="size-5" /></span>
                                    <span><span class="block text-sm text-white/50">{{ $title }}</span><span class="font-semibold text-white">{{ $text }}</span></span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <form method="POST" action="{{ route('booking.store') }}" class="reveal rounded-[2rem] bg-white p-6 shadow-2xl sm:p-10" novalidate>
                        @csrf

                        @if (session('success'))
                            <div class="mb-7 flex items-start gap-3 rounded-2xl bg-emerald-50 p-4 text-emerald-900 ring-1 ring-emerald-200" role="status">
                                <span class="grid size-7 shrink-0 place-items-center rounded-full bg-emerald-500 text-white"><x-icon name="check" class="size-4" /></span>
                                <div>
                                    <p>{{ session('success') }}</p>
                                    @if (session('wa_booking_url'))
                                        <a href="{{ session('wa_booking_url') }}" data-wa-redirect target="_blank" rel="noopener" class="mt-3 inline-flex items-center gap-2 rounded-full bg-emerald-500 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-600">
                                            <x-icon name="whatsapp" class="size-5" /> Kirim Detail ke WhatsApp
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <h3 class="text-2xl font-bold text-night">Form Booking</h3>
                        <p class="mt-1 text-sm">Semua kolom wajib diisi kecuali catatan.</p>

                        <div class="mt-7 grid gap-5 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label for="name" class="mb-2 block text-sm font-semibold text-night">Nama lengkap</label>
                                <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Nama kamu" class="form-input" required>
                                @error('name') <p class="mt-1.5 text-sm text-tomato">{{ $message }}</p> @enderror
                            </div>
                            <div class="sm:col-span-2">
                                <label for="phone" class="mb-2 block text-sm font-semibold text-night">No. WhatsApp</label>
                                <input id="phone" name="phone" type="tel" inputmode="tel" value="{{ old('phone') }}" placeholder="081234567890" class="form-input" required>
                                @error('phone') <p class="mt-1.5 text-sm text-tomato">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="vehicle_type" class="mb-2 block text-sm font-semibold text-night">Jenis kendaraan</label>
                                <select id="vehicle_type" name="vehicle_type" class="form-input" required>
                                    <option value="mobil" @selected(old('vehicle_type') === 'mobil')>Mobil</option>
                                    <option value="motor" @selected(old('vehicle_type') === 'motor')>Motor</option>
                                </select>
                                @error('vehicle_type') <p class="mt-1.5 text-sm text-tomato">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="package" class="mb-2 block text-sm font-semibold text-night">Paket</label>
                                @php
                                    $bookingVehicle = old('vehicle_type', 'mobil');
                                    $packageOptions = collect($packages)->map(fn ($items) => array_map(fn ($package) => ['value' => $package['name'], 'label' => $package['name'].' — '.$rupiah($package['price'])], $items));
                                @endphp
                                <select id="package" name="package" class="form-input" required data-packages="{{ $packageOptions->toJson() }}">
                                    @foreach ($packages[$bookingVehicle] ?? [] as $package)
                                        <option value="{{ $package['name'] }}" @selected(old('package') === $package['name'])>{{ $package['name'] }} — {{ $rupiah($package['price']) }}</option>
                                    @endforeach
                                </select>
                                @error('package') <p class="mt-1.5 text-sm text-tomato">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="booking_date" class="mb-2 block text-sm font-semibold text-night">Tanggal</label>
                                <input id="booking_date" name="booking_date" type="date" min="{{ now()->toDateString() }}" value="{{ old('booking_date') }}" class="form-input" required>
                                @error('booking_date') <p class="mt-1.5 text-sm text-tomato">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="booking_time" class="mb-2 block text-sm font-semibold text-night">Jam</label>
                                <input id="booking_time" name="booking_time" type="time" min="08:00" max="21:00" value="{{ old('booking_time') }}" class="form-input" required>
                                @error('booking_time') <p class="mt-1.5 text-sm text-tomato">{{ $message }}</p> @enderror
                            </div>
                            <div class="sm:col-span-2">
                                <label for="notes" class="mb-2 block text-sm font-semibold text-night">Catatan <span class="font-normal text-slate-400">(opsional)</span></label>
                                <textarea id="notes" name="notes" rows="3" placeholder="Contoh: ada noda di jok belakang" class="form-input resize-none">{{ old('notes') }}</textarea>
                                @error('notes') <p class="mt-1.5 text-sm text-tomato">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <button type="submit" class="btn-primary mt-8 w-full">
                            <x-icon name="calendar" class="size-5" /> Kirim Booking
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    {{-- Footer --}}
    <footer class="overflow-hidden pt-16">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 md:grid-cols-[1.4fr_1fr_1fr] lg:px-8">
            <div>
                <a href="#" class="flex items-center gap-3">
                    <img src="{{ asset('images/soraya-logo-sm.jpg') }}" alt="" width="48" height="48" class="size-12 rounded-full object-cover ring-2 ring-sun/60">
                    <span class="font-brand text-xl tracking-wide text-night">SORAYA <span class="text-tomato">STEAM</span></span>
                </a>
                <p class="mt-5 max-w-xs leading-relaxed">Steam mobil &amp; motor hidrolik. Bersih maksimal, aman untuk cat, dan harga bersahabat.</p>
            </div>
            <div>
                <h3 class="text-sm font-semibold tracking-[0.18em] text-night uppercase">Navigasi</h3>
                <ul class="mt-5 space-y-3">
                    @foreach ($nav as $id => $label)
                        <li><a href="#{{ $id }}" class="transition hover:text-tomato">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h3 class="text-sm font-semibold tracking-[0.18em] text-night uppercase">Ikuti Kami</h3>
                <div class="mt-5 flex gap-3">
                    <a href="#" aria-label="Instagram" class="grid size-11 place-items-center rounded-full bg-night text-white transition hover:-translate-y-0.5 hover:bg-tomato"><x-icon name="instagram" class="size-5" /></a>
                    <a href="{{ $waLink }}" target="_blank" rel="noopener" aria-label="WhatsApp" class="grid size-11 place-items-center rounded-full bg-night text-white transition hover:-translate-y-0.5 hover:bg-emerald-500"><x-icon name="whatsapp" class="size-5" /></a>
                </div>
            </div>
        </div>

        <p class="mt-16 text-center font-brand text-[18vw] leading-[0.8] tracking-tight text-transparent select-none [-webkit-text-stroke:1.5px_rgba(13,16,19,.12)]" aria-hidden="true">SORAYA</p>

        <div class="border-t border-black/5 py-6 text-center text-sm">
            &copy; {{ date('Y') }} {{ config('app.name') }} — Mobil dan Motor Hidrolik.
        </div>
    </footer>

    {{-- Tombol WhatsApp melayang --}}
    <a href="{{ $waLink }}" target="_blank" rel="noopener" aria-label="Chat WhatsApp"
       class="fixed right-5 bottom-5 z-40 grid size-14 place-items-center rounded-full bg-emerald-500 text-white shadow-xl shadow-emerald-500/30 transition hover:scale-110">
        <span class="absolute inset-0 animate-ping rounded-full bg-emerald-500 opacity-20"></span>
        <x-icon name="whatsapp" class="relative size-7" />
    </a>
@endsection
