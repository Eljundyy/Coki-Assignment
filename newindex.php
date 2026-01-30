<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio - Syauqi Muhammad Eljundy Ruslan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <a href="#home" class="logo">Eljun<span>dyy</span></a>
            <ul class="nav-menu">
                <li><a href="#home"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="#mission"><i class="fas fa-bullseye"></i> Mission</a></li>
                <li><a href="#profile"><i class="fas fa-user"></i> Profile</a></li>
                <li><a href="#activities"><i class="fas fa-running"></i> Activities</a></li>
                <li><a href="#portfolio"><i class="fas fa-briefcase"></i> Portfolio</a></li>
                <li><a href="#skills"><i class="fas fa-code"></i> Skills</a></li>
                <li><a href="#contact"><i class="fas fa-envelope"></i> Contact</a></li>
            </ul>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Halo, saya <span class="highlight">Syauqi Muhammad Eljundy Ruslan</span></h1>
                <h2 class="hero-subtitle"><i class="fas fa-laptop-code"></i> Siswa XI RPL - Developer, Athlete, & Content Creator</h2>
                <p class="hero-description">
                    Seorang siswa Rekayasa Perangkat Lunak yang passionate dalam pengembangan web, aplikasi, 
                    dan multimedia. Saya juga aktif dalam kegiatan olahraga dan organisasi di sekolah asrama.
                </p>
                <div class="hero-buttons">
                    <a href="#portfolio" class="btn btn-primary">
                        <i class="fas fa-eye"></i> Lihat Portfolio
                    </a>
                    <a href="https://youtube.com/@el.jundyy" target="_blank" class="btn btn-secondary">
                        <i class="fab fa-youtube"></i> YouTube Channel
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="stat">
                        <h3 id="projectCount">0</h3>
                        <p>Proyek Selesai</p>
                    </div>
                    <div class="stat">
                        <h3 id="activityCount">0</h3>
                        <p>Aktivitas</p>
                    </div>
                    <div class="stat">
                        <h3 id="videoCount">0</h3>
                        <p>Video Konten</p>
                    </div>
                </div>
            </div>
            <div class="hero-image">
                <img src="assets/images/profile.png" alt="Syauqi Muhammad Eljundy Ruslan" id="profileImage">
                <div class="floating-icons">
                    <div class="icon" title="Web Developer"><i class="fas fa-code"></i></div>
                    <div class="icon" title="Basketball Player"><i class="fas fa-basketball-ball"></i></div>
                    <div class="icon" title="Content Creator"><i class="fas fa-video"></i></div>
                    <div class="icon" title="XI RPL Student"><i class="fas fa-graduation-cap"></i></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section id="mission" class="mission section-padding">
        <div class="container">
            <div class="mission-header">
                <h2 class="section-title">
                    <i class="fas fa-bullseye"></i> Mission of The Project
                </h2>
                <div class="section-divider"></div>
            </div>
            <div class="mission-content">
                <div class="mission-card">
                    <div class="mission-icon">
                        <i class="fas fa-video"></i>
                    </div>
                    <h3>Dokumentasi Visual</h3>
                    <p>Membuat kumpulan video dan dokumentasi dari tugas-tugas dan aktivitas saya di sekolah asrama sebagai portofolio pembelajaran.</p>
                </div>
                <div class="mission-card">
                    <div class="mission-icon">
                        <i class="fas fa-code"></i>
                    </div>
                    <h3>Pengembangan Skill</h3>
                    <p>Mengasah kemampuan dalam pengembangan web, aplikasi, dan multimedia melalui proyek-proyek praktis.</p>
                </div>
                <div class="mission-card">
                    <div class="mission-icon">
                        <i class="fas fa-share-alt"></i>
                    </div>
                    <h3>Berbagi Pengetahuan</h3>
                    <p>Membagikan proses dan hasil pembelajaran agar dapat bermanfaat untuk teman-teman sekelas dan adik tingkat.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Profile Section -->
    <section id="profile" class="profile section-padding">
        <div class="container">
            <h2 class="section-title">
                <i class="fas fa-user"></i> My Profile
            </h2>
            <div class="profile-content">
                <div class="profile-card">
                    <div class="profile-image">
                        <img src="assets/images/profile.jpg" alt="Profile" id="dynamicProfileImage">
                        <div class="profile-badge">
                            <i class="fas fa-medal"></i> XI RPL
                        </div>
                        <div class="profile-status">
                            <span class="status-dot online"></span>
                            <span>Available for Collaboration</span>
                        </div>
                    </div>
                    <div class="profile-info">
                        <h3 id="profileName">Syauqi Muhammad Eljundy Ruslan</h3>
                        <p class="profile-title" id="profileTitle">Web Developer & Student Athlete</p>
                        
                        <div class="profile-details">
                            <div class="detail-item">
                                <i class="fas fa-graduation-cap"></i>
                                <div>
                                    <strong>Kelas</strong>
                                    <span>XI RPL (Rekayasa Perangkat Lunak)</span>
                                </div>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-basketball-ball"></i>
                                <div>
                                    <strong>Hobby</strong>
                                    <span>Basketball, Futsal, Gaming, Coding</span>
                                </div>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-star"></i>
                                <div>
                                    <strong>Idola/Favorite</strong>
                                    <span>Yuki Kawamura, Kobe Bryant</span>
                                </div>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <div>
                                    <strong>Lokasi</strong>
                                    <span>Jakarta Selatan, Indonesia</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="profile-skills">
                            <h4>Skills</h4>
                            <div class="skill-tags">
                                <span class="skill-tag">Web Development</span>
                                <span class="skill-tag">UI/UX Design</span>
                                <span class="skill-tag">Video Editing</span>
                                <span class="skill-tag">PHP</span>
                                <span class="skill-tag">JavaScript</span>
                                <span class="skill-tag">MySQL</span>
                            </div>
                        </div>
                    </div>x`
                        
                        <div class="profile-social" id="socialLinks">
                            <!-- Social links loaded from database -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Activities Section -->
    <section id="activities" class="activities section-padding">
        <div class="container">
            <h2 class="section-title">
                <i class="fas fa-running"></i> My Activities
            </h2>
            <p class="section-subtitle">Kegiatan dan pencapaian di sekolah asrama</p>
            
            <div class="activities-filter">
                <button class="activity-filter-btn active" data-filter="all">Semua</button>
                <button class="activity-filter-btn" data-filter="school">Sekolah</button>
                <button class="activity-filter-btn" data-filter="hobby">Hobi</button>
                <button class="activity-filter-btn" data-filter="achievement">Pencapaian</button>
                <button class="activity-filter-btn" data-filter="project">Proyek</button>
            </div>
            
            <div class="activities-timeline" id="activitiesTimeline">
                <!-- Activities loaded from database -->
            </div>
            
            <div class="activities-gallery">
                <h3><i class="fas fa-photo-video"></i> Activity Gallery</h3>
                <div class="swiper activitySwiper">
                    <div class="swiper-wrapper" id="activityGallery">
                        <!-- YouTube videos loaded from database -->
                    </div>
                    <div class="swiper-pagination"></div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section id="portfolio" class="portfolio section-padding">
        <div class="container">
            <h2 class="section-title">
                <i class="fas fa-briefcase"></i> My Portfolio
            </h2>
            <p class="section-subtitle">Kumpulan proyek web, aplikasi, dan konten video</p>
            
            <div class="portfolio-filter">
                <button class="filter-btn active" data-filter="all">Semua</button>
                <button class="filter-btn" data-filter="web">Web Development</button>
                <button class="filter-btn" data-filter="app">Mobile App</button>
                <button class="filter-btn" data-filter="school">Sekolah</button>
                <button class="filter-btn" data-filter="activity">Aktivitas</button>
            </div>
            
            <div class="portfolio-grid" id="portfolioGrid">
                <!-- Portfolio items loaded from database -->
            </div>
            
            <div class="portfolio-stats">
                <div class="stat-card">
                    <i class="fas fa-project-diagram"></i>
                    <h4>Total Projects</h4>
                    <p class="stat-number" id="totalProjects">0</p>
                </div>
                <div class="stat-card">
                    <i class="fab fa-youtube"></i>
                    <h4>YouTube Videos</h4>
                    <p class="stat-number" id="youtubeVideos">0</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-code-branch"></i>
                    <h4>Technologies Used</h4>
                    <p class="stat-number" id="techCount">0</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-calendar-alt"></i>
                    <h4>Active Since</h4>
                    <p class="stat-date" id="activeSince">2024</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills" class="skills section-padding">
        <div class="container">
            <h2 class="section-title">
                <i class="fas fa-code"></i> My Skills
            </h2>
            <p class="section-subtitle">Kemampuan teknis dan soft skills yang saya kuasai</p>
            
            <div class="skills-container">
                <div class="skills-technical">
                    <h3><i class="fas fa-laptop-code"></i> Technical Skills</h3>
                    <div class="skills-grid" id="technicalSkills">
                        <!-- Loaded from database -->
                    </div>
                </div>
                
                <div class="skills-soft">
                    <h3><i class="fas fa-users"></i> Soft Skills & Hobbies</h3>
                    <div class="skills-grid" id="softSkills">
                        <!-- Loaded from database -->
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact section-padding">
        <div class="container">
            <h2 class="section-title">
                <i class="fas fa-envelope"></i> Hubungi Saya
            </h2>
            
            <div class="contact-content">
                <div class="contact-info">
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="fas fa-school"></i>
                        </div>
                        <h3>Sekolah & Asrama</h3>
                        <p id="schoolInfo">SMK CIT BOARDING SCHOOL - RPL</p>
                        <p>Sekolah Asrama Putra</p>
                    </div>
                    
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="fab fa-youtube"></i>
                        </div>
                        <h3>YouTube Channel</h3>
                        <p id="youtubeChannel">@el.jundyy</p>
                        <p>Subscribe untuk konten terbaru!</p>
                        <a href="https://youtube.com/@el.jundyy" target="_blank" class="btn btn-small">
                            <i class="fab fa-youtube"></i> Visit Channel
                        </a>
                    </div>
                    
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="fas fa-share-alt"></i>
                        </div>
                        <h3>Connect With Me</h3>
                        <div class="social-contact" id="contactSocial">
                            <!-- Social links from database -->
                        </div>
                        <p>Tersedia untuk kolaborasi proyek atau diskusi</p>
                    </div>
                </div>
                
                <form id="contactForm" class="contact-form" action="contact.php" method="POST">
                    <h3><i class="fas fa-paper-plane"></i> Kirim Pesan</h3>
                    <div class="form-group">
                        <label for="name"><i class="fas fa-user"></i> Nama Lengkap</label>
                        <input type="text" id="name" name="name" placeholder="Masukkan nama Anda" required>
                    </div>
                    <div class="form-group">
                        <label for="email"><i class="fas fa-envelope"></i> Email</label>
                        <input type="email" id="email" name="email" placeholder="email@contoh.com" required>
                    </div>
                    <div class="form-group">
                        <label for="subject"><i class="fas fa-tag"></i> Subjek</label>
                        <input type="text" id="subject" name="subject" placeholder="Subjek pesan" required>
                    </div>
                    <div class="form-group">
                        <label for="message"><i class="fas fa-comment"></i> Pesan</label>
                        <textarea id="message" name="message" placeholder="Tulis pesan Anda di sini..." rows="5" required></textarea>
                    </div>
                    <div class="form-group">
                        <div class="g-recaptcha" data-sitekey="YOUR_RECAPTCHA_SITE_KEY"></div>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Kirim Pesan
                    </button>
                    <div id="formMessage" class="form-message"></div>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo">
                    <h3>Eljun<span>dyy</span></h3>
                    <p>Portfolio Digital - XI RPL Student</p>
                    <p class="footer-quote" id="randomQuote">"Code, Sports, Create"</p>
                </div>
                
                <div class="footer-links">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="#home"><i class="fas fa-chevron-right"></i> Home</a></li>
                        <li><a href="#activities"><i class="fas fa-chevron-right"></i> Activities</a></li>
                        <li><a href="#portfolio"><i class="fas fa-chevron-right"></i> Portfolio</a></li>
                        <li><a href="#contact"><i class="fas fa-chevron-right"></i> Contact</a></li>
                    </ul>
                </div>
                
                <div class="footer-social">
                    <h4>Follow Me</h4>
                    <div class="social-icons" id="footerSocial">
                        <!-- Social links from database -->
                    </div>
                    <div class="footer-newsletter">
                        <p>Subscribe untuk update terbaru</p>
                        <form id="newsletterForm">
                            <input type="email" placeholder="Email Anda" required>
                            <button type="submit"><i class="fas fa-paper-plane"></i></button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <span id="currentYear"></span> Syauqi Muhammad Eljundy Ruslan - Portfolio XI RPL. All rights reserved.</p>
                <p>Made with <i class="fas fa-heart"></i> using HTML, CSS, JS, PHP & MySQL</p>
                <p class="footer-stats">
                    <span id="visitorCount">0</span> Visitors | 
                    <span id="messageCount">0</span> Messages
                </p>
            </div>
        </div>
    </footer>

    <!-- Back to Top -->
    <button id="backToTop" class="back-to-top">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script src="script.js"></script>
</body>
</html>