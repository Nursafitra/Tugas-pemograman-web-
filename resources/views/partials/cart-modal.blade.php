<!-- CART MODAL -->
<div id="cartModal"
     class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">

    <div class="bg-white w-full max-w-lg rounded-xl shadow-lg overflow-hidden animate-scale">

        <!-- ================= STEP 1 : CART LIST ================= -->
        <div id="cartStep1">

            <!-- HEADER -->
            <div class="bg-green-600 text-white px-6 py-4 flex justify-between items-center">
                <h2 class="text-lg font-semibold">Keranjang Pesanan</h2>
                <button onclick="closeCart()" class="text-white text-xl">&times;</button>
            </div>

            <!-- CART ITEMS -->
            <div class="p-6 space-y-4 max-h-[350px] overflow-y-auto" id="cartItems">

                <!-- ITEM -->
                <div class="flex gap-3 items-center border-b pb-3">
                    <img src="{{ asset('images/ayam_geprek.png') }}"
                         class="w-14 h-14 rounded-lg object-cover">

                    <div class="flex-1">
                        <h4 class="font-semibold">Ayam Geprek</h4>
                        <p class="text-sm text-gray-500">Rp 12.000</p>
                    </div>

                    <div class="flex items-center gap-2">
                        <button class="px-2 py-1 bg-gray-200 rounded">−</button>
                        <span>1</span>
                        <button class="px-2 py-1 bg-green-500 text-white rounded">+</button>
                    </div>
                </div>

            </div>

            <!-- FOOTER -->
            <div class="p-6 border-t space-y-4">
                <div class="flex justify-between font-semibold text-lg">
                    <span>Total</span>
                    <span id="cartTotal">Rp 12.000</span>
                </div>

                <div class="flex gap-3">
                    <button onclick="closeCart()"
                        class="w-1/2 border border-gray-300 rounded-lg py-2">
                        Batal
                    </button>

                    <button onclick="goToCartStep2()"
                        class="w-1/2 bg-green-600 text-white rounded-lg py-2 hover:bg-green-700">
                        Pesan
                    </button>
                </div>
            </div>

        </div>

        <!-- ================= STEP 2 : CONFIRM ================= -->
        <div id="cartStep2"
             class="hidden p-10 flex flex-col items-center justify-center text-center">

            <h2 class="text-xl font-bold text-gray-800 mb-4">
                Konfirmasi Pesanan?
            </h2>

            <p class="text-gray-500 mb-8">
                Apakah Anda yakin ingin melanjutkan pesanan ini?
            </p>

            <div class="flex gap-4">
                <button onclick="backToCartStep1()"
                        class="px-6 py-2 rounded-full border">
                    Tidak
                </button>

                <button onclick="goToCartStep3()"
                        class="px-6 py-2 rounded-full bg-green-600 text-white">
                    Ya
                </button>
            </div>
        </div>

        <!-- ================= STEP 3 : SUCCESS ================= -->
        <div id="cartStep3"
             class="hidden p-12 flex flex-col items-center justify-center text-center">
            <span class="material-symbols-outlined text-green-500 mb-2"
                    style="font-size: 4rem;">
                check
            </span>
            <h3 class="text-lg font-semibold text-gray-700">
                Pesanan Berhasil Dibuat
            </h3>

        </div>

    </div>
</div>
