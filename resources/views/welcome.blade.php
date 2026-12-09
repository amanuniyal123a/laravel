<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Portfolio of Aman Uniyal — PHP & Laravel Backend Developer specializing in scalable backend applications, REST APIs, and MySQL database architecture." />
  <meta name="keywords" content="Aman Uniyal, PHP Developer, Laravel Developer, Backend Developer, REST APIs, MySQL, Ludhiana" />
  <meta name="author" content="Aman Uniyal" />
  <title>Aman Uniyal | PHP &amp; Laravel Backend Developer</title>
</head>
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<body>

  <!-- Navigation Header -->
  <header class="navbar" id="navbar">
    <div class="container nav-container">
      <a href="#home" class="nav-logo" aria-label="Aman Uniyal Home">Aman Uniyal</a>

      <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="navMenu">
        <span class="hamburger"></span>
      </button>

      <nav class="nav-menu" id="navMenu" aria-label="Primary Navigation">
        <ul class="nav-list">
          <li><a href="#home" class="nav-link active">Home</a></li>
          <li><a href="#about" class="nav-link">About</a></li>
          <li><a href="#skills" class="nav-link">Skills</a></li>
          <li><a href="#projects" class="nav-link">Projects</a></li>
          <li><a href="#experience" class="nav-link">Experience</a></li>
          <li><a href="#contact" class="nav-link">Contact</a></li>
        </ul>
        <!-- Replace href with your actual resume PDF path inside assets/ when ready -->
        <a href="assets/Aman_Uniyal_Resume.pdf" class="btn btn-primary btn-sm nav-resume" download title="Add your PDF file to assets/Aman_Uniyal_Resume.pdf">
          <span>Download Resume</span>
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
            <polyline points="7 10 12 15 17 10"></polyline>
            <line x1="12" y1="15" x2="12" y2="3"></line>
          </svg>
        </a>
      </nav>
    </div>
  </header>

  <main>
    <!-- Hero Section -->
    <section id="home" class="hero section">
      <div class="container hero-grid">
        <div class="hero-content">
          <p class="hero-eyebrow">Software Engineer &bull; Backend Specialist</p>
          <h1 class="hero-title">Hi, I'm Aman Uniyal</h1>
          <h2 class="hero-subtitle">PHP &amp; Laravel Backend Developer</h2>
          <p class="hero-description">
            I build scalable backend applications, REST APIs, and database-driven web solutions using PHP, Laravel, and MySQL.
          </p>
          <div class="hero-actions">
            <a href="#projects" class="btn btn-primary">
              <span>View Projects</span>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="5" y1="12" x2="19" y2="12"></line>
                <polyline points="12 5 19 12 12 19"></polyline>
              </svg>
            </a>
            <a href="#contact" class="btn btn-outline">Contact Me</a>
          </div>
        </div>

        <!-- Clean Developer Terminal / Architecture Visual (Inline SVG) -->
        <div class="hero-visual" aria-hidden="true">
          <div class="code-card">
            <div class="code-card-header">
              <span class="dot"></span>
              <span class="dot"></span>
              <span class="dot"></span>
              <span class="code-filename">app/Http/Controllers/ApiController.php</span>
            </div>
            <pre class="code-body"><code><span class="code-keyword">&lt;?php</span>

<span class="code-keyword">namespace</span> App\Http\Controllers;

<span class="code-keyword">use</span> Illuminate\Http\JsonResponse;

<span class="code-keyword">class</span> <span class="code-class">DeveloperProfile</span>
{
    <span class="code-keyword">public function</span> <span class="code-func">stack</span>(): JsonResponse
    {
        <span class="code-keyword">return</span> response()-&gt;json([
            <span class="code-string">'role'</span>     =&gt; <span class="code-string">'PHP &amp; Laravel Developer'</span>,
            <span class="code-string">'focus'</span>    =&gt; [<span class="code-string">'REST APIs'</span>, <span class="code-string">'MySQL'</span>, <span class="code-string">'SaaS'</span>],
            <span class="code-string">'location'</span> =&gt; <span class="code-string">'Ludhiana, Punjab, India'</span>,
        ]);
    }
}</code></pre>
          </div>
        </div>
      </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about section section-alt">
      <div class="container">
        <div class="section-header">
          <h2 class="section-title">About Me</h2>
          <p class="section-subtitle">Focused on clean architecture, reliable APIs, and maintainable server-side code.</p>
        </div>

        <div class="about-grid">
          <div class="about-text">
            <p>
              I am a Bachelor of Computer Applications (BCA) graduate with around 2 years of hands-on experience in PHP and Laravel backend development. My core work revolves around building reliable server-side logic, designing normalized relational databases, and developing secure RESTful APIs that power modern web applications.
            </p>
            <p>
              From integrating third-party services like payment gateways and video conferencing tools to structuring multi-tenant application workflows, I prioritize clean code, predictable performance, and practical problem-solving. I continuously refine my engineering practices to deliver software that is straightforward to maintain and scale.
            </p>
          </div>

          <div class="about-meta-card">
            <ul class="meta-list">
              <li>
                <span class="meta-label">Location</span>
                <span class="meta-value">Ludhiana, Punjab, India</span>
              </li>
              <li>
                <span class="meta-label">Experience</span>
                <span class="meta-value">~2 Years (PHP &amp; Laravel)</span>
              </li>
              <li>
                <span class="meta-label">Education</span>
                <span class="meta-value">BCA Graduate (2024)</span>
              </li>
              <li>
                <span class="meta-label">Core Focus</span>
                <span class="meta-value">Backend Systems &amp; REST APIs</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <!-- Technical Skills Section -->
    <section id="skills" class="skills section">
      <div class="container">
        <div class="section-header">
          <h2 class="section-title">Technical Skills</h2>
          <p class="section-subtitle">Languages, frameworks, databases, and tools I work with.</p>
        </div>

        <div class="skills-grid">
          <!-- Backend -->
          <div class="skill-category">
            <h3 class="skill-category-title">Backend</h3>
            <ul class="skill-tags">
              <li class="skill-tag">PHP</li>
              <li class="skill-tag">Laravel</li>
              <li class="skill-tag">REST APIs</li>
              <li class="skill-tag">Node.js</li>
              <li class="skill-tag">Express.js</li>
            </ul>
          </div>

          <!-- Frontend -->
          <div class="skill-category">
            <h3 class="skill-category-title">Frontend</h3>
            <ul class="skill-tags">
              <li class="skill-tag">HTML</li>
              <li class="skill-tag">CSS</li>
              <li class="skill-tag">JavaScript</li>
              <li class="skill-tag">jQuery</li>
              <li class="skill-tag">AJAX</li>
              <li class="skill-tag">Vue.js</li>
              <li class="skill-tag">Bootstrap</li>
              <li class="skill-tag">Tailwind CSS</li>
            </ul>
          </div>

          <!-- Database -->
          <div class="skill-category">
            <h3 class="skill-category-title">Database</h3>
            <ul class="skill-tags">
              <li class="skill-tag">MySQL</li>
              <li class="skill-tag">MongoDB</li>
            </ul>
          </div>

          <!-- Tools & Platforms -->
          <div class="skill-category">
            <h3 class="skill-category-title">Tools &amp; Platforms</h3>
            <ul class="skill-tags">
              <li class="skill-tag">Git</li>
              <li class="skill-tag">GitHub</li>
              <li class="skill-tag">Docker</li>
              <li class="skill-tag">Linux</li>
              <li class="skill-tag">AWS</li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <!-- Projects Section -->
    <section id="projects" class="projects section section-alt">
      <div class="container">
        <div class="section-header">
          <h2 class="section-title">Projects</h2>
          <p class="section-subtitle">Selected production and in-progress backend systems.</p>
        </div>

        <div class="projects-grid">
          <!-- Project 1: NEETUniverse -->
          <article class="project-card">
            <div class="project-header">
              <h3 class="project-title">NEETUniverse</h3>
              <span class="badge badge-live">Production</span>
            </div>
            <p class="project-description">
              A NEET rank and college prediction platform. Built and maintained core backend functionality, payment gateway integration, and Zoho Meeting integration for student counseling workflows.
            </p>
            <ul class="project-tech">
              <li>PHP</li>
              <li>Laravel</li>
              <li>MySQL</li>
              <li>Payment Gateway</li>
              <li>Zoho Meeting API</li>
            </ul>
            <div class="project-links">
              <a href="https://neetuniverse.com" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm">
                <span>Live Demo</span>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                  <polyline points="15 3 21 3 21 9"></polyline>
                  <line x1="10" y1="14" x2="21" y2="3"></line>
                </svg>
              </a>
            </div>
          </article>

          <!-- Project 2: Erevolution India -->
          <article class="project-card">
            <div class="project-header">
              <h3 class="project-title">Erevolution India</h3>
            </div>
            <p class="project-description">
              Full-stack web application featuring a backend API architecture built on Laravel 12 paired with a reactive Vue.js 3 frontend integration.
            </p>
            <ul class="project-tech">
              <li>Laravel 12</li>
              <li>Vue.js 3</li>
              <li>REST APIs</li>
              <li>MySQL</li>
            </ul>
            <div class="project-links">
              <span class="project-note">Private / Client Repository</span>
            </div>
          </article>

          <!-- Project 3: CRM SaaS -->
          <article class="project-card">
            <div class="project-header">
              <h3 class="project-title">CRM SaaS</h3>
              <span class="badge badge-progress">In Progress</span>
            </div>
            <p class="project-description">
              A multi-tenant CRM application built using Laravel and MySQL. Features include lead management, customer management, sales pipelines, task tracking, and role-based access control.
            </p>
            <ul class="project-tech">
              <li>Laravel</li>
              <li>MySQL</li>
              <li>Multi-Tenancy</li>
              <li>RBAC</li>
            </ul>
            <div class="project-links">
              <span class="project-note">Active Development</span>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- Experience & Education Section -->
    <section id="experience" class="experience section">
      <div class="container">
        <div class="experience-layout">
          <!-- Work Experience -->
          <div class="timeline-column">
            <div class="section-header">
              <h2 class="section-title">Work Experience</h2>
            </div>

            <div class="timeline">
              <div class="timeline-item">
                <div class="timeline-marker"></div>
                <div class="timeline-card">
                  <div class="timeline-top">
                    <div>
                      <h3 class="timeline-role">Junior PHP Developer / Laravel Developer</h3>
                      <p class="timeline-company">The Multimedia Designer</p>
                    </div>
                    <!-- Editable date placeholder: update once verified -->
                    <span class="timeline-date" data-editable="true">[Start Month YYYY &ndash; End Month YYYY]</span>
                  </div>
                  <ul class="timeline-list">
                    <li>Developed and maintained Laravel web applications.</li>
                    <li>Built and documented REST APIs for frontend and third-party consumers.</li>
                    <li>Designed and worked with relational MySQL databases.</li>
                    <li>Integrated third-party services including payment gateways and scheduling APIs.</li>
                    <li>Diagnosed bugs and improved overall application stability and functionality.</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>

          <!-- Education -->
          <div class="timeline-column">
            <div class="section-header">
              <h2 class="section-title">Education</h2>
            </div>

            <div class="timeline">
              <div class="timeline-item">
                <div class="timeline-marker"></div>
                <div class="timeline-card">
                  <div class="timeline-top">
                    <div>
                      <h3 class="timeline-role">Bachelor of Computer Applications (BCA)</h3>
                      <p class="timeline-company">PCTE Group of Institutes</p>
                    </div>
                    <span class="timeline-date">Graduation: 2024</span>
                  </div>
                  <p class="timeline-summary">
                    Completed undergraduate studies in computer applications, software engineering fundamentals, database management systems, and web technologies.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact section section-alt">
      <div class="container">
        <div class="section-header">
          <h2 class="section-title">Get In Touch</h2>
          <p class="section-subtitle">Available for backend development roles, technical discussions, and collaborations.</p>
        </div>

        <div class="contact-grid">
          <!-- Contact Information -->
          <div class="contact-info">
            <div class="contact-item">
              <span class="contact-label">Email</span>
              <!-- Replace placeholder email with your verified address -->
              <a href="mailto:your-email@example.com" class="contact-value">[your-email@example.com]</a>
            </div>

            <div class="contact-item">
              <span class="contact-label">Phone / WhatsApp</span>
              <a href="https://wa.me/917528094514?text=Hi%20Aman%2C%20I%20visited%20your%20portfolio%20and%20would%20like%20to%20connect%20with%20you%20regarding%20a%20development%20opportunity." target="_blank" rel="noopener noreferrer" class="contact-value">+91 7528094514</a>
            </div>

            <div class="contact-item">
              <span class="contact-label">LinkedIn</span>
              <!-- Replace placeholder URL with your verified LinkedIn URL -->
              <a href="#" class="contact-value" aria-disabled="true">[linkedin.com/in/your-profile]</a>
            </div>

            <div class="contact-item">
              <span class="contact-label">GitHub</span>
              <!-- Replace placeholder URL with your verified GitHub URL -->
              <a href="#" class="contact-value" aria-disabled="true">[github.com/your-username]</a>
            </div>

            <div class="contact-item">
              <span class="contact-label">Location</span>
              <span class="contact-value">Ludhiana, Punjab, India</span>
            </div>
          </div>

          <!-- Frontend-Only Contact Form -->
          <div class="contact-form-card">
            <form id="contactForm" class="contact-form" novalidate>
              <div class="form-group">
                <label for="name">Your Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your name" required />
              </div>

              <div class="form-group">
                <label for="email">Your Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required />
              </div>

              <div class="form-group">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="4" placeholder="Write your message regarding a role or project..." required></textarea>
              </div>

              <button type="submit" class="btn btn-primary btn-block">Send Message</button>

              <p class="form-disclaimer">
                Note: This form is currently a static frontend preview. For an immediate response, please connect via WhatsApp or email directly.
              </p>

              <div id="formFeedback" class="form-feedback" role="status" aria-live="polite"></div>
            </form>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer class="footer">
    <div class="container footer-container">
      <p>&copy; <span id="currentYear"></span> Aman Uniyal. All rights reserved.</p>
      <p class="footer-note">Built with semantic HTML5, CSS3, and vanilla JavaScript.</p>
    </div>
  </footer>

  <!-- Floating WhatsApp Contact Button -->
  <a
    href="https://wa.me/917528094514?text=Hi%20Aman%2C%20I%20visited%20your%20portfolio%20and%20would%20like%20to%20connect%20with%20you%20regarding%20a%20development%20opportunity."
    class="whatsapp-float"
    target="_blank"
    rel="noopener noreferrer"
    aria-label="Chat with me on WhatsApp"
  >
    <span class="whatsapp-tooltip">Chat with me on WhatsApp</span>
    <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
      <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824zm-3.423-14.416c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm.029 18.88c-1.161 0-2.305-.292-3.318-.844l-3.677.964.984-3.595c-.607-1.052-.927-2.246-.926-3.468.001-3.825 3.113-6.937 6.937-6.937 1.856.001 3.598.723 4.907 2.034 1.31 1.311 2.031 3.054 2.03 4.908-.001 3.825-3.113 6.938-6.937 6.938z"/>
    </svg>
  </a>

  <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>