<x-layouts.app :title="__('Status Pesanan')">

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
                    Status Pesanan
                </h2>
            </div>
        </div>

        <!-- NAVBAR TAB -->
        <div class="bg-white rounded-xl p-2 flex gap-2 w-fit shadow-sm">
            <button
                id="tabActive"
                onclick="showActive()"
                class="px-6 py-2 rounded-lg text-sm font-semibold
                       bg-green-700 text-white transition">
                Pesanan Aktif
            </button>

            <button
                id="tabHistory"
                onclick="showHistory()"
                class="px-6 py-2 rounded-lg text-sm font-semibold
                       text-gray-700 hover:bg-green-100 transition">
                Riwayat Pesanan
            </button>
        </div>

        <!-- CONTENT -->
        <div class="bg-white rounded-xl p-6 shadow-sm">

            <!-- PESANAN AKTIF -->
            <div id="activeOrder" class="space-y-4">

                <!-- CARD -->
                <div class="border rounded-xl p-4 flex items-center justify-between">
                    <div>
                        <h3 class="font-semibold text-gray-800">
                            Ayam Geprek + Es Teh
                        </h3>
                        <p class="text-sm text-gray-500">
                            Order #WMG-001
                        </p>
                    </div>

                    <div class="text-right">
                        <p class="text-sm font-semibold text-green-700">
                            Sedang Diproses
                        </p>
                        <p class="text-xs text-gray-400">
                            Estimasi 10 menit
                        </p>
                    </div>
                </div>

                <div class="border rounded-xl p-4 flex items-center justify-between">
                    <div>
                        <h3 class="font-semibold text-gray-800">
                            Nasi Goreng Spesial
                        </h3>
                        <p class="text-sm text-gray-500">
                            Order #WMG-002
                        </p>
                    </div>

                    <div class="text-right">
                        <p class="text-sm font-semibold text-yellow-600">
                            Menunggu Konfirmasi
                        </p>
                        <p class="text-xs text-gray-400">
                            Baru saja dibuat
                        </p>
                    </div>
                </div>

            </div>

            <!-- RIWAYAT PESANAN -->
            <div id="historyOrder" class="space-y-4 hidden">

                <div class="border rounded-xl p-4 flex items-center justify-between opacity-80">
                    <div>
                        <h3 class="font-semibold text-gray-800">
                            Ayam Bakar
                        </h3>
                        <p class="text-sm text-gray-500">
                            Order #WMG-0008
                        </p>
                    </div>

                    <div class="text-right">
                        <p class="text-sm font-semibold text-gray-600">
                            Selesai
                        </p>
                        <p class="text-xs text-gray-400">
                            22 Des 2025
                        </p>
                    </div>
                </div>

                <div class="border rounded-xl p-4 flex items-center justify-between opacity-80">
                    <div>
                        <h3 class="font-semibold text-gray-800">
                            Tempe Goreng + Teh Manis
                        </h3>
                        <p class="text-sm text-gray-500">
                            Order #WMG-0007
                        </p>
                    </div>

                    <div class="text-right">
                        <p class="text-sm font-semibold text-gray-600">
                            Selesai
                        </p>
                        <p class="text-xs text-gray-400">
                            21 Des 2025
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <!-- SCRIPT TAB -->
    <script>
        function showActive() {
            document.getElementById('activeOrder').classList.remove('hidden');
            document.getElementById('historyOrder').classList.add('hidden');

            document.getElementById('tabActive').classList.add('bg-green-700', 'text-white');
            document.getElementById('tabActive').classList.remove('text-gray-700');

            document.getElementById('tabHistory').classList.remove('bg-green-700', 'text-white');
            document.getElementById('tabHistory').classList.add('text-gray-700');
        }

        function showHistory() {
            document.getElementById('historyOrder').classList.remove('hidden');
            document.getElementById('activeOrder').classList.add('hidden');

            document.getElementById('tabHistory').classList.add('bg-green-700', 'text-white');
            document.getElementById('tabHistory').classList.remove('text-gray-700');

            document.getElementById('tabActive').classList.remove('bg-green-700', 'text-white');
            document.getElementById('tabActive').classList.add('text-gray-700');
        }
    </script>

</x-layouts.app>
