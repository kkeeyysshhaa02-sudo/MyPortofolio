<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fff9f5">
    <meta name="description" content="Portofolio Wyanet In Nakeisha: perjalanan belajar web, organisasi, dan kreativitas.">
    <title>Wyanet In Nakeisha — Portofolio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip-link" href="#main">Lewati ke konten</a>
    <header class="site-header">
        <nav class="navigation page-shell" aria-label="Navigasi utama">
            <a class="brand" href="#home" aria-label="Portofolio Wyanet In Nakeisha"><span class="brand-mark">PW</span><span>Wyanet<span class="brand-dot">.</span></span></a>
            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-menu" aria-label="Buka menu navigasi">
                <span></span><span></span>
            </button>
            <div class="nav-links" id="primary-menu">
                <a href="#home">Beranda</a>
                <a href="#about">Tentang</a>
                <a href="#skills">Skills</a>
                <a href="#journey">Perjalanan</a>
                <a href="#projects">Portofolio</a>
                <a href="#certificates">Sertifikat</a>
                <a href="#gallery">Galeri</a>
                <a href="#music">Playlist</a>
                <a class="nav-contact" href="#contact">Kontak <span aria-hidden="true">↗</span></a>
            </div>
        </nav>
    </header>

    <main id="main">
        <section class="hero page-shell" id="home" aria-labelledby="hero-title">
            <div class="hero-copy reveal">
                <p class="eyebrow"><span class="eyebrow-star" aria-hidden="true">✳</span> PELAJAR · PENCINTA WEB &amp; CERITA <span class="eyebrow-star" aria-hidden="true">✳</span></p>
                <h1 id="hero-title">Hai, aku <span class="name-highlight">Wyanet.</span><br>Selamat datang di <span class="script-word">Portofolioku</span><span class="title-period">!</span></h1>
                <p class="hero-description">Belajar bikin website, tumbuh lewat organisasi, dan mengumpulkan cerita dari setiap kegiatan. Ini ruang kecil untuk membagikan semuanya.</p>
                <div class="hero-actions">
                    <a class="button button-dark" href="#journey">Lihat perjalananku <span aria-hidden="true">↗</span></a>
                    <a class="text-link" href="#about">Kenalan lebih dekat <span aria-hidden="true">↓</span></a>
                </div>
                <div class="hero-note"><span class="status-dot" aria-hidden="true"></span> Aktif di OSIS, jurnalistik, basket &amp; dunia kreatif</div>
            </div>

            <div class="hero-visual reveal" aria-label="Foto profil Wyanet" role="group">
                <div class="visual-wash"></div>
                <div class="visual-spark spark-one" aria-hidden="true">✳</div>
                <div class="visual-spark spark-two" aria-hidden="true">✦</div>
                <div class="visual-spark spark-three" aria-hidden="true">·</div>
                <div class="orbit orbit-one" aria-hidden="true"></div>
                <div class="orbit orbit-two" aria-hidden="true"></div>
                <div class="portrait-frame" data-tilt-card>
                    <img class="portrait-photo" src="{{ asset('images/profile-photo.jpg') }}" alt="Potret Wyanet In Nakeisha">
                    <span class="portrait-reflection" aria-hidden="true"></span>
                </div>
                <div class="hero-sticker sticker-code"><span aria-hidden="true">PW</span><small>cerita kecil, mimpi besar</small></div>
                <div class="hero-sticker sticker-note"><span aria-hidden="true">♡</span><small>OSIS · jurnalistik · basket</small></div>
                <div class="visual-caption"><span>KENAL LEBIH DEKAT</span><span>✿</span><span>WI N.</span></div>
            </div>
            <a class="scroll-cue" href="#about" aria-label="Gulir ke bagian tentang">SCROLL PELAN-PELAN <span aria-hidden="true">↓</span></a>
        </section>

        <section class="about section-pad" id="about" aria-labelledby="about-title">
            <div class="page-shell about-grid">
                <div class="section-intro reveal">
                    <p class="eyebrow">01 — TENTANG AKU</p>
                    <h2 id="about-title">Sedang belajar,<br><span class="serif-accent">selalu penasaran.</span></h2>
                </div>
                <div class="about-copy reveal">
                    <p class="about-lead">Hai! Aku <strong>Wyanet In Nakeisha</strong>, pelajar yang senang belajar hal baru, bekerja dalam tim, dan menuangkan ide lewat tulisan maupun karya digital.</p>
                    <p>Di sekolah, aku mengikuti OSIS selama dua periode di Sekbid Nasionalisme, PBB untuk upacara 17 Agustus, ekstrakurikuler jurnalistik, dan basket. Aku juga belajar HTML, CSS, JavaScript, PHP, dan Laravel. Halaman ini merekam karya, kegiatan, serta cerita yang ingin kubagikan.</p>
                    <div class="about-facts">
                        <div><span class="fact-icon fact-pink" aria-hidden="true">✿</span><span><strong>Belajar dengan praktik</strong><small>coba · buat · perbaiki</small></span></div>
                        <div><span class="fact-icon fact-green" aria-hidden="true">↗</span><span><strong>Terbuka pada hal baru</strong><small>satu hari, satu hal baru</small></span></div>
                    </div>
                </div>
            </div>
            <div class="marquee" aria-label="Kata-kata penyemangat dalam berbagai bahasa">
                <div class="marquee-track" aria-hidden="true">
                    <span>Semangat!</span><i>✳</i><span>Fighting!</span><i>♡</i><span>Keep it up!</span><i>✳</i><span>화이팅!</span><i>♡</i><span>頑張って!</span><i>✳</i><span>加油!</span><i>♡</i><span>¡Ánimo!</span><i>✳</i><span>Courage!</span><i>♡</i><span>Durchhalten!</span><i>✳</i><span>Kaya mo yan!</span><i>♡</i><span>Давай!</span><i>✳</i>
                    <span>Semangat!</span><i>✳</i><span>Fighting!</span><i>♡</i><span>Keep it up!</span><i>✳</i><span>화이팅!</span><i>♡</i><span>頑張って!</span><i>✳</i><span>加油!</span><i>♡</i><span>¡Ánimo!</span><i>✳</i><span>Courage!</span><i>♡</i><span>Durchhalten!</span><i>✳</i><span>Kaya mo yan!</span><i>♡</i><span>Давай!</span><i>✳</i>
                </div>
            </div>
        </section>

        <section class="skills section-pad page-shell" id="skills" aria-labelledby="skills-title">
            <div class="section-heading reveal">
                <div><p class="eyebrow">02 — YANG SEDANG KUPLAJARI</p><h2 id="skills-title">Tools di <span class="serif-accent">meja belajarku.</span></h2></div>
                <p>Masih terus berproses—ini beberapa bahasa dan tools yang sedang aku pelajari.</p>
            </div>
            <div class="skills-board reveal">
                <article class="skill-card skill-rose"><span class="skill-icon" aria-hidden="true">&lt;/&gt;</span><div><h3>HTML</h3><p>Menyusun struktur halaman yang rapi dan bermakna.</p></div><span class="skill-index">01</span></article>
                <article class="skill-card skill-peach"><span class="skill-icon" aria-hidden="true">✳</span><div><h3>CSS</h3><p>Menghidupkan warna, tata letak, dan interaksi visual.</p></div><span class="skill-index">02</span></article>
                <article class="skill-card skill-lilac"><span class="skill-icon" aria-hidden="true">JS</span><div><h3>JavaScript</h3><p>Menambahkan perilaku dan fungsi pada sebuah website.</p></div><span class="skill-index">03</span></article>
                <article class="skill-card skill-leaf"><span class="skill-icon" aria-hidden="true">PHP</span><div><h3>PHP</h3><p>Mengenal logika di balik halaman web dinamis.</p></div><span class="skill-index">04</span></article>
                <article class="skill-card skill-yellow"><span class="skill-icon" aria-hidden="true">L</span><div><h3>Laravel</h3><p>Mencoba framework untuk membangun aplikasi web.</p></div><span class="skill-index">05</span></article>
                <article class="skill-card skill-blue"><span class="skill-icon" aria-hidden="true">⌘</span><div><h3>Git &amp; GitHub</h3><p>Belajar menyimpan, mengelola, dan membagikan kode.</p></div><span class="skill-index">06</span></article>
            </div>
            <p class="skills-footnote"><span aria-hidden="true">✦</span> Semua hal hebat dimulai dari rasa ingin tahu.</p>
        </section>

        <section class="journey section-pad" id="journey" aria-labelledby="journey-title">
            <div class="page-shell">
                <div class="section-heading reveal">
                    <div><p class="eyebrow">03 — PENDIDIKAN &amp; PENGALAMAN</p><h2 id="journey-title">Tumbuh di <span class="serif-accent">luar ruang kelas.</span></h2></div>
                    <p>Belajar bareng teman-teman, berani ambil tanggung jawab, dan mengumpulkan pengalaman baru.</p>
                </div>
                <div class="journey-grid">
                    <section class="journey-column reveal" aria-labelledby="education-title">
                        <div class="journey-column-heading"><span class="journey-icon journey-icon-pink" aria-hidden="true">✿</span><div><p class="eyebrow">BELAJAR &amp; BERTUMBUH</p><h3 id="education-title">Pendidikan</h3></div></div>
                        <article class="journey-card education-card">
                            <span class="journey-period">SAAT INI</span>
                            <h4>Menempuh pendidikan</h4>
                            <p class="journey-place">Kelas XI-2 · Jurusan RPL</p>
                            <p>Sedang menempuh pendidikan di sekolah menengah kejuruan. Nama sekolah dapat dilengkapi di sini.</p>
                        </article>
                    </section>
                    <section class="journey-column reveal" aria-labelledby="experience-title">
                        <div class="journey-column-heading"><span class="journey-icon journey-icon-green" aria-hidden="true">↗</span><div><p class="eyebrow">ORGANISASI &amp; KEGIATAN</p><h3 id="experience-title">Pengalaman</h3></div></div>
                        <div class="experience-list">
                            <article class="journey-card experience-card"><span class="journey-period">2 PERIODE</span><h4>OSIS · Sekbid Nasionalisme</h4><p>Mengikuti kepengurusan OSIS selama dua periode dan terlibat dalam kegiatan yang menumbuhkan semangat kebangsaan.</p></article>
                            <article class="journey-card experience-card"><span class="journey-period">17 AGUSTUS</span><h4>Paskib · PBB 17 Agustus</h4><p>Ikut serta dalam Pasukan Pengibar Bendera dan kegiatan baris-berbaris saat upacara peringatan kemerdekaan.</p></article>
                            <article class="journey-card experience-card"><span class="journey-period">EKSTRAKURIKULER</span><h4>Jurnalistik · Rajawali</h4><p>Melatih kreativitas, rasa ingin tahu, dan cara bercerita melalui ekstrakurikuler jurnalistik Rajawali.</p></article>
                            <article class="journey-card experience-card"><span class="journey-period">EKSTRAKURIKULER</span><h4>Basket</h4><p>Belajar kerja sama, komunikasi, dan semangat bermain bersama tim.</p></article>
                        </div>
                    </section>
                </div>
            </div>
        </section>

        <section class="projects section-pad" id="projects" aria-labelledby="projects-title">
            <div class="page-shell">
                <div class="section-heading reveal">
                    <div><p class="eyebrow">04 — PORTOFOLIO</p><h2 id="projects-title">Proses belajarku, <span class="serif-accent">di GitHub.</span></h2></div>
                    <p>Repositori publik dari akun GitHub-ku. Buka salah satu karya atau kunjungi profil untuk melihat semuanya.</p>
                </div>
                <div class="portfolio-stats reveal" aria-live="polite" aria-atomic="true">
                    <span class="portfolio-count" id="portfolio-count">—</span>
                    <span class="portfolio-count-label">repositori publik</span>
                    <span class="portfolio-last-updated" id="github-status" role="status">Menghubungkan ke GitHub...</span>
                </div>
                <div class="project-grid" id="project-grid" aria-live="polite"></div>
                <button class="project-toggle" id="project-toggle" type="button" aria-controls="project-grid" aria-expanded="false" data-more-label="Lihat selengkapnya" data-less-label="Tampilkan lebih sedikit" hidden>Lihat selengkapnya <span aria-hidden="true">↓</span></button>
                <a class="github-profile-link" id="github-profile-link" href="https://github.com/kkeeyysshhaa02-sudo" target="_blank" rel="noopener noreferrer">Lihat profil GitHub <span aria-hidden="true">↗</span></a>
            </div>
        </section>

        <section class="certificates section-pad page-shell" id="certificates" aria-labelledby="certificates-title">
            <div class="section-heading reveal">
                <div><p class="eyebrow">05 — SERTIFIKAT</p><h2 id="certificates-title">Setiap proses <span class="serif-accent">punya arti.</span></h2></div>
                <p>Tempat untuk mengabadikan kelas, workshop, dan pencapaian belajarku.</p>
            </div>
            <div class="certificate-grid reveal">
                <article class="certificate-card certificate-pink">
                    <span class="certificate-stamp" aria-hidden="true">✿</span>
                    <span class="certificate-number">SERTIFIKAT · 01</span>
                    <h3>Satu langkah bertumbuh</h3>
                    <p>Sertifikat yang kamu kirim · 2025</p>
                    <a class="certificate-open" href="{{ asset('certificates/wyanet-certificate-2025.pdf') }}" target="_blank" rel="noopener noreferrer">Lihat sertifikat <span aria-hidden="true">↗</span></a>
                </article>
                <article class="certificate-card certificate-green">
                    <span class="certificate-stamp" aria-hidden="true">✦</span>
                    <span class="certificate-number">SERTIFIKAT · 02</span>
                    <h3>Terus belajar hal baru</h3>
                    <p>Sertifikat yang kamu kirim · 2026</p>
                    <a class="certificate-open" href="{{ asset('certificates/wyanet-certificate-2026.pdf') }}" target="_blank" rel="noopener noreferrer">Lihat sertifikat <span aria-hidden="true">↗</span></a>
                </article>
            </div>
            <aside class="motivation-note reveal" aria-label="Kata-kata motivasi">
                <span class="motivation-spark motivation-spark-one" aria-hidden="true">✳</span>
                <span class="motivation-spark motivation-spark-two" aria-hidden="true">♡</span>
                <span class="motivation-label">CATATAN KECIL UNTUK DIRIKU</span>
                <blockquote>“Berani mencoba lebih baik daripada menyesal karena tidak pernah memulai.”</blockquote>
                <span class="motivation-signoff">pelan-pelan, yang penting mulai <span aria-hidden="true">🌷</span></span>
            </aside>
        </section>

        <section class="gallery section-pad" id="gallery" aria-labelledby="gallery-title">
            <div class="page-shell">
                <div class="section-heading reveal">
                    <div><p class="eyebrow">06 — GALERI PERJALANAN</p><h2 id="gallery-title">Cerita yang <span class="serif-accent">kutemui.</span></h2></div>
                    <p>Potret diriku dan momen kegiatan OSIS, PBB 17 Agustus, jurnalistik, serta basket yang ingin aku kenang.</p>
                </div>
                <div class="gallery-grid reveal">
                    <figure class="gallery-card activity-card"><img class="activity-photo" src="{{ asset('images/activities/paskib.jpg') }}" alt="Wyanet bersama tim paskib dalam kegiatan peringatan 17 Agustus" loading="lazy"><figcaption><span>Paskib · PBB 17 Agustus</span><span>01</span></figcaption></figure>
                    <figure class="gallery-card activity-card"><img class="activity-photo" src="{{ asset('images/activities/osis.jpg') }}" alt="Foto bersama anggota OSIS dan teman sekolah di lapangan basket" loading="lazy"><figcaption><span>OSIS · Sekbid Nasionalisme</span><span>02</span></figcaption></figure>
                    <figure class="gallery-card activity-card"><img class="activity-photo" src="{{ asset('images/activities/jurnalistik-rajawali.jpg') }}" alt="Wyanet dan teman-teman ekstrakurikuler jurnalistik Rajawali" loading="lazy"><figcaption><span>Jurnalistik · Rajawali</span><span>03</span></figcaption></figure>
                    <figure class="gallery-card activity-card"><img class="activity-photo" src="{{ asset('images/activities/basket.jpg') }}" alt="Wyanet dan teman-teman sesudah kegiatan basket" loading="lazy"><figcaption><span>Ekstrakurikuler Basket</span><span>04</span></figcaption></figure>
                </div>
                <p class="gallery-footnote"><span aria-hidden="true">✦</span> Empat kegiatan sekolah yang jadi bagian cerita dan proses belajarku.</p>
                <div class="portrait-gallery-heading reveal">
                    <p class="eyebrow">MOMEN TENTANG AKU</p>
                    <h3>Potret kecil <span class="serif-accent">diriku.</span></h3>
                    <p>Beberapa foto yang menyimpan cerita dan senyumku.</p>
                </div>
                <div class="portrait-grid reveal" id="portrait-grid">
                    <figure class="gallery-card personal-gallery-card"><img class="personal-photo" src="{{ asset('images/personal/wyanet-01.jpg') }}" alt="Potret Wyanet dengan hijab hitam" loading="lazy"><figcaption><span>Potret santai</span><span>01</span></figcaption></figure>
                    <figure class="gallery-card personal-gallery-card"><img class="personal-photo" src="{{ asset('images/personal/wyanet-02.jpg') }}" alt="Senyum Wyanet dengan hijab abu-abu muda" loading="lazy"><figcaption><span>Senyum hari ini</span><span>02</span></figcaption></figure>
                    <figure class="gallery-card personal-gallery-card"><img class="personal-photo" src="{{ asset('images/personal/wyanet-03.jpg') }}" alt="Wyanet memakai kacamata dan hijab krem" loading="lazy"><figcaption><span>Gaya favorit</span><span>03</span></figcaption></figure>
                    <figure class="gallery-card personal-gallery-card"><img class="personal-photo" src="{{ asset('images/personal/wyanet-04.jpg') }}" alt="Potret dekat Wyanet dengan hijab krem" loading="lazy"><figcaption><span>Berani tersenyum</span><span>04</span></figcaption></figure>
                    <figure class="gallery-card personal-gallery-card"><img class="personal-photo" src="{{ asset('images/personal/wyanet-05.jpg') }}" alt="Wyanet berfoto saat perjalanan" loading="lazy"><figcaption><span>Di perjalanan</span><span>05</span></figcaption></figure>
                    <figure class="gallery-card personal-gallery-card"><img class="personal-photo" src="{{ asset('images/personal/wyanet-06.jpg') }}" alt="Wyanet mengenakan seragam kegiatan di depan tirai merah" loading="lazy"><figcaption><span>Momen berkesan</span><span>06</span></figcaption></figure>
                </div>
                <div class="portrait-gallery-heading reveal">
                    <p class="eyebrow">MOMEN BERSAMA TEMAN</p>
                    <h3>Kenangan di <span class="serif-accent">perjalanan.</span></h3>
                    <p>Potret kegiatan, kebersamaan, dan momen seru yang ingin kusimpan.</p>
                </div>
                <div class="journey-photo-grid reveal">
                    <figure class="gallery-card journey-photo-card"><img class="journey-photo" src="{{ asset('images/journey/journey-01.jpg') }}" alt="Wyanet dan temannya mengenakan seragam paskib berwarna hitam dan emas" loading="lazy"><figcaption><span>Momen Paskib</span><span>01</span></figcaption></figure>
                    <figure class="gallery-card journey-photo-card"><img class="journey-photo" src="{{ asset('images/journey/journey-02.jpg') }}" alt="Wyanet dan teman mengenakan seragam organisasi merah di lapangan sekolah" loading="lazy"><figcaption><span>Belajar bareng teman</span><span>02</span></figcaption></figure>
                    <figure class="gallery-card journey-photo-card"><img class="journey-photo" src="{{ asset('images/journey/journey-03.jpg') }}" alt="Foto lucu Wyanet dan teman-teman dengan efek kamera" loading="lazy"><figcaption><span>Iseng di depan kamera</span><span>03</span></figcaption></figure>
                    <figure class="gallery-card journey-photo-card"><img class="journey-photo" src="{{ asset('images/journey/journey-04.jpg') }}" alt="Momen bercanda bersama teman dengan efek kamera" loading="lazy"><figcaption><span>Ketawa bareng</span><span>04</span></figcaption></figure>
                    <figure class="gallery-card journey-photo-card"><img class="journey-photo" src="{{ asset('images/journey/journey-05.jpg') }}" alt="Wyanet dan teman-teman berfoto bersama di kelas" loading="lazy"><figcaption><span>Kenangan bersama</span><span>05</span></figcaption></figure>
                </div>
            </div>
        </section>

        <section class="music section-pad" id="music" aria-labelledby="music-title">
            <div class="page-shell">
                <div class="section-heading reveal">
                    <div><p class="eyebrow">07 — PLAYLIST FAVORIT</p><h2 id="music-title">Lagu untuk <span class="serif-accent">setiap cerita.</span></h2></div>
                    <p>Teman mendengarkan saat belajar, perjalanan, atau sekadar menikmati waktu sendiri.</p>
                </div>
                <div class="playlist-card reveal">
                    <div class="playlist-heading">
                        <span class="playlist-cover" aria-hidden="true"><span>♪</span></span>
                        <div><p class="eyebrow">KOLEKSI PILIHANKU</p><h3>On repeat, lately</h3><p>7 lagu · favorit Wyanet</p></div>
                        <span class="playlist-spark" aria-hidden="true">✳</span>
                    </div>
                    <ol class="track-list">
                        <li><span class="track-number">01</span><img class="track-cover" src="{{ asset('images/music/dunia-yang-nanti.jpg') }}" alt="" loading="lazy"><span class="track-details"><strong>Dunia yang nanti</strong><small>lagu favoritku</small></span><a class="track-link" href="https://music.youtube.com/search?q=Dunia%20yang%20nanti" target="_blank" rel="noopener noreferrer" aria-label="Cari Dunia yang nanti di YouTube Music">Dengarkan <span aria-hidden="true">↗</span></a></li>
                        <li><span class="track-number">02</span><img class="track-cover" src="{{ asset('images/music/firasat.jpg') }}" alt="" loading="lazy"><span class="track-details"><strong>Firasat</strong><small>lagu favoritku</small></span><a class="track-link" href="https://music.youtube.com/search?q=Firasat" target="_blank" rel="noopener noreferrer" aria-label="Cari Firasat di YouTube Music">Dengarkan <span aria-hidden="true">↗</span></a></li>
                        <li><span class="track-number">03</span><img class="track-cover" src="{{ asset('images/music/here-with-me.jpg') }}" alt="" loading="lazy"><span class="track-details"><strong>Here with me</strong><small>lagu favoritku</small></span><a class="track-link" href="https://music.youtube.com/search?q=Here%20with%20me" target="_blank" rel="noopener noreferrer" aria-label="Cari Here with me di YouTube Music">Dengarkan <span aria-hidden="true">↗</span></a></li>
                        <li><span class="track-number">04</span><img class="track-cover" src="{{ asset('images/music/let-you-break-my-heart-again.jpg') }}" alt="" loading="lazy"><span class="track-details"><strong>Let you break my heart again</strong><small>lagu favoritku</small></span><a class="track-link" href="https://music.youtube.com/search?q=Let%20you%20break%20my%20heart%20again" target="_blank" rel="noopener noreferrer" aria-label="Cari Let you break my heart again di YouTube Music">Dengarkan <span aria-hidden="true">↗</span></a></li>
                        <li><span class="track-number">05</span><img class="track-cover" src="{{ asset('images/music/sambutlah.jpg') }}" alt="" loading="lazy"><span class="track-details"><strong>Sambutlah</strong><small>lagu favoritku</small></span><a class="track-link" href="https://music.youtube.com/search?q=Sambutlah" target="_blank" rel="noopener noreferrer" aria-label="Cari Sambutlah di YouTube Music">Dengarkan <span aria-hidden="true">↗</span></a></li>
                        <li><span class="track-number">06</span><img class="track-cover" src="{{ asset('images/music/sepatu.jpg') }}" alt="" loading="lazy"><span class="track-details"><strong>Sepatu</strong><small>lagu favoritku</small></span><a class="track-link" href="https://music.youtube.com/search?q=Sepatu" target="_blank" rel="noopener noreferrer" aria-label="Cari Sepatu di YouTube Music">Dengarkan <span aria-hidden="true">↗</span></a></li>
                        <li><span class="track-number">07</span><img class="track-cover" src="{{ asset('images/music/rayuan-perempuan-gila.jpg') }}" alt="" loading="lazy"><span class="track-details"><strong>Rayuan perempuan gila</strong><small>lagu favoritku</small></span><a class="track-link" href="https://music.youtube.com/search?q=Rayuan%20perempuan%20gila" target="_blank" rel="noopener noreferrer" aria-label="Cari Rayuan perempuan gila di YouTube Music">Dengarkan <span aria-hidden="true">↗</span></a></li>
                    </ol>
                    <p class="playlist-footnote">Pilih “Dengarkan” untuk membuka hasil pencarian lagu di YouTube Music.</p>
                </div>
            </div>
        </section>

        <section class="contact section-pad page-shell" id="contact" aria-labelledby="contact-title">
            <div class="contact-card reveal">
                <div class="contact-decoration contact-decoration-one" aria-hidden="true">✿</div>
                <div class="contact-decoration contact-decoration-two" aria-hidden="true">✦</div>
                <div class="contact-copy">
                    <p class="eyebrow">08 — KONTAK</p>
                    <h2 id="contact-title">Punya ide?<br><span class="serif-accent">Yuk, ngobrol.</span></h2>
                    <p>Terbuka untuk teman baru, obrolan kreatif, atau sekadar bertukar cerita tentang proses belajar.</p>
                    <div class="contact-socials" aria-label="Hubungi Wyanet">
                        <a class="contact-social contact-whatsapp" href="https://wa.me/6282115132281" target="_blank" rel="noopener noreferrer">WhatsApp <span aria-hidden="true">↗</span></a>
                        <a class="contact-social contact-instagram" href="https://www.instagram.com/echx4u/" target="_blank" rel="noopener noreferrer">Instagram <span>@echx4u</span><span aria-hidden="true">↗</span></a>
                    </div>
                </div>
                <form class="contact-form" id="contact-form" data-contact-whatsapp="6282115132281">
                    <label for="contact-name">Namamu</label>
                    <input id="contact-name" name="name" type="text" autocomplete="name" placeholder="Nama kamu" required>
                    <label for="contact-message">Pesan</label>
                    <textarea id="contact-message" name="message" rows="3" placeholder="Ceritakan apa yang ada di pikiranmu..." required></textarea>
                    <button class="button button-dark" type="submit">Kirim lewat WhatsApp <span aria-hidden="true">↗</span></button>
                    <p class="contact-status" id="contact-status" role="status" aria-live="polite"></p>
                </form>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="page-shell footer-main">
            <section class="footer-profile" aria-labelledby="footer-brand">
                <a class="brand footer-brand" id="footer-brand" href="#home"><span class="brand-mark">PW</span><span>Wyanet<span class="brand-dot">.</span></span></a>
                <p>Pelajar RPL yang senang belajar, berkarya, dan merangkai cerita dari setiap pengalaman.</p>
                <div class="footer-socials" aria-label="Media sosial Wyanet">
                    <a href="https://github.com/kkeeyysshhaa02-sudo" target="_blank" rel="noopener noreferrer" aria-label="GitHub Wyanet"><span aria-hidden="true">GH</span></a>
                    <a href="https://www.instagram.com/echx4u/" target="_blank" rel="noopener noreferrer" aria-label="Instagram Wyanet"><span aria-hidden="true">IG</span></a>
                </div>
            </section>
            <nav class="footer-navigation" aria-label="Navigasi footer">
                <h2 class="footer-heading">JELAJAHI</h2>
                <a href="#home">Beranda</a>
                <a href="#about">Tentang</a>
                <a href="#skills">Skills</a>
                <a href="#journey">Perjalanan</a>
                <a href="#projects">Portofolio</a>
                <a href="#certificates">Sertifikat</a>
                <a href="#gallery">Galeri</a>
                <a href="#music">Playlist</a>
            </nav>
            <section class="footer-contact" aria-labelledby="footer-contact-heading">
                <h2 class="footer-heading" id="footer-contact-heading">SAPA AKU</h2>
                <a href="https://wa.me/6282115132281" target="_blank" rel="noopener noreferrer"><span aria-hidden="true">↗</span> WhatsApp</a>
                <a href="https://www.instagram.com/echx4u/" target="_blank" rel="noopener noreferrer"><span aria-hidden="true">◎</span> Instagram · @echx4u</a>
                <a href="https://github.com/kkeeyysshhaa02-sudo" target="_blank" rel="noopener noreferrer"><span aria-hidden="true">⌘</span> GitHub</a>
                <p>Senang bisa berkenalan dan bertukar cerita <span aria-hidden="true">♡</span></p>
            </section>
        </div>
        <div class="footer-bottom">
            <div class="page-shell footer-bottom-inner">
                <p>&copy; <span id="current-year"></span> Wyanet In Nakeisha. Dibuat dengan rasa ingin tahu <span aria-hidden="true">♡</span></p>
                <a class="back-to-top" href="#home">Kembali ke atas ↑</a>
            </div>
        </div>
    </footer>
    <button class="floating-cat" id="floating-cat" type="button" aria-label="Kucing kecil sedang bermain. Klik untuk membuatnya melompat.">
        <img src="{{ asset('images/floating-cat.png') }}" alt="">
        <span class="sr-only">Klik untuk membuatku melompat!</span>
    </button>
</body>
</html>
