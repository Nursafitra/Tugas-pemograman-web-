<x-layouts.app :title="__('Warung Makan Gorontalo')">

        <!-- BACKGROUND IMAGE -->
        <div class="fixed inset-0 z-0 bg-cover bg-center"
            style="background-image: url('{{ asset('images/bg-1.png') }}')">
        </div>

        <!-- DARK OVERLAY -->
        <div class="fixed inset-0 z-0 bg-black/20"></div>

        <!-- MAIN CONTENT -->
        <div class="flex-1 flex flex-col gap-6 rounded-xl relative z-10">

            <!-- HEADER -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <!-- TITLE CARD -->
            <div class="bg-white/90 backdrop-blur-md rounded-xl px-6 py-4 shadow-sm w-fit">
                <h2 class="text-1xl font-bold text-gray-900">
                    Mau makan apa hari ini?
                </h2>
            </div>

                <!-- SEARCH + CART -->
                <div class="flex items-center gap-4">

                    <!-- SEARCH -->
                    <div
                        class="flex items-center border border-gray-300 rounded-full
                               px-5 py-2 w-72 bg-white
                               focus-within:ring-2 focus-within:ring-green-300">

                        <svg class="w-5 h-5 text-gray-500 mr-3"
                            fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 21l-4.35-4.35m1.35-5.65a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>

                        <input type="text"
                            placeholder="Cari menu..."
                            class="outline-none bg-transparent w-full text-sm
                                   placeholder-gray-400 text-gray-800">
                    </div>

                    <!-- CART -->
                    <div class="relative">
                        <button
                            class="border border-gray-300 text-gray-700
                                   p-3 rounded-full bg-white
                                   hover:bg-green-700 hover:text-white transition">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-6 h-6" fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.5 6h13M7 13L5.4 5M16 19a1 1 0 11-2 0 1 1 0 012 0zM9 19a1 1 0 11-2 0 1 1 0 012 0z" />
                            </svg>
                        </button>

                        <span
                            class="absolute -top-1 -right-1 bg-red-500 text-white text-xs
                                   w-5 h-5 rounded-full flex items-center justify-center">
                            0
                        </span>
                    </div>

                </div>
            </div>

            <!-- HERO / PROMO -->
            <section
                class="relative overflow-hidden rounded-xl bg-gradient-to-r from-green-800 to-green-600 text-white
                       px-10 py-14 min-h-[260px] flex items-center">

                <div class="relative z-20 max-w-xl">
                    <p class="text-sm mb-3 opacity-90">
                        Promo Spesial Hari Ini
                    </p>

                    <h1 class="text-4xl font-bold mb-4 leading-tight">
                        Diskon 30% <br>
                        Menu Pilihan
                    </h1>

                    <p class="text-lg mb-6 text-white/90">
                        Nikmati diskon spesial untuk menu favoritmu.
                        Pesan sekarang sebelum kehabisan!
                    </p>

                    <button
                        class="bg-green-900 hover:bg-green-950 transition
                               px-6 py-3 rounded-full font-semibold">
                        Pesan Sekarang
                    </button>
                </div>

                <img
                    src="{{ asset('images/ayam_geprek.png') }}"
                    alt="Promo"
                    class="absolute right-0 top-0 h-full w-[50%]
                           object-cover z-10 hidden md:block">

                <div
                    class="absolute top-8 right-8 bg-[#8BC34A] text-green-900
                           w-20 h-20 rounded-full flex items-center justify-center
                           font-bold text-center shadow-md z-30 hidden md:flex">
                    Diskon<br>30%
                </div>
            </section>

            <!-- CATEGORY -->
            <div class="flex items-center gap-4">
                <button
                    class="px-6 py-2 rounded-full border border-gray-300
                           text-gray-700 text-sm font-medium bg-white
                           hover:bg-green-700 hover:text-white transition">
                    All
                </button>

                <button
                    class="px-6 py-2 rounded-full border border-gray-300
                           text-gray-700 text-sm font-medium bg-white
                           hover:bg-green-700 hover:text-white transition">
                    Makanan
                </button>

                <button
                    class="px-6 py-2 rounded-full border border-gray-300
                           text-gray-700 text-sm font-medium bg-white
                           hover:bg-green-700 hover:text-white transition">
                    Minuman
                </button>
            </div>

            <!-- MENU GRID -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">

                <!-- CARD TEMPLATE -->
                @php
                    $menus = [
                        ['img'=>'tempe_goreng.png','name'=>'Tempe Goreng','price'=>'Rp 5.000'],
                        ['img'=>'ayam_geprek.png','name'=>'Ayam Geprek','price'=>'Rp 12.000'],
                        ['img'=>'ayam_bakar.png','name'=>'Ayam Bakar','price'=>'Rp 12.000'],
                        ['img'=>'ayam_kecap.png','name'=>'Ayam Kecap','price'=>'Rp 15.000'],
                        ['img'=>'kopi.jpg','name'=>'Kopi Panas','price'=>'Rp 10.000'],
                        ['img'=>'es-teh.jpg','name'=>'Es Teh','price'=>'Rp 10.000'],
                        ['img'=>'es-jeruk.png','name'=>'Es Jeruk','price'=>'Rp 10.000'],
                        ['img'=>'tahu.png','name'=>'Tahu Goreng','price'=>'Rp 5.000'],
                        ['img'=>'aqua.png','name'=>'Aqua','price'=>'Rp 5.000'],
                        ['img'=>'ikan bakar.jpg','name'=>'Ikan bakar','price'=>'Rp 15.000'],
                    ];
                @endphp

                @foreach ($menus as $menu)
                <div class="border border-gray-200 rounded-xl overflow-hidden
                            bg-white hover:shadow-lg transition flex flex-col">

                    <!-- 70% IMAGE -->
                    <div class="h-[70%]">
                        <img src="{{ asset('images/' . $menu['img']) }}"
                            class="w-full h-full object-cover">
                    </div>

                    <!-- DIVIDER -->
                    <div class="border-t border-gray-200"></div>

                    <!-- 30% INFO -->
                    <div class="h-[30%] flex items-center justify-between px-4 py-3">

                        <!-- LEFT TEXT -->
                        <div>
                            <h3 class="font-semibold text-sm text-gray-800 leading-tight">
                                {{ $menu['name'] }}
                            </h3>
                            <p class="text-green-700 text-sm">
                                {{ $menu['price'] }}
                            </p>
                        </div>

                        <!-- RIGHT BUTTON -->
                        <button
                            class="bg-green-700 hover:bg-green-800
                                text-white w-9 h-9 rounded-md
                                flex items-center justify-center
                                font-bold text-lg">
                            +
                        </button>

                    </div>
                </div>
                @endforeach

            </div>


        </div>
    </div>
</x-layouts.app>
