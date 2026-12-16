<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $to = "aravindn210@gmail.com";
    $subject = "Portfolio Contact Form Submission";

    $rawName = trim($_POST['fullname'] ?? '');
    $rawEmail = trim($_POST['email'] ?? '');
    $rawMessage = trim($_POST['message'] ?? '');

    // Prevent header injection and validate email
    $safeName = preg_replace("/[\r\n]+/", " ", $rawName);
    $safeEmail = filter_var($rawEmail, FILTER_VALIDATE_EMAIL);

    if ($safeName !== '' && $safeEmail) {
        $body = "Name: $safeName\nEmail: $safeEmail\n\nMessage:\n$rawMessage";
        $headers = "From: Portfolio Contact <no-reply@aravindportfolio.in>\r\n";
        $headers .= "Reply-To: $safeEmail\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        if (@mail($to, $subject, $body, $headers)) {
            header("Location: index.php?success=true#contact");
            exit();
        }
    }

    header("Location: index.php?success=false#contact");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Aravind N — Multimedia Content Developer &amp; Web Developer</title>
  <meta name="description" content="Portfolio of Aravind N — Multimedia Content Developer, Social Media Specialist, and Web Developer based in Dubai, UAE. Responsive websites, social media management, photography, videography, and video editing.">
  <meta name="author" content="Aravind N">

  <!-- Open Graph / Social Preview -->
  <meta property="og:type" content="website">
  <meta property="og:title" content="Aravind N — Multimedia Content Developer &amp; Web Developer">
  <meta property="og:description" content="Dubai-based Multimedia Content Developer, Social Media Specialist, and Web Developer with 2+ years of experience building responsive websites and visual brand content.">
  <meta property="og:url" content="https://aravindportfolio.in/">
  <meta property="og:image" content="https://aravindportfolio.in/assets/images/photo.jpg">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Aravind N — Multimedia Content Developer &amp; Web Developer">
  <meta name="twitter:description" content="Dubai-based Multimedia Content Developer, Social Media Specialist, and Web Developer.">
  <meta name="twitter:image" content="https://aravindportfolio.in/assets/images/photo.jpg">

  <!--
    - favicon
  -->
  <link rel="icon" href="./assets/images/photo.jpg" type="image/jpeg">

  <!--
    - custom css link
  -->
  <link rel="stylesheet" href="./assets/css/style.css">

  <!--
    - google font link
  -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
</head>

<body>
  <div id="preloader">

    <div class="loaderouter">
<div class="smcard-loader">
  <div class="image"></div>
  <div class="content">
    <div class="line short"></div>
    <div class="line long"></div>
    <div class="line medium"></div>
  </div>
</div>
<div class="card-loader">
  <div class="full_image"></div>
  <div class="card-loader-content">
    <div class="line long"></div>
    <div class="line short"></div>
    <div class="line medium"></div>
  </div>
</div>
</div>
</div>
  <!--
    - #MAIN
  -->

  <main>

    <!--
      - #SIDEBAR
    -->

    <aside class="sidebar" data-sidebar>

      <div class="sidebar-info">

        <figure class="avatar-box">
          <img src="./assets/images/photo.jpg" alt="Aravind" width="80" style="border-radius: 10px;">
        </figure>

        <div class="info-content">
          <h1 class="name" title="Aravind N">Aravind N</h1>

<p class="title" id="typingText"><span class="role-shimmer" aria-hidden="true"></span><span class="role-dot" aria-hidden="true"></span><span class="role-viewport"><span class="role-text">Multimedia Content Developer</span></span></p>

        </div>

        <button class="info_more-btn" data-sidebar-btn>
          <span>Show Contacts</span>

          <ion-icon name="chevron-down"></ion-icon>
        </button>

      </div>

      <div class="sidebar-info_more">

        <div class="separator"></div>

        <ul class="contacts-list">

          <li class="contact-item">

            <div class="icon-box">
              <ion-icon name="mail-outline"></ion-icon>
            </div>

            <div class="contact-info">
              <p class="contact-title">Email</p>

              <a href="mailto:aravindn210@gmail.com" class="contact-link">aravindn210@gmail.com</a>
            </div>

          </li>

          <li class="contact-item">

            <div class="icon-box">
              <ion-icon name="phone-portrait-outline"></ion-icon>
            </div>

            <div class="contact-info">
              <p class="contact-title">Phone</p>

              <a href="tel:+971547526430" class="contact-link">+971 54 752 6430</a>
            </div>

          </li>

          <li class="contact-item">

            <div class="icon-box">
              <ion-icon name="calendar-outline"></ion-icon>
            </div>

            <div class="contact-info">
              <p class="contact-title">Birthday</p>

              <time datetime="2002-09-23">September 23, 2002</time>
            </div>

          </li>

          <li class="contact-item">

            <div class="icon-box">
              <ion-icon name="location-outline"></ion-icon>
            </div>

            <div class="contact-info">
              <p class="contact-title">Location</p>

              <address>Dubai</address>
            </div>

          </li>

        </ul>

        <div class="separator"></div>

        <ul class="social-list">

          <li class="social-item">
            <a href="https://www.linkedin.com/in/aravindnambolath" target="_blank" rel="noopener noreferrer" class="social-link social-linkedin" aria-label="LinkedIn">
              <ion-icon name="logo-linkedin"></ion-icon>
              <span>LinkedIn</span>
            </a>
          </li>

        </ul>

      </div>

    </aside>





    <!--
      - #main-content
    -->

    <div class="main-content">

      <!--
        - #NAVBAR
      -->

      <nav class="navbar">

        <ul class="navbar-list">

          <li class="navbar-item">
            <button class="navbar-link  active" data-nav-link>About</button>
          </li>

          <li class="navbar-item">
            <button class="navbar-link" data-nav-link>Resume</button>
          </li>

          <li class="navbar-item">
            <button class="navbar-link" data-nav-link>Portfolio</button>
          </li>

         

          <li class="navbar-item">
            <button class="navbar-link" data-nav-link>Contact</button>
          </li>

        </ul>

      </nav>





      <!--
        - #ABOUT
      -->

      <article class="about  active" data-page="about">

        <header>
          <h2 class="h2 article-title">About me</h2>
        </header>

      <section class="about-text">
  <p>
    Multimedia Content Developer, Social Media Specialist, and Web Developer with 2+ years of hands-on experience in website development, social media operations, multimedia production, and digital brand building. Currently working with an events, exhibitions, and interior production company in the UAE, independently managing corporate website development, social media platforms, professional photography, videography, and visual content production.
  </p>

  <p>
    Skilled in building responsive, user-friendly websites from scratch using HTML, CSS, Bootstrap, JavaScript, PHP, and WordPress, along with end-to-end deployment including hosting, domain and DNS setup, cPanel management, and ongoing maintenance.
  </p>

  <p>
    Alongside web development, I specialize in social media management, event and project photography/videography using professional camera gear and gimbal stabilisers, Canva graphic design, and short-form video editing with CapCut — combining technical execution with strong visual storytelling to maintain a consistent brand identity across every platform.
  </p>
</section>




        <!--
          - service
        -->

        <section class="service">

          <h3 class="h3 service-title">What i'm doing</h3>

          <ul class="service-list">

            <!-- Web Development & Design -->
            <li class="service-item">
              <div class="service-icon-box">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none"
                  stroke="rgb(255,219,112)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M8 6l-6 6 6 6"></path>
                  <path d="M16 6l6 6-6 6"></path>
                  <path d="M10 4l4 16"></path>
                </svg>
              </div>
              <div class="service-content-box">
                <h4 class="h4 service-item-title">Web Development &amp; Design</h4>
                <p class="service-item-text">
                  Designing and building responsive corporate and client websites from scratch using HTML, CSS, Bootstrap, JavaScript, PHP, and WordPress.
                </p>
              </div>
            </li>

            <!-- Social Media Management -->
            <li class="service-item">
              <div class="service-icon-box">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none"
                  stroke="rgb(255,219,112)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="18" cy="5" r="3"></circle>
                  <circle cx="6" cy="12" r="3"></circle>
                  <circle cx="18" cy="19" r="3"></circle>
                  <path d="M8.6 13.5l6.8 4M15.4 6.5l-6.8 4"></path>
                </svg>
              </div>
              <div class="service-content-box">
                <h4 class="h4 service-item-title">Social Media Management</h4>
                <p class="service-item-text">
                  Managing Instagram, Facebook, YouTube Shorts, and LinkedIn — planning content calendars, scheduling posts, and monitoring engagement metrics.
                </p>
              </div>
            </li>

            <!-- Hosting, Domain & Maintenance -->
            <li class="service-item">
              <div class="service-icon-box">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none"
                  stroke="rgb(255,219,112)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="4" width="18" height="6" rx="2"></rect>
                  <rect x="3" y="14" width="18" height="6" rx="2"></rect>
                  <path d="M7 7h.01M7 17h.01M11 7h6M11 17h6"></path>
                </svg>
              </div>
              <div class="service-content-box">
                <h4 class="h4 service-item-title">Hosting, Domain &amp; Maintenance</h4>
                <p class="service-item-text">
                  Managing end-to-end deployment, domain and DNS configuration, cPanel hosting, content updates, and ongoing technical maintenance.
                </p>
              </div>
            </li>

            <!-- Photography & Event Coverage -->
            <li class="service-item">
              <div class="service-icon-box">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none"
                  stroke="rgb(255,219,112)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
                  <circle cx="12" cy="13" r="4"></circle>
                </svg>
              </div>
              <div class="service-content-box">
                <h4 class="h4 service-item-title">Photography &amp; Event Coverage</h4>
                <p class="service-item-text">
                  Capturing high-resolution photography for corporate events, exhibitions, interior installations, and completed brand projects.
                </p>
              </div>
            </li>

            <!-- Videography & Gimbal Production -->
            <li class="service-item">
              <div class="service-icon-box">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none"
                  stroke="rgb(255,219,112)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="2" y="6" width="14" height="12" rx="2"></rect>
                  <path d="M16 10l6-3v10l-6-3z"></path>
                </svg>
              </div>
              <div class="service-content-box">
                <h4 class="h4 service-item-title">Videography &amp; Gimbal Production</h4>
                <p class="service-item-text">
                  Operating professional cameras and gimbal stabilizers to shoot cinematic event highlights, project showcases, and behind-the-scenes footage.
                </p>
              </div>
            </li>

            <!-- Reels & Short-Form Video Editing -->
            <li class="service-item">
              <div class="service-icon-box">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none"
                  stroke="rgb(255,219,112)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="2" y="3" width="20" height="18" rx="2"></rect>
                  <path d="M7 3v18M17 3v18M2 9h5M2 15h5M17 9h5M17 15h5"></path>
                  <polygon points="10 9 15 12 10 15 10 9"></polygon>
                </svg>
              </div>
              <div class="service-content-box">
                <h4 class="h4 service-item-title">Reels &amp; Short-Form Video Editing</h4>
                <p class="service-item-text">
                  Editing engaging Instagram Reels, YouTube Shorts, and promotional videos in CapCut with smooth transitions, color grading, and clean audio.
                </p>
              </div>
            </li>

            <!-- Canva & Brand Creative Design -->
            <li class="service-item">
              <div class="service-icon-box">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none"
                  stroke="rgb(255,219,112)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                  <circle cx="8.5" cy="8.5" r="1.5"></circle>
                  <path d="M21 15l-5-5L5 21"></path>
                </svg>
              </div>
              <div class="service-content-box">
                <h4 class="h4 service-item-title">Canva &amp; Brand Creative Design</h4>
                <p class="service-item-text">
                  Designing polished promotional graphics, posters, social media visuals, and brand assets using Canva for consistent visual identity.
                </p>
              </div>
            </li>

            <!-- Content Planning & Brand Storytelling -->
            <li class="service-item">
              <div class="service-icon-box">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none"
                  stroke="rgb(255,219,112)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                  <path d="M16 2v4M8 2v4M3 10h18M8 14h4M8 18h8"></path>
                </svg>
              </div>
              <div class="service-content-box">
                <h4 class="h4 service-item-title">Content Planning &amp; Brand Storytelling</h4>
                <p class="service-item-text">
                  Crafting captions, hashtags, Google Business Profile posts, educational content, and campaign coordination aligned with brand goals.
                </p>
              </div>
            </li>

          </ul>

        </section>

      </article>




<!--
  - #RESUME
-->
<article class="resume" data-page="resume">

  <header>
    <h2 class="h2 article-title">Resume</h2>
  </header>

  <!-- ================= EXPERIENCE ================= -->
  <section class="timeline">

    <div class="title-wrapper">
      <div class="icon-box">
        <ion-icon name="book-outline"></ion-icon>
      </div>
      <h3 class="h3">Experience</h3>
    </div>

    <ol class="timeline-list">

      <li class="timeline-item">
        <h4 class="h4 timeline-item-title">Multimedia Content Developer</h4>
        <span>2026 — Present</span>
        <p class="timeline-company">
          <a href="https://www.rr2-global.com" target="_blank" rel="noopener">RR2 Global Exhibitions Organizing Co. L.L.C.</a> | UAE
        </p>

        <ul class="timeline-bullets">
          <li>Manage company social media presence, content planning, scheduling, and publishing.</li>
          <li>Create engaging posts, stories, Reels, promotional videos, captions, and project highlights.</li>
          <li>Develop content calendars and promotional content showcasing exhibitions, interiors, and company activities.</li>
          <li>Handle professional photography and videography using cameras and gimbal stabilizers.</li>
          <li>Edit short-form videos and promotional content using CapCut.</li>
          <li>Monitor social media engagement and content performance to improve brand visibility.</li>
          <li>Coordinate with internal teams to produce marketing materials.</li>
          <li>Developed and manage the company's responsive website, including hosting, domain configuration, and maintenance.</li>
        </ul>

        <div class="timeline-links">
          <a href="https://www.rr2-global.com" target="_blank" rel="noopener" class="timeline-link-pill">
            <ion-icon name="globe-outline"></ion-icon>
            <span>www.rr2-global.com</span>
          </a>
          <a href="https://www.instagram.com/rr2.global?jplx=MjZhNTdqeDIyY3kx" target="_blank" rel="noopener" class="timeline-link-pill">
            <ion-icon name="logo-instagram"></ion-icon>
            <span>@rr2.global</span>
          </a>
        </div>
      </li>

      <li class="timeline-item">
        <h4 class="h4 timeline-item-title">Web Developer &amp; Social Media Content Specialist</h4>
        <span>December 2024 — October 2025</span>
        <p class="timeline-company">
          <a href="https://teqdad.com" target="_blank" rel="noopener">Teqdad IT Solutions</a> | India
        </p>

        <ul class="timeline-bullets">
          <li>Managed Instagram, Facebook, and YouTube Shorts content for a dental clinic.</li>
          <li>Planned content calendars and created educational videos, promotional posts, captions, and hashtags.</li>
          <li>Created Google Business Profile posts and educational blog content.</li>
          <li>Monitored engagement metrics, including reach, comments, and saves.</li>
          <li>Designed promotional graphics and edited videos using Canva and CapCut.</li>
          <li>Developed responsive websites using HTML, CSS, Bootstrap, JavaScript, and WordPress.</li>
        </ul>
      </li>

    </ol>
  </section>


  <!-- ================= ACHIEVEMENTS ================= -->
  <section class="timeline">

    <div class="title-wrapper">
      <div class="icon-box">
        <ion-icon name="trophy-outline"></ion-icon>
      </div>
      <h3 class="h3">Achievements</h3>
    </div>

    <ol class="timeline-list">
        
        
        <li class="timeline-item">
        <h4 class="h4 timeline-item-title">Python Full Stack Internship</h4>
        <span>2023 — 2024</span>
        <p class="timeline-text">
          Developed real projects such as an E-Commerce system and an Interactive Movie System during internship at 
          <a href="https://inmakeslh.com" target="_blank" style="color: inherit; text-decoration:none; display:inline !important;">
            Inmakes Infotech Pvt. Ltd
          </a>.
        </p>
      </li>

      <li class="timeline-item">
        <h4 class="h4 timeline-item-title">Certificate of Proficiency in IT-ITeS Sector</h4>
        <span>2023</span>
        <p class="timeline-text">
          Awarded under DDU-GKY.<br>
          Completed 1248 hours of Software Development training at 
          <a href="https://www.trylogic.in/" target="_blank" style="color: inherit; text-decoration:none; display:inline !important;">
            Trylogic Soft Solutions AP Pvt Ltd
          </a>.
        </p>
      </li>

      

    </ol>
  </section>


  <!-- ================= EDUCATION ================= -->
  <section class="timeline">

    <div class="title-wrapper">
      <div class="icon-box">
        <ion-icon name="school-outline"></ion-icon>
      </div>
      <h3 class="h3">Education</h3>
    </div>

    <ol class="timeline-list">

      <li class="timeline-item">
        <h4 class="h4 timeline-item-title">BSc Computer Science</h4>
        <span>2020 — 2023</span>
        <p class="timeline-text">
          Completed BSc Computer Science at 
          <a href="https://masc.edu.in" target="_blank" style="color: inherit; text-decoration:none; display:inline !important;">
            Majlis Arts and Science College (Autonomous)
          </a>, University of Calicut.
        </p>
      </li>

      <li class="timeline-item">
        <h4 class="h4 timeline-item-title">Higher Secondary Education</h4>
        <span>2018 — 2020</span>
      </li>

    </ol>
  </section>


  <!-- ================= SKILLS ================= -->
  <section class="skill">

    <h3 class="h3 skills-title">My skills</h3>
    <ul class="skills-list content-card">

      <li class="skills-item">
        <div class="title-wrapper">
          <h5 class="h5">Web Development</h5>
          <data value="80">80%</data>
        </div>
        <div class="skill-progress-bg"><div class="skill-progress-fill" style="width: 80%;"></div></div>
      </li>

      <li class="skills-item">
        <div class="title-wrapper">
          <h5 class="h5">Project Management</h5>
          <data value="70">70%</data>
        </div>
        <div class="skill-progress-bg"><div class="skill-progress-fill" style="width: 70%;"></div></div>
      </li>

      <li class="skills-item">
        <div class="title-wrapper">
          <h5 class="h5">Videography &amp; Video Editing</h5>
          <data value="70">70%</data>
        </div>
        <div class="skill-progress-bg"><div class="skill-progress-fill" style="width: 70%;"></div></div>
      </li>

      <li class="skills-item">
        <div class="title-wrapper">
          <h5 class="h5">WordPress</h5>
          <data value="60">60%</data>
        </div>
        <div class="skill-progress-bg"><div class="skill-progress-fill" style="width: 60%;"></div></div>
      </li>

    </ul>
  </section>

</article>



<!-- ===========================
    PORTFOLIO SECTION
=========================== -->

<article class="portfolio" data-page="portfolio">

  <header>
    <h2 class="h2 article-title">Portfolio</h2>
  </header>

  <section class="projects">

    <!-- FILTER BUTTONS -->
    <ul class="filter-list">

      <li class="filter-item"><button class="active" data-filter-btn>All</button></li>
      <li class="filter-item"><button data-filter-btn>Web Development</button></li>
      <!-- New Categories -->
      <li class="filter-item"><button data-filter-btn>Social Media Handling</button></li>
      <li class="filter-item"><button data-filter-btn>Photography</button></li>
      <li class="filter-item"><button data-filter-btn>Video Shooting &amp; Editing</button></li>
      
      
    </ul>

    <!-- SELECT DROPDOWN -->
    <div class="filter-select-box">
      <button class="filter-select" data-select>
        <div class="select-value" data-selecct-value>Select category</div>
        <div class="select-icon"><ion-icon name="chevron-down"></ion-icon></div>
      </button>

      <ul class="select-list">
        <li class="select-item"><button data-select-item>All</button></li>
        <li class="select-item"><button data-select-item>Web Development</button></li>
        <!-- New Categories -->
        <li class="select-item"><button data-select-item>Social Media Handling</button></li>
        <li class="select-item"><button data-select-item>Photography</button></li>
        <li class="select-item"><button data-select-item>Video Shooting &amp; Editing</button></li>
        
      </ul>
    </div>

    <!-- PROJECT LIST (Interleaved Showcase Order) -->
    <ul class="project-list">

      <!-- Row 1: UAE Flagship Mix (Web Dev + Photography + Video) -->
      <li class="project-item active" data-filter-item data-category="web development">
        <a href="https://www.rr2-global.com" target="_blank" rel="noopener noreferrer">
          <figure class="project-img">
            <div class="project-item-icon-box"><ion-icon name="eye-outline"></ion-icon></div>
            <img src="./assets/images/rr2_global.jpg" alt="RR2 Global" loading="lazy">
          </figure>
          <h3 class="project-title">RR2 Global</h3>
          <p class="project-category">Web Development</p>
        </a>
      </li>

      <li class="project-item active" data-filter-item data-category="photography">
        <a href="https://www.instagram.com/p/Dg2ounwiPkW/?avpt=aTl0ODM0OHh2aWUw" target="_blank" rel="noopener noreferrer">
          <figure class="project-img">
            <div class="project-item-icon-box"><ion-icon name="eye-outline"></ion-icon></div>
            <img src="./assets/images/photo_rr2_1.jpg" alt="RR2 Global Corporate Event Photography" loading="lazy" style="object-position: center 65%;">
          </figure>
          <h3 class="project-title">RR2 Global</h3>
          <p class="project-category">Photography</p>
        </a>
      </li>

      <li class="project-item active" data-filter-item data-category="video shooting &amp; editing">
        <a href="https://www.instagram.com/reel/Dc0gtvPO6dR/?hvrq=dXQwenkwY2ttMGs4" target="_blank" rel="noopener noreferrer">
          <figure class="project-img">
            <div class="project-item-icon-box"><ion-icon name="eye-outline"></ion-icon></div>
            <img src="./assets/images/reel_rr2_1.jpg" alt="RR2 Global Production Reel" loading="lazy" style="object-position: center 55%;">
          </figure>
          <h3 class="project-title">RR2 Global</h3>
          <p class="project-category">Video Shooting &amp; Editing</p>
        </a>
      </li>

      <!-- Row 2: UAE Web Design + Social Media + Interior Video -->
      <li class="project-item active" data-filter-item data-category="web development">
        <a href="https://whiteleafinteriors.ae/" target="_blank" rel="noopener noreferrer">
          <figure class="project-img">
            <div class="project-item-icon-box"><ion-icon name="eye-outline"></ion-icon></div>
            <img src="./assets/images/whiteleaf_interiors.jpg" alt="White Leaf Interiors" loading="lazy">
          </figure>
          <h3 class="project-title">White Leaf Interiors</h3>
          <p class="project-category">Web Development</p>
        </a>
      </li>

      <li class="project-item active" data-filter-item data-category="social media handling">
        <a href="https://www.instagram.com/rr2.global?jplx=MjZhNTdqeDIyY3kx" target="_blank" rel="noopener noreferrer">
          <figure class="project-img">
            <div class="project-item-icon-box"><ion-icon name="eye-outline"></ion-icon></div>
            <img src="./assets/images/insta_rr2.jpg" alt="RR2 Global Instagram" loading="lazy">
          </figure>
          <h3 class="project-title">RR2 Global</h3>
          <p class="project-category">Social Media Handling</p>
        </a>
      </li>

      <li class="project-item active" data-filter-item data-category="video shooting &amp; editing">
        <a href="https://www.instagram.com/reel/Da427vjuwL8/?hvrq=N2tqcXV5YnJyeno1" target="_blank" rel="noopener noreferrer">
          <figure class="project-img">
            <div class="project-item-icon-box"><ion-icon name="eye-outline"></ion-icon></div>
            <img src="./assets/images/reel_rr2_2.jpg" alt="RR2 Global Interior Project Reel" loading="lazy" style="object-position: center 50%;">
          </figure>
          <h3 class="project-title">RR2 Global</h3>
          <p class="project-category">Video Shooting &amp; Editing</p>
        </a>
      </li>

      <!-- Row 3: Client Web Dev + Exhibition Photography + Social Media -->
      <li class="project-item active" data-filter-item data-category="web development">
        <a href="https://smilestonedentalclinic.com/" target="_blank" rel="noopener noreferrer">
          <figure class="project-img">
            <div class="project-item-icon-box"><ion-icon name="eye-outline"></ion-icon></div>
            <img src="./assets/images/project_1.jpg" alt="Smile Stone" loading="lazy">
          </figure>
          <h3 class="project-title">Smile Stone</h3>
          <p class="project-category">Web Development</p>
        </a>
      </li>

      <li class="project-item active" data-filter-item data-category="photography">
        <a href="https://www.instagram.com/p/Dfo-SIKDgoU/?lqvp=MXVobW5yM3Q3dm04dg==" target="_blank" rel="noopener noreferrer">
          <figure class="project-img">
            <div class="project-item-icon-box"><ion-icon name="eye-outline"></ion-icon></div>
            <img src="./assets/images/photo_rr2_2.jpg" alt="RR2 Global Exhibition Stand Photography" loading="lazy" style="object-position: center 78%;">
          </figure>
          <h3 class="project-title">RR2 Global</h3>
          <p class="project-category">Photography</p>
        </a>
      </li>

      <li class="project-item active" data-filter-item data-category="social media handling">
        <a href="https://www.instagram.com/smilestone_dental_clinic?igsh=b3ZudHNxdjFrbWl5" target="_blank" rel="noopener noreferrer">
          <figure class="project-img">
            <div class="project-item-icon-box"><ion-icon name="eye-outline"></ion-icon></div>
            <img src="./assets/images/insta_1.jpg" alt="Social Content" loading="lazy">
          </figure>
          <h3 class="project-title">Smile Stone</h3>
          <p class="project-category">Social Media Handling</p>
        </a>
      </li>

      <!-- Row 4: Event Reel + Web Dev + Client Reel -->
      <li class="project-item active" data-filter-item data-category="video shooting &amp; editing">
        <a href="https://www.instagram.com/reel/DaXYz4humQi/?hvrq=c2h5ZTlucGI0ZHQx" target="_blank" rel="noopener noreferrer">
          <figure class="project-img">
            <div class="project-item-icon-box"><ion-icon name="eye-outline"></ion-icon></div>
            <img src="./assets/images/reel_rr2_3.jpg" alt="RR2 Global Event Setup Reel" loading="lazy" style="object-position: center 50%;">
          </figure>
          <h3 class="project-title">RR2 Global</h3>
          <p class="project-category">Video Shooting &amp; Editing</p>
        </a>
      </li>

      <li class="project-item active" data-filter-item data-category="web development">
        <a href="https://www.teqdad.com/" target="_blank" rel="noopener noreferrer">
          <figure class="project-img">
            <div class="project-item-icon-box"><ion-icon name="eye-outline"></ion-icon></div>
            <img src="./assets/images/project_2.jpg" alt="Teqdad" loading="lazy">
          </figure>
          <h3 class="project-title">Teqdad</h3>
          <p class="project-category">Web Development</p>
        </a>
      </li>

      <li class="project-item active" data-filter-item data-category="video shooting &amp; editing">
        <a href="https://www.instagram.com/reel/DRRi67RCeWU/?igsh=aTI3dW5qYWk5cmdn" target="_blank" rel="noopener noreferrer">
          <figure class="project-img">
            <div class="project-item-icon-box"><ion-icon name="eye-outline"></ion-icon></div>
            <img src="./assets/images/reel_1.jpg" alt="Smile Stone Reel" loading="lazy">
          </figure>
          <h3 class="project-title">Smile Stone</h3>
          <p class="project-category">Video Shooting &amp; Editing</p>
        </a>
      </li>

      <!-- Row 5: Web Design + Social Media + Video -->
      <li class="project-item active" data-filter-item data-category="web development">
        <a href="https://triad-designs.in/" target="_blank" rel="noopener noreferrer">
          <figure class="project-img">
            <div class="project-item-icon-box"><ion-icon name="eye-outline"></ion-icon></div>
            <img src="./assets/images/project_3.jpg" alt="Triad Designs" loading="lazy">
          </figure>
          <h3 class="project-title">Triad Designs</h3>
          <p class="project-category">Web Development</p>
        </a>
      </li>

      <li class="project-item active" data-filter-item data-category="social media handling">
        <a href="https://www.instagram.com/teq_dad?igsh=MW45dXczY2gxaDdpYg==" target="_blank" rel="noopener noreferrer">
          <figure class="project-img">
            <div class="project-item-icon-box"><ion-icon name="eye-outline"></ion-icon></div>
            <img src="./assets/images/insta_2.jpg" alt="Teqdad Instagram" loading="lazy">
          </figure>
          <h3 class="project-title">Teqdad</h3>
          <p class="project-category">Social Media Handling</p>
        </a>
      </li>

      <li class="project-item active" data-filter-item data-category="video shooting &amp; editing">
        <a href="https://www.instagram.com/reel/DLw8O2DJhhA/?igsh=MTBpOXNwbTF0aTBlcQ==" target="_blank" rel="noopener noreferrer">
          <figure class="project-img">
            <div class="project-item-icon-box"><ion-icon name="eye-outline"></ion-icon></div>
            <img src="./assets/images/reel0.jpg" alt="Anantha Creations Reel" loading="lazy">
          </figure>
          <h3 class="project-title">Anantha Creations</h3>
          <p class="project-category">Video Shooting &amp; Editing</p>
        </a>
      </li>

      <!-- Row 6: Web Design + Promo Video + Social Media -->
      <li class="project-item active" data-filter-item data-category="web development">
        <a href="https://theluxelayers.com/" target="_blank" rel="noopener noreferrer">
          <figure class="project-img">
            <div class="project-item-icon-box"><ion-icon name="eye-outline"></ion-icon></div>
            <img src="./assets/images/project_4.jpg" alt="Luxe Layers" loading="lazy">
          </figure>
          <h3 class="project-title">Luxe Layers</h3>
          <p class="project-category">Web Development</p>
        </a>
      </li>

      <li class="project-item active" data-filter-item data-category="video shooting &amp; editing">
        <a href="https://www.instagram.com/reel/DJy_I5AT5xJ/?igsh=MXR0dDdnbHJybnhibA==" target="_blank" rel="noopener noreferrer">
          <figure class="project-img">
            <div class="project-item-icon-box"><ion-icon name="eye-outline"></ion-icon></div>
            <img src="./assets/images/reel_3.jpg" alt="MAS Education Promo Video" loading="lazy">
          </figure>
          <h3 class="project-title">MAS Education</h3>
          <p class="project-category">Video Shooting &amp; Editing</p>
        </a>
      </li>

      <li class="project-item active" data-filter-item data-category="social media handling">
        <a href="https://www.instagram.com/anantha_creations_?igsh=MTV6ZHFhYzVnNnpybg==" target="_blank" rel="noopener noreferrer">
          <figure class="project-img">
            <div class="project-item-icon-box"><ion-icon name="eye-outline"></ion-icon></div>
            <img src="./assets/images/insta_3.jpg" alt="Anantha Creations Instagram" loading="lazy">
          </figure>
          <h3 class="project-title">Anantha Creations</h3>
          <p class="project-category">Social Media Handling</p>
        </a>
      </li>

      <!-- Row 7: Web Design + Video + Web Design -->
      <li class="project-item active" data-filter-item data-category="web development">
        <a href="https://fixmech.com/" target="_blank" rel="noopener noreferrer">
          <figure class="project-img">
            <div class="project-item-icon-box"><ion-icon name="eye-outline"></ion-icon></div>
            <img src="./assets/images/project_5.jpg" alt="Fixmech" loading="lazy">
          </figure>
          <h3 class="project-title">Fixmech</h3>
          <p class="project-category">Web Development</p>
        </a>
      </li>

      <li class="project-item active" data-filter-item data-category="video shooting &amp; editing">
        <a href="https://www.instagram.com/reel/DREk0QDCWvL/?igsh=YXhra3Yzcmo3ZnQ1" target="_blank" rel="noopener noreferrer">
          <figure class="project-img">
            <div class="project-item-icon-box"><ion-icon name="eye-outline"></ion-icon></div>
            <img src="./assets/images/reel_2.jpg" alt="Smile Stone Reel" loading="lazy">
          </figure>
          <h3 class="project-title">Smile Stone</h3>
          <p class="project-category">Video Shooting &amp; Editing</p>
        </a>
      </li>

      <li class="project-item active" data-filter-item data-category="web development">
        <a href="https://yeghna.com/" target="_blank" rel="noopener noreferrer">
          <figure class="project-img">
            <div class="project-item-icon-box"><ion-icon name="eye-outline"></ion-icon></div>
            <img src="./assets/images/project_6.jpg" alt="Yeghna" loading="lazy">
          </figure>
          <h3 class="project-title">Yeghna</h3>
          <p class="project-category">Web Development</p>
        </a>
      </li>

      <!-- Row 8: Remaining Reels -->
      <li class="project-item active" data-filter-item data-category="video shooting &amp; editing">
        <a href="https://www.instagram.com/reel/C_FXlKVSo0l/?igsh=M2FpNWZxYmRvZTJy" target="_blank" rel="noopener noreferrer">
          <figure class="project-img">
            <div class="project-item-icon-box"><ion-icon name="eye-outline"></ion-icon></div>
            <img src="./assets/images/reel_4.jpg" alt="Anantha Creations Reel" loading="lazy">
          </figure>
          <h3 class="project-title">Anantha Creations</h3>
          <p class="project-category">Video Shooting &amp; Editing</p>
        </a>
      </li>

      <li class="project-item active" data-filter-item data-category="video shooting &amp; editing">
        <a href="https://www.instagram.com/reel/DQ02AyiCfXr/?igsh=eGZzYTl3OGZ1MXly" target="_blank" rel="noopener noreferrer">
          <figure class="project-img">
            <div class="project-item-icon-box"><ion-icon name="eye-outline"></ion-icon></div>
            <img src="./assets/images/reel_5.jpg" alt="Smile Stone Reel" loading="lazy">
          </figure>
          <h3 class="project-title">Smile Stone</h3>
          <p class="project-category">Video Shooting &amp; Editing</p>
        </a>
      </li>

    </ul>

  </section>
</article>




      




      <!--
        - #CONTACT
      -->

      <article class="contact" data-page="contact">

        <header>
          <h2 class="h2 article-title">Contact</h2>
        </header>

        <section class="mapbox" data-mapbox>
  <figure>
    <iframe
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3609.667526385663!2d55.2707822150107!3d25.204849983918257!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e5f43415d1f0001%3A0x92b44c093d6a9e0f!2sDubai%2C%20United%20Arab%20Emirates!5e0!3m2!1sen!2sbd!4v1701320880000!5m2!1sen!2sbd"
      width="400" height="300" loading="lazy"></iframe>
  </figure>
</section>



<section class="contact-form">

  <h3 class="h3 form-title">Contact Form</h3>

<form class="form" action="index.php" method="POST" id="contactForm">

    <div class="input-wrapper">
      <input type="text" name="fullname" class="form-input" placeholder="Full name" required>
      <input type="email" name="email" class="form-input" placeholder="Email address" required>
    </div>

    <textarea name="message" class="form-input" placeholder="Your Message"></textarea>

   <div style="margin-top: 10px; display: flex; gap: 10px; justify-content: center; align-items: center;">
 <div class="button-group">
  <button type="button" class="form-btn" onclick="sendWhatsApp()">
    <ion-icon name="logo-whatsapp"></ion-icon>
    <span>Send via WhatsApp</span>
  </button>

  <button type="submit" class="form-btn">
    <ion-icon name="mail-outline"></ion-icon>
    <span>Send via Email</span>
  </button>
</div>

</div>


  </form>

</section>







      </article>

    </div>

  </main>






  <!--
    - custom js link
  -->
 <!--
    - custom js link
  -->
  <script src="./assets/js/script.js"></script>

  <!--
    - ionicon link
  -->
  <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

  <!-- Success / Status Popup -->
  <div id="successPopup" class="success-popup" style="display:none;">
    <div class="success-popup-card">
      <h3 id="popupTitle">Message Sent!</h3>
      <p id="popupMessage">Thank you for contacting me. I will get back to you soon.</p>
      <button onclick="closePopup()">Close</button>
    </div>
  </div>

  <script>
  function sendWhatsApp() {
    const form = document.getElementById('contactForm');
    const name = form.fullname.value.trim();
    const email = form.email.value.trim();
    const message = form.message.value.trim();

    let lines = ['Hello Aravind, I would like to connect with you.'];
    if (name) lines.push(`Name: ${name}`);
    if (email) lines.push(`Email: ${email}`);
    if (message) lines.push(`Message: ${message}`);

    const phone = '971547526430';
    const text = encodeURIComponent(lines.join('\n'));
    window.open(`https://wa.me/${phone}?text=${text}`, '_blank', 'noopener,noreferrer');
  }

  function closePopup() {
    document.getElementById("successPopup").style.display = "none";
    window.history.replaceState({}, document.title, window.location.pathname + window.location.hash);
  }

  // Show status popup if URL contains ?success=true or ?success=false
  window.addEventListener('load', function() {
    const params = new URLSearchParams(window.location.search);
    const status = params.get('success');
    const popup = document.getElementById("successPopup");
    const popupTitle = document.getElementById("popupTitle");
    const popupMessage = document.getElementById("popupMessage");

    if (status === 'true') {
      popupTitle.textContent = "Message Sent!";
      popupMessage.textContent = "Thank you for contacting me. I will get back to you soon.";
      popup.style.display = "flex";
    } else if (status === 'false') {
      popupTitle.textContent = "Unable to Send Email";
      popupMessage.textContent = "Please try sending via WhatsApp or email me directly at aravindn210@gmail.com.";
      popup.style.display = "flex";
    }
  });
  </script>
<script>
const roles = [
  "Multimedia Content Developer",
  "Social Media Specialist",
  "Web Developer",
  "Front-End Developer",
  "Videographer & Photographer",
  "Video Editor"
];

let roleIndex = 0;
let rolePaused = false;
const rolePill = document.getElementById("typingText");
const roleTextEl = rolePill ? rolePill.querySelector(".role-text") : null;

function renderRoleLetters(text) {
  roleTextEl.innerHTML = "";
  Array.from(text).forEach((char, i) => {
    const span = document.createElement("span");
    span.className = "role-char";
    span.textContent = char === " " ? "\u00A0" : char;
    span.style.animationDelay = `${i * 18}ms`;
    roleTextEl.appendChild(span);
  });
}

if (rolePill && roleTextEl) {
  rolePill.addEventListener("mouseenter", () => { rolePaused = true; });
  rolePill.addEventListener("mouseleave", () => { rolePaused = false; });

  setInterval(() => {
    if (rolePaused) return;

    rolePill.classList.remove("is-sweeping");
    void rolePill.offsetWidth;
    rolePill.classList.add("is-sweeping");
    roleTextEl.classList.add("is-fading-out");

    setTimeout(() => {
      roleIndex = (roleIndex + 1) % roles.length;
      roleTextEl.classList.remove("is-fading-out");
      renderRoleLetters(roles[roleIndex]);
    }, 220);
  }, 3200);
}
</script>
 <script>
document.addEventListener("DOMContentLoaded", function () {
    setTimeout(() => {
        document.getElementById("preloader").style.opacity = "0";
        document.getElementById("preloader").style.pointerEvents = "none";
    }, 800); // Hide after 0.5 sec
});
</script>
</body>
</html>