const destinasi = [
    { id: 1, nama: "Gunung Bromo", kategori: "Gunung", img: "img/mount-bromo-wallpaper-preview.jpg", deskripsi: "Nikmati matahari terbit yang spektakuler di kawasan ini." },
    { id: 2, nama: "Taman Nasional Baluran", kategori: "Taman Nasional", img: "img/taman-nasional-baluran.jpg", deskripsi: "Safari alam liar seperti Afrika-nya Jawa." },
    { id: 3, nama: "Pantai Klayar", kategori: "Pantai", img: "img/pantai-klayar.jpg", deskripsi: "Saksikan fenomena air mancur alami di pantai eksotis." },
    { id: 4, nama: "Gunung Semeru", kategori: "Gunung", img: "img/gunung-semeru.jpg", deskripsi: "Gunung tertinggi di Pulau Jawa, cocok untuk pendaki." },
    { id: 5, nama: "Pantai Papuma", kategori: "Pantai", img: "img/pantai-papuma-jember.jpg", deskripsi: "Pantai pasir putih dengan batu karang unik." },
    { id: 6, nama: "Taman Nasional Meru Betiri", kategori: "Taman Nasional", img: "img/6201e6fbea616.jpeg", deskripsi: "Habitat penyu dan flora-fauna langka." },
    { id: 7, nama: "Air Terjun Tumpak Sewu", kategori: "Air Terjun", img: "img/tumpak-sewu-waterfalls.jpg", deskripsi: "Air terjun megah dengan panorama menakjubkan." },
    { id: 8, nama: "Kota Batu", kategori: "Kota", img: "img/download.jpg", deskripsi: "Kota wisata dengan udara sejuk dan banyak wahana." },
    { id: 9, nama: "Pantai Teluk Ijo", kategori: "Pantai", img: "img/pantai-teluk-ijo.jpg", deskripsi: "Pantai tersembunyi dengan air berwarna hijau." },
    { id: 10, nama: "Air Terjun Madakaripura", kategori: "Air Terjun", img: "img/madakaripura-waterfall.jpg", deskripsi: "Air terjun tertinggi di Jawa Timur, penuh legenda." },
    { id: 11, nama: "Kota Surabaya", kategori: "Kota", img: "img/sby.jpg", deskripsi: "Kota metropolitan dengan wisata sejarah dan kuliner." },
    { id: 12, nama: "Gunung Ijen", kategori: "Gunung", img: "img/kawah-ijen.jpg", deskripsi: "Fenomena api biru dan kawah belerang yang unik." }
];

let favorit = JSON.parse(localStorage.getItem('favoritDestinasi')) || [];

window.toggleFavorit = function(id) {
    if (favorit.includes(id)) {
        favorit = favorit.filter(f => f !== id);
    } else {
        favorit.push(id);
    }
    localStorage.setItem('favoritDestinasi', JSON.stringify(favorit));
    updateView();
}

// Untuk kategori.html
if (document.getElementById('destinasi-list')) {
    function renderDestinasi(list) {
        const target = document.getElementById('destinasi-list');
        target.innerHTML = '';
        if (list.length === 0) {
            target.innerHTML = '<div class="col-12 text-center text-muted">Tidak ada destinasi ditemukan.</div>';
            return;
        }
        list.forEach(dest => {
            const isFav = favorit.includes(dest.id);
            target.innerHTML += `
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm animated fadeIn">
                    <img src="${dest.img}" class="card-img-top" alt="${dest.nama}">
                    <div class="card-body">
                        <h5 class="card-title">${dest.nama}</h5>
                        <p class="card-text">${dest.deskripsi}</p>
                        <button class="fav-btn ${isFav ? 'favorited' : ''}" title="Tambah ke Favorit" onclick="toggleFavorit(${dest.id})">
                            <span>${isFav ? '❤️' : '🤍'}</span>
                        </button>
                    </div>
                </div>
            </div>
            `;
        });
    }
    function filterKategori(kat) {
        if (kat === "Semua") return destinasi;
        return destinasi.filter(d => d.kategori === kat);
    }
    function updateView() {
        let kat = "Semua";
        const activeBtn = document.querySelector('.category-btn.active');
        if (activeBtn) kat = activeBtn.getAttribute('data-category');
        renderDestinasi(filterKategori(kat));
    }
    document.querySelectorAll('.category-btn').forEach(btn => {
        btn.onclick = function() {
            document.querySelectorAll('.category-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            updateView();
        };
    });
    updateView();
}

// Untuk favorit.html
if (document.getElementById('favorit-list')) {
    function renderFavorit() {
        const target = document.getElementById('favorit-list');
        const favList = destinasi.filter(d => favorit.includes(d.id));
        target.innerHTML = '';
        if (favList.length === 0) {
            target.innerHTML = '<div class="col-12 text-center text-muted">Belum ada destinasi favorit.</div>';
            return;
        }
        favList.forEach(dest => {
            target.innerHTML += `
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm animated fadeIn">
                    <img src="${dest.img}" class="card-img-top" alt="${dest.nama}">
                    <div class="card-body">
                        <h5 class="card-title">${dest.nama}</h5>
                        <p class="card-text">${dest.deskripsi}</p>
                        <button class="fav-btn favorited" title="Hapus dari Favorit" onclick="toggleFavorit(${dest.id})">
                            <span>❤️</span>
                        </button>
                    </div>
                </div>
            </div>
            `;
        });
    }
    function updateView() {
        renderFavorit();
    }
    updateView();
}