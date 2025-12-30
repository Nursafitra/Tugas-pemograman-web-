<div id="menuModal"
     class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">

    <div class="bg-white rounded-xl w-full max-w-3xl mx-4 overflow-hidden
                animate-scale flex">

        <!-- 70% IMAGE -->
        <div class="w-[70%] bg-gray-50 flex items-center justify-center">
            <img id="modalImg"
                 class="w-full h-full max-h-[420px] object-contain">
        </div>

        <!-- 30% DETAIL (GREEN) -->
        <div class="w-[30%] bg-green-700 p-6 flex flex-col justify-between text-white">

            <!-- INFO -->
            <div>
                <h2 id="modalName" class="text-xl font-bold"></h2>
                <p id="modalPrice" class="text-green-200 font-semibold mt-1"></p>
                <p id="modalDesc"
                   class="text-sm mt-4 leading-relaxed text-green-100"></p>
            </div>

            <!-- ACTIONS -->
            <div class="space-y-4">

                <!-- JUMLAH PESANAN -->
                <div class="flex items-center justify-between
                            bg-white/20 rounded-full px-4 py-2">
                    <button onclick="decreaseQty()"
                            class="text-xl font-bold px-3">−</button>

                    <span id="qty"
                          class="font-semibold text-lg">1</span>

                    <button onclick="increaseQty()"
                            class="text-xl font-bold px-3">+</button>
                </div>

                <!-- BUTTONS (LEFT - RIGHT) -->
                <div class="flex gap-3">
                    <button onclick="closeModal()"
                            class="w-1/2 py-2 rounded-full
                                   bg-white text-green-700 font-semibold">
                        Batal
                    </button>

                    <button
                        class="w-1/2 py-2 rounded-full
                               bg-green-900 text-white font-semibold">
                        Tambah
                    </button>
                </div>

            </div>

        </div>

    </div>
</div>
