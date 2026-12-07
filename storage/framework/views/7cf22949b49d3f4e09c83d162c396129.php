<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ASAS | SMKN 4 Tasikmalaya</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>

/* ================= DASAR ================= */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

:root {
    --blue: #d0eaf1;
    --blue2: #b9dce6;
    --dark: #203d49;
    --text: #26343a;
    --gray: #718087;
    --white: #ffffff;
    --bg: #f7f9fa;
}

body {
    font-family: 'Poppins', sans-serif;
    background: var(--bg);
    color: var(--text);
}

button {
    font-family: inherit;
}

.page {
    display: none;
    animation: muncul .3s ease;
}

.page.active {
    display: block;
}

@keyframes muncul {
    from {
        opacity: 0;
        transform: translateY(7px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ================= NAVBAR FIGMA ================= */

header {
    width: 100%;
    height: 42px;
    background: white;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 12px;
    border-bottom: 1px solid #eeeeee;
    position: sticky;
    top: 0;
    z-index: 100;
}

/* LOGO */
.logo {
    display: flex;
    align-items: center;
    gap: 5px;
    flex-shrink: 0;
}

.logo-icon {
    width: 25px;
    height: 25px;
    background: #e4f1f4;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
}

.logo-text {
    display: flex;
    flex-direction: column;
    line-height: 1.2;
}

.logo-text b {
    font-size: 15px;
    color: #202c32;
}

.logo-text span {
    font-size: 15px;
    color: #718087;
}

/* MENU NAVBAR */
nav {
    display: flex;
    align-items: center;
    gap: 17px;
    margin-left: auto;
    margin-right: 20px;
}

nav a {
    text-decoration: none;
    color: #202c32;
    font-size: 15px;
    font-weight: 500;
    cursor: pointer;
    white-space: nowrap;
}

nav a:hover {
    color: #6baabd;
}

nav a.active {
    font-weight: 700;
}

/* HAMBURGER */
.menu-btn {
    border: none;
    background: transparent;
    color: #202c32;
    font-size: 20px;
    cursor: pointer;
    line-height: 1;
    display: none;
}

/* ================= CONTAINER ================= */

main {
    max-width: 100%;
    width: 98%;
    padding: 40px 30px 60px;
    margin: auto;
}

.card {
    background: white;
    border: 1px solid #e8edef;
    border-radius: 10px;
    box-shadow: 0 3px 12px rgba(40,80,100,.035);
}

.section-title {
    font-size: 19px;
    color: var(--dark);
    font-weight: 700;
}

.subtitle {
    font-size: 15px;
    color: var(--gray);
    margin-top: 4px;
}

.tag {
    display: inline-block;
    background: #e7f3f6;
    color: #48899c;
    padding: 5px 11px;
    border-radius: 20px;
    font-size: 15px;
    font-weight: 600;
    width: fit-content;
    margin-bottom: 10px;
}

.btn {
    border: none;
    background: var(--dark);
    color: white;
    border-radius: 6px;
    padding: 10px 17px;
    font-size: 15px;
    cursor: pointer;
    margin-top: 15px;
    transition: .3s;
}

.btn:hover {
    background: #5799ad;
}

.btn-light {
    background: white;
    color: var(--dark);
}

/* ================= HALAMAN HOME ================= */

.hero {
    display: grid;
    grid-template-columns: 1.2fr .8fr;
    background: white;
    border: 1px solid #e8edef;
    border-radius: 12px;
    overflow: hidden;
}

.hero-content {
    padding: 30px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.hero h1 {
    color: var(--dark);
    font-size: 36px;
    font-weight: 700;
}

.hero h1 span {
    color: #70afc0;
}

.hero p {
    font-size: 24px;
    color: var(--gray);
    line-height: 1.9;
    margin-top: 9px;
    max-width: 370px;
}

.hero-image {
    background: #cce7ef;
    min-height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 100px;
}

/* FASILITAS */

.facility-section {
    margin-top: 34px;
}

.facility-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    margin-top: 15px;
}

.facility {
    text-align: center;
    padding: 17px 10px;
    transition: .3s;
}

.facility:hover {
    transform: translateY(-4px);
}

.facility-icon {
    width: 48px;
    height: 48px;
    background: #e4f2f6;
    border-radius: 9px;
    margin: 0 auto 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 27px;
}

.facility h4 {
    font-size: 15px;
    color: var(--dark);
}

.facility p {
    font-size: 15px;
    color: var(--gray);
    line-height: 1.6;
    margin-top: 5px;
}

/* INFORMASI JURUSAN */

.info-jurusan {
    background: #d4ebf1;
    border-radius: 11px;
    padding: 20px;
    margin-top: 23px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
}

.info-jurusan h3 {
    font-size: 20px;
    color: var(--dark);
}

.info-jurusan p {
    font-size: 15px;
    line-height: 1.8;
    color: #58747d;
    margin-top: 6px;
    max-width: 650px;
}

/* ================= DATA GURU ================= */

.teacher-banner {
    background: #d3eaf0;
    border-radius: 12px;
    padding: 23px 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.teacher-banner h2 {
    font-size: 30px;
    color: var(--dark);
}

.teacher-banner p {
    font-size: 20px;
    color: #59747d;
    line-height: 1.7;
}

.teacher-banner .illustration {
    font-size: 57px;
}

.teacher-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 13px;
    margin-top: 16px;
}

.teacher-card {
    text-align: center;
    padding: 18px 10px;
    cursor: pointer;
    transition: .3s;
}

.teacher-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 7px 18px rgba(40,100,120,.1);
}

.avatar {
    width: 75px;
    height: 75px;
    border-radius: 50%;
    background: #e0f0f4;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 43px;
    margin: 0 auto 10px;
}

.teacher-card h3 {
    font-size: 11px;
    color: var(--dark);
}

.teacher-card p {
    font-size: 9px;
    color: var(--gray);
    margin-top: 4px;
}

.detail-link {
    display: inline-block;
    font-size: 9px;
    color: #559aad;
    font-weight: 600;
    margin-top: 12px;
}

/* ================= DETAIL GURU ================= */

.back {
    border: none;
    background: transparent;
    color: #559aad;
    font-size: 10px;
    cursor: pointer;
    margin-bottom: 15px;
}

.detail-layout {
    display: grid;
    grid-template-columns: 150px 1fr;
    gap: 18px;
    margin-top: 18px;
}

.detail-aside {
    background: #cde8ef;
    border-radius: 10px;
    padding: 20px 15px;
    text-align: center;
}

.detail-aside h2 {
    font-size: 25px;
    color: var(--dark);
}

.detail-aside p {
    font-size: 9px;
    line-height: 1.7;
    color: #55747d;
    margin-top: 7px;
}

.detail-main {
    padding: 23px;
}

.detail-profile {
    display: flex;
    align-items: center;
    gap: 17px;
    border-bottom: 1px solid #edf0f1;
    padding-bottom: 18px;
}

.detail-profile .avatar {
    width: 90px;
    height: 90px;
    font-size: 54px;
    flex-shrink: 0;
}

.detail-profile h2 {
    font-size: 18px;
    color: var(--dark);
}

.detail-profile p {
    font-size: 10px;
    color: var(--gray);
    margin-top: 4px;
}

.status {
    display: inline-block;
    padding: 5px 10px;
    background: #e5f3ef;
    color: #498976;
    font-size: 8px;
    border-radius: 20px;
    margin-top: 8px;
}

.detail-info {
    display: grid;
    gap: 9px;
    margin-top: 17px;
}

.info-row {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    padding: 11px 12px;
    background: #f7f9fa;
    border: 1px solid #edf0f1;
    border-radius: 6px;
    font-size: 9px;
}

.info-row span:first-child {
    color: var(--gray);
}

.info-row span:last-child {
    color: var(--dark);
    font-weight: 600;
    text-align: right;
}

/* ================= PROFIL PEMBUAT ================= */

.about-layout {
    display: grid;
    grid-template-columns: 1fr 230px;
    gap: 18px;
    margin-top: 15px;
}

.about-content {
    padding: 25px;
}

.about-content h1 {
    font-size: 32px;
    color: var(--dark);
}

.about-content h1 span {
    color: #70afc0;
}

.about-content p {
    font-size: 15px;
    color: var(--gray);
    line-height: 2;
    margin-top: 12px;
}

.about-image {
    background: #d2eaf0;
    border-radius: 10px;
    padding: 22px 12px;
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
}

.about-avatar {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 62px;
    margin-bottom: 12px;
}

.about-image h3 {
    color: var(--dark);
    font-size: 15px;
}

.about-image p {
    color: #607c85;
    font-size: 15px;
    line-height: 1.8;
    margin-top: 5px;
}

.about-info {
    padding: 20px;
    margin-top: 18px;
}

.about-info h3 {
    font-size: 25px;
    color: var(--dark);
    margin-bottom: 12px;
}

/* ================= FOOTER ================= */

footer {
    background: white;
    border-top: 1px solid #e9eff0;
    padding: 18px;
    text-align: center;
    font-size: 9px;
    color: #89999e;
    position: fixed;
    height: 50px;
    bottom: 0px;
    left: 0px;
    right: 0px;
    margin-bottom: 0px;
}

footer span {
    color: #5b9daf;
}

/* ================= RESPONSIVE ================= */

@media(max-width: 700px) {
    header {
        height: 42px;
        padding: 0 10px;
    }

    .menu-btn {
        display: block;
    }

    nav {
        display: none;
        flex-direction: column;
        position: absolute;
        top: 42px;
        left: 0;
        width: 100%;
        background: white;
        padding: 15px 20px;
        border-bottom: 1px solid #eeeeee;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        gap: 12px;
        margin: 0;
        align-items: flex-start;
    }

    nav.show {
        display: flex;
    }

    nav a {
        font-size: 30px;
        padding: 12px 15px;
        width: 100%;
    }

    main {
        padding: 20px 12px 35px;
    }

    .hero {
        grid-template-columns: 1fr 0.8fr;
        main-height: 350px;
        padding: 40px;
    }

    .hero-content {
        padding: 30px;
    }

    .hero h1 {
        font-size: 28px;
    }

    .hero p {
        font-size: 18px;
        line-height: 1.6;
    }

    .hero-image {
        min-height: 250px;
        font-size: 100px;
    }

    .facility-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .teacher-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .teacher-banner {
        padding: 17px;
    }

    .teacher-banner h2 {
        font-size: 19px;
    }

    .teacher-banner .illustration {
        font-size: 38px;
    }

    .detail-layout {
        grid-template-columns: 75px 1fr;
        gap: 10px;
    }

    .detail-aside {
        padding: 15px 6px;
    }

    .detail-aside h2 {
        font-size: 19px;
    }

    .detail-aside p {
        font-size: 8px;
    }

    .detail-main {
        padding: 12px;
    }

    .detail-profile {
        gap: 9px;
    }

    .detail-profile .avatar {
        width: 60px;
        height: 60px;
        font-size: 30px;
    }

    .detail-profile h2 {
        font-size: 13px;
    }

    .detail-profile p {
        font-size: 8px;
    }

    .info-row {
        padding: 9px 7px;
        font-size: 15px;
    }

    .about-layout {
        grid-template-columns: 1fr 130px;
        gap: 10px;
    }

    .about-content {
        padding: 15px;
    }

    .about-content h1 {
        font-size: 19px;
    }

    .about-content p {
        font-size: 15px;
    }

    .about-image {
        padding: 12px 5px;
    }

    .about-avatar {
        width: 70px;
        height: 70px;
        font-size: 43px;
    }

    .about-image h3 {
        font-size: 10px;
    }

    .about-image p {
        font-size: 8px;
    }

    .info-jurusan {
        align-items: flex-start;
        flex-direction: column;
    }
}

/* HP SANGAT KECIL */
@media(max-width: 350px) {
    .logo-text b {
        font-size: 7px;
    }

    .logo-text span {
        font-size: 5px;
    }

    .logo-icon {
        width: 21px;
        height: 21px;
        font-size: 12px;
    }
}

</style>
</head>

<body>

<!-- ================= HEADER / NAVBAR ================= -->

<header>

    <div class="logo">
        <div class="logo-icon">🏫</div>

        <div class="logo-text">
            <b>SMKN 4</b>
            <span>Tasikmalaya</span>
        </div>
    </div>

    <nav id="navbar">

        <a onclick="showPage('home')"
           id="nav-home"
           class="active">
           Beranda
        </a>

        <a onclick="showPage('guru')"
           id="nav-guru">
           Data Guru
        </a>

        <a onclick="showPage('about')"
           id="nav-about">
           Tentang
        </a>

    </nav>

    <button class="menu-btn"
            onclick="toggleMenu()">
        ☰
    </button>

</header>


<main>

<!-- ================= HOME ================= -->

<section class="page active" id="home">

    <div class="hero">

        <div class="hero-content">

            <span class="tag">WELCOME TO OUR WEBSITE</span>

            <h1>TENTANG PPLG</h1>

            <p>
                Web profil dan informasi jurusan PPLG.
                Mengenal lebih dekat guru, fasilitas, dan
                lingkungan pembelajaran di SMKN 4 Tasikmalaya.
            </p>

        </div>

        <div class="hero-image">
            🏫
        </div>

    </div>


    <div class="facility-section">

        <h2 class="section-title">Fasilitas Kami</h2>

        <p class="subtitle">
            Fasilitas penunjang pembelajaran jurusan PPLG.
        </p>

        <div class="facility-grid">

            <div class="card facility">
                <div class="facility-icon">💻</div>
                <h4>Lab Komputer</h4>
                <p>Laboratorium komputer.</p>
            </div>

            <div class="card facility">
                <div class="facility-icon">📶</div>
                <h4>Internet Cepat</h4>
                <p>Akses internet.</p>
            </div>

            <div class="card facility">
                <div class="facility-icon">🖥️</div>
                <h4>Web Server Lokal</h4>
                <p>Media praktik website.</p>
            </div>

            <div class="card facility">
                <div class="facility-icon">📚</div>
                <h4>Pembelajaran</h4>
                <p>Belajar lebih kreatif.</p>
            </div>

        </div>

    </div>


    <div class="info-jurusan">

        <div>
            <h3>Jurusan PPLG</h3>

            <p>
                PPLG (Pengembangan Perangkat Lunak dan Gim)
                adalah jurusan yang mempelajari pemrograman,
                pengembangan aplikasi, website, basis data,
                dan teknologi digital.
            </p>
        </div>

    </div>

</section>


<!-- ================= DATA GURU ================= -->

<section class="page" id="guru">

    <div class="teacher-banner">

        <div>
            <span class="tag">OUR TEACHERS</span>

            <h2>Data Guru</h2>

            <p>
                Daftar guru pengajar<br>
                jurusan PPLG.
            </p>
        </div>

        <span class="illustration">👩🏻‍🏫</span>

    </div>


    <h2 class="section-title">Guru PPLG</h2>

    <p class="subtitle">
        Pilih guru untuk melihat detail informasi.
    </p>


    <div class="teacher-grid" id="teacherList"></div>

</section>


<!-- ================= DETAIL GURU ================= -->

<section class="page" id="detail">

    <button class="back"
            onclick="showPage('guru')">
        ← Kembali
    </button>

    <h2 class="section-title">Detail Guru</h2>

    <p class="subtitle">
        Informasi guru jurusan PPLG.
    </p>


    <div class="detail-layout">

        <div class="detail-aside">

            <h2>ASAS</h2>

            <p>
                Web profil dan informasi jurusan PPLG.
            </p>

            <div style="font-size:40px;margin-top:20px">
                🏫
            </div>

        </div>


        <div class="card detail-main">

            <div class="detail-profile">

                <div class="avatar" id="detailAvatar">
                    👩🏻‍🏫
                </div>

                <div>
                    <h2 id="detailName">Nama Guru</h2>

                    <p>Guru Jurusan PPLG</p>

                    <span class="status">
                        ● Informasi Guru
                    </span>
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
                    <span id="infoPosition">-</span>
                </div>

                <div class="info-row">
                    <span>⌂ Sekolah</span>
                    <span>SMKN 4 Tasikmalaya</span>
                </div>

            </div>

        </div>

    </div>

</section>


<!-- ================= TENTANG / PROFIL PEMBUAT ================= -->

<section class="page" id="about">

    <span class="tag">ABOUT THE CREATOR</span>


    <div class="about-layout">

        <div class="card about-content">

            <h1>Jurusan <span>PPLG</span></h1>

            <p>
                PPLG (Pengembangan Perangkat Lunak dan Gim)
                adalah jurusan yang mempelajari pengembangan
                perangkat lunak, pemrograman, pengelolaan basis
                data, aplikasi, situs web, serta gim.
            </p>

            <h1 style="margin-top:20px">
                Visi
            </h1>

            <p>
                Terwujudnya lulusan yang cerdas, aktif,
                kompetitif, kreatif, dan produktif,
                berlandaskan iman dan takwa.
            </p>

        </div>


        <div class="about-image">

            <div class="about-avatar">
                👩🏻‍🎓
            </div>

            <h3>Profil Pembuat</h3>

            <p>
                Friska Oktaviani<br>
                XI PPLG 4<br>
                SMKN 4 Tasikmalaya
            </p>

        </div>

    </div>


    <div class="card about-info">

        <h3>Informasi Pembuat</h3>

        <div class="info-row">
            <span>Nama</span>
            <span>Friska Oktaviani</span>
        </div>

        <div class="info-row">
            <span>Kelas</span>
            <span>XI PPLG 4</span>
        </div>

        <div class="info-row">
            <span>Sekolah</span>
            <span>SMKN 4 Tasikmalaya</span>
        </div>

        <div class="info-row">
            <span>Website</span>
            <span>TENTANG PPLG</span>
        </div>

    </div>

</section>

</main>


<!-- ================= FOOTER ================= -->

<footer>
    © 2026 <span>ASAS PPLG</span> |
    SMKN 4 Tasikmalaya
    <br>
    Designed with ♡ by Friska Oktaviani
</footer>


<!-- ================= JAVASCRIPT ================= -->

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

            <div class="avatar">
                ${teacher.avatar}
            </div>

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


    document.getElementById("navbar").classList.remove("show");

    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });

}


// DETAIL GURU
function showDetail(index) {

    const teacher = teachers[index];

    document.getElementById("detailName").innerText =
        teacher.name;

    document.getElementById("detailAvatar").innerText =
        teacher.avatar;

    document.getElementById("infoName").innerText =
        teacher.name;

    document.getElementById("infoSubject").innerText =
        teacher.subject;

    document.getElementById("infoPosition").innerText =
        teacher.position;

    showPage("detail");

}


// MENU HAMBURGER
function toggleMenu() {

    document.getElementById("navbar").classList.toggle("show");

}

</script>

</body>
</html><?php /**PATH C:\laragon\www\ujianfriska\resources\views/portofolio/index.blade.php ENDPATH**/ ?>