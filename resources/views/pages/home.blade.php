{{-- resources/views/pages/home.blade.php --}}
@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-[#050816] text-white overflow-hidden relative">

    {{-- Background Effects --}}
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,#22c55e22,transparent_30%)]"></div>
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_left,#3b82f622,transparent_30%)]"></div>

    {{-- ================= NAVBAR ================= --}}
    <header class="relative z-20 border-b border-white/10 backdrop-blur-md bg-black/20">
        <div class="max-w-7xl mx-auto px-6 py-5 flex items-center justify-between">

            {{-- Logo --}}
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-lime-400 to-green-600 flex items-center justify-center text-black font-bold text-xl shadow-lg shadow-green-500/30">
                    M
                </div>

                <div>
                    <h1 class="font-bold tracking-widest text-xl">MICROSIL</h1>
                    <p class="text-green-400 text-sm tracking-[0.3em]">PROTECT</p>
                </div>
            </div>

            {{-- Navigation --}}
            <nav class="hidden md:flex items-center gap-8 text-sm text-gray-300">
                <a href="#" class="hover:text-white transition">Home</a>
                <a href="#services" class="hover:text-white transition">Services</a>
                <a href="#portfolio" class="hover:text-white transition">Portfolio</a>
                <a href="#support" class="hover:text-white transition">Support</a>
                <a href="#contact" class="hover:text-white transition">Contact</a>
            </nav>

            {{-- CTA --}}
            <a href="#contact"
               class="bg-gradient-to-r from-lime-400 to-green-600 hover:scale-105 transition px-5 py-3 rounded-xl text-black font-semibold shadow-xl shadow-green-500/30">
                Get Free Quote
            </a>

        </div>
    </header>


    {{-- ================= PREMIUM HERO SLIDER ================= --}}
    <section class="relative overflow-hidden">
    
        <div
            x-data="{
                activeSlide: 1,
                totalSlides: 3,
                start() {
                    setInterval(() => {
                        this.activeSlide =
                            this.activeSlide >= this.totalSlides
                            ? 1
                            : this.activeSlide + 1
                    }, 5000)
                }
            }"
            x-init="start"
            class="relative h-[750px]"
        >
    
            {{-- ================= SLIDE 1 ================= --}}
            <div x-show="activeSlide === 1"
                 x-transition:enter="transition duration-1000"
                 x-transition:enter-start="opacity-0 scale-105"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="absolute inset-0">
    
                <img src="{{ asset('images/slider/cctv-tech.jpg') }}"
                     class="w-full h-full object-cover"
                     alt="Microsil CCTV Installation">
    
                <div class="absolute inset-0 bg-black/70"></div>
    
                <div class="absolute inset-0 flex items-center">
    
                    <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-16 items-center">
    
                        {{-- LEFT CONTENT --}}
                        <div class="relative z-10">
    
                            <div class="inline-flex items-center gap-2 bg-green-500/20 border border-green-500/30 text-green-400 px-5 py-2 rounded-full backdrop-blur-xl mb-6">
                                ● Trusted Security Experts
                            </div>
    
                            <h1 class="text-5xl md:text-7xl font-black leading-tight">
                                Protect What
                                <span class="block text-lime-400">
                                    Matters Most.
                                </span>
                            </h1>
    
                            <p class="mt-8 text-lg text-gray-300 leading-relaxed max-w-xl">
                                Professional CCTV installation, monitoring,
                                access control and surveillance systems for
                                homes and businesses.
                            </p>
    
                            <div class="flex flex-wrap gap-4 mt-10">
    
                                <a href="#contact"
                                   class="bg-gradient-to-r from-lime-400 to-green-600 px-8 py-4 rounded-2xl text-black font-bold hover:scale-105 transition shadow-2xl shadow-green-500/30">
                                    Get Free Quote
                                </a>
    
                                <a href="#services"
                                   class="border border-white/10 bg-white/5 backdrop-blur-xl px-8 py-4 rounded-2xl font-semibold hover:bg-white/10 transition">
                                    Explore Services
                                </a>
    
                            </div>
    
                        </div>
    
                        {{-- RIGHT FLOATING CARD --}}
                        <div class="hidden lg:block relative">
    
                            <div class="absolute -top-10 -left-10 w-72 h-72 bg-green-500/20 blur-3xl rounded-full"></div>
    
                            <div class="relative bg-white/5 border border-white/10 backdrop-blur-xl rounded-[32px] overflow-hidden shadow-2xl">
    
                                <img src="{{ asset('images/slider/camera.jpg') }}"
                                     class="h-[300px] w-full object-cover"
                                     alt="Security Camera">
    
                                <div class="p-6">
    
                                    <div class="flex items-center justify-between">
    
                                        <div>
                                            <p class="text-gray-400 text-sm">
                                                Microsil Protect
                                            </p>
    
                                            <h3 class="text-2xl font-bold mt-1">
                                                Live Monitoring
                                            </h3>
                                        </div>
    
                                        <div class="bg-green-500/20 text-green-400 px-4 py-2 rounded-full text-sm">
                                            ● Active
                                        </div>
    
                                    </div>
    
                                    <div class="grid grid-cols-2 gap-4 mt-6">
    
                                        <div class="bg-[#0d1327] rounded-2xl p-5">
                                            <p class="text-gray-400 text-sm">
                                                Cameras
                                            </p>
    
                                            <h2 class="text-4xl font-black mt-2">
                                                16
                                            </h2>
                                        </div>
    
                                        <div class="bg-[#0d1327] rounded-2xl p-5">
                                            <p class="text-gray-400 text-sm">
                                                Status
                                            </p>
    
                                            <h2 class="text-2xl font-bold text-green-400 mt-3">
                                                Secure
                                            </h2>
                                        </div>
    
                                    </div>
    
                                </div>
    
                            </div>
    
                        </div>
    
                    </div>
    
                </div>
    
            </div>
    
            {{-- ================= SLIDE 2 ================= --}}
            <div x-show="activeSlide === 2"
                 x-transition:enter="transition duration-1000"
                 class="absolute inset-0">
    
                <img src="{{ asset('images/slider/installation-team.jpg') }}"
                     class="w-full h-full object-cover"
                     alt="Microsil Team">
    
                <div class="absolute inset-0 bg-black/75"></div>
    
                <div class="absolute inset-0 flex items-center">
    
                    <div class="max-w-7xl mx-auto px-6">
    
                        <div class="max-w-3xl">
    
                            <div class="inline-flex items-center gap-2 bg-white/10 border border-white/10 text-white px-5 py-2 rounded-full backdrop-blur-xl mb-6">
                                Professional Installation Team
                            </div>
    
                            <h1 class="text-5xl md:text-7xl font-black leading-tight">
                                Smart Surveillance
                                <span class="block text-lime-400">
                                    Done Professionally.
                                </span>
                            </h1>
    
                            <p class="mt-8 text-lg text-gray-300 leading-relaxed">
                                Certified technicians delivering premium
                                CCTV installation and maintenance services.
                            </p>
    
                        </div>
    
                    </div>
    
                </div>
    
            </div>
    
            {{-- ================= SLIDE 3 ================= --}}
            <div x-show="activeSlide === 3"
                 x-transition:enter="transition duration-1000"
                 class="absolute inset-0">
    
                <img src="{{ asset('images/slider/control-room.jpg') }}"
                     class="w-full h-full object-cover"
                     alt="Control Room">
    
                <div class="absolute inset-0 bg-gradient-to-r from-black via-black/80 to-transparent"></div>
    
                <div class="absolute inset-0 flex items-center">
    
                    <div class="max-w-7xl mx-auto px-6">
    
                        <div class="max-w-2xl">
    
                            <div class="inline-flex items-center gap-2 bg-green-500/20 border border-green-500/30 text-green-400 px-5 py-2 rounded-full backdrop-blur-xl mb-6">
                                24/7 Remote Monitoring
                            </div>
    
                            <h1 class="text-5xl md:text-7xl font-black leading-tight">
                                Monitor Every
                                <span class="block text-lime-400">
                                    Critical Angle.
                                </span>
                            </h1>
    
                            <p class="mt-8 text-lg text-gray-300 leading-relaxed">
                                Smart alerts, remote viewing and modern
                                surveillance systems powered by Microsil Protect.
                            </p>
    
                        </div>
    
                    </div>
    
                </div>
    
            </div>
    
            {{-- ================= SLIDER DOTS ================= --}}
            <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex gap-3 z-30">
    
                <button @click="activeSlide = 1"
                        :class="activeSlide === 1 ? 'bg-lime-400 w-10' : 'bg-white/30 w-3'"
                        class="h-3 rounded-full transition-all duration-300">
                </button>
    
                <button @click="activeSlide = 2"
                        :class="activeSlide === 2 ? 'bg-lime-400 w-10' : 'bg-white/30 w-3'"
                        class="h-3 rounded-full transition-all duration-300">
                </button>
    
                <button @click="activeSlide = 3"
                        :class="activeSlide === 3 ? 'bg-lime-400 w-10' : 'bg-white/30 w-3'"
                        class="h-3 rounded-full transition-all duration-300">
                </button>
    
            </div>
    
        </div>
    
    </section>
    {{-- ================= SERVICES ================= --}}
    <section id="services" class="relative z-10 max-w-7xl mx-auto px-6 py-20">

        <div class="text-center max-w-3xl mx-auto">

            <p class="text-green-400 uppercase tracking-[0.3em] text-sm font-semibold">
                Our Services
            </p>

            <h2 class="text-5xl font-black mt-5 leading-tight">
                Everything You Need To
                <span class="block text-lime-400">
                    Secure Your Property
                </span>
            </h2>

        </div>

        {{-- Services Grid --}}
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mt-16">

            @php
                $services = [
                    'CCTV Installation',
                    'Remote Viewing Setup',
                    'Access Control',
                    'Maintenance & Repairs',
                    'Alarm Systems',
                    'Networking Solutions',
                    'Intercom Systems',
                    '24/7 Support',
                ];
            @endphp

            @foreach($services as $service)

                <div class="bg-white/5 hover:bg-white/10 transition border border-white/10 rounded-3xl p-7 backdrop-blur-md group">

                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-lime-400 to-green-600 mb-6"></div>

                    <h3 class="text-xl font-bold">
                        {{ $service }}
                    </h3>

                    <p class="text-gray-400 mt-4 leading-relaxed text-sm">
                        Professional-grade installation and support
                        tailored to your environment.
                    </p>

                </div>

            @endforeach

        </div>

    </section>

    {{-- ================= CTA ================= --}}
    <section id="contact" class="relative z-10 max-w-7xl mx-auto px-6 pb-24">

        <div class="bg-gradient-to-r from-lime-400 to-green-600 rounded-[40px] p-10 md:p-16 text-black shadow-2xl shadow-green-500/30">

            <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-10">

                <div>

                    <p class="uppercase tracking-[0.3em] text-sm font-semibold">
                        Let’s Secure Your Space
                    </p>

                    <h2 class="text-4xl md:text-6xl font-black mt-4 leading-tight max-w-3xl">
                        Book Your CCTV Installation Today.
                    </h2>

                </div>

                <div class="flex flex-col gap-4">

                    <a href="tel:0705549257"
                       class="bg-black text-white px-8 py-4 rounded-2xl font-bold hover:scale-105 transition">
                        Call 0705549257
                    </a>

                    <a href="https://wa.me/254705549257"
                       class="bg-white/30 backdrop-blur-md px-8 py-4 rounded-2xl font-semibold hover:bg-white/40 transition">
                        WhatsApp Us
                    </a>

                </div>

            </div>

        </div>

    </section>

</div>

@endsection