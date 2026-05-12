<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman Kelulusan 2026 - SMA PGRI 1 Subang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">    
    <style>   
        :root {
            --primary: #6366f1;
            --secondary: #10b981;
            --dark: #0f172a;
            --text-gray: #64748b;
            --light-bg: #f8fafc;
            --white: #ffffff;
            --border-light: #e2e8f0;
            --accent-gradient: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 50%, #e8eaf6 100%);
            color: var(--dark);
            line-height: 1.6;
            min-height: 100vh;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(99, 102, 241, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(16, 185, 129, 0.06) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(168, 85, 247, 0.04) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 25px 8%;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid var(--border-light);
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .brand-text h1 {
            font-size: 24px;
            font-weight: 800;
            color: var(--dark);
        }

        .brand-text p {
            font-size: 13px;
            color: var(--primary);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-login {
            background: var(--dark); /* Dipercantik jadi gelap elegan */
            color: white;
            padding: 14px 28px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            background: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.3);
        }

        .hero {
            padding: 100px 8%;
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 60px;
            align-items: center;
            background: linear-gradient(135deg, rgba(245, 247, 250, 0.8) 0%, rgba(255, 255, 255, 0.9) 100%);
            position: relative;
            backdrop-filter: blur(10px);
            border-radius: 0 0 40px 40px;
            margin-bottom: 40px;
        }

        .hero-content .badge {
            background: #eef2ff;
            color: var(--primary);
            padding: 12px 24px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 30px;
            border: 1px solid #e0e7ff;
        }

        .hero-content h2 {
            font-size: 56px;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 25px;
            color: var(--dark);
        }

        .hero-content h2 span {
            background: var(--accent-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-content p {
            color: var(--text-gray);
            font-size: 18px;
            max-width: 500px;
            margin-bottom: 40px;
        }

        .official-badge {
            display: flex;
            align-items: center;
            gap: 15px;
            background: rgba(255, 255, 255, 0.9);
            padding: 20px 25px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            border-left: 4px solid var(--secondary);
            backdrop-filter: blur(10px);
        }

        .card-cek {
            background: rgba(255, 255, 255, 0.95);
            padding: 50px 40px;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            text-align: center;
            border: 1px solid var(--border-light);
            backdrop-filter: blur(20px);
            position: relative;
        }

        .grad-cap-icon {
            background: var(--accent-gradient);
            width: 85px;
            height: 85px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            color: white;
            font-size: 38px;
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);
        }

        .card-cek h3 {
            font-size: 26px;
            font-weight: 800;
            margin-bottom: 10px;
            color: var(--dark);
        }

        .card-cek .instruction {
            font-size: 15px;
            color: var(--text-gray);
            margin-bottom: 30px;
        }

        .input-group {
            text-align: left;
            margin-top: 30px;
            width: 100%;
        }

        .input-group label {
            display: block;
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 15px;
            color: var(--dark);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary);
            font-size: 20px;
        }

        .input-wrapper input {
            width: 100%;
            padding: 18px 18px 18px 55px;
            border: 2px solid var(--border-light);
            border-radius: 16px;
            font-size: 17px;
            font-weight: 600;
            outline: none;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.8);
        }

        .input-wrapper input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
            background: var(--white);
        }

        .btn-submit {
            width: 100%;
            background: var(--dark);
            color: white;
            border: none;
            padding: 20px;
            border-radius: 16px;
            font-weight: 800;
            font-size: 17px;
            margin-top: 30px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
        }

        .btn-submit:hover {
            background: var(--primary);
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(99, 102, 241, 0.3);
        }

        .btn-submit.loading {
            background: var(--secondary);
            cursor: not-allowed;
            position: relative;
            overflow: hidden;
        }

        .btn-submit.loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 20px;
            height: 20px;
            margin: -10px 0 0 -10px;
            border: 2px solid transparent;
            border-top-color: white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        .btn-submit.loading span {
            opacity: 0;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Countdown Overlay */
        .countdown-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(20px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            flex-direction: column;
            color: white;
        }

        .countdown-overlay.active {
            display: flex;
        }

        .countdown-content {
            text-align: center;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            padding: 60px 40px;
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
        }

        .countdown-icon {
            background: var(--accent-gradient);
            width: 100px;
            height: 100px;
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            font-size: 40px;
            box-shadow: 0 15px 30px rgba(99, 102, 241, 0.4);
        }

        .countdown-timer {
            font-size: 72px;
            font-weight: 800;
            background: var(--accent-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin: 20px 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .countdown-text {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 10px;
            color: rgba(255, 255, 255, 0.9);
        }

        .countdown-nisn {
            background: rgba(255, 255, 255, 0.2);
            padding: 12px 20px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 18px;
            color: white;
            margin-top: 20px;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .security-notice {
            margin-top: 30px;
            background: #ecfdf5;
            padding: 15px 20px;
            border-radius: 12px;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-left: 4px solid var(--secondary);
        }

        .features {
            padding: 120px 8%;
            background: linear-gradient(135deg, rgba(245, 247, 250, 0.7) 0%, rgba(232, 234, 246, 0.5) 100%);
            text-align: center;
            position: relative;
        }

        .features-header h2 {
            font-size: 40px;
            font-weight: 800;
            margin-bottom: 70px;
            color: var(--dark);
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
        }

        .feature-card {
            padding: 45px 30px;
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid var(--border-light);
            border-radius: 20px;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .feature-card:hover {
            box-shadow: 0 20px 40px rgba(0,0,0,0.06);
            transform: translateY(-8px);
            border-color: var(--primary);
        }

        .f-icon {
            width: 75px;
            height: 75px;
            border-radius: 20px;
            margin: 0 auto 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: var(--primary);
            background: #f5f3ff;
        }

        footer {
            background: linear-gradient(135deg, var(--dark) 0%, #1e293b 100%);
            color: white;
            padding: 90px 8% 40px;
            border-radius: 40px 40px 0 0;
            position: relative;
            overflow: hidden;
        }

        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--primary), var(--secondary), transparent);
        }

        .social-links a:hover {
            background: var(--primary);
        }

        @media (max-width: 768px) {
            .feature-grid { grid-template-columns: 1fr; }
            .hero { grid-template-columns: 1fr; text-align: center; }
            .hero-content h2 { font-size: 42px; }
            .countdown-timer { font-size: 48px; }
        }
    </style>
</head>
<body>

    <nav>
        <div class="logo-section">
            <div class="brand-text">
                <h1>SMA PGRI 1 SUBANG</h1>
                <p>Berakhlak, Cerdas, Berprestasi</p>
            </div>
        </div>
        <a href="<?= base_url('login'); ?>" class="btn-login"><i class="fa-solid fa-user-shield"></i> Login Sistem</a>
    </nav>

    <section class="hero">
        <div class="hero-content">
            <div class="badge"><i class="fa-solid fa-calendar-check"></i> Tahun Pelajaran 2025/2026</div>
            <h2>Pengumuman<br><span>Kelulusan</span> 2026</h2>
            <p>Selamat datang di layanan mandiri cek kelulusan siswa. Masukkan NISN resmi Anda untuk melihat hasil akhir.</p>
            
            <div class="official-badge">
                <i class="fa-solid fa-circle-check" style="color: var(--secondary); font-size: 28px;"></i>
                <div>
                    <strong style="font-size:15px;">Sistem Informasi Resmi</strong>
                    <br>
                    <small style="color: var(--text-gray);">Validitas data dijamin 100% dari sekolah.</small>
                </div>
            </div>
        </div>

        <div class="card-cek">
            <div class="grad-cap-icon">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
            <h3>Cek Kelulusan</h3>
            <p class="instruction">Masukkan NISN Anda untuk melihat hasil.</p>

            <?php if(isset($error)): ?>
                <div class="error-message" style="background: #fee2e2; color: #dc2626; padding: 15px; border-radius: 12px; margin-bottom: 20px; border-left: 4px solid #dc2626; text-align: left;">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    NISN tidak ditemukan atau data belum tersedia.
                </div>
            <?php endif; ?>

            <form id="cekForm" action="<?= base_url('proses-cek') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="nisn-group">
                    <label>Nomor Induk Siswa Nasional</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-id-card"></i>
                        <input type="text" name="nisn_input" id="nisnInput" placeholder="Masukkan 10 digit NISN" required autocomplete="off" maxlength="10">
                    </div>
                </div>
                <button type="submit" class="btn-submit" id="submitBtn">
                    <span><i class="fa-solid fa-magnifying-glass"></i> Lihat Hasil Sekarang</span>
                </button>
            </form>
            
            <div class="security-notice">
                <i class="fa-solid fa-shield-halved" style="color: var(--secondary);"></i>
                <span style="color: #047857; font-weight: 600;">Data Anda aman. Sistem menggunakan enkripsi penuh.</span>
            </div>
        </div>
    </section>

    <!-- Countdown Overlay -->
    <div class="countdown-overlay" id="countdownOverlay">
        <div class="countdown-content">
            <div class="countdown-icon">
                <i class="fa-solid fa-clock-rotate-right"></i>
            </div>
            <div class="countdown-text">Sedang memproses data...</div>
            <div class="countdown-timer" id="countdownTimer">5</div>
            <div class="countdown-text">Mengambil hasil kelulusan untuk</div>
            <div class="countdown-nisn" id="displayNISN">0000000000</div>
        </div>
    </div>

    <section class="features">
        <div class="features-header">
            <span style="color: var(--primary); font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px;">Keunggulan Sistem</span>
            <h2>Kenapa Memakai Sistem Digital?</h2>
        </div>
        
        <div class="feature-grid">
            <div class="feature-card">
                <div class="f-icon"><i class="fa-solid fa-shield-heart"></i></div>
                <h4>Aman & Akurat</h4>
                <p>Data tersinkronisasi langsung dengan database pusat kurikulum sekolah.</p>
            </div>
            <div class="feature-card">
                <div class="f-icon" style="color: #f59e0b; background: #fffbeb;"><i class="fa-solid fa-bolt"></i></div>
                <h4>Hasil Instan</h4>
                <p>Cek hasil kelulusan dalam hitungan detik secara real-time.</p>
            </div>
            <div class="feature-card">
                <div class="f-icon" style="color: #10b981; background: #f0fdf4;"><i class="fa-solid fa-file-invoice"></i></div>
                <h4>Resmi & Valid</h4>
                <p>Format pengumuman sesuai dengan standar dokumen resmi kependidikan.</p>
            </div>
            <div class="feature-card">
                <div class="f-icon" style="color: #6366f1; background: #f5f3ff;"><i class="fa-solid fa-user-lock"></i></div>
                <h4>Privasi Siswa</h4>
                <p>Hanya pemilik NISN yang sah yang dapat mengakses detail kelulusan pribadi.</p>
            </div>
        </div>
    </section>

    <footer>
        <div class="footer-grid" style="display: grid; grid-template-columns: 1.5fr 1fr 1fr; gap: 60px; margin-bottom: 60px;">
            <div class="footer-col">
                <h4>SMA PGRI 1 SUBANG</h4>
                <p style="color: #94a3b8;">Mencetak generasi yang berakhlak mulia, cerdas dalam berpikir, dan berprestasi di tingkat nasional maupun internasional.</p>
                <div class="social-links" style="display: flex; gap: 15px; margin-top: 25px;">
                    <a href="#" style="width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; background: rgba(255,255,255,0.1); color: white;"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" style="width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; background: rgba(255,255,255,0.1); color: white;"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" style="width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; background: rgba(255,255,255,0.1); color: white;"><i class="fa-brands fa-youtube"></i></a>
                    <a href="#" style="width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; background: rgba(255,255,255,0.1); color: white;"><i class="fa-solid fa-globe"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h4 style="margin-bottom: 30px;">Informasi Kontak</h4>
                <p style="color: #94a3b8;"><i class="fa-solid fa-location-dot" style="margin-right:12px; color: var(--primary);"></i> Jl. Otto Iskandardinata No. 83, Subang, Jawa Barat 41211</p>
                <p style="color: #94a3b8;"><i class="fa-solid fa-phone" style="margin-right:12px; color: var(--primary);"></i> (0260) 411408</p>
                <p style="color: #94a3b8;"><i class="fa-solid fa-envelope" style="margin-right:12px; color: var(--primary);"></i> info@smapgri1subang.sch.id</p>
            </div>
            <div class="footer-col">
                <h4 style="margin-bottom: 30px;">Navigasi</h4>
                <a href="#" style="color: #94a3b8; display: block; margin-bottom: 10px; text-decoration: none;">Cek Kelulusan</a>
                <a href="#" style="color: #94a3b8; display: block; margin-bottom: 10px; text-decoration: none;">Bantuan Teknis</a>
                <a href="#" style="color: #94a3b8; display: block; margin-bottom: 10px; text-decoration: none;">Kebijakan Privasi</a>
            </div>
        </div>
        <div class="copyright" style="text-align: center; padding-top: 40px; border-top: 1px solid rgba(255,255,255,0.1); color: #94a3b8;">
            &copy; 2026 CAPSTONE PROJECT • SMA PGRI 1 SUBANG
        </div>
    </footer>

<script>
    document.getElementById('cekForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const submitBtn = document.getElementById('submitBtn');
        const nisnInput = document.getElementById('nisnInput').value;
        const countdownOverlay = document.getElementById('countdownOverlay');
        const countdownTimer = document.getElementById('countdownTimer');
        const displayNISN = document.getElementById('displayNISN');
        const countdownText = document.querySelector('.countdown-text');
        
        // 1. Tombol kasih efek loading
        submitBtn.classList.add('loading');
        displayNISN.textContent = nisnInput;
        
        // 2. Munculkan overlay
        countdownOverlay.classList.add('active');
        
        let timeLeft = 5;
        countdownTimer.textContent = timeLeft;
        
        const countdownInterval = setInterval(() => {
            timeLeft--;
            
            if (timeLeft > 0) {
                countdownTimer.textContent = timeLeft;
            } else {
                clearInterval(countdownInterval);
                
                countdownTimer.innerHTML = '<div class="spinner-border text-primary" role="status"></div>';
                
                countdownText.textContent = "Sedang mengambil data dari server...";
                
                document.getElementById('cekForm').submit();
            }
        }, 1000);
    });
</script>

</body>
</html>