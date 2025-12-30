document.addEventListener('click', function (e) {
    const card = e.target.closest('.menu-card');
    if (!card) return;

    const modal = document.getElementById('menuModal');

    document.getElementById('modalName').innerText = card.dataset.name;
    document.getElementById('modalPrice').innerText = card.dataset.price;
    document.getElementById('modalImg').src = card.dataset.img;
    document.getElementById('modalDesc').innerText = card.dataset.desc;

    modal.classList.remove('hidden');
    modal.classList.add('flex');
});

// CLOSE MODAL
function closeModal() {
    const modal = document.getElementById('menuModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

// CLICK BACKDROP
document.addEventListener('click', function (e) {
    const modal = document.getElementById('menuModal');
    if (e.target === modal) closeModal();
});
