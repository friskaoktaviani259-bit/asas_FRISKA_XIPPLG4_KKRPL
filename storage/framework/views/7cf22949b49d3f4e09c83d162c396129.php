
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ASAS - SMKN 4 Tasikmalaya</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

:root {
    --blue: #d2eaf1;
    --blue-dark: #75afc0;
    --navy: #193e4b;
    --text: #26383e;
    --muted: #71838a;
    --bg: #f6f9fa;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    background: var(--bg);
    color: var(--text);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

/* ================= NAVBAR ================= */

header {
    width: 100%;
    min-height: 55px;
    background: white;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 clamp(12px, 3vw, 35px);
    border-bottom: 1px solid #e8eff1;
    position: sticky;
    top: 0;
    z-index: 100;
    flex-shrink: 0;
}

.logo {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-shrink: 0;
}

.logo-icon {
    width: 32px;
    height: 32px;
    background: #e2f1f5;
    border-radius: 50%;
    display: grid;
    place-items: center;
    font-size: 18px;
}

.logo-text {
    display: flex;
    flex-direction: column;
    line-height: 1.3;
}

.logo-text b {
    font-size: 10px;
    color: var(--navy);
}

.logo-text span {
    font-size: 8px;
    color: var(--muted);
}

.nav-right {
    display: flex;
    align-items: center;
    gap: 15px;
}

nav {
    display: flex;
    align-items: center;
    gap: clamp(12px, 2vw, 25px);
}

nav a {
    text-decoration: none;
    font-size: clamp(10px, 1vw, 13px);
    color: var(--text);
    font-weight: 500;
    cursor: pointer;
    white-space: nowrap;
}

nav a:hover,
nav a.active {
    color: var(--blue-dark);
    font-weight: 700;
}

.menu-btn {
    border: none;
    background: transparent;
    font-size: 21px;
    color: var(--navy);
    cursor: pointer;
}

.menu-dropdown {
    display: none;
    position: absolute;
    right: 15px;
    top: 48px;
    background: white;
    width: 145px;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0 5px 20px #00000015;
    border: 1px solid #edf1f2;
}

.menu-dropdown.show {
    display: flex;
    flex-direction: column;
    gap: 13px;
}

.menu-dropdown a {
    font-size: 11px;
    text-decoration: none;
    color: var(--navy);
    cursor: pointer;
}

/* ================= KONTEN UTAMA ================= */

main {
    width: 100%;
    max-width: 1280px;
    margin: 0 auto;
    padding: clamp(22px, 3vw, 38px);
    flex: 1;
}

.page {
    display: none;
    animation: fade .3s ease;
}

.page.active {
    display: block;
}

@keyframes fade {
    from {
        opacity: 0;
        transform: translateY(7px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.card {
    background: white;
    border: 1px solid #e7eef0;
    border-radius: 13px;
    box-shadow: 0 4px 15px #285a6e08;
}

.section-title {
    font-size: clamp(21px, 2.2vw, 27px);
    color: var(--navy);
    font-weight: 700;
}

.subtitle {
    font-size: clamp(11px, 1.1vw, 14px);
    color: var(--muted);
    margin-top: 5px;
}

.tag {
    display: inline-block;
    background: #e8f5f8;
    color: #428da2;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 600;
    width: fit-content;
    margin-bottom: 13px;
}

.btn {
    background: var(--navy);
    color: white;
    border: none;
    border-radius: 8px;
    padding: 11px 18px;
    font-family: inherit;
    font-size: 11px;
    cursor: pointer;
    margin-top: 17px;
    transition: .3s;
}

.btn:hover {
    background: #438da2;
    transform: translateY(-2px);
}

.btn-light {
    background: white;
    color: var(--navy);
}

/* ================= HOME ================= */

.hero {
    display: grid;
    grid-template-columns: 1.2fr .8fr;
    background: white;
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid #e7eef0;
}

.hero-content {
    padding: clamp(22px, 4vw, 40px);
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.hero h1 {
    font-size: clamp(32px, 4vw, 46px);
    color: var(--navy);
}

.hero h1 span {
    color: var(--blue-dark);
}

.hero p {
    font-size: clamp(12px, 1.15vw, 15px);
    color: var(--muted);
    line-height: 1.9;
    margin-top: 10px;
    max-width: 450px;
}

.hero-image {
    background: #cfe9f0;
    display: grid;
    place-items: center;
    font-size: clamp(70px, 10vw, 110px);
    min-height: 210px;
}

.facility-section {
    margin-top: 30px;
}

.facility-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: clamp(12px, 2vw, 22px);
    margin-top: 17px;
}

.facility {
    padding: clamp(18px, 2vw, 26px);
    text-align: center;
    transition: .3s;
}

.facility:hover {
    transform: translateY(-4px);
}

.facility-icon {
    width: clamp(48px, 5vw, 65px);
    height: clamp(48px, 5vw, 65px);
    border-radius: 12px;
    background: #e5f3f6;
    display: grid;
    place-items: center;
    font-size: 29px;
    margin: 0 auto 12px;
}

.facility h4 {
    color: var(--navy);
    font-size: clamp(11px, 1.15vw, 14px);
}

.facility p {
    font-size: clamp(10px, 1vw, 12px);
    color: var(--muted);
    line-height: 1.7;
    margin-top: 6px;
}

.info-jurusan {
    background: #d5edf3;
    border-radius: 14px;
    padding: clamp(18px, 2.5vw, 28px);
    margin-top: 26px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
}

.info-jurusan h3 {
    font-size: clamp(15px, 1.7vw, 19px);
    color: var(--navy);
}

.info-jurusan p {
    font-size: clamp(11px, 1.1vw, 13px);
    line-height: 1.8;
    color: #57747d;
    margin-top: 7px;
    max-width: 750px;
}

/* ================= DATA GURU ================= */

.teacher-banner {
    background: #d5edf3;
    border-radius: 14px;
    padding: clamp(18px, 3vw, 30px);
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 27px;
}

.teacher-banner h2 {
    color: var(--navy);
    font-size: clamp(22px, 2.5vw, 30px);
}

.teacher-banner p {
    font-size: clamp(11px, 1.1vw, 14px);
    color: #587780;
    margin-top: 6px;
    line-height: 1.7;
}

.teacher-banner .banner-emoji {
    font-size: clamp(45px, 7vw, 75px);
}

.teacher-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: clamp(13px, 2vw, 22px);
    margin-top: 18px;
}

.teacher-card {
    padding: clamp(18px, 2.5vw, 28px) 12px;
    text-align: center;
    cursor: pointer;
    transition: .3s;
}

.teacher-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px #285a6e15;
}

.avatar {
    width: clamp(65px, 8vw, 90px);
    height: clamp(65px, 8vw, 90px);
    border-radius: 50%;
    background: #e1f1f5;
    display: grid;
    place-items: center;
    font-size: clamp(38px, 5vw, 53px);
    margin: 0 auto 12px;
}

.teacher-card h3 {
    font-size: clamp(12px, 1.2vw, 15px);
    color: var(--navy);
}

.teacher-card p {
    font-size: clamp(10px, 1vw, 12px);
    color: var(--muted);
    margin-top: 5px;
}

.detail-link {
    display: inline-block;
    font-size: 11px;
    color: #559aad;
    margin-top: 13px;
    font-weight: 600;
}

/* ================= DETAIL GURU ================= */

.back {
    border: none;
    background: transparent;
    color: #559aad;
    font-family: inherit;
    font-size: 12px;
    cursor: pointer;
    margin-bottom: 20px;
}

.detail-layout {
    display: grid;
    grid-template-columns: minmax(150px, 200px) 1fr;
    gap: 20px;
    margin-top: 20px;
}

.detail-aside {
    background: #d0eaf1;
    border-radius: 14px;
    padding: clamp(20px, 3vw, 30px) 15px;
    text-align: center;
}

.detail-aside h2 {
    color: var(--navy);
    font-size: 28px;
}

.detail-aside p {
    color: #58747d;
    font-size: 11px;
    line-height: 1.8;
    margin-top: 8px;
}

.detail-main {
    padding: clamp(17px, 3vw, 28px);
}

.detail-profile {
    display: flex;
    align-items: center;
    gap: 18px;
    padding-bottom: 20px;
    border-bottom: 1px solid #edf1f2;
}

.detail-profile .avatar {
    width: clamp(80px, 10vw, 110px);
    height: clamp(80px, 10vw, 110px);
    font-size: clamp(45px, 6vw, 65px);
    flex-shrink: 0;
}

.detail-profile h2 {
    font-size: clamp(19px, 2vw, 24px);
    color: var(--navy);
}

.detail-profile p {
    font-size: 11px;
    color: var(--muted);
    margin-top: 5px;
}

.status {
    display: inline-block;
    background: #e7f5f2;
    color: #438a76;
    padding: 6px 12px;
    font-size: 10px;
    border-radius: 20px;
    margin-top: 10px;
}

.detail-info {
    display: grid;
    gap: 11px;
    margin-top: 20px;
}

.info-row {
    background: #f7fafb;
    border: 1px solid #edf2f3;
    border-radius: 8px;
    padding: 12px 14px;
    display: flex;
    justify-content: space-between;
    gap: 10px;
    font-size: clamp(11px, 1.1vw, 14px);
}

.info-row span:first-child {
    color: var(--muted);
}

.info-row span:last-child {
    color: var(--navy);
    font-weight: 600;
    text-align: right;
}

/* ================= PROFIL PEMBUAT ================= */

.about-layout {
    display: grid;
    grid-template-columns: 1fr minmax(190px, 260px);
    gap: 20px;
    margin-top: 18px;
}

.about-content {
    padding: clamp(20px, 3vw, 32px);
}

.about-content h1 {
    font-size: clamp(27px, 3vw, 36px);
    color: var(--navy);
}

.about-content h1 span {
    color: #70b2c5;
}

.about-content p {
    font-size: clamp(12px, 1.15vw, 15px);
    color: #718188;
    line-height: 2;
    margin-top: 14px;
}

.about-image {
    background: #d2ebf1;
    border-radius: 14px;
    padding: 25px 15px;
    text-align: center;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

.about-avatar {
    width: clamp(90px, 10vw, 120px);
    height: clamp(90px, 10vw, 120px);
    background: white;
    border-radius: 50%;
    display: grid;
    place-items: center;
    font-size: clamp(52px, 7vw, 75px);
    margin-bottom: 15px;
}

.about-image h3 {
    font-size: clamp(14px, 1.4vw, 17px);
    color: var(--navy);
}

.about-image p {
    font-size: clamp(11px, 1vw, 13px);
    color: #64808a;
    line-height: 1.8;
    margin-top: 6px;
}

.about-info {
    margin-top: 20px;
    padding: clamp(16px, 2.5vw, 25px);
}

.about-info h3 {
    font-size: 15px;
    color: var(--navy);
    margin-bottom: 14px;
}

/* ================= FOOTER ================= */

footer {
    width: 100%;
    background: white;
    padding: 18px 12px;
    text-align: center;
    color: #89999e;
    font-size: clamp(10px, 1vw, 13px);
    border-top: 1px solid #edf1f2;
    margin-top: auto;
    flex-shrink: 0;
    line-height: 1.8;
}

footer span {
    color: #5b9daf;
    font-weight: 600;
}

/* ================= RESPONSIVE HP ================= */

@media (max-width: 600px) {

    header {
        min-height: 52px;
        padding: 0 10px;
    }

    .logo-icon {
        width: 27px;
        height: 27px;
        font-size: 15px;
    }

    .logo-text b {
        font-size: 9px;
    }

    .logo-text span {
        font-size: 7px;
    }

    .nav-right {
        gap: 8px;
    }

    nav {
        gap: clamp(8px, 2.5vw, 13px);
    }

    nav a {
        font-size: clamp(8px, 2.3vw, 11px);
    }

    .menu-btn {
        font-size: 17px;
    }

    main {
        padding: 20px 14px 30px;
    }

    .hero {
        grid-template-columns: 1fr;
    }

    .hero-content {
        padding: 22px;
    }

    .hero h1 {
        font-size: clamp(30px, 8vw, 38px);
    }

    .hero p {
        font-size: 12px;
    }

    .hero-image {
        min-height: 160px;
        font-size: 75px;
    }

    .facility-grid,
    .teacher-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .facility {
        padding: 18px 10px;
    }

    .facility h4 {
        font-size: 12px;
    }

    .facility p {
        font-size: 10px;
    }

    .teacher-card {
        padding: 19px 10px;
    }

    .teacher-card h3 {
        font-size: 12px;
    }

    .teacher-card p {
        font-size: 10px;
    }

    .section-title {
        font-size: 21px;
    }

    .subtitle {
        font-size: 11px;
    }

    .detail-layout {
        grid-template-columns: 1fr;
    }

    .detail-aside {
        padding: 15px;
    }

    .detail-aside div {
        margin-top: 10px !important;
    }

    .about-layout {
        grid-template-columns: 1fr;
    }

    .about-image {
        padding: 22px;
    }

    .about-content p {
        font-size: 12px;
    }

    .info-jurusan {
        align-items: flex-start;
        flex-direction: column;
    }

    .detail-main {
        padding: 15px;
    }

    .detail-profile {
        gap: 12px;
    }

    .info-row {
        font-size: 10px;
        padding: 10px;
    }

    footer {
        padding: 17px 10px;
        font-size: 10px;
    }
}

/* HP KECIL */
@media (max-width: 360px) {

    header {
        padding: 0 7px;
    }

    .nav-right {
        gap: 6px;
    }

    nav {
        gap: 6px;
    }

    nav a {
        font-size: 7.5px;
    }

    .logo {
        gap: 3px;
    }

    .logo-icon {
        width: 23px;
        height: 23px;
    }

    .menu-btn {
        font-size: 15px;
    }
}

/* LAPTOP LEBAR */
@media (min-width: 1000px) {
    main {
        padding-top: 35px;
        padding-bottom: 40px;
    }

    .hero {
        min-height: 240px;
    }
}

</style>
</head>

<body>

<!-- NAVBAR -->
<header>

    <div class="logo">
        <div class="logo-icon">🏫</div>

        <div class="logo-text">
            <b>SMKN 4</b>
            <span>Tasikmalaya</span>
        </div>
    </div>

    <div class="nav-right">

        <nav id="navbar">
            <a onclick="showPage('home')" id="nav-home" class="active">
                Beranda
            </a>

            <a onclick="showPage('guru')" id="nav-guru">
                Data Guru
            </a>

            <a onclick="showPage('about')" id="nav-about">
                Tentang
            </a>
        </nav>

        <button class="menu-btn" onclick="toggleMenu()">☰</button>

        <div class="menu-dropdown" id="menuDropdown">
            <a onclick="showPage('home')">Beranda</a>
            <a onclick="showPage('guru')">Data Guru</a>
            <a onclick="showPage('about')">Tentang</a>
        </div>

    </div>

</header>

<main>

<!-- ================= HOME ================= -->

<section class="page active" id="home">

    <div class="hero">

        <div class="hero-content">

            <span class="tag">WELCOME TO OUR WEBSITE</span>

            <h1>ASAS <span>PPLG</span></h1>

            <p>
                Web profil dan informasi jurusan PPLG.
                Mengenal lebih dekat guru, fasilitas, serta
                lingkungan pembelajaran di SMKN 4 Tasikmalaya.
            </p>

            <button class="btn" onclick="showPage('guru')">
                Lihat Data Guru →
            </button>

        </div>

        <div class="hero-image">🏫</div>

    </div>

    <div class="facility-section">

        <h2 class="section-title">Fasilitas Kami</h2>

        <p class="subtitle">
            Mendukung proses belajar yang nyaman dan berkualitas.
        </p>

        <div class="facility-grid">

            <div class="card facility">
                <div class="facility-icon">💻</div>
                <h4>Lab Komputer</h4>
                <p>Laboratorium untuk praktik dan pembelajaran.</p>
            </div>

            <div class="card facility">
                <div class="facility-icon">📶</div>
                <h4>Internet Cepat</h4>
                <p>Akses internet untuk menunjang kegiatan belajar.</p>
            </div>

            <div class="card facility">
                <div class="facility-icon">🖥️</div>
                <h4>Web Server Lokal</h4>
                <p>Media praktik pengembangan website.</p>
            </div>

            <div class="card facility">
                <div class="facility-icon">📚</div>
                <h4>Pembelajaran</h4>
                <p>Lingkungan belajar yang kreatif dan produktif.</p>
            </div>

        </div>

    </div>

    <div class="info-jurusan">

        <div>
            <h3>Jurusan PPLG</h3>

            <p>
                PPLG (Pengembangan Perangkat Lunak dan Gim)
                adalah jurusan yang mempelajari pengembangan
                perangkat lunak, pemrograman, pengelolaan basis
                data, aplikasi, dan teknologi digital.
            </p>
        </div>

        <button class="btn btn-light" onclick="showPage('guru')">
            Kenali Guru →
        </button>

    </div>

</section>


<!-- ================= DATA GURU ================= -->

<section class="page" id="guru">

    <div class="teacher-banner">

        <div>
            <span class="tag">OUR TEACHERS</span>

            <h2>Data Guru</h2>

            <p>
                Daftar guru pengajar jurusan PPLG<br>
                SMKN 4 Tasikmalaya.
            </p>
        </div>

        <span class="banner-emoji">👩🏻‍🏫</span>

    </div>

    <h2 class="section-title">Guru PPLG</h2>

    <p class="subtitle">
        Pilih salah satu guru untuk melihat detail informasi.
    </p>

    <div class="teacher-grid" id="teacherList"></div>

</section>


<!-- ================= DETAIL GURU ================= -->

<section class="page" id="detail">

    <button class="back" onclick="showPage('guru')">
        ← Kembali ke Data Guru
    </button>

    <h2 class="section-title">Detail Guru</h2>

    <p class="subtitle">
        Informasi lengkap guru jurusan PPLG.
    </p>

    <div class="detail-layout">

        <div class="detail-aside">

            <h2>ASAS</h2>

            <p>
                Web profil & informasi jurusan PPLG
            </p>

            <div style="font-size:55px;margin-top:25px">
                🏫
            </div>

        </div>

        <div class="card detail-main">

            <div class="detail-profile">

                <div class="avatar" id="detailAvatar">👩🏻‍🏫</div>

                <div>
                    <h2 id="detailName">Nama Guru</h2>

                    <p>Guru Jurusan PPLG</p>

                    <span class="status">● Informasi Guru</span>
                </div>

            </div>

            <div class="detail-info">

                <div class="info-row">
                    <span>♙ Nama Guru</span>
                    <span id="infoName">-</span>
                </div>

                <div class="info-row">
                    <span>▤ Mata Pelajaran</span>
                    <span id="infoSubject">-</span>
                </div>

                <div class="info-row">
                    <span>▣ Jabatan</span>
                    <span id="infoPosition">Guru</span>
                </div>

                <div class="info-row">
                    <span>⌂ Sekolah</span>
                    <span>SMKN 4 Tasikmalaya</span>
                </div>

            </div>

        </div>

    </div>

</section>


<!-- ================= PROFIL PEMBUAT ================= -->

<section class="page" id="about">

    <span class="tag">ABOUT THE CREATOR</span>

    <div class="about-layout">

        <div class="card about-content">

            <h1>Profil <span>Pembuat</span></h1>

            <p>
                Halo! Perkenalkan, saya Friska Oktaviani.
                Saya merupakan siswi kelas XI PPLG 4
                di SMKN 4 Tasikmalaya.
            </p>

            <p>
                Website ASAS ini dibuat sebagai media informasi
                untuk memperkenalkan profil guru dan jurusan PPLG
                di SMKN 4 Tasikmalaya.
            </p>

            <p>
                Melalui website ini, diharapkan pengunjung dapat
                memperoleh informasi dengan mudah melalui tampilan
                yang sederhana, menarik, dan mudah digunakan.
            </p>

            <button class="btn" onclick="showPage('home')">
                Kembali ke Beranda →
            </button>

        </div>

        <div class="about-image">

            <div class="about-avatar">👩🏻‍🎓</div>

            <h3>Friska Oktaviani</h3>

            <p>
                XI PPLG 4<br>
                SMKN 4 Tasikmalaya
            </p>

        </div>

    </div>

    <div class="card about-info">

        <h3>Tentang Website</h3>

        <div class="info-row">
            <span>Nama Website</span>
            <span>ASAS PPLG</span>
        </div>

        <div class="info-row">
            <span>Tujuan</span>
            <span>Media Informasi Guru</span>
        </div>

        <div class="info-row">
            <span>Jurusan</span>
            <span>PPLG</span>
        </div>

        <div class="info-row">
            <span>Sekolah</span>
            <span>SMKN 4 Tasikmalaya</span>
        </div>

    </div>

</section>

</main>


<!-- ================= FOOTER ================= -->

<footer>
    © 2026 <span>ASAS PPLG</span> | SMKN 4 Tasikmalaya
    <br>
    Designed with ♡ by Friska Oktaviani
</footer>


<script>

// DATA GURU
const teachers = [
    {
        name: "Ibu Suminar",
        avatar: "👩🏻‍🏫",
        subject: "Pemrograman Web",
        position: "Guru PPLG"
    },
    {
        name: "Pa Taufik",
        avatar: "👨🏻‍🏫",
        subject: "Desain Web",
        position: "Guru PPLG"
    },
    {
        name: "Ibu Lisye",
        avatar: "👩🏻‍🏫",
        subject: "Pemrograman Mobile",
        position: "Guru PPLG"
    },
    {
        name: "Pa Deni",
        avatar: "👨🏻‍🏫",
        subject: "Basis Data",
        position: "Guru PPLG"
    }
];


// MENAMPILKAN DATA GURU
const teacherList = document.getElementById("teacherList");

teachers.forEach((teacher, index) => {

    teacherList.innerHTML += `
        <div class="card teacher-card"
             onclick="showDetail(${index})">

            <div class="avatar">${teacher.avatar}</div>

            <h3>${teacher.name}</h3>

            <p>Guru Jurusan PPLG</p>

            <span class="detail-link">
                Lihat Detail →
            </span>

        </div>
    `;

});


// NAVIGASI HALAMAN
function showPage(page) {

    document.querySelectorAll(".page").forEach(section => {
        section.classList.remove("active");
    });

    document.getElementById(page).classList.add("active");

    document.querySelectorAll("nav a").forEach(link => {
        link.classList.remove("active");
    });

    if (page === "home") {
        document.getElementById("nav-home").classList.add("active");
    }

    if (page === "guru" || page === "detail") {
        document.getElementById("nav-guru").classList.add("active");
    }

    if (page === "about") {
        document.getElementById("nav-about").classList.add("active");
    }

    document.getElementById("menuDropdown").classList.remove("show");

    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });
}


// DETAIL GURU
function showDetail(index) {

    const teacher = teachers[index];

    document.getElementById("detailName").innerText = teacher.name;
    document.getElementById("detailAvatar").innerText = teacher.avatar;

    document.getElementById("infoName").innerText = teacher.name;
    document.getElementById("infoSubject").innerText = teacher.subject;
    document.getElementById("infoPosition").innerText = teacher.position;

    showPage("detail");
}


// MENU HAMBURGER
function toggleMenu() {
    document.getElementById("menuDropdown").classList.toggle("show");
}

</script>

</body>
</html>
<?php /**PATH C:\laragon\www\ujianfriska\resources\views/portofolio/index.blade.php ENDPATH**/ ?>