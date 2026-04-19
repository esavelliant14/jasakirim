// Animasi Counter di halaman About
const counters = document.querySelectorAll('.counter');
counters.forEach(counter => {
    const updateCount = () => {
        const target = +counter.getAttribute('data-target');
        const count = +counter.innerText.replace(/\./g, '');
        const inc = target / 200;

        if (count < target) {
            counter.innerText = Math.ceil(count + inc).toLocaleString('id-ID');
            setTimeout(updateCount, 10);
        } else {
            counter.innerText = target.toLocaleString('id-ID');
        }
    };
    if(counters.length > 0) updateCount();
});

// Dummy Lacak Resi
function lacakResi() {
    const resi = document.getElementById('input-resi').value;
    const hasil = document.getElementById('hasil-widget');
    if(!resi) return alert("Masukkan nomor resi!");
    
    hasil.style.display = "block";
    hasil.innerHTML = `<h6 class="text-primary fw-bold">Status Resi: ${resi}</h6><p>Sedang dalam perjalanan.</p>`;
}