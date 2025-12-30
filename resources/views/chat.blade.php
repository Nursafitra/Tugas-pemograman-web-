<x-layouts.app :title="__('Chat')">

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
                    Customer Service
                </h2>
            </div>
        </div>

        <!-- CHAT CONTAINER -->
        <div class="bg-white rounded-xl shadow-sm flex flex-col h-[70vh]">

            <!-- CHAT HEADER -->
            <div class="border-b p-4 flex items-center gap-3">
                <div
                    class="w-10 h-10 rounded-full bg-green-700
                           flex items-center justify-center text-white font-bold">
                    W
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800">
                        Warung Makan Gorontalo
                    </h3>
                    <p class="text-xs text-green-600">
                        Online
                    </p>
                </div>
            </div>

            <!-- CHAT BODY -->
            <div
                id="chatBody"
                class="flex-1 p-6 space-y-4 overflow-y-auto bg-gray-50">

                <!-- ADMIN MESSAGE -->
                <div class="flex items-start gap-3">
                    <div
                        class="w-8 h-8 rounded-full bg-green-700
                               flex items-center justify-center text-white text-xs font-bold">
                        WM
                    </div>

                    <div class="bg-white border rounded-xl p-4 max-w-[70%]">
                        <p class="text-sm text-gray-700">
                            Halo 👋 Selamat datang di Warung Makan Gorontalo.
                            Ada yang bisa kami bantu?
                        </p>
                        <span class="text-xs text-gray-400 mt-1 block">
                            09:00
                        </span>
                    </div>
                </div>

                <!-- USER MESSAGE -->
                <div class="flex items-start gap-3 justify-end">
                    <div class="bg-green-700 text-white rounded-xl p-4 max-w-[70%]">
                        <p class="text-sm">
                            Halo, pesanan saya sedang diproses ya?
                        </p>
                        <span class="text-xs text-green-200 mt-1 block text-right">
                            09:02
                        </span>
                    </div>
                </div>

                <!-- ADMIN MESSAGE -->
                <div class="flex items-start gap-3">
                    <div
                        class="w-8 h-8 rounded-full bg-green-700
                               flex items-center justify-center text-white text-xs font-bold">
                        WM
                    </div>

                    <div class="bg-white border rounded-xl p-4 max-w-[70%]">
                        <p class="text-sm text-gray-700">
                            Betul 😊 Pesanan Anda sedang kami siapkan,
                            estimasi sekitar 10 menit lagi.
                        </p>
                        <span class="text-xs text-gray-400 mt-1 block">
                            09:03
                        </span>
                    </div>
                </div>

            </div>

            <!-- CHAT INPUT -->
            <div class="border-t p-4 flex items-center gap-3">

                <input
                    id="chatInput"
                    type="text"
                    placeholder="Ketik pesan..."
                    class="flex-1 border rounded-full px-5 py-2 text-sm
                           outline-none focus:ring-2 focus:ring-green-300">

                <button
                    onclick="sendMessage()"
                    class="bg-green-700 hover:bg-green-800 transition
                           text-white px-6 py-2 rounded-full text-sm font-semibold">
                    Kirim
                </button>
            </div>

        </div>
    </div>

    <!-- SCRIPT CHAT -->
    <script>
        function sendMessage() {
            const input = document.getElementById('chatInput');
            const message = input.value.trim();
            if (!message) return;

            const chatBody = document.getElementById('chatBody');

            const wrapper = document.createElement('div');
            wrapper.className = 'flex items-start gap-3 justify-end';

            wrapper.innerHTML = `
                <div class="bg-green-700 text-white rounded-xl p-4 max-w-[70%]">
                    <p class="text-sm">${message}</p>
                    <span class="text-xs text-green-200 mt-1 block text-right">
                        ${new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}
                    </span>
                </div>
            `;

            chatBody.appendChild(wrapper);
            chatBody.scrollTop = chatBody.scrollHeight;
            input.value = '';
        }
    </script>

</x-layouts.app>
