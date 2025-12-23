<x-layouts.app :title="__('Dashboard')">

    <!-- BACKGROUND IMAGE -->
    <div class="fixed inset-0 z-0 bg-cover bg-center"
        style="background-image: url('{{ asset('images/bg-1.png') }}')">
    </div>

    <!-- DARK OVERLAY -->
    <div class="fixed inset-0 z-0 bg-black/20"></div>

    <main class="relative z-10">
        <div class="flex flex-col gap-8 w-full">

            <!-- TITLE CARD -->
            <div class="bg-green-50/90 border border-green-200
                        backdrop-blur-md rounded-xl px-6 py-4 shadow-sm w-fit">
                <h2 class="text-lg font-bold text-green-900">
                    Hallo, Nursafitra 👋
                </h2>
            </div>

            <!-- PROMO -->
            <section class="relative overflow-hidden rounded-xl
                            bg-gradient-to-r from-green-800 to-green-600
                            text-white px-10 py-14 min-h-[240px] flex items-center">
                <div class="relative z-20 max-w-xl">
                    <p class="text-sm mb-3 opacity-90">Promo Spesial Hari Ini</p>
                    <h1 class="text-4xl font-bold mb-4 leading-tight">
                        Diskon 30% <br> Menu Pilihan
                    </h1>
                    <p class="text-lg mb-6 text-white/90">
                        Nikmati diskon spesial menu favoritmu.
                    </p>
                    <button class="bg-green-900 hover:bg-green-950 transition
                                   px-6 py-3 rounded-full font-semibold">
                        Pesan Sekarang
                    </button>
                </div>

                <img src="{{ asset('images/ayam_geprek.png') }}"
                     class="absolute right-0 top-0 h-full w-[45%]
                            object-cover hidden md:block">
            </section>

            <!-- REKOMENDASI -->
            <section class="bg-gray-100 border border-gray-400 rounded-2xl p-6">
                <h3 class="text-lg font-semibold text-green-800 mb-4">
                    Rekomendasi Untukmu
                </h3>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-6">

                    <!-- CARD ITEM -->
                    <div class="border border-gray-200 rounded-xl overflow-hidden
                                bg-white hover:bg-green-50/60
                                hover:shadow-lg transition flex flex-col h-48">
                        <div class="h-[70%]">
                            <img src="{{ asset('images/ayam_geprek.png') }}"
                                 class="w-full h-full object-contain">
                        </div>
                        <div class="border-t border-gray-200/60"></div>
                        <div class="h-[30%] flex items-center justify-between px-4 py-3">
                            <div>
                                <h3 class="font-semibold text-sm text-green-800">
                                    Ayam Geprek
                                </h3>
                                <p class="text-green-700 text-sm">Rp 12.000</p>
                            </div>
                        </div>
                    </div>

                    <div class="border border-gray-200 rounded-xl overflow-hidden
                                bg-white hover:bg-green-50/60
                                hover:shadow-lg transition flex flex-col h-48">
                        <div class="h-[70%]">
                            <img src="{{ asset('images/ayam_bakar.png') }}"
                                 class="w-full h-full object-contain">
                        </div>
                        <div class="border-t border-gray-200/60"></div>
                        <div class="h-[30%] flex items-center justify-between px-4 py-3">
                            <div>
                                <h3 class="font-semibold text-sm text-green-800">
                                    Ayam Bakar
                                </h3>
                                <p class="text-green-700 text-sm">Rp 12.000</p>
                            </div>
                        </div>
                    </div>

                    <div class="border border-gray-200 rounded-xl overflow-hidden
                                bg-white hover:bg-green-50/60
                                hover:shadow-lg transition flex flex-col h-48">
                        <div class="h-[70%]">
                            <img src="{{ asset('images/tempe_goreng.png') }}"
                                 class="w-full h-full object-contain">
                        </div>
                        <div class="border-t border-gray-200/60"></div>
                        <div class="h-[30%] flex items-center justify-between px-4 py-3">
                            <div>
                                <h3 class="font-semibold text-sm text-green-800">
                                    Tempe Goreng
                                </h3>
                                <p class="text-green-700 text-sm">Rp 5.000</p>
                            </div>
                        </div>
                    </div>

                    <div class="border border-gray-200 rounded-xl overflow-hidden
                                bg-white hover:bg-green-50/60
                                hover:shadow-lg transition flex flex-col h-48">
                        <div class="h-[70%]">
                            <img src="{{ asset('images/es-teh.jpg') }}"
                                 class="w-full h-full object-contain">
                        </div>
                        <div class="border-t border-gray-200/60"></div>
                        <div class="h-[30%] flex items-center justify-between px-4 py-3">
                            <div>
                                <h3 class="font-semibold text-sm text-green-800">
                                    Es Teh
                                </h3>
                                <p class="text-green-700 text-sm">Rp 5.000</p>
                            </div>
                        </div>
                    </div>

                </div>
            </section>

            <!-- PESANAN TERAKHIR -->
            <section class="bg-gray-100 border border-gray-200 rounded-2xl p-6">
                <h3 class="text-lg font-semibold text-green-800 mb-4">
                    Pesanan Terakhir
                </h3>

                <div class="divide-y divide-gray-200">

                    <div class="flex justify-between items-center py-3">
                        <div>
                            <p class="font-medium text-green-900">
                                Ayam Geprek + Es Teh
                            </p>
                            <p class="text-sm text-green-700">
                                2 item · Rp 29.000
                            </p>
                        </div>
                        <span class="text-sm text-green-600">
                            21 Des 2025
                        </span>
                    </div>

                    <div class="flex justify-between items-center py-3">
                        <div>
                            <p class="font-medium text-green-900">
                                Ayam Bakar
                            </p>
                            <p class="text-sm text-green-700">
                                1 item · Rp 12.000
                            </p>
                        </div>
                        <span class="text-sm text-green-600">
                            20 Des 2025
                        </span>
                    </div>

                    <div class="flex justify-between items-center py-3">
                        <div>
                            <p class="font-medium text-green-900">
                                Tempe Goreng + Es Teh
                            </p>
                            <p class="text-sm text-green-700">
                                2 item · Rp 10.000
                            </p>
                        </div>
                        <span class="text-sm text-green-600">
                            18 Des 2025
                        </span>
                    </div>

                    <div class="flex justify-between items-center py-3">
                        <div>
                            <p class="font-medium text-green-900">
                                Ayam Geprek
                            </p>
                            <p class="text-sm text-green-700">
                                1 item · Rp 12.000
                            </p>
                        </div>
                        <span class="text-sm text-green-600">
                            15 Des 2025
                        </span>
                    </div>

                </div>
            </section>

        </div>
    </main>
</x-layouts.app>
