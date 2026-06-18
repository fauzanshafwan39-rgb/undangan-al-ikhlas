<?php
// --- PENGATURAN KONEKSI DATABASE INFINITYFREE ---
$hostname = "sql100.infinityfree.com"; 
$username = "if0_41003981";
$password = "cqFmOcoGM0"; // Password asli dari panel Account Details kamu
$database = "if0_41003981_undangan"; 

// Koneksi ke Database
$conn = mysqli_connect($hostname, $username, $password, $database);

// LOGIKA AJAX UNTUK KIRIM PESAN (Mencegah Redirect)
if(isset($_POST['nama']) && isset($_POST['pesan']) && !isset($_POST['kirim_ucapan_manual'])){
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);
    
    if(mysqli_query($conn, "INSERT INTO bukutamu (nama, pesan) VALUES ('$nama', '$pesan')")){
        echo "success";
    } else {
        echo "error";
    }
    exit; // Stop eksekusi PHP agar tidak merender sisa HTML saat request AJAX
}

// Proses Fallback (Tetap ada agar tidak merubah struktur code asli)
if(isset($_POST['kirim_ucapan_manual'])){
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);
    mysqli_query($conn, "INSERT INTO bukutamu (nama, pesan) VALUES ('$nama', '$pesan')");
    header("Location: " . $_SERVER['PHP_SELF'] . "#bukutamu");
}
?>

<!DOCTYPE html>
<html lang="id" style="scroll-behavior: smooth;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Undangan Haflatul Wada - Al-Ikhlas</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Amiri&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --navy: #0c2340;
            --gold: #d4af37;
            --white: #ffffff;
            --light-gold: #fdfaf0;
        }

        /* Smooth Scroll Global */
        html { scroll-behavior: smooth !important; }

        body { 
            background-color: var(--navy); 
            font-family: 'Poppins', sans-serif; 
            margin: 0;
            overflow-x: hidden;
            -webkit-overflow-scrolling: touch;
        }

        #overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(rgba(12, 35, 64, 0.98), rgba(12, 35, 64, 0.98)), 
                        url('https://www.transparenttextures.com/patterns/arabesque.png');
            z-index: 9999; display: flex; flex-direction: column; justify-content: center; 
            align-items: center; color: white; text-align: center; transition: 0.8s ease;
        }

        .btn-buka {
            background: var(--gold); color: white; border: none; padding: 12px 40px;
            border-radius: 50px; font-weight: 600; cursor: pointer; box-shadow: 0 8px 20px rgba(0,0,0,0.3);
            text-transform: uppercase; letter-spacing: 1px;
        }

        #videoShalawat { position: absolute; width: 1px; height: 1px; opacity: 0; pointer-events: none; }

        .main-container {
            min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center;
            background: url('https://www.transparenttextures.com/patterns/islamic-art.png');
            padding: 40px 15px;
        }

        .card-invitation {
            background: var(--white); border-radius: 30px; max-width: 550px; width: 100%;
            border: 8px double var(--gold); box-shadow: 0 20px 60px rgba(0,0,0,0.5);
            padding: 40px 30px; text-align: center; position: relative;
        }

        .logo-wrapper {
            width: 90px; height: 90px; margin: 0 auto 10px;
            background: var(--white);
            display: flex; align-items: center; justify-content: center;
            /* Animasi Melayang Logo */
            animation: float 3s ease-in-out infinite;
        }
        .logo-wrapper img { width: 100%; height: auto; object-fit: contain; }

        h1 { font-family: 'Great Vibes', cursive; font-size: 3rem; color: var(--gold); margin: 5px 0; }
        .sub-title { font-weight: 700; color: var(--navy); letter-spacing: 0.5px; line-height: 1.4; }

        .event-details {
            background: var(--light-gold); border-radius: 15px; padding: 15px;
            margin: 20px 0; border: 1px dashed var(--gold);
        }

        .speaker-card {
            background: var(--white);
            border: 1px solid #eee;
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            text-align: left;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
            transition: 0.3s;
        }
        .speaker-card:hover { transform: translateY(-3px); box-shadow: 0 6px 12px rgba(0,0,0,0.05); }
        .speaker-icon {
            width: 40px; height: 40px;
            background: var(--navy);
            color: var(--gold);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 1.2rem;
        }
        .speaker-label { font-size: 0.7rem; color: var(--gold); font-weight: 700; text-transform: uppercase; margin: 0; }
        .speaker-name { font-size: 0.9rem; color: var(--navy); font-weight: 600; margin: 0; }

        .img-tokoh-container {
            margin: 20px 0; 
            background: var(--white);
            display: flex; justify-content: center;
            /* Animasi Melayang Tokoh */
            animation: float-tokoh 4s ease-in-out infinite;
        }
        .img-tokoh { width: 100%; max-width: 480px; height: auto; object-fit: contain; }
        .timer-unit { font-size: 0.7rem; text-transform: uppercase; color: #888; display: block; }

        .guestbook-section {
            margin-top: 40px;
            background: #f8f9fa;
            border-radius: 20px;
            padding: 20px;
            text-align: left;
        }
        .comment-display {
            max-height: 300px;
            overflow-y: auto;
            background: white;
            border-radius: 10px;
            padding: 15px;
            margin-top: 20px;
            border: 1px solid #eee;
        }
        .comment-item {
            border-bottom: 1px solid #f1f1f1;
            padding: 10px 0;
        }
        .comment-item:last-child { border: none; }

        .follow-me-section {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        .social-icons a {
            display: inline-flex;
            width: 40px;
            height: 40px;
            background: var(--navy);
            color: var(--gold);
            border-radius: 50%;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            margin: 0 8px;
            transition: 0.3s;
            font-size: 1.2rem;
        }
        .social-icons a:hover {
            background: var(--gold);
            color: var(--navy);
            transform: scale(1.1);
        }

        /* --- VISUAL KALENDER & MAPS BOX --- */
        .visual-box {
            background: #fff;
            border-radius: 15px;
            padding: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            margin: 20px 0;
            border: 1px solid #eee;
        }
        
        .calendar-visual { overflow: hidden; border-radius: 10px; margin-bottom: 10px; }
        .calendar-header-box { background: var(--navy); color: var(--gold); padding: 5px; font-weight: bold; font-size: 0.8rem; }
        .calendar-grid-box { display: grid; grid-template-columns: repeat(7, 1fr); gap: 2px; padding: 10px 5px; font-size: 0.7rem; }
        .day-label { font-weight: bold; color: #888; }
        .date-cell { padding: 5px 0; border-radius: 50%; color: #333; }
        .event-day { background: var(--gold); color: white !important; font-weight: bold; box-shadow: 0 2px 5px rgba(212,175,55,0.5); }

        .btn-visual {
            background: var(--navy);
            color: white !important;
            font-size: 0.8rem;
            padding: 8px 20px;
            border-radius: 50px;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
        }

        .maps-visual-frame { border-radius: 10px; overflow: hidden; border: 1px solid #eee; margin-bottom: 10px; }

        .footer-created {
            margin-top: 30px;
            margin-bottom: 10px;
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.75rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            font-weight: 300;
            text-align: center;
        }

        /* KEYFRAMES UNTUK ELEMEN MELAYANG */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }

        @keyframes float-tokoh {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        /* Notif Sukses Cantik */
        #ajax-notif {
            display: none;
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 15px;
            font-size: 0.8rem;
            font-weight: 600;
            animation: fadeInDown 0.5s;
        }
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body id="body-undangan">

    <div id="overlay">
        <h2 style="font-family: 'Great Vibes', cursive; font-size: 3rem; color: var(--gold);">Undangan</h2>
        <p>Tabligh Akbar & Haflatul Wada</p>
        <button class="btn-buka" onclick="bukaUndangan()">Buka Undangan</button>
    </div>

    <video id="videoShalawat" loop preload="auto">
        <source src="assets/shalawat.mp4" type="video/mp4">
    </video>

    <div class="main-container">
        <div class="card-invitation" data-aos="zoom-in">
            <div class="logo-wrapper" data-aos="fade-down">
                <img src="assets/logo.png" alt="Logo Al-Ikhlas">
            </div>
            
            <p class="small text-muted mb-0">Assalamu’alaikum Warahmatullahi Wabarakatuh</p>
            <p class="mt-3 mb-0 fw-bold text-uppercase" style="color: var(--navy); font-size: 0.9rem;">Tabligh Akbar Dalam Rangka</p>
            <h1 data-aos="fade-up">Haflatul Wada</h1>
            <p class="sub-title small">Sekaligus Uji Kompetensi Bakat Santri (UKBS)<br>Pondok Pesantren Al-Ikhlas</p>
            <p class="mt-2 text-muted" style="font-size: 0.8rem;">Dan Pengistirahatan Sementara Pengajian MT Al-Ikhlas</p>

            <div class="mt-3 p-2 border-top border-bottom" data-aos="fade-in">
                <div id="countdown" class="d-flex justify-content-center gap-3 fw-bold">
                    <div><span id="days">00</span><span class="timer-unit">Hari</span></div>
                    <div><span id="hours">00</span><span class="timer-unit">Jam</span></div>
                    <div><span id="minutes">00</span><span class="timer-unit">Menit</span></div>
                    <div><span id="seconds">00</span><span class="timer-unit">Detik</span></div>
                </div>
            </div>

            <div class="event-details" data-aos="flip-up">
                <div class="row g-0">
                    <div class="col-6 border-end border-warning">
                        <small class="text-muted d-block text-uppercase" style="font-size: 0.65rem;">HARI & TANGGAL</small>
                        <strong style="font-size: 0.95rem;">Sabtu, 07 Feb 2026</strong>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block text-uppercase" style="font-size: 0.65rem;">LOKASI ACARA</small>
                        <strong style="font-size: 0.95rem;">Halaman PP. AL-IKHLAS</strong>
                    </div>
                </div>
            </div>

            <div class="visual-box" data-aos="fade-up">
                <div class="calendar-visual">
                    <div class="calendar-header-box text-uppercase">FEBRUARI 2026</div>
                    <div class="calendar-grid-box">
                        <div class="day-label">M</div><div class="day-label">S</div><div class="day-label">S</div><div class="day-label">R</div><div class="day-label">K</div><div class="day-label">J</div><div class="day-label">S</div>
                        <div class="date-cell">1</div><div class="date-cell">2</div><div class="date-cell">3</div><div class="date-cell">4</div><div class="date-cell">5</div><div class="date-cell">6</div><div class="date-cell event-day">7</div>
                        <div class="date-cell">8</div><div class="date-cell">9</div><div class="date-cell">10</div><div class="date-cell">11</div><div class="date-cell">12</div><div class="date-cell">13</div><div class="date-cell">14</div>
                        <div class="date-cell">15</div><div class="date-cell">16</div><div class="date-cell">17</div><div class="date-cell">18</div><div class="date-cell">19</div><div class="date-cell">20</div><div class="date-cell">21</div>
                        <div class="date-cell">22</div><div class="date-cell">23</div><div class="date-cell">24</div><div class="date-cell">25</div><div class="date-cell">26</div><div class="date-cell">27</div><div class="date-cell">28</div>
                    </div>
                </div>
                <a href="https://calendar.google.com/calendar/render?action=TEMPLATE&text=Haflatul+Wada+PP+Al-Ikhlas&dates=20260207T073000Z/20260207T130000Z&details=Tabligh+Akbar+dan+Haflatul+Wada&location=Pondok+Pesantren+Al-Ikhlas" target="_blank" class="btn-visual">
                    <i class="bi bi-calendar-plus"></i> Simpan Kalender
                </a>
            </div>

            <div class="visual-box" data-aos="fade-up">
                <div class="maps-visual-frame">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.301552554763!2d106.4526543!3d-6.2238478!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e420516b2401f8d%3A0xc33e144d658516d2!2sPondok%20Pesantren%20Salafy%20Al-Ikhlas!5e0!3m2!1sid!2sid!4v1706443355410!5m2!1sid!2sid" 
                        width="100%" height="180" style="border:0; border-radius:10px;" allowfullscreen="" loading="lazy">
                    </iframe>
                </div>
                <a href="https://www.google.com/maps/search/?api=1&query=Pondok+Pesantren+Salafy+Al-Ikhlas+Bunar" target="_blank" class="btn-visual">
                    <i class="bi bi-geo-alt-fill"></i> Buka Google Maps
                </a>
            </div>

            <div class="img-tokoh-container" data-aos="fade-up">
                <img src="assets/tokoh.png" alt="Foto Tokoh" class="img-tokoh">
            </div>

            <div class="mt-4 px-2">
                <div class="speaker-card" data-aos="fade-right">
                    <div class="speaker-icon"><i class="bi bi-mic-fill"></i></div>
                    <div>
                        <p class="speaker-label">Penceramah</p>
                        <p class="speaker-name">KH. Zein Rahmat Nurkholid</p>
                        <p class="mb-0 text-muted" style="font-size: 0.75rem;">Kyai Cepot Muda (Sukabumi)</p>
                    </div>
                </div>

                <div class="speaker-card" data-aos="fade-right" data-aos-delay="100">
                    <div class="speaker-icon"><i class="bi bi-journal-text"></i></div>
                    <div>
                        <p class="speaker-label">Qori</p>
                        <p class="speaker-name">Ust. Maulana</p>
                        <p class="mb-0 text-muted" style="font-size: 0.75rem;">(Tangerang)</p>
                    </div>
                </div>

                <div class="speaker-card" data-aos="fade-right" data-aos-delay="200">
                    <div class="speaker-icon"><i class="bi bi-person-badge-fill"></i></div>
                    <div>
                        <p class="speaker-label">Pimpinan</p>
                        <p class="speaker-name">KH. Suhardi Adimyati, S.Pd.I</p>
                    </div>
                </div>
            </div>

            <div class="guestbook-section" id="bukutamu" data-aos="fade-up">
                <h6 class="fw-bold mb-3 small"><i class="bi bi-chat-heart"></i> Doa & Ucapan</h6>
                
                <div id="ajax-notif">
                    <i class="bi bi-check-circle-fill"></i> Pesan/Doa Anda berhasil terkirim!
                </div>

                <form id="formUcapan">
                    <input type="text" name="nama" id="inputNama" class="form-control form-control-sm mb-2" placeholder="Nama Anda" required>
                    <textarea name="pesan" id="inputPesan" class="form-control form-control-sm mb-2" rows="3" placeholder="Tulis doa atau ucapan Anda..." required></textarea>
                    <button type="submit" id="btnKirim" class="btn btn-dark btn-sm w-100 fw-bold" style="background: var(--navy);">Kirim Pesan</button>
                </form>

                <div class="comment-display" id="areaKomentar">
                    <?php
                    if($conn) {
                        $result = mysqli_query($conn, "SELECT * FROM bukutamu ORDER BY id DESC");
                        if($result) {
                            while($row = mysqli_fetch_array($result)){
                                echo "<div class='comment-item'>
                                        <strong class='small text-navy'>".htmlspecialchars($row['nama'])."</strong>
                                        <p class='mb-0 small text-muted'>".htmlspecialchars($row['pesan'])."</p>
                                      </div>";
                            }
                        }
                    }
                    ?>
                </div>
            </div>

            <div class="follow-me-section" data-aos="fade-up">
                <p class="small fw-bold text-muted mb-3 text-uppercase">Follow Us</p>
                <div class="social-icons">
                    <a href="https://www.instagram.com/pps.alikhlas?igsh=cTNxZHNvenBkMzFy" target="_blank"><i class="bi bi-instagram"></i></a>
                    <a href="https://youtube.com/@suhardiadimyati7515?si=xxTrwaCv6ga4dyeY" target="_blank"><i class="bi bi-youtube"></i></a>
                </div>
            </div>

            <div class="mt-5 mb-4 px-3" data-aos="fade-up">
                <h5 style="font-family: 'Amiri', serif; font-size: 1.3rem; color: var(--navy); line-height: 1.8;">
                    اَللَّهُمَّ انْفَعْنَا بِمَا عَلَّمْتَنَا وَعَلِّمْنَا مَا يَنْفَعُنَا وَزِدْنَا عِلْمًا
                </h5>
                <p class="small text-muted fst-italic mt-2" style="font-size: 0.75rem;">
                    "Ya Allah, berilah manfaat atas apa yang Engkau ajarkan kepada kami, ajarkanlah kami apa yang bermanfaat bagi kami, dan tambahkanlah ilmu kepada kami."
                </p>
            </div>

            <p class="small text-muted mt-5 mb-0 fst-italic">"Tiada kesan tanpa kehadiran Anda"</p>
            <p class="fw-bold">Wassalamu’alaikum Warahmatullahi Wabarakatuh</p>
        </div>

        <div class="footer-created">
            Created by LekSxfnz
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ 
            duration: 1000, 
            once: false, 
            mirror: true 
        });

        const vid = document.getElementById('videoShalawat');
        let isOpened = false;

        function bukaUndangan() {
            isOpened = true;
            vid.volume = 0;
            vid.play();
            let vol = 0;
            const fadeIn = setInterval(() => {
                if (vol < 1) {
                    vol += 0.05;
                    vid.volume = Math.min(vol, 1).toFixed(2);
                } else {
                    clearInterval(fadeIn);
                }
            }, 150);

            const ov = document.getElementById('overlay');
            ov.style.opacity = '0';
            setTimeout(() => {
                ov.style.display = 'none';
                document.body.style.overflow = 'auto';
            }, 800);
        }

        document.addEventListener("visibilitychange", function() {
            if (isOpened) {
                if (document.hidden) {
                    vid.pause();
                } else {
                    vid.play();
                }
            }
        });

        document.getElementById('formUcapan').addEventListener('submit', function(e) {
            e.preventDefault(); 
            
            const btn = document.getElementById('btnKirim');
            const nama = document.getElementById('inputNama').value;
            const pesan = document.getElementById('inputPesan').value;
            const notif = document.getElementById('ajax-notif');
            const areaKomentar = document.getElementById('areaKomentar');

            btn.disabled = true;
            btn.innerText = "Mengirim...";

            const formData = new FormData();
            formData.append('nama', nama);
            formData.append('pesan', pesan);

            fetch(window.location.href, {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                if(data.includes("success")) {
                    notif.style.display = "block";
                    const newComment = document.createElement('div');
                    newComment.className = 'comment-item';
                    newComment.innerHTML = `<strong class='small text-navy'>${nama}</strong><p class='mb-0 small text-muted'>${pesan}</p>`;
                    areaKomentar.insertBefore(newComment, areaKomentar.firstChild);
                    document.getElementById('formUcapan').reset();
                    setTimeout(() => { notif.style.display = "none"; }, 5000);
                } else {
                    alert("Gagal mengirim pesan.");
                }
                btn.disabled = false;
                btn.innerText = "Kirim Pesan";
            })
            .catch(error => {
                btn.disabled = false;
                btn.innerText = "Kirim Pesan";
            });
        });

        const targetDate = new Date("Feb 7, 2026 07:30:00").getTime();
        const countdown = setInterval(function() {
            const now = new Date().getTime();
            const distance = targetDate - now;
            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById("days").innerHTML = days;
            document.getElementById("hours").innerHTML = hours;
            document.getElementById("minutes").innerHTML = minutes;
            document.getElementById("seconds").innerHTML = seconds;

            if (distance < 0) {
                clearInterval(countdown);
                document.getElementById("countdown").innerHTML = "ACARA SEDANG BERLANGSUNG";
            }
        }, 1000);
    </script>
</body>
</html>