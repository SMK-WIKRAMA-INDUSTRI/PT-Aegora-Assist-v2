<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $hotelName }} — AI Concierge & Smart Hospitality</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-[#FAF5E8] text-[#33221C] font-['Plus_Jakarta_Sans',sans-serif] min-h-screen flex flex-col antialiased selection:bg-[#571724] selection:text-white">

    @include('components.public-navbar')

    <!-- Hero Section -->
    <section class="relative pt-12 pb-20 px-4 sm:px-8 overflow-hidden">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <!-- Left Hero Text -->
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#F5EAD4] border border-[#DFCFA8] text-[#571724] text-xs font-bold tracking-wide">
                    <svg class="w-3.5 h-3.5 text-amber-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                    </svg>
                    <span>AI HOTEL CONCIERGE &amp; CS AGENT GENERASI TERBARU</span>
                </div>

                <h1 class="font-serif text-3xl sm:text-5xl lg:text-6xl font-bold text-[#3B121C] leading-[1.15] tracking-tight">
                    Keramahan Bintang Lima, <br class="hidden sm:inline">
                    <span class="italic font-normal text-[#6E1C2E]">Terhubung Cerdas 24/7.</span>
                </h1>

                <p class="text-sm sm:text-base text-stone-600 leading-relaxed max-w-2xl">
                    Tingkatkan pengalaman menginap tamu Anda dengan asisten virtual pribadi. Menerima pesanan F&amp;B langsung masuk tagihan kamar, meneruskan tiket fasilitas housekeeping instan, menangani eskalasi komplain secara empatik, dan meningkatkan omzet dengan <em>proactive upselling</em>.
                </p>

                <!-- CTA Button Row -->
                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="{{ route('chat') }}" class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-2xl bg-[#571724] text-white hover:bg-[#430F1A] font-semibold text-sm shadow-lg hover:shadow-xl transition active:scale-95">
                        <svg class="w-4 h-4 text-amber-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                        </svg>
                        <span>Buka Percakapan Tamu</span>
                        <span class="text-amber-300">&rarr;</span>
                    </a>
                    <a href="#fitur" class="inline-flex items-center gap-2 px-5 py-3.5 rounded-2xl bg-[#FAF5E8] border border-[#DFCFA8] hover:bg-[#F2E8D3] font-semibold text-sm text-[#4A1521] transition">
                        <span>Pelajari Fitur Unik</span>
                    </a>
                </div>

                <!-- Metrics Highlights -->
                <div class="grid grid-cols-3 gap-4 pt-6 border-t border-[#E8DFC9]">
                    <div>
                        <div class="font-serif text-2xl sm:text-3xl font-bold text-[#571724]">&lt; 2 Detik</div>
                        <p class="text-xs text-stone-500 mt-0.5">Respon AI Instan</p>
                    </div>
                    <div>
                        <div class="font-serif text-2xl sm:text-3xl font-bold text-[#571724]">100%</div>
                        <p class="text-xs text-stone-500 mt-0.5">Tiket Terdistribusi ke Staff</p>
                    </div>
                    <div>
                        <div class="font-serif text-2xl sm:text-3xl font-bold text-[#571724]">+38%</div>
                        <p class="text-xs text-stone-500 mt-0.5">Upselling F&B & Spa</p>
                    </div>
                </div>
            </div>

            <!-- Right Interactive Demo Card -->
            <div class="lg:col-span-5 relative">
                <div class="relative bg-[#FBF8F1] border border-[#E5DAC4] rounded-3xl p-5 sm:p-6 shadow-2xl space-y-4">
                    <!-- Card Top Header -->
                    <div class="flex items-center justify-between border-b border-[#EFE5D3] pb-3">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl overflow-hidden bg-[#350711]">
                                <img src="{{ asset('images/aegora-logo.jpg') }}" alt="Aegora" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <h3 class="font-bold text-xs text-[#3B121C]">Simulasi AI Concierge</h3>
                                <p class="text-[10px] text-emerald-700 font-semibold flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Siaga Melayani
                                </p>
                            </div>
                        </div>
                        <span class="text-[10px] font-mono px-2 py-0.5 rounded-md bg-[#F2E8D4] text-[#571724] font-bold">Lantai 304</span>
                    </div>

                    <!-- Chat Snippets -->
                    <div class="space-y-3 text-xs">
                        <div class="flex justify-end">
                            <div class="bg-[#F4ECE0] border border-[#DFCFA8] rounded-2xl rounded-tr-xs px-4 py-2.5 max-w-[85%] text-stone-800">
                                Minta 2 handuk tambahan dan sikat gigi ke kamar 304 ya.
                            </div>
                        </div>

                        <div class="flex items-start gap-2.5">
                            <div class="w-7 h-7 rounded-lg overflow-hidden bg-[#350711] shrink-0 mt-0.5">
                                <img src="{{ asset('images/aegora-logo.jpg') }}" alt="Aegora" class="w-full h-full object-cover">
                            </div>
                            <div class="bg-[#FAF5E8] border border-[#E8DFC9] rounded-2xl rounded-tl-xs p-3.5 space-y-2 text-stone-700 shadow-2xs">
                                <div class="flex items-center justify-between text-[10px] font-bold text-[#571724]">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-[#571724]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                                        <span>TIKET HOUSEKEEPING #HK-9821</span>
                                    </span>
                                    <span class="text-emerald-700 font-semibold">Terkirim ke Staff</span>
                                </div>
                                <p class="text-[11px] leading-relaxed">
                                    Permintaan Anda telah masuk ke sistem. Petugas <em>room attendant</em> akan mengantarkan ke <strong>Kamar 304</strong> dalam estimasi <strong>10–15 menit</strong>.
                                </p>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <div class="bg-[#F4ECE0] border border-[#DFCFA8] rounded-2xl rounded-tr-xs px-4 py-2.5 max-w-[85%] text-stone-800">
                                Besok ulang tahun istri saya, ada rekomendasi?
                            </div>
                        </div>

                        <div class="flex items-start gap-2.5">
                            <div class="w-7 h-7 rounded-lg overflow-hidden bg-[#350711] shrink-0 mt-0.5">
                                <img src="{{ asset('images/aegora-logo.jpg') }}" alt="Aegora" class="w-full h-full object-cover">
                            </div>
                            <div class="bg-[#FAF5E8] border border-[#E8DFC9] rounded-2xl rounded-tl-xs p-3.5 space-y-2 text-stone-700 shadow-2xs">
                                <div class="text-[10px] font-bold text-amber-800 flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-amber-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                                    <span>PROACTIVE UPSELLING</span>
                                </div>
                                <p class="text-[11px] leading-relaxed">
                                    Selamat ulang tahun untuk istri Anda! Kami memiliki <strong>Paket Dekorasi Mawar Romantis &amp; Artisanal Cake</strong> (Rp350.000) atau <strong>Upgrade Executive Club Suite (Diskon 30%)</strong>. Mau kami siapkan kejutan ini?
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom CTA to Chat -->
                    <div class="pt-2">
                        <a href="{{ route('chat') }}" class="w-full block text-center py-2.5 rounded-xl bg-[#571724] text-white text-xs font-bold hover:bg-[#440F1B] transition shadow-xs">
                            Buka Percakapan Lengkap Tamu &rarr;
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Fitur Unik Section -->
    <section id="fitur" class="scroll-mt-24 py-16 bg-[#F6F0E2] border-y border-[#E8DEC7] px-4 sm:px-8">
        <div class="max-w-7xl mx-auto space-y-12">
            <div class="text-center max-w-3xl mx-auto space-y-3">
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#7C2436]">KEUNGGULAN KOMPETITIF</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#3B121C]">
                    6 Fitur Khusus Berbasis Kebutuhan Industri Perhotelan
                </h2>
                <p class="text-xs sm:text-sm text-stone-600 leading-relaxed">
                    Dirancang bukan sekadar bot FAQ umum, melainkan asisten operasional hotel yang terintegrasi langsung dengan PMS dan staf hotel.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Feature 1 -->
                <div class="bg-[#FAF5E8] border border-[#E5DAC4] rounded-3xl p-6 shadow-xs space-y-3 hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-2xl bg-[#3B0A14] text-amber-200 flex items-center justify-center shadow-xs">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                    </div>
                    <h3 class="font-serif font-bold text-lg text-[#3B121C]">Permintaan Fasilitas Instan</h3>
                    <p class="text-xs text-stone-600 leading-relaxed">
                        Tamu cukup mengetik <em>"Minta 2 handuk dan sikat gigi ke kamar 304"</em>, chatbot otomatis mencatat nomor kamar dan meneruskan tiket ke dashboard staf housekeeping.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-[#FAF5E8] border border-[#E5DAC4] rounded-3xl p-6 shadow-xs space-y-3 hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-2xl bg-[#3B0A14] text-amber-200 flex items-center justify-center shadow-xs">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="font-serif font-bold text-lg text-[#3B121C]">Pemesanan F&amp;B &amp; Spa (Folio Billing)</h3>
                    <p class="text-xs text-stone-600 leading-relaxed">
                        Tamu memesan hidangan restoran The Verandah atau reservasi sesi Aegora Spa langsung di chat, dengan tagihan otomatis dicatat ke tagihan kamar (folio) saat check-out.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-[#FAF5E8] border border-[#E5DAC4] rounded-3xl p-6 shadow-xs space-y-3 hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-2xl bg-[#3B0A14] text-amber-200 flex items-center justify-center shadow-xs">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                    </div>
                    <h3 class="font-serif font-bold text-lg text-[#3B121C]">Adaptasi Gaya Bahasa (Persona)</h3>
                    <p class="text-xs text-stone-600 leading-relaxed">
                        Pemilik hotel dapat memilih kepribadian AI: gaya santai &amp; hangat Bali Resort ("Halo Kak...") atau formal &amp; ringkas Jakarta Luxury Business dari panel kontrol.
                    </p>
                </div>

                <!-- Feature 4 -->
                <div class="bg-[#FAF5E8] border border-[#E5DAC4] rounded-3xl p-6 shadow-xs space-y-3 hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-2xl bg-[#3B0A14] text-amber-200 flex items-center justify-center shadow-xs">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <h3 class="font-serif font-bold text-lg text-[#3B121C]">Deteksi Emosi &amp; Komplain Darurat</h3>
                    <p class="text-xs text-stone-600 leading-relaxed">
                        Jika mendeteksi komplain berat ("AC bocor dan berisik"), AI berhenti dari template biasa, meminta maaf empatik, dan otomatis mengeskalasikan ke Duty Manager.
                    </p>
                </div>

                <!-- Feature 5 -->
                <div class="bg-[#FAF5E8] border border-[#E5DAC4] rounded-3xl p-6 shadow-xs space-y-3 hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-2xl bg-[#3B0A14] text-amber-200 flex items-center justify-center shadow-xs">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                        </svg>
                    </div>
                    <h3 class="font-serif font-bold text-lg text-[#3B121C]">Proactive Upselling</h3>
                    <p class="text-xs text-stone-600 leading-relaxed">
                        Mendeteksi momen perayaan ulang tahun atau honeymoon untuk menawarkan dekorasi bunga mawar atau upgrade ke Executive Suite dengan harga khusus.
                    </p>
                </div>

                <!-- Feature 6 -->
                <div class="bg-[#FAF5E8] border border-[#E5DAC4] rounded-3xl p-6 shadow-xs space-y-3 hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-2xl bg-[#3B0A14] text-amber-200 flex items-center justify-center shadow-xs">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="font-serif font-bold text-lg text-[#3B121C]">Form Booking &amp; Upload PDF</h3>
                    <p class="text-xs text-stone-600 leading-relaxed">
                        Menyediakan formulir pemesanan kamar yang rapi di dalam obrolan, menerbitkan bukti booking, dan mendukung upload file PDF tiket/voucher tamu.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Room Collection Section -->
    <section id="kamar" class="scroll-mt-24 py-16 px-4 sm:px-8 max-w-7xl mx-auto space-y-10">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#7C2436]">AKOMODASI TERBAIK</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#3B121C]">Pilihan Tipe Kamar & Suite</h2>
            </div>
            <a href="{{ route('chat') }}" class="text-xs font-bold text-[#571724] hover:underline flex items-center gap-1">
                <span>Tanya Ketersediaan di Chat</span> &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Room 1 -->
            <div class="bg-[#FBF8F1] border border-[#E7DDC5] rounded-3xl overflow-hidden shadow-xs hover:shadow-md transition">
                <div class="h-64 bg-stone-800 relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=800&q=80" alt="Deluxe Room" class="w-full h-full object-cover opacity-90 hover:scale-105 transition duration-500">
                    <span class="absolute top-4 right-4 bg-[#571724] text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-sm">
                        Mulai IDR 1.250.000++ / malam
                    </span>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <h3 class="font-serif text-xl font-bold text-[#3B121C]">Deluxe King / Twin Room (36 m²)</h3>
                        <p class="text-xs text-stone-500 mt-1">Pemandangan Kota • Tempat Tidur King Koil • Walk-in Rain Shower</p>
                    </div>
                    <p class="text-xs text-stone-600 leading-relaxed">
                        Dirancang untuk kenyamanan istirahat maksimal, dilengkapi Smart TV 55", koneksi Wi-Fi berkecepatan tinggi, dan complimentary amenities artisanal.
                    </p>
                    <a href="{{ route('chat') }}" class="block text-center py-2.5 rounded-xl bg-[#571724] text-white text-xs font-semibold hover:bg-[#450F1B] transition">
                        Pesan Kamar Ini via Chat
                    </a>
                </div>
            </div>

            <!-- Room 2 -->
            <div class="bg-[#FBF8F1] border border-[#E7DDC5] rounded-3xl overflow-hidden shadow-xs hover:shadow-md transition">
                <div class="h-64 bg-stone-800 relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1591088398332-8a7791972843?auto=format&fit=crop&w=800&q=80" alt="Executive Club Suite" class="w-full h-full object-cover opacity-90 hover:scale-105 transition duration-500">
                    <span class="absolute top-4 right-4 bg-[#571724] text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-sm">
                        Mulai IDR 2.450.000++ / malam
                    </span>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <h3 class="font-serif text-xl font-bold text-[#3B121C]">Executive Club Suite (58 m²)</h3>
                        <p class="text-xs text-stone-500 mt-1">Akses Club Lounge Lt. 21 • Bathtub Marmer • Mesin Kopi Nespresso</p>
                    </div>
                    <p class="text-xs text-stone-600 leading-relaxed">
                        Kemewahan tanpa kompromi dengan sajian Evening Cocktails & Canapés gratis di Club Lounge, ruang tamu terpisah, dan layanan personal concierge prioritas.
                    </p>
                    <a href="{{ route('chat') }}" class="block text-center py-2.5 rounded-xl bg-[#571724] text-white text-xs font-semibold hover:bg-[#450F1B] transition">
                        Pesan Suite Ini via Chat
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Fasilitas & Dining Section -->
    <section id="fasilitas" class="scroll-mt-24 py-16 bg-[#F6F0E2] border-t border-[#E8DEC7] px-4 sm:px-8">
        <div class="max-w-7xl mx-auto space-y-12">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <div class="space-y-3 max-w-2xl">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-[#7C2436]">KULINER &amp; RELAKSASI EKSKLUSIF</span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#3B121C]">
                        Fasilitas &amp; <span class="italic font-normal text-[#6E1C2E]">Fine Dining</span>
                    </h2>
                    <p class="text-xs sm:text-sm text-stone-600 leading-relaxed">
                        Nikmati pengalaman kuliner kelas dunia, perawatan spa holistik, hingga layanan antar-jemput privat. Seluruh pemesanan dapat dilakukan instan melalui Concierge Chat dengan tagihan langsung masuk ke <strong>Folio Kamar</strong> Anda.
                    </p>
                </div>
                <a href="{{ route('chat') }}" class="inline-flex items-center gap-2.5 px-5 py-3 rounded-2xl bg-[#571724] text-white text-xs font-bold hover:bg-[#440F1B] shadow-md transition shrink-0">
                    <svg class="w-4 h-4 text-amber-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                    </svg>
                    <span>Pesan Layanan via Concierge Chat</span>
                </a>
            </div>

            <!-- 1. The Verandah Restaurant -->
            <div class="bg-[#FBF8F1] border border-[#E5DAC4] rounded-3xl overflow-hidden shadow-sm grid grid-cols-1 lg:grid-cols-12">
                <div class="lg:col-span-5 h-64 lg:h-auto bg-stone-900 relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=900&q=80" alt="The Verandah Restaurant" class="w-full h-full object-cover opacity-90">
                    <span class="absolute top-4 left-4 px-3 py-1 rounded-full bg-[#3B0A14]/90 text-amber-200 text-[11px] font-bold border border-amber-300/30">
                        Lantai Lobby • 06:00 – 23:00 WIB
                    </span>
                </div>
                <div class="lg:col-span-7 p-6 sm:p-8 flex flex-col justify-between space-y-6">
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-2xl bg-[#3B0A14] text-amber-200 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-serif text-2xl font-bold text-[#3B121C]">The Verandah Restaurant</h3>
                                <p class="text-xs text-stone-500">All-Day Fine Dining &amp; In-Room Artisanal Gastronomy</p>
                            </div>
                        </div>

                        <p class="text-xs sm:text-sm text-stone-600 leading-relaxed">
                            Menyajikan perpaduan cita rasa Nusantara modern dan hidangan kontinental premium yang diracik oleh Executive Chef kami menggunakan bahan organik pilihan.
                        </p>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
                            <div class="bg-[#FAF5E8] border border-[#E5DAC4] rounded-2xl p-3.5">
                                <p class="text-xs font-bold text-[#3B121C]">Aegora Truffle Nasi Goreng</p>
                                <p class="text-[11px] text-stone-500 mt-0.5">Wagyu skewer, telur omega, acar</p>
                                <p class="text-xs font-bold text-[#571724] mt-2">IDR 185.000++</p>
                            </div>
                            <div class="bg-[#FAF5E8] border border-[#E5DAC4] rounded-2xl p-3.5">
                                <p class="text-xs font-bold text-[#3B121C]">Wagyu Ribeye MB7+</p>
                                <p class="text-[11px] text-stone-500 mt-0.5">Truffle mash, red wine jus</p>
                                <p class="text-xs font-bold text-[#571724] mt-2">IDR 640.000++</p>
                            </div>
                            <div class="bg-[#FAF5E8] border border-[#E5DAC4] rounded-2xl p-3.5">
                                <p class="text-xs font-bold text-[#3B121C]">Artisanal High Tea Set</p>
                                <p class="text-[11px] text-stone-500 mt-0.5">Scones, pastry, TWG selection</p>
                                <p class="text-xs font-bold text-[#571724] mt-2">IDR 290.000++</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-[#EFE5D3]">
                        <span class="text-[11px] font-semibold text-emerald-700 flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Tagihan otomatis masuk ke Folio Kamar
                        </span>
                        <a href="{{ route('chat') }}?prompt={{ urlencode('Saya ingin memesan makanan dari The Verandah Restaurant ke kamar saya') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#571724] text-white text-xs font-bold hover:bg-[#440F1B] transition shadow-xs">
                            <span>Pesan Menu ke Kamar</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- 2. Aegora Spa & Wellness -->
            <div class="bg-[#FBF8F1] border border-[#E5DAC4] rounded-3xl overflow-hidden shadow-sm grid grid-cols-1 lg:grid-cols-12">
                <div class="lg:col-span-5 h-64 lg:h-auto bg-stone-900 relative overflow-hidden lg:order-2">
                    <img src="https://images.unsplash.com/photo-1544161515-4ab6ce6db874?auto=format&fit=crop&w=900&q=80" alt="Aegora Spa & Wellness" class="w-full h-full object-cover opacity-90">
                    <span class="absolute top-4 right-4 px-3 py-1 rounded-full bg-[#3B0A14]/90 text-amber-200 text-[11px] font-bold border border-amber-300/30">
                        Lantai 5 • 09:00 – 22:00 WIB
                    </span>
                </div>
                <div class="lg:col-span-7 p-6 sm:p-8 flex flex-col justify-between space-y-6 lg:order-1">
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-2xl bg-[#3B0A14] text-amber-200 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-serif text-2xl font-bold text-[#3B121C]">Aegora Spa &amp; Wellness</h3>
                                <p class="text-xs text-stone-500">Holistic Relaxation, Aromatherapy &amp; Private Treatment Suites</p>
                            </div>
                        </div>

                        <p class="text-xs sm:text-sm text-stone-600 leading-relaxed">
                            Pulihkan energi Anda dengan terapi pijat tradisional Nusantara, minyak esensial organik, serta ruang perawatan privat yang tenang dan eksklusif.
                        </p>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
                            <div class="bg-[#FAF5E8] border border-[#E5DAC4] rounded-2xl p-3.5">
                                <p class="text-xs font-bold text-[#3B121C]">Royal Balinese Massage</p>
                                <p class="text-[11px] text-stone-500 mt-0.5">Durasi 90 Menit • Full Body</p>
                                <p class="text-xs font-bold text-[#571724] mt-2">IDR 750.000++</p>
                            </div>
                            <div class="bg-[#FAF5E8] border border-[#E5DAC4] rounded-2xl p-3.5">
                                <p class="text-xs font-bold text-[#3B121C]">Javanese Lulur Ritual</p>
                                <p class="text-[11px] text-stone-500 mt-0.5">Durasi 120 Menit • Scrub &amp; Bath</p>
                                <p class="text-xs font-bold text-[#571724] mt-2">IDR 950.000++</p>
                            </div>
                            <div class="bg-[#FAF5E8] border border-[#E5DAC4] rounded-2xl p-3.5">
                                <p class="text-xs font-bold text-[#3B121C]">Couples Serenity Retreat</p>
                                <p class="text-[11px] text-stone-500 mt-0.5">Durasi 90 Menit • 2 Tamu</p>
                                <p class="text-xs font-bold text-[#571724] mt-2">IDR 1.450.000++</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-[#EFE5D3]">
                        <span class="text-[11px] font-semibold text-emerald-700 flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Konfirmasi jadwal langsung &amp; Folio Billing
                        </span>
                        <a href="{{ route('chat') }}?prompt={{ urlencode('Saya ingin reservasi jadwal Aegora Spa Royal Balinese Massage') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#571724] text-white text-xs font-bold hover:bg-[#440F1B] transition shadow-xs">
                            <span>Reservasi Jadwal Spa</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- 3. Infinity Pool & Private Airport Transfer Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-[#FBF8F1] border border-[#E5DAC4] rounded-3xl overflow-hidden shadow-sm flex flex-col justify-between">
                    <div class="h-56 bg-stone-900 relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1582719508461-905c673771fd?auto=format&fit=crop&w=800&q=80" alt="Infinity Pool & Lounge" class="w-full h-full object-cover opacity-90">
                        <span class="absolute top-4 right-4 px-3 py-1 rounded-full bg-[#3B0A14]/90 text-amber-200 text-[11px] font-bold">Lantai 3 • 06:00 – 21:00 WIB</span>
                    </div>
                    <div class="p-6 space-y-4 flex-1 flex flex-col justify-between">
                        <div class="space-y-2">
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-xl bg-[#3B0A14] text-amber-200 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                                    </svg>
                                </div>
                                <h3 class="font-serif text-xl font-bold text-[#3B121C]">Infinity Pool &amp; Sky Lounge</h3>
                            </div>
                            <p class="text-xs text-stone-600 leading-relaxed">
                                Kolam renang air hangat berpemandangan cakrawala kota dengan cabana privat, handuk dingin gratis, serta sajian signature mocktails langsung dari Poolside Bar.
                            </p>
                        </div>
                        <a href="{{ route('chat') }}?prompt={{ urlencode('Saya ingin memesan cabana atau minuman di Infinity Pool & Lounge') }}" class="block text-center py-2.5 rounded-xl bg-[#571724] text-white text-xs font-bold hover:bg-[#440F1B] transition">
                            Reservasi Cabana Poolside &rarr;
                        </a>
                    </div>
                </div>

                <div class="bg-[#FBF8F1] border border-[#E5DAC4] rounded-3xl overflow-hidden shadow-sm flex flex-col justify-between">
                    <div class="h-56 bg-stone-900 relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=800&q=80" alt="Private Airport Transfer" class="w-full h-full object-cover opacity-90">
                        <span class="absolute top-4 right-4 px-3 py-1 rounded-full bg-[#3B0A14]/90 text-amber-200 text-[11px] font-bold">24/7 VIP Meet &amp; Greet</span>
                    </div>
                    <div class="p-6 space-y-4 flex-1 flex flex-col justify-between">
                        <div class="space-y-2">
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-xl bg-[#3B0A14] text-amber-200 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                    </svg>
                                </div>
                                <h3 class="font-serif text-xl font-bold text-[#3B121C]">Private Airport Transfer</h3>
                            </div>
                            <p class="text-xs text-stone-600 leading-relaxed">
                                Penjemputan dan pengantaran bandara menggunakan armada Executive Sedan atau Luxury MPV, dilengkapi pengemudi profesional, Wi-Fi kabin, dan cold towel.
                            </p>
                        </div>
                        <a href="{{ route('chat') }}?prompt={{ urlencode('Saya ingin memesan Private Airport Transfer dari/ke bandara') }}" class="block text-center py-2.5 rounded-xl bg-[#571724] text-white text-xs font-bold hover:bg-[#440F1B] transition">
                            Jadwalkan Penjemputan Bandara &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('components.public-footer')

</body>
</html>
