<x-layouts.app :title="__('Notifikasi')">

    <!-- BACKGROUND IMAGE -->
    <div class="fixed inset-0 z-0 bg-cover bg-center"
        style="background-image: url('{{ asset('images/bg-1.png') }}')">
    </div>

    <!-- DARK OVERLAY -->
    <div class="fixed inset-0 z-0 bg-black/20"></div>

    <!-- MAIN CONTENT -->
    <div class="flex-1 flex flex-col gap-6 rounded-xl relative z-10">

        <!-- HEADER -->
        <div class="flex items-center justify-between">
            <div class="bg-white/90 backdrop-blur-md rounded-xl px-6 py-4 shadow-sm">
                <h2 class="text-xl font-bold text-gray-900">
                    Notifikasi
                </h2>
            </div>
        </div>

        <!-- NAVBAR TAB -->
        <div class="bg-white rounded-xl p-2 flex gap-2 w-fit shadow-sm">
            <button
                id="tabNew"
                onclick="showNewNotif()"
                class="px-6 py-2 rounded-lg text-sm font-semibold
                       bg-green-700 text-white transition">
                Notifikasi Baru
            </button>

            <button
                id="tabHistory"
                onclick="showHistoryNotif()"
                class="px-6 py-2 rounded-lg text-sm font-semibold
                       text-gray-700 hover:bg-green-100 transition">
                Sudah Dilihat
            </button>
        </div>

        <!-- CONTENT -->
        <div class="bg-white rounded-xl p-6 shadow-sm">

            <!-- NOTIFIKASI BARU -->
            <div id="newNotif" class="space-y-4">

                <div class="border-l-4 border-green-600 bg-green-50 p-4 rounded-xl flex gap-4">
                    <div class="text-green-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11
                                   a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341
                                   C7.67 6.165 6 8.388 6 11v3.159
                                   c0 .538-.214 1.055-.595 1.436L4 17h5m6 0
                                   v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                    </div>

                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-800">
                            Pesanan Sedang Diproses
                        </h3>
                        <p class="text-sm text-gray-600">
                            Pesanan #WMG-001 sedang disiapkan oleh dapur.
                        </p>
                        <p class="text-xs text-gray-400 mt-1">
                            2 menit yang lalu
                        </p>
                    </div>
                </div>

                <div class="border-l-4 border-yellow-500 bg-yellow-50 p-4 rounded-xl flex gap-4">
                    <div class="text-yellow-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0
                                   9 9 0 0118 0z" />
                        </svg>
                    </div>

                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-800">
                            Menunggu Konfirmasi
                        </h3>
                        <p class="text-sm text-gray-600">
                            Pesanan #WMG-002 menunggu konfirmasi pembayaran.
                        </p>
                        <p class="text-xs text-gray-400 mt-1">
                            10 menit yang lalu
                        </p>
                    </div>
                </div>

            </div>

            <!-- RIWAYAT NOTIFIKASI -->
            <div id="historyNotif" class="space-y-4 hidden">

                <div class="border rounded-xl p-4 flex gap-4 opacity-80">
                    <div class="text-gray-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M5 13l4 4L19 7" />
                        </svg>
                    </div>

                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-800">
                            Pesanan Selesai
                        </h3>
                        <p class="text-sm text-gray-600">
                            Pesanan #WMG-0008 telah selesai. Terima kasih!
                        </p>
                        <p class="text-xs text-gray-400 mt-1">
                            22 Des 2025
                        </p>
                    </div>
                </div>

                <div class="border rounded-xl p-4 flex gap-4 opacity-80">
                    <div class="text-gray-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 9v2m0 4h.01M12 3C7.03 3 3 7.03 3 12
                                   s4.03 9 9 9 9-4.03 9-9-4.03-9-9-9z" />
                        </svg>
                    </div>

                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-800">
                            Promo Berakhir
                        </h3>
                        <p class="text-sm text-gray-600">
                            Promo diskon 30% telah berakhir.
                        </p>
                        <p class="text-xs text-gray-400 mt-1">
                            21 Des 2025
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <!-- SCRIPT TAB -->
    <script>
        function showNewNotif() {
            document.getElementById('newNotif').classList.remove('hidden');
            document.getElementById('historyNotif').classList.add('hidden');

            document.getElementById('tabNew').classList.add('bg-green-700', 'text-white');
            document.getElementById('tabNew').classList.remove('text-gray-700');

            document.getElementById('tabHistory').classList.remove('bg-green-700', 'text-white');
            document.getElementById('tabHistory').classList.add('text-gray-700');
        }

        function showHistoryNotif() {
            document.getElementById('historyNotif').classList.remove('hidden');
            document.getElementById('newNotif').classList.add('hidden');

            document.getElementById('tabHistory').classList.add('bg-green-700', 'text-white');
            document.getElementById('tabHistory').classList.remove('text-gray-700');

            document.getElementById('tabNew').classList.remove('bg-green-700', 'text-white');
            document.getElementById('tabNew').classList.add('text-gray-700');
        }
    </script>

</x-layouts.app>
