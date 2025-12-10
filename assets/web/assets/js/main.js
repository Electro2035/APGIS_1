document.addEventListener('DOMContentLoaded', () => {
    console.log("Web GIS Logic Loaded");

    // 1. Definisikan Elemen yang akan dimanipulasi
    const listItems = document.querySelectorAll('.mockup-list-item');
    const mapCard = document.getElementById('mapCard');
    
    // Elemen-elemen di dalam Card (Judul, Deskripsi, Jarak, Gambar)
    const cardTitle = document.getElementById('cardTitle');
    const cardDesc = document.getElementById('cardDesc');
    const cardDist = document.getElementById('cardDist');
    const cardImg = document.getElementById('cardImg');

    // 2. Tambahkan Event Listener pada setiap item di Sidebar
    listItems.forEach(item => {
        item.addEventListener('click', function() {
            
            // A. INTERAKSI SIDEBAR
            // Hapus kelas 'active' dari semua item agar tidak ada double highlight
            listItems.forEach(i => i.classList.remove('active'));
            // Tambahkan kelas 'active' hanya ke item yang sedang diklik
            this.classList.add('active');

            // B. AMBIL DATA DARI HTML
            // Mengambil value dari atribut data-title, data-desc, dll yang ada di HTML
            const title = this.getAttribute('data-title');
            const desc = this.getAttribute('data-desc');
            const dist = this.getAttribute('data-dist');
            const imgUrl = this.getAttribute('data-img');

            // C. UPDATE KONTEN POP-UP CARD
            // Pastikan elemen ada sebelum diisi datanya
            if(cardTitle) cardTitle.innerText = title;
            if(cardDesc) cardDesc.innerText = desc;
            if(cardDist) cardDist.innerText = dist;
            
            // Mengubah background image pada kotak gambar
            if(cardImg) cardImg.style.backgroundImage = `url('${imgUrl}')`;

            // D. TAMPILKAN CARD
            // Tambahkan class 'show' agar CSS mengubah opacity menjadi 1 (muncul)
            if(mapCard) mapCard.classList.add('show');
            
            console.log(`Menampilkan info untuk: ${title}`);
        });
    });
});

/* * Fungsi Global untuk Tombol Close (X)
 * Diletakkan di luar addEventListener agar bisa dipanggil oleh onclick="" di HTML 
 */
function closeCard() {
    const mapCard = document.getElementById('mapCard');
    const listItems = document.querySelectorAll('.mockup-list-item');

    // 1. Sembunyikan Card dengan menghapus class 'show'
    if (mapCard) {
        mapCard.classList.remove('show');
    }

    // 2. Hapus highlight active di sidebar agar kembali netral
    listItems.forEach(i => i.classList.remove('active'));
}