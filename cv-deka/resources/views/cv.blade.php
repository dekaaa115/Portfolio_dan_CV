<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Curriculum Vitae — Muhammad Deka Maulana</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=DM+Sans:wght@400;500&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        :root {
            --bg: #0f172a;
            --surface: rgba(30, 41, 59, 0.45);
            --surface2: rgba(51, 65, 85, 0.4);
            --accent: #0ea5e9;
            --accent-dim: #0284c7;
            --text: #f8fafc;
            --muted: #94a3b8;
            --border: rgba(14, 165, 233, 0.2);
            --radius: 16px;
            --ff-head: 'Outfit', sans-serif;
            --ff-body: 'DM Sans', sans-serif;
            --ff-mono: 'JetBrains Mono', monospace;
            --ease: cubic-bezier(.22,1,.36,1);
        }

        [data-theme="light"] {
            --bg: #f8fafc;
            --surface: rgba(255, 255, 255, 0.55);
            --surface2: rgba(241, 245, 249, 0.5);
            --accent: #0284c7;
            --accent-dim: #0369a1;
            --text: #0f172a;
            --muted: #64748b;
            --border: rgba(2, 132, 199, 0.25);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body { 
            font-family: var(--ff-body); 
            background: var(--bg); 
            color: var(--text); 
            line-height: 1.6;
            overflow-x: hidden;
        }

        .bg-glow {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: -1;
        }
        .glow {
            position: absolute;
            width: 500px;
            height: 500px;
            background: var(--accent);
            filter: blur(120px);
            opacity: 0.15;
            border-radius: 50%;
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .glass-card {
            background: var(--surface);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 40px;
            margin-bottom: 24px;
        }

        header {
            text-align: center;
            margin-bottom: 40px;
        }
        .profile-img-container {
            width: 120px;
            height: 120px;
            margin: 0 auto 20px;
            border-radius: 50%;
            border: 2px solid var(--accent);
            overflow: hidden;
            background: var(--surface2);
        }
        .profile-img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .profile-title {
            font-family: var(--ff-head);
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--accent);
            letter-spacing: -1px;
        }
        .profile-subtitle {
            font-size: 1rem;
            color: var(--muted);
            font-family: var(--ff-mono);
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .grid-layout {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 24px;
        }

        @media (max-width: 850px) {
            .grid-layout { grid-template-columns: 1fr; }
        }

        h2 {
            font-family: var(--ff-head);
            font-size: 1.3rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--accent);
        }
        h2::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        .info-list { list-style: none; }
        .info-item { margin-bottom: 15px; font-size: 0.9rem; }
        .info-label { color: var(--accent); font-weight: 600; display: block; font-size: 0.75rem; text-transform: uppercase; }

        .skill-group { margin-bottom: 20px; }
        .skill-group-title { font-size: 0.85rem; color: var(--muted); margin-bottom: 10px; font-weight: 500; }
        .skill-tags { display: flex; flex-wrap: wrap; gap: 8px; }
        .tag { 
            background: var(--surface2); 
            border: 1px solid var(--border); 
            padding: 6px 14px; 
            border-radius: 100px; 
            font-size: 0.8rem;
            font-family: var(--ff-mono);
        }

        .timeline-item {
            position: relative;
            padding-left: 24px;
            border-left: 1px solid var(--border);
            margin-bottom: 30px;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -6px;
            top: 8px;
            width: 11px;
            height: 11px;
            background: var(--accent);
            border-radius: 50%;
        }
        .time-date { font-family: var(--ff-mono); font-size: 0.75rem; color: var(--accent); }
        .time-title { font-weight: 700; font-size: 1rem; margin: 4px 0; }
        .time-desc { font-size: 0.85rem; color: var(--muted); }

        .form-group { margin-bottom: 15px; }
        input {
            width: 100%;
            background: var(--surface2);
            border: 1px solid var(--border);
            padding: 12px;
            border-radius: 8px;
            color: var(--text);
            outline: none;
            font-family: var(--ff-body);
        }
        input:focus { border-color: var(--accent); }
        
        button {
            background: var(--accent);
            color: #0f172a;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            width: 100%;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.8rem;
        }
        button:hover { background: var(--accent-dim); transform: translateY(-2px); }

        #ajax-response {
            margin-top: 15px;
            padding: 12px;
            border-radius: 8px;
            font-size: 0.85rem;
            display: none;
            text-align: center;
        }
        .success { background: rgba(14, 165, 233, 0.1); border: 1px solid var(--border); color: var(--accent); }
    </style>
</head>
<body>

    <div class="bg-glow">
        <div class="glow" style="top: -10%; left: -10%;"></div>
        <div class="glow" style="bottom: -10%; right: -10%;"></div>
    </div>

    <div class="container">
        <header class="glass-card">
            <div class="profile-img-container">
                <img src="{{ asset('assets/profile.jpeg') }}" alt="Muhammad Deka Maulana">
            </div>
            <h1 class="profile-title">Muhammad Deka Maulana</h1>
            <p class="profile-subtitle">Software Engineer & Fullstack Developer</p>
        </header>

        <div class="grid-layout">
            <aside>
                <section class="glass-card">
                    <h2>Kontak</h2>
                    <div class="info-list">
                        <div class="info-item">
                            <span class="info-label">Domisili</span>
                            Purbalingga, Jawa Tengah
                        </div>
                        <div class="info-item">
                            <span class="info-label">Github</span>
                            github.com/dekaaa115
                        </div>
                    </div>
                </section>

                <section class="glass-card">
                    <h2>Keahlian Utama</h2>
                    
                    <div class="skill-group">
                        <div class="skill-group-title">Backend & Database</div>
                        <div class="skill-tags">
                            <span class="tag">PHP 8</span>
                            <span class="tag">Laravel 12</span>
                            <span class="tag">Python</span>
                            <span class="tag">REST API</span>
                            <span class="tag">MySQL</span>
                            <span class="tag">PostgreSQL</span>
                        </div>
                    </div>

                    <div class="skill-group">
                        <div class="skill-group-title">Frontend & UI</div>
                        <div class="skill-tags">
                            <span class="tag">JavaScript (ES6+)</span>
                            <span class="tag">HTML5 & CSS3</span>
                            <span class="tag">Tailwind CSS</span>
                            <span class="tag">AJAX / Fetch API</span>
                            <span class="tag">Filament</span>
                        </div>
                    </div>

                    <div class="skill-group">
                        <div class="skill-group-title">Architecture & Tools</div>
                        <div class="skill-tags">
                            <span class="tag">Git & GitHub</span>
                            <span class="tag">MVC Pattern</span>
                            <span class="tag">Repository Pattern</span>
                            <span class="tag">Postman</span>
                            <span class="tag">Composer</span>
                            <span class="tag">NPM</span>
                        </div>
                    </div>

                    <div class="skill-group">
                        <div class="skill-group-title">AI & Computer Vision</div>
                        <div class="skill-tags">
                            <span class="tag">YOLOv11</span>
                            <span class="tag">Machine Learning</span>
                            <span class="tag">Data Processing</span>
                        </div>
                    </div>
                </section>

                <section class="glass-card">
                    <h2>Verifikasi</h2>
                    <form id="cv-form">
                        <div class="form-group">
                            <input type="text" id="user-name" placeholder="Nama Lengkap" required>
                        </div>
                        <button type="submit" id="btn-submit">Kirim via AJAX</button>
                    </form>
                    <div id="ajax-response"></div>
                </section>
            </aside>

            <main>
                <section class="glass-card">
                    <h2>Pendidikan</h2>
                    <div class="timeline-item">
                        <div class="time-date">2023 — Sekarang</div>
                        <div class="time-title">Telkom University Purwokerto</div>
                        <div class="time-desc">S1 Teknik Informatika. Saat ini menempuh semester 6 dengan fokus pada rekayasa perangkat lunak, pengembangan sistem web terintegrasi, dan implementasi kecerdasan buatan.</div>
                    </div>
                </section>

                <section class="glass-card">
                    <h2>Pengalaman Profesional & Proyek</h2>
                    <div class="timeline-item">
                        <div class="time-date">2026</div>
                        <div class="time-title">Fullstack Developer — PT Aliqa</div>
                        <div class="time-desc">Merancang dan mengembangkan sistem informasi komunitas berbasis web terpadu. Bertanggung jawab penuh (End-to-End) mulai dari perancangan skema database, pembuatan API, hingga implementasi antarmuka untuk fitur autentikasi presensi, manajemen donasi, dan pencatatan log aktivitas menggunakan framework Laravel.</div>
                    </div>
                    <div class="timeline-item">
                        <div class="time-date">2026</div>
                        <div class="time-title">Backend Architect — FootVibe E-Commerce</div>
                        <div class="time-desc">Membangun arsitektur backend untuk platform e-commerce berskala menengah menggunakan Laravel 12. Mengimplementasikan Service Repository Pattern untuk memastikan kode yang modular, testable, dan mudah dikembangkan. Integrasi dengan antarmuka berbasis Tailwind CSS.</div>
                    </div>
                    <div class="timeline-item">
                        <div class="time-date">2026</div>
                        <div class="time-title">AI Engineer — Road Damage Detection System</div>
                        <div class="time-desc">Melakukan riset terapan di bidang Computer Vision untuk mendeteksi dan mengklasifikasikan kerusakan infrastruktur jalan raya. Menggunakan arsitektur mutakhir YOLOv11 dan memproses dataset visual skala besar dari Roboflow.</div>
                    </div>
                    <div class="timeline-item">
                        <div class="time-date">2025</div>
                        <div class="time-title">Data Engineer — NLP Sentiment Analysis</div>
                        <div class="time-desc">Membangun pipeline data untuk menganalisis sentimen pengguna dari ulasan produk digital (Telkomsel). Melakukan pembersihan data, tokenisasi, dan klasifikasi teks menggunakan Python, Sastrawi, dan Natural Language Toolkit (NLTK).</div>
                    </div>
                </section>
            </main>
        </div>
    </div>

    <script>
        document.getElementById('cv-form').addEventListener('submit', function(e) {
            e.preventDefault();

            const btn = document.getElementById('btn-submit');
            const responseDiv = document.getElementById('ajax-response');
            const nameValue = document.getElementById('user-name').value;
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            btn.disabled = true;
            btn.innerText = 'MEMPROSES...';

            fetch('/cv-action', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ name: nameValue })
            })
            .then(res => {
                if (!res.ok) throw new Error(res.status);
                return res.json();
            })
            .then(data => {
                responseDiv.style.display = 'block';
                responseDiv.className = 'success';
                responseDiv.innerText = data.message;
                btn.disabled = false;
                btn.innerText = 'KIRIM VIA AJAX';
            })
            .catch(err => {
                console.error(err);
                alert('Gagal menghubungi server');
                btn.disabled = false;
                btn.innerText = 'KIRIM VIA AJAX';
            });
        });
    </script>
</body>
</html>