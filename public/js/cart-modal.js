/* =========================
   CART MODAL (3 STEP)
========================= */

function openCart() {
    const modal = document.getElementById('cartModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    resetCartSteps();
}

function closeCart() {
    const modal = document.getElementById('cartModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    resetCartSteps();
}

/* =========================
   STEP CONTROL
========================= */

function goToCartStep2() {
    document.getElementById('cartStep1').classList.add('hidden');
    document.getElementById('cartStep2').classList.remove('hidden');
}

function backToCartStep1() {
    document.getElementById('cartStep2').classList.add('hidden');
    document.getElementById('cartStep1').classList.remove('hidden');
}

function goToCartStep3() {
    document.getElementById('cartStep2').classList.add('hidden');
    document.getElementById('cartStep3').classList.remove('hidden');

    // auto close setelah 1 detik
    setTimeout(() => {
        closeCart();
    }, 1000);
}

/* =========================
   RESET
========================= */

function resetCartSteps() {
    document.getElementById('cartStep1').classList.remove('hidden');
    document.getElementById('cartStep2').classList.add('hidden');
    document.getElementById('cartStep3').classList.add('hidden');
}
