<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bootstrap - My Daily Journal</title>

    <link 
        rel="stylesheet" 
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
    />

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />

    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600;800&family=Chakra+Petch:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root, [data-bs-theme="dark"] {
            --cyan:#22e4ff; --magenta:#ff2bd6; --violet:#7a5cff; --judul:#fff;
            --kaca:rgba(14,20,42,.6);
            --bs-body-bg:#060812; --bs-body-color:#e8f4ff;
            --bs-secondary-color:#8fa3c4;
            --bs-body-font-family:"Chakra Petch",system-ui,sans-serif;
        }
        [data-bs-theme="light"] {
            --cyan:#0089a8; --magenta:#c4009f; --judul:#14193a;
            --kaca:rgba(255,255,255,.75);
            --bs-body-bg:#eef3ff; --bs-body-color:#14193a;
            --bs-secondary-color:#4d5b7c;
        }
        html { scroll-padding-top:70px; }
        body {
            background-image:
                radial-gradient(circle at 0 0, rgba(34,228,255,.28), transparent 45%),
                radial-gradient(circle at 100% 100%, rgba(255,43,214,.25), transparent 45%);
            background-attachment:fixed;
        }
        h1,h3,.navbar-brand { font-family:"Orbitron",sans-serif; color:var(--judul); text-shadow:0 0 18px rgba(122,92,255,.7); }
        .navbar, footer { background:var(--kaca); backdrop-filter:blur(18px); border-bottom:1px solid rgba(34,228,255,.3); }
        .nav-link:hover, .nav-link:focus { color:var(--cyan); text-shadow:0 0 10px var(--cyan); }
        .card, .glass-card {
            --bs-card-bg:var(--kaca); --bs-card-cap-bg:rgba(34,228,255,.08);
            --bs-card-border-radius:22px; --bs-card-inner-border-radius:21px;
            --bs-card-color:var(--bs-body-color); --bs-card-title-color:var(--cyan);
            background-color:var(--kaca);
            border:1px solid rgba(34,228,255,.3);
            border-radius:22px;
            box-shadow:0 0 30px rgba(34,228,255,.15), 0 0 60px rgba(122,92,255,.15);
            backdrop-filter:blur(18px);
        }
        .card { overflow:hidden; }
        .card-header { background:linear-gradient(100deg,var(--cyan),var(--violet) 55%,var(--magenta)); color:#05101c; }
        .foto { width:200px; height:200px; object-fit:cover; flex-shrink:0; border:2px solid var(--cyan); box-shadow:0 0 24px var(--cyan); }
        .carousel-inner, .hero-img { border-radius:22px; border:1px solid var(--cyan); box-shadow:0 0 30px rgba(34,228,255,.35); }
        .carousel-item img { aspect-ratio:16/9; object-fit:cover; }
        footer i, footer a i.text-dark { color:var(--cyan)!important; text-shadow:0 0 12px var(--cyan); }
        #backToTop, #themeToggle { border:1px solid var(--cyan); color:var(--cyan); background:var(--kaca); box-shadow:0 0 16px rgba(34,228,255,.5); }
        #themeToggle { width:42px; height:42px; display:flex; align-items:center; justify-content:center; }
    </style>
</head>
<body>
    <!-- nav begin -->
    <nav class="navbar navbar-expand-lg sticky-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">My Daily Journal</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="#">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#about-me">About Me</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#article">Article</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#gallery">Gallery</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#schedule">Schedule</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="login.php" target="_blank">Login</a>
                </li>
            </ul>
            <button id="themeToggle"
                class="btn btn-outline-secondary rounded-circle ms-lg-3"
                type="button"
                aria-label="Ganti tema"
                title="Ganti tema">

                <i id="themeIcon" class="bi bi-sun-fill"></i>

            </button>
        </div>
    </div>
    </nav>
    <!-- nav end -->
     <section id="about-me" class="text-center p-5">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">about me</h1>
            <div class="d-flex flex-column d-sm-flex flex-sm-row align-items-center justify-content-center glass-card p-4 p-md-5">
                <img src="https://ts3.mm.bing.net/th?id=OIP.TVSlasZ0TIjsxb-XMEKUAQHaHb&pid=15.1" class="foto rounded-circle mb-3 mb-sm-0 me-sm-4" width="200" height="200" alt="Profile Picture" />
                <div class="text-sm-start">
                    <h3 class="fw-bold">Rachmad Ibrahim</h3>
                    <p class="text-body-secondary mb-2">Mahasiswa Fakultas Teknologi Cerdas - Universitas Dian Nuswantoro</p>
                    <p class="card-text">
                        Halo! Saya adalah seorang mahasiswa yang sedang menempuh pendidikan di Universitas Dian Nuswantoro. Website My Daily Journal ini dibuat sebagai bagian dari penugasan Ujian Tengah Semester (UTS) mata kuliah Pemrograman Web menggunakan Bootstrap.
                        Kenapa sih website ini bertema tentang alam? Saya memilih tema alam untuk website ini karena saya memiliki hobi mendaki gunung dan menyukai keindahan alam. Bagi saya, mendaki bukan hanya sekadar hobi, tetapi juga menjadi cara untuk melepas penat, 
                        menikmati pemandangan, dan mendapatkan pengalaman baru. Melalui tema ini, saya ingin menampilkan kecintaan saya terhadap alam, khususnya pegunungan, serta membagikan keindahan alam kepada orang lain.
                        Saya juga berharap website ini dapat menjadi media untuk memperkenalkan hobi saya sekaligus mengajak orang lain agar lebih menghargai dan menjaga kelestarian lingkungan.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- hero begin -->
    <section id="hero" class="text-center p-5 text-sm-start">
        <div class="container">
            <div class="d-sm-flex flex-sm-row-reverse align-items-center">
                <img src="gambar/bunga.jpeg" alt="Bunga" class="img-fluid hero-img mb-3 ms-sm-4" width="300" />
                <div>
                    <h1 class="fw-bold display-4">Karhutla Kebakaran Terparah Pada Tahun 2026</h1>
                    <h4 class="lead display-6">Karhutla adalah singkatan dari kebakaran hutan dan lahan. Peristiwa ini terjadi ketika hutan, semak, atau lahan gambut terbakar, baik secara alami maupun karena ulah manusia.</h4>
                    <span id="tanggal"></span>
                    <span id="jam"></span>
                </div>
            </div>
        </div>
    </section>
    <!-- hero end -->
    <section id="schedule" class="text-center p-5">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">schedule</h1>
            <div class="row row-cols-2 row-cols-sm-3 g-4 justify-content-center">
                <div class="col col-sm-4">
                    <div class="card h-100">
                        <div class="card-header fw-bold">SENIN</div>
                        <div class="card-body">
                            <h5 class="card-title">07:00 - 08:40</h5>
                            <p class="card-text">Rekayasa Perangkat Lunak<br>H.3.11</p>
                            <h5 class="card-title">12:30 - 15:00</h5>
                            <p class="card-text">Sistem Operasi<br>H.3.3</p>
                            <h5 class="card-title">18:30 - 20:00</h5>
                            <p class="card-text">Pendidikan Kewarganegaraan<br>Kulino</p>
                        </div>
                        <div class="card-footer">
                            <small class="text-body-secondary">Dosen: Pengampu</small>
                        </div>
                    </div>
                </div>
                <div class="col col-sm-4">
                    <div class="card h-100">
                        <div class="card-header fw-bold">SELASA</div>
                        <div class="card-body">
                            <h5 class="card-title">07:00 - 08:40</h5>
                            <p class="card-text">Etika Profesi<br>H.4.7</p>
                            <h5 class="card-title">14:10 - 15:50</h5>
                            <p class="card-text">Pemrograman Web<br>D.2.K</p>
                        </div>
                        <div class="card-footer">
                            <small class="text-body-secondary">Dosen: Pengampu</small>
                        </div>
                    </div>
                </div>
                <div class="col col-sm-4">
                    <div class="card h-100">
                        <div class="card-header fw-bold">RABU</div>
                        <div class="card-body">
                            <h5 class="card-title">07:00 - 08:40</h5>
                            <p class="card-text">Technopreneurship<br>H.5.7</p>
                            <h5 class="card-title">09:30 - 12:00</h5>
                            <p class="card-text">Logika Informatika<br>H.3.1</p>
                        </div>
                        <div class="card-footer">
                            <small class="text-body-secondary">Dosen: Pengampu</small>
                        </div>
                    </div>
                </div>
                <div class="col col-sm-8">
                    <div class="card h-100">
                        <div class="card-header fw-bold">KAMIS</div>
                        <div class="card-body">
                            <h5 class="card-title">14:10 - 15:50</h5>
                            <p class="card-text">Basis Data<br>H.5.5</p>
                        </div>
                        <div class="card-footer">
                            <small class="text-body-secondary">Dosen: Asisten Praktikum</small>
                        </div>
                    </div>
                </div>
                <div class="col col-sm-4">
                    <div class="card h-100">
                        <div class="card-header fw-bold">JUMAT</div>
                        <div class="card-body">
                            <h5 class="card-title">09:30 - 12:00</h5>
                            <p class="card-text">Probabilitas dan Statistika<br>H.3.1</p>
                            <h5 class="card-title">14:10 - 15:50</h5>
                            <p class="card-text">Basis Data<br>D.3.M</p>
                        </div>
                        <div class="card-footer">
                            <small class="text-body-secondary">Dosen: Pengampu</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- article begin -->
    <section id="article" class="text-center p-5">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">article</h1>
            <div>
                <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
                    <div class="col">
                        <div class="card h-100">
                            <img src="https://www.eigeradventure.com/blog/wp-content/uploads/2024/11/pendakian-gunung-slamet-via-bambangan-696x435.jpg" class="card-img-top" alt="Gunung Slamet" />
                            <div class="card-body">
                                <h5 class="card-title">Gunung Slamet</h5>
                                <p class="card-text">
                                     Gunung Slamet (3.428 mdpl): Gunung tertinggi di Jawa Tengah dengan trek menantang dan panorama 360 derajat.
                                </p>
                            </div>
                            <div class="card-footer">
                                <small class="text-body-secondary">Last updated 3 mins ago</small>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card h-100">
                            <img src="https://muncak.id/storage/eef72ba0-6077-4ea2-95c8-96fdb8ff857b/blog-69f556ce4feba.png" class="card-img-top" alt="Gunung Sumbing" />
                            <div class="card-body">
                                <h5 class="card-title">Gunung Sumbing</h5>
                                <p class="card-text">
                                     Gunung Sumbing (3.371 mdpl): Gunung kembar berdampingan dengan Sindoro yang terkenal dengan kawah aktifnya.
                                </p>
                            </div>
                            <div class="card-footer">
                                <small class="text-body-secondary">Last updated 3 mins ago</small>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card h-100">
                            <img src="https://static.promediateknologi.id/crop/0x0:0x0/1200x0/webp/photo/p1/981/2024/03/09/Sindoro-Sumbing-4211919869.jpeg" class="card-img-top" alt="Gunung Sindoro" />
                            <div class="card-body">
                                <h5 class="card-title">Gunung Sindoro</h5>
                                <p class="card-text">
                                     Gunung Sindoro (3.136 mdpl): Gunung populer dengan padang edelweis dan kawah ganda yang luas.
                                </p>
                            </div>
                            <div class="card-footer">
                                <small class="text-body-secondary">Last updated 3 mins ago</small>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card h-100">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/b/b1/Gunung_Merbabu_2.jpg?utm_source=id.wikipedia.org&utm_campaign=index&utm_content=original" class="card-img-top" alt="Gunung Merbabu" />
                            <div class="card-body">
                                <h5 class="card-title">Gunung Merbabu</h5>
                                <p class="card-text">
                                     Gunung Merbabu (3.145 mdpl): Terkenal dengan hamparan sabana hijau yang luas serta pemandangan langsung ke Gunung Merapi.
                                </p>
                            </div>
                            <div class="card-footer">
                                <small class="text-body-secondary">Last updated 3 mins ago</small>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card h-100">
                            <img src="https://asset.kompas.com/crops/kzuiQRsVlHjH0_qsqxWi-ClOhRI=/0x0:780x520/1200x800/data/photo/2019/06/21/3507694318.jpg" class="card-img-top" alt="Gunung Lawu" />
                            <div class="card-body">
                                <h5 class="card-title">Gunung Lawu</h5>
                                <p class="card-text">
                                     Gunung Lawu (3.265 mdpl): Berada di perbatasan Jateng-Jatim, terkenal dengan situs sejarah/candi, jalur legendaris via Candi Cetho, serta warung tertinggi di Indonesia.
                                </p>
                            </div>
                            <div class="card-footer">
                                <small class="text-body-secondary">Last updated 3 mins ago</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- article end -->


    <!-- gallery begin -->
    <section id="gallery" class="text-center p-5">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">gallery</h1>
            <div id="carouselExample" class="carousel slide">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="https://asset.kompas.com/crops/kzuiQRsVlHjH0_qsqxWi-ClOhRI=/0x0:780x520/1200x800/data/photo/2019/06/21/3507694318.jpg" class="d-block w-100" alt="Gunung Lawu">
                    </div>
                    <div class="carousel-item">
                        <img src="https://static.promediateknologi.id/crop/0x0:0x0/1200x0/webp/photo/p1/981/2024/03/09/Sindoro-Sumbing-4211919869.jpeg" class="d-block w-100" alt="Gunung Sindoro">
                    </div>
                    <div class="carousel-item">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/b/b1/Gunung_Merbabu_2.jpg?utm_source=id.wikipedia.org&utm_campaign=index&utm_content=original" class="d-block w-100" alt="Gunung Merbabu">
                    </div>
                    <div class="carousel-item">
                        <img src="https://muncak.id/storage/eef72ba0-6077-4ea2-95c8-96fdb8ff857b/blog-69f556ce4feba.png" class="d-block w-100" alt="Gunung Sumbing">
                    </div>
                    <div class="carousel-item">
                        <img src="https://www.eigeradventure.com/blog/wp-content/uploads/2024/11/pendakian-gunung-slamet-via-bambangan-696x435.jpg" class="d-block w-100" alt="Gunung Slamet">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>
    <!-- gallery end -->
    
    <!-- footer  begin -->
    <footer class="text-center p-5">
        <div>
            <a href="https://www.instagram.com/braibraq?exln=bWdqOWMwMGszbjY0&utm_source=qr"><i class="bi bi-instagram h2 p-2 text-dark"></i></a>
            <a href="https://twitter.com/udinusofficial"><i class="bi bi-twitter h2 p-2 text-dark"></i></a>
            <a href="https://wa.me/+62123456789"><i class="bi bi-whatsapp h2 p-2 text-dark"></i></a>
        </div>
        <div></div>
    </footer>
    <!-- footer end -->
    <!-- Tombol Back to Top -->
    <button id="backToTop" class="btn rounded-circle position-fixed bottom-0 end-0 m-3 d-none">
        <i class="bi bi-arrow-up" title="Back to Top"></i>
    </button>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
    <script type="text/javascript">
        function tampilWaktu() {
            var waktu = new Date();

            var tanggal = waktu.getDate();
            var bulan = waktu.getMonth();
            var tahun = waktu.getFullYear();
            var jam = waktu.getHours();
            var menit = waktu.getMinutes();
            var detik = waktu.getSeconds();

            var arrBulan = ["1", "2", "3", "4","5","6","7","8","9","10","11","12"];

            var tanggal_full = tanggal + "/" + arrBulan[bulan] + "/" + tahun;
            var jam_full = jam + ":" + menit + ":" + detik;

            document.getElementById("tanggal").innerHTML = tanggal_full;
            document.getElementById("jam").innerHTML = jam_full;
        }

        setInterval(tampilWaktu, 1000);
    </script>
    <script type="text/javascript"> 
        const backToTop = document.getElementById("backToTop");

        window.addEventListener("scroll", function () {
          	if (window.scrollY > 300) {
                backToTop.classList.remove("d-none");
                backToTop.classList.add("d-block");
            } else {
                backToTop.classList.remove("d-block");
                backToTop.classList.add("d-none");
            }
        });

        backToTop.addEventListener("click", function () {
        window.scrollTo({ top: 0, behavior: "smooth" });
        });
    </script>
    <script>
        const themeToggle = document.getElementById("themeToggle");
        const themeIcon = document.getElementById("themeIcon");

        let currentTheme = localStorage.getItem("tema-cyber") || "dark";
        function setTheme(theme) {

            document.documentElement.setAttribute("data-bs-theme", theme);

            if (theme === "dark") {
                themeIcon.className = "bi bi-moon-fill";
                themeIcon.style.color = "#A78BFA";
            } else {
                themeIcon.className = "bi bi-sun-fill";
                themeIcon.style.color = "#EAB308";
            }

            localStorage.setItem("tema-cyber", theme);
        }

        setTheme(currentTheme);

        themeToggle.addEventListener("click", function () {

            currentTheme = currentTheme === "light" ? "dark" : "light";

            setTheme(currentTheme);

        });
    </script>
</body>
</html>