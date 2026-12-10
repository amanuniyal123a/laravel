@extends('layouts.app')

@section('title', 'Aman Uniyal | PHP Backend Developer — Laravel, Core PHP, MySQL & REST APIs')

@section('content')
  <!-- Hero Section -->
  <section id="home" class="hero section">
    <div class="container">
      <div class="hero-grid">
        <div class="hero-content">
          <div class="hero-profile-row">
            <div class="profile-avatar">
              <img
                src="{{ asset('images/profile.jpg') }}"
                alt="Aman Uniyal"
                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
              />
              <span class="avatar-fallback" aria-hidden="true">AU</span>
            </div>
            <div class="availability-badge">
              <span class="availability-dot" aria-hidden="true"></span>
              <span>2+ Years Production Experience</span>
            </div>
          </div>

          <h1 class="hero-title">Hi, I&rsquo;m Aman Uniyal</h1>
          <h2 class="hero-subtitle">PHP Backend Developer</h2>
          <p class="hero-description">
            PHP Backend Developer with 2+ years of production experience building web applications, RESTful APIs, database-driven systems and payment integrations using PHP, Laravel and MySQL.
          </p>

          <div class="hero-actions">
            <a href="#projects" class="btn btn-primary">
              <i data-lucide="folder-kanban" aria-hidden="true"></i>
              <span>View Projects</span>
            </a>
            <a href="#contact" class="btn btn-outline">
              <i data-lucide="mail" aria-hidden="true"></i>
              <span>Contact Me</span>
            </a>
            <a
              href="{{ asset('documents/Aman_Uniyal_Resume.pdf') }}"
              class="btn btn-outline"
              download="Aman_Uniyal_Resume.pdf"
            >
              <i data-lucide="download" aria-hidden="true"></i>
              <span>Download Resume</span>
            </a>
          </div>
        </div>

        <!-- Dark Code Editor Illustration -->
        <div class="hero-visual" aria-hidden="true">
          <div class="code-window">
            <div class="code-window-header">
              <div class="window-controls">
                <span class="window-dot dot-red"></span>
                <span class="window-dot dot-yellow"></span>
                <span class="window-dot dot-green"></span>
              </div>
              <div class="window-filename">
                <img src="{{ asset('images/tech/php.svg') }}" alt="" class="window-file-icon" />
                <span>ApiController.php</span>
              </div>
              <div class="window-brand">
                <img src="{{ asset('images/tech/laravel.svg') }}" alt="" class="window-laravel-icon" />
              </div>
            </div>

            <div class="code-window-body">
              <div class="code-lines" aria-hidden="true">
                <span>1</span><span>2</span><span>3</span><span>4</span><span>5</span>
                <span>6</span><span>7</span><span>8</span><span>9</span><span>10</span>
                <span>11</span><span>12</span><span>13</span><span>14</span><span>15</span>
              </div>
              <pre class="code-content"><code><span class="tok-keyword">&lt;?php</span>

<span class="tok-keyword">namespace</span> <span class="tok-type">App\Http\Controllers</span>;

<span class="tok-keyword">use</span> <span class="tok-type">Illuminate\Http\JsonResponse</span>;

<span class="tok-keyword">class</span> <span class="tok-class">DeveloperProfile</span>
{
    <span class="tok-keyword">public function</span> <span class="tok-func">stack</span>(): <span class="tok-type">JsonResponse</span>
    {
        <span class="tok-keyword">return</span> <span class="tok-func">response</span>()-&gt;<span class="tok-func">json</span>([
            <span class="tok-string">'role'</span>       =&gt; <span class="tok-string">'PHP Backend Developer'</span>,
            <span class="tok-string">'core_stack'</span> =&gt; [<span class="tok-string">'PHP 8.x'</span>, <span class="tok-string">'Laravel'</span>, <span class="tok-string">'MySQL'</span>],
            <span class="tok-string">'location'</span>   =&gt; <span class="tok-string">'Ludhiana, Punjab, India'</span>,
        ]);
    }
}</code></pre>
            </div>
          </div>
        </div>
      </div>

      <!-- Technology Stack Strip -->
      <div class="tech-strip" aria-label="Core Technology Stack">
        <div class="tech-strip-label">
          <span class="tech-strip-title">Core Backend Stack</span>
          <span class="tech-strip-sub">Production technologies</span>
        </div>
        <div class="tech-strip-divider" aria-hidden="true"></div>
        <ul class="tech-strip-list">
          <li class="tech-strip-item tech-strip-primary">
            <img src="{{ asset('images/tech/php.svg') }}" alt="PHP logo" class="tech-strip-logo" />
            <span>PHP 8.x</span>
          </li>
          <li class="tech-strip-item tech-strip-primary">
            <img src="{{ asset('images/tech/laravel.svg') }}" alt="Laravel logo" class="tech-strip-logo" />
            <span>Laravel</span>
          </li>
          <li class="tech-strip-item tech-strip-primary">
            <img src="{{ asset('images/tech/mysql.svg') }}" alt="MySQL logo" class="tech-strip-logo" />
            <span>MySQL</span>
          </li>
          <li class="tech-strip-item tech-strip-primary">
            <img src="{{ asset('images/tech/javascript.svg') }}" alt="JavaScript logo" class="tech-strip-logo" />
            <span>JavaScript</span>
          </li>
          <li class="tech-strip-item tech-strip-primary">
            <img src="{{ asset('images/tech/jquery.svg') }}" alt="jQuery logo" class="tech-strip-logo" />
            <span>jQuery</span>
          </li>
          {{-- <li class="tech-strip-item">
            <img src="{{ asset('images/tech/tailwindcss.svg') }}" alt="Tailwind CSS logo" class="tech-strip-logo" />
            <span>Tailwind CSS</span>
          </li> --}}
          <li class="tech-strip-item tech-strip-primary">
            <img src="{{ asset('images/tech/bootstrap.svg') }}" alt="Bootstrap logo" class="tech-strip-logo" />
            <span>Bootstrap</span>
          </li>
        </ul>
      </div>
    </div>
  </section>

  <!-- About Me Section -->
  <section id="about" class="about section section-alt">
    <div class="container">
      <div class="section-header">
        <div class="section-title-row">
          <span class="section-icon" aria-hidden="true">
            <i data-lucide="user-round"></i>
          </span>
          <h2 class="section-title">About Me</h2>
        </div>
        <p class="section-subtitle">PHP Backend Developer | Laravel, Core PHP, MySQL &amp; REST APIs</p>
      </div>

      <div class="about-grid">
        <div class="about-text">
          <p>
            I am a PHP Backend Developer with 2+ years of production experience developing web applications, RESTful APIs and backend systems using PHP 8.x, Core PHP, Laravel and MySQL.
          </p>
          <p>
            My experience includes database schema design, query optimization, Eloquent ORM, JWT authentication, custom middleware, third-party API integrations and payment gateway workflows.
          </p>
          <p>
            I have worked on live web and mobile-backed platforms and have experience with MVC and Service-Repository architectures, server-side validation and production debugging.
          </p>
        </div>

        <div class="about-meta-card">
          <ul class="meta-list">
            <li>
              <span class="meta-label">
                <i data-lucide="map-pin" aria-hidden="true"></i>
                <span>Location</span>
              </span>
              <span class="meta-value">Ludhiana, Punjab, India</span>
            </li>
            <li>
              <span class="meta-label">
                <i data-lucide="briefcase" aria-hidden="true"></i>
                <span>Experience</span>
              </span>
              <span class="meta-value">2+ Years</span>
            </li>
            <li>
              <span class="meta-label">
                <i data-lucide="graduation-cap" aria-hidden="true"></i>
                <span>Education</span>
              </span>
              <span class="meta-value">Graduate </span>
            </li>
            <li>
              <span class="meta-label">
                <i data-lucide="layers" aria-hidden="true"></i>
                <span>Core Focus</span>
              </span>
              <span class="meta-value">PHP, Laravel, MySQL &amp; REST APIs</span>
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
        <div class="section-title-row">
          <span class="section-icon" aria-hidden="true">
            <i data-lucide="code-2"></i>
          </span>
          <h2 class="section-title">Technical Skills</h2>
        </div>
        <p class="section-subtitle">Core backend technologies, database optimization, integrations, and supporting tools.</p>
      </div>

      <div class="skills-grid">
        <!-- Backend & Architecture -->
      <div class="skill-card">
    <div class="skill-card-header">
        <span class="skill-card-icon" aria-hidden="true">
            <i data-lucide="server"></i>
        </span>
        <h3 class="skill-card-title">Backend &amp; Architecture</h3>
    </div>

    <ul class="skill-list">
        <li class="skill-pill skill-pill-featured">
            <img src="{{ asset('images/tech/php.svg') }}"
                 alt="PHP logo" class="tech-logo" />
            <span>PHP 8.x</span>
        </li>

        <li class="skill-pill skill-pill-featured">
            <img src="{{ asset('images/tech/laravel.svg') }}"
                 alt="Laravel logo" class="tech-logo" />
            <span>Laravel (up to v12)</span>
        </li>

        <li class="skill-pill">
            <i data-lucide="plug" class="tech-logo"></i>
            <span>RESTful APIs</span>
        </li>

        <li class="skill-pill">
            <i data-lucide="layers" class="tech-logo"></i>
            <span>MVC Architecture</span>
        </li>

        <li class="skill-pill">
            <i data-lucide="network" class="tech-logo"></i>
            <span>Service-Repository Architecture</span>
        </li>

        <li class="skill-pill">
            <i data-lucide="workflow" class="tech-logo"></i>
            <span>Dependency Injection</span>
        </li>
    </ul>
</div>

        <!-- Database & Optimization -->
        <div class="skill-card">
    <div class="skill-card-header">
        <span class="skill-card-icon" aria-hidden="true">
            <i data-lucide="database"></i>
        </span>
        <h3 class="skill-card-title">Database &amp; Optimization</h3>
    </div>

    <ul class="skill-list">
        <li class="skill-pill skill-pill-featured">
            <img src="{{ asset('images/tech/mysql.svg') }}"
                 alt="MySQL logo" class="tech-logo" />
            <span>MySQL</span>
        </li>

        <li class="skill-pill">
            <i data-lucide="table" class="tech-logo"></i>
            <span>Eloquent ORM</span>
        </li>

        <li class="skill-pill">
            <i data-lucide="network" class="tech-logo"></i>
            <span>Database Schema Design</span>
        </li>

        <li class="skill-pill">
            <i data-lucide="gauge" class="tech-logo"></i>
            <span>Query Optimization</span>
        </li>
    </ul>
</div>

        <!-- Authentication & Integrations -->
        <div class="skill-card">
    <div class="skill-card-header">
        <span class="skill-card-icon" aria-hidden="true">
            <i data-lucide="shield-check"></i>
        </span>
        <h3 class="skill-card-title">Authentication &amp; Integrations</h3>
    </div>

    <ul class="skill-list">
        <li class="skill-pill">
            <i data-lucide="key-round" class="tech-logo"></i>
            <span>JWT Authentication</span>
        </li>

        <li class="skill-pill">
            <img src="{{ asset('images/tech/razorpay.svg') }}"
                 alt="Razorpay logo" class="tech-logo" />
            <span>Razorpay</span>
        </li>

        <li class="skill-pill">
            <img src="{{ asset('images/tech/googlepay.svg') }}"
                 alt="Google Pay logo" class="tech-logo" />
            <span>Google Pay</span>
        </li>

        <li class="skill-pill">
            <i data-lucide="calendar-check" class="tech-logo"></i>
            <span>Zoho Meeting API</span>
        </li>

        <li class="skill-pill">
            <i data-lucide="plug" class="tech-logo"></i>
            <span>Third-Party API Integrations</span>
        </li>
    </ul>
</div>

        <!-- Frontend & UI -->
        <div class="skill-card">
          <div class="skill-card-header">
            <span class="skill-card-icon" aria-hidden="true">
              <i data-lucide="layout"></i>
            </span>
            <h3 class="skill-card-title">Frontend &amp; UI</h3>
          </div>
          <ul class="skill-list">
            <li class="skill-pill">
              <img src="{{ asset('images/tech/javascript.svg') }}" alt="JavaScript logo" class="tech-logo" />
              <span>JavaScript</span>
            </li>
            <li class="skill-pill"><span>AJAX</span></li>
            <li class="skill-pill">
              <img src="{{ asset('images/tech/jquery.svg') }}" alt="jQuery logo" class="tech-logo" />
              <span>jQuery</span>
            </li>
            <li class="skill-pill">
              <img src="{{ asset('images/tech/html5.svg') }}" alt="HTML5 logo" class="tech-logo" />
              <span>HTML5</span>
            </li>
            <li class="skill-pill">
              <img src="{{ asset('images/tech/css3.svg') }}" alt="CSS3 logo" class="tech-logo" />
              <span>CSS3</span>
            </li>
            <li class="skill-pill">
              <img src="{{ asset('images/tech/laravel.svg') }}" alt="Laravel Blade logo" class="tech-logo" />
              <span>Laravel Blade</span>
            </li>
            <li class="skill-pill">
              <img src="{{ asset('images/tech/tailwindcss.svg') }}" alt="Tailwind CSS logo" class="tech-logo" />
              <span>Tailwind CSS</span>
            </li>
            <li class="skill-pill">
              <img src="{{ asset('images/tech/bootstrap.svg') }}" alt="Bootstrap logo" class="tech-logo" />
              <span>Bootstrap</span>
            </li>
          </ul>
        </div>

        <!-- Additional Frontend Exposure -->
      <div class="skill-card">
    <div class="skill-card-header">
        <span class="skill-card-icon" aria-hidden="true">
            <i data-lucide="layers"></i>
        </span>
        <h3 class="skill-card-title">Additional Frontend Exposure</h3>
    </div>

    <ul class="skill-list">
        <li class="skill-pill">
            <img src="{{ asset('images/tech/nextdotjs.svg') }}"
                 alt="Next.js logo" class="tech-logo" />
            <span>Next.js (Project Experience)</span>
        </li>

        <li class="skill-pill">
            <img src="{{ asset('images/tech/react.svg') }}"
                 alt="React.js logo" class="tech-logo" />
            <span>React.js (Basic)</span>
        </li>

        <li class="skill-pill">
            <img src="{{ asset('images/tech/vuedotjs.svg') }}"
                 alt="Vue.js logo" class="tech-logo" />
            <span>Vue.js (Basic)</span>
        </li>
    </ul>
</div>

        <!-- Tools & Environment -->
       <div class="skill-card">
    <div class="skill-card-header">
        <span class="skill-card-icon" aria-hidden="true">
            <i data-lucide="wrench"></i>
        </span>
        <h3 class="skill-card-title">Tools &amp; Environment</h3>
    </div>

    <ul class="skill-list">
        <li class="skill-pill">
            <img src="{{ asset('images/tech/postman.svg') }}"
                 alt="Postman" class="tech-logo">
            <span>Postman</span>
        </li>

        <li class="skill-pill">
            <img src="{{ asset('images/tech/composer.svg') }}"
                 alt="Composer" class="tech-logo">
            <span>Composer</span>
        </li>

        <li class="skill-pill">
            <img src="{{ asset('images/tech/npm.svg') }}"
                 alt="npm" class="tech-logo">
            <span>npm</span>
        </li>

        <li class="skill-pill">
            <img src="{{ asset('images/tech/linux.svg') }}"
                 alt="Linux" class="tech-logo">
            <span>Linux</span>
        </li>

        <li class="skill-pill">
            <i data-lucide="server" class="tech-logo"></i>
            <span>XAMPP</span>
        </li>
    </ul>
</div>
<div class="skill-card">
    <div class="skill-card-header">
        <span class="skill-card-icon" aria-hidden="true">
            <i data-lucide="git-branch"></i>
        </span>
        <h3 class="skill-card-title">Version Control &amp; Deployment</h3>
    </div>

    <ul class="skill-list">
        <li class="skill-pill">
            <img src="{{ asset('images/tech/git.svg') }}"
                 alt="Git" class="tech-logo">
            <span>Git</span>
        </li>

        <li class="skill-pill">
            <img src="{{ asset('images/tech/github.svg') }}"
                 alt="GitHub" class="tech-logo">
            <span>GitHub</span>
        </li>

        <li class="skill-pill">
            <img src="{{ asset('images/tech/cpanel.svg') }}"
                 alt="cPanel" class="tech-logo">
            <span>cPanel</span>
        </li>

        <li class="skill-pill">
            <i data-lucide="server" class="tech-logo"></i>
            <span>aaPanel</span>
        </li>
    </ul>
</div>
      </div>

      
    </div>
  </section>

  <!-- Featured Projects Section -->
  <section id="projects" class="projects section section-alt">
    <div class="container">
      <div class="section-header">
        <div class="section-title-row">
          <span class="section-icon" aria-hidden="true">
            <i data-lucide="layers"></i>
          </span>
          <h2 class="section-title">Featured Projects</h2>
        </div>
        <p class="section-subtitle">Production platforms and project work delivered using PHP, Laravel, MySQL, and modern web APIs.</p>
      </div>

      <div class="projects-grid">
        <!-- Project 1: Career Mudhra -->
        <article class="project-card">
          <div class="project-media">
            <img
              src="{{ asset('images/projects/careermudhra.png') }}"
              alt="Career Mudhra education and NEET counselling platform screenshot"
              class="project-screenshot"
              loading="lazy"
            />
          </div>

          <div class="project-card-body">
            <div class="project-card-top">
              <div>
                <h3 class="project-title">Career Mudhra</h3>
                <p class="project-type">Education &amp; Admission Counselling</p>
              </div>
              <span class="status-badge status-live">Live Production</span>
            </div>

            <p class="project-description">
              Education and admission counselling platform providing NEET rank prediction, college discovery and student counselling services.
            </p>

            <ul class="project-highlights">
              <li>
                <i data-lucide="check-circle-2" aria-hidden="true"></i>
                <span>Architected core PHP &amp; Laravel modules and versioned RESTful APIs</span>
              </li>
              <li>
                <i data-lucide="check-circle-2" aria-hidden="true"></i>
                <span>Built dynamic NEET rank &amp; college prediction engines in MySQL</span>
              </li>
              <li>
                <i data-lucide="check-circle-2" aria-hidden="true"></i>
                <span>Integrated Zoho Meeting API for virtual counsellor booking</span>
              </li>
              <li>
                <i data-lucide="check-circle-2" aria-hidden="true"></i>
                <span>Implemented JWT authentication and payment gateway workflows</span>
              </li>
            </ul>

            <ul class="project-tech">
              <li>PHP</li>
              <li>Laravel</li>
              <li>MySQL</li>
              <li>REST APIs</li>
              <li>JWT</li>
              <li>Zoho Meeting API</li>
              <li>Payment Gateways</li>
            </ul>
          </div>

          <div class="project-footer project-footer-stack">
            <div class="project-footer-row">
              <a
                href="https://careermudhra.in"
                target="_blank"
                rel="noopener noreferrer"
                class="btn btn-primary btn-sm"
              >
                <i data-lucide="external-link" aria-hidden="true"></i>
                <span>Visit Website</span>
              </a>
              <a
                href="https://apps.apple.com/us/app/career-mudhra/id6787344755"
                target="_blank"
                rel="noopener noreferrer"
                class="btn btn-store btn-sm"
                aria-label="Download Career Mudhra on App Store"
              >
                <svg class="store-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                  <path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M15.97 6.33c.64-.78 1.08-1.86.96-2.94-.93.04-2.06.62-2.72 1.4-.58.68-1.1 1.78-.96 2.84 1.04.08 2.08-.52 2.72-1.3z"/>
                </svg>
                <span>App Store</span>
              </a>
              <a
                href="https://play.google.com/store/apps/details?id=in.careermudhra.careermudhra"
                target="_blank"
                rel="noopener noreferrer"
                class="btn btn-store btn-sm"
                aria-label="Get Career Mudhra on Google Play"
              >
                <svg class="store-icon" viewBox="0 0 24 24" aria-hidden="true">
                  <path fill="#4285F4" d="M3.61 1.814L13.793 12 3.61 22.186a1.75 1.75 0 0 1-.46-1.2V3.014c0-.46.17-.89.46-1.2z"/>
                  <path fill="#34A853" d="M17.207 8.586L13.793 12l3.414 3.414 3.84-2.188c.68-.387.68-1.065 0-1.452l-3.84-2.188z"/>
                  <path fill="#FBBC05" d="M3.61 22.186L13.793 12l3.414 3.414-12.164 6.93c-.52.297-1.09.2-1.433-.158z"/>
                  <path fill="#EA4335" d="M3.61 1.814c.343-.358.913-.455 1.433-.158l12.164 6.93L13.793 12 3.61 1.814z"/>
                </svg>
                <span>Google Play</span>
              </a>
            </div>
            <button
              type="button"
              class="btn btn-outline btn-sm btn-block project-details-btn"
              data-project-modal="career-mudhra"
            >
              <i data-lucide="info" aria-hidden="true"></i>
              <span>View Full Details</span>
            </button>
          </div>
        </article>

        <!-- Project 2: EsimBook -->
        <article class="project-card">
          <div class="project-media">
            <img
              src="{{ asset('images/projects/esimbook.png') }}"
              alt="EsimBook travel eSIM and digital connectivity platform screenshot"
              class="project-screenshot"
              loading="lazy"
            />
          </div>

          <div class="project-card-body">
            <div class="project-card-top">
              <div>
                <h3 class="project-title">EsimBook</h3>
                <p class="project-type">Travel eSIM &amp; Digital Connectivity</p>
              </div>
              <span class="status-badge status-live">Live Production</span>
            </div>

            <p class="project-description">
              Travel eSIM and digital connectivity platform designed for international travellers with multi-currency checkout workflows.
            </p>

            <ul class="project-highlights">
              <li>
                <i data-lucide="check-circle-2" aria-hidden="true"></i>
                <span>Engineered backend checkout &amp; payment workflows in PHP and Laravel</span>
              </li>
              <li>
                <i data-lucide="check-circle-2" aria-hidden="true"></i>
                <span>Implemented dynamic payment gateway routing and Google Pay</span>
              </li>
              <li>
                <i data-lucide="check-circle-2" aria-hidden="true"></i>
                <span>Built IP-based geolocation detection for country identification</span>
              </li>
              <li>
                <i data-lucide="check-circle-2" aria-hidden="true"></i>
                <span>Implemented multi-currency support and localized conversion</span>
              </li>
            </ul>

            <ul class="project-tech">
              <li>PHP</li>
              <li>Laravel</li>
              <li>MySQL</li>
              <li>JavaScript</li>
              <li>Google Pay</li>
            </ul>
          </div>

          <div class="project-footer project-footer-pair">
            <a
              href="https://esimbook.com"
              target="_blank"
              rel="noopener noreferrer"
              class="btn btn-primary btn-sm"
            >
              <i data-lucide="external-link" aria-hidden="true"></i>
              <span>Visit Website</span>
            </a>
            <button
              type="button"
              class="btn btn-outline btn-sm project-details-btn"
              data-project-modal="esimbook"
            >
              <i data-lucide="info" aria-hidden="true"></i>
              <span>View Full Details</span>
            </button>
          </div>
        </article>

        <!-- Project 3: eStorra Partner Portal -->
        <article class="project-card">
          <div class="project-media project-media-neutral" aria-hidden="true">
            <div class="project-neutral-preview">
              <span class="neutral-preview-badge">TMD Software Pvt. Ltd.</span>
              <p class="neutral-preview-title">eStorra Partner Portal</p>
              <p class="neutral-preview-meta">Partner-facing Web Frontend</p>
            </div>
          </div>

          <div class="project-card-body">
            <div class="project-card-top">
              <div>
                <h3 class="project-title">eStorra Partner Portal</h3>
                <p class="project-type">Partner-facing Web Frontend</p>
              </div>
              <span class="status-badge status-completed">Project Experience</span>
            </div>

            <p class="project-description">
              Partner-facing web frontend developed using Next.js and TypeScript, integrating with backend services through RESTful APIs.
            </p>

            <ul class="project-highlights">
              <li>
                <i data-lucide="check-circle-2" aria-hidden="true"></i>
                <span>Built frontend using Next.js App Router, JSX and TypeScript</span>
              </li>
              <li>
                <i data-lucide="check-circle-2" aria-hidden="true"></i>
                <span>Structured codebase with module-based &amp; service-layer architecture</span>
              </li>
              <li>
                <i data-lucide="check-circle-2" aria-hidden="true"></i>
                <span>Used TanStack Query for caching and background refetching</span>
              </li>
              <li>
                <i data-lucide="check-circle-2" aria-hidden="true"></i>
                <span>Implemented structured API response validation and error handling</span>
              </li>
            </ul>

            <ul class="project-tech">
              <li>Next.js App Router</li>
              <li>JSX</li>
              <li>TypeScript</li>
              <li>TanStack Query</li>
              <li>REST APIs</li>
            </ul>
          </div>

          <div class="project-footer project-footer-single">
            <button
              type="button"
              class="btn btn-outline btn-sm btn-block project-details-btn"
              data-project-modal="estorra"
            >
              <i data-lucide="info" aria-hidden="true"></i>
              <span>View Full Details</span>
            </button>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- Experience & Education Section -->
  <section id="experience" class="experience section">
    <div class="container">
      <div class="experience-grid">
        <!-- Work Experience -->
        <div class="experience-col">
          <div class="section-header">
            <div class="section-title-row">
              <span class="section-icon" aria-hidden="true">
                <i data-lucide="briefcase"></i>
              </span>
              <h2 class="section-title">Work Experience</h2>
            </div>
          </div>

          <div class="info-card timeline-card">
            <div class="timeline-card-header">
              <div>
                <h3 class="timeline-role">PHP &amp; Laravel Developer</h3>
                <p class="timeline-org">TMD Software Pvt. Ltd. &bull; Ludhiana</p>
              </div>
              <span class="date-pill">
                <i data-lucide="calendar" aria-hidden="true"></i>
                <span>September 2024 &ndash; September 2026</span>
              </span>
            </div>

            <ul class="timeline-list">
              <li>Developed and maintained production backend systems using PHP 8.x, Core PHP, Laravel and MySQL.</li>
              <li>Designed stateless RESTful APIs secured with JWT authentication, custom middleware and server-side request validation.</li>
              <li>Integrated Razorpay, Google Pay, custom multi-currency checkout flows and Zoho Meeting API.</li>
              <li>Optimized slow MySQL queries, added composite indexes, wrote complex joins and refactored Eloquent ORM relationships.</li>
              <li>Debugged production issues and standardized API error handling.</li>
              <li>Collaborated across engineering teams using structured version control workflows.</li>
            </ul>
          </div>
        </div>

        <!-- Education -->
        <div id="education" class="experience-col">
          <div class="section-header">
            <div class="section-title-row">
              <span class="section-icon" aria-hidden="true">
                <i data-lucide="graduation-cap"></i>
              </span>
              <h2 class="section-title">Education</h2>
            </div>
          </div>

          <div class="info-card timeline-card">
            <div class="timeline-card-header">
              <div>
                <h3 class="timeline-role">Bachelor of Computer Applications (BCA)</h3>
                <p class="timeline-org">PCTE Group of Institutes, Ludhiana</p>
              </div>
              <span class="date-pill">
                <i data-lucide="calendar" aria-hidden="true"></i>
                <span>July 2024</span>
              </span>
            </div>

            <p class="timeline-cgpa">CGPA: 7.93/10</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section id="contact" class="contact section section-alt">
    <div class="container">
      <div class="section-header">
        <div class="section-title-row">
          <span class="section-icon" aria-hidden="true">
            <i data-lucide="mail"></i>
          </span>
          <h2 class="section-title">Let&rsquo;s Connect</h2>
        </div>
        <p class="section-subtitle">Available for PHP and Laravel backend development opportunities, technical discussions and professional collaborations.</p>
      </div>

      <div class="contact-layout">
        <!-- Contact Details Card -->
        <div class="contact-details-card">
          <div class="contact-item">
            <div class="contact-item-icon" aria-hidden="true">
              <i data-lucide="user-round"></i>
            </div>
            <div class="contact-item-body">
              <span class="contact-label">Name</span>
              <span class="contact-value">Aman Uniyal</span>
            </div>
          </div>

          <div class="contact-item">
            <div class="contact-item-icon" aria-hidden="true">
              <i data-lucide="phone"></i>
            </div>
            <div class="contact-item-body">
              <span class="contact-label">Phone</span>
              <a href="tel:+917528094514" class="contact-value contact-link">+91 7528094514</a>
            </div>
          </div>

          <div class="contact-item">
            <div class="contact-item-icon" aria-hidden="true">
              <i data-lucide="mail"></i>
            </div>
            <div class="contact-item-body">
              <span class="contact-label">Email</span>
              <a href="mailto:amanuniyal45@gmail.com" class="contact-value contact-link">amanuniyal45@gmail.com</a>
            </div>
          </div>

          <div class="contact-item">
            <div class="contact-item-icon" aria-hidden="true">
    <svg
        xmlns="http://www.w3.org/2000/svg"
        width="22"
        height="22"
        viewBox="0 0 24 24"
        fill="currentColor"
        aria-hidden="true">
        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.35V9h3.414v1.561h.049c.476-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 1 1 0-4.124 2.062 2.062 0 0 1 0 4.124zM6.115 20.452H2.56V9h3.555v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
    </svg>
</div>
            <div class="contact-item-body">
              <span class="contact-label">LinkedIn</span>
              <a
                href="https://www.linkedin.com/in/aman-laravel-developer"
                target="_blank"
                rel="noopener noreferrer"
                class="contact-value contact-link"
              >Aman Uniyal</a>
            </div>
          </div>

          <div class="contact-item">
            <div class="contact-item-icon" aria-hidden="true">
              <i data-lucide="map-pin"></i>
            </div>
            <div class="contact-item-body">
              <span class="contact-label">Location</span>
              <span class="contact-value">Ludhiana, Punjab, India</span>
            </div>
          </div>

          <div class="contact-actions">
            <a href="tel:+917528094514" class="btn btn-primary btn-sm">
              <i data-lucide="phone" aria-hidden="true"></i>
              <span>Call Me</span>
            </a>
            <a href="mailto:amanuniyal45@gmail.com" class="btn btn-outline btn-sm">
              <i data-lucide="mail" aria-hidden="true"></i>
              <span>Send Email</span>
            </a>
            <a
              href="https://www.linkedin.com/in/aman-laravel-developer"
              target="_blank"
              rel="noopener noreferrer"
              class="btn btn-outline btn-sm"
            >
               <i data-lucide="linkedin" aria-hidden="true"></i>
              <span> LinkedIn</span>
            </a>
          </div>
        </div>

       
<div class="contact-form-card">
   <form
    id="contactForm"
    class="contact-form"
    action="{{ route('contact.send') }}"
    method="POST"
    novalidate
>
    @csrf
        <!-- Name -->
        <div class="form-group">
            <label for="name">Your Name</label>
            <input
                type="text"
                id="name"
                name="name"
                placeholder="Enter your name"
                autocomplete="name"
            />
            <small class="field-error" id="nameError"></small>
        </div>

        <!-- Email -->
        <div class="form-group">
            <label for="email">Your Email</label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="Enter your email"
                autocomplete="email"
            />
            <small class="field-error" id="emailError"></small>
        </div>

        <!-- Phone -->
        <div class="form-group">
            <label for="phone">Phone Number</label>
            <input
                type="tel"
                id="phone"
                name="phone"
                placeholder="+91 98765 43210"
                autocomplete="tel"
            />
            <small class="field-error" id="phoneError"></small>
        </div>

        <!-- Message -->
        <div class="form-group">
            <label for="message">Message</label>
            <textarea
                id="message"
                name="message"
                rows="4"
                placeholder="Write your message regarding a role or project..."
            ></textarea>
            <small class="field-error" id="messageError"></small>
        </div>

        <!-- Submit -->
        <button type="submit" class="btn btn-primary btn-block" id="contactSubmit">
            <i data-lucide="send" aria-hidden="true"></i>
            <span>Send Message</span>
        </button>

        <p class="form-disclaimer">
            Note: This form is frontend-only until a mail backend is connected.
            For an immediate response, please call, email, or connect via LinkedIn.
        </p>

        <div
            id="formFeedback"
            class="form-feedback"
            role="status"
            aria-live="polite">
        </div>

    </form>
</div>

      </div>
    </div>
  </section>

  <!-- Full Project Details Modal -->
  <div
    id="projectModal"
    class="project-modal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="projectModalTitle"
    aria-hidden="true"
  >
    <div class="project-modal-backdrop" data-modal-close></div>
    <div class="project-modal-dialog" role="document">
      <button
        type="button"
        id="projectModalClose"
        class="project-modal-close"
        aria-label="Close project details"
        data-modal-close
      >
        <i data-lucide="x" aria-hidden="true"></i>
      </button>

      <div class="project-modal-body">
        <div class="project-modal-media" id="projectModalMedia"></div>

        <div class="project-modal-content">
          <div class="project-modal-header">
            <div>
              <h3 id="projectModalTitle" class="project-modal-title"></h3>
              <p id="projectModalSubtitle" class="project-modal-subtitle"></p>
            </div>
            <span id="projectModalStatus" class="status-badge"></span>
          </div>

          <div class="project-modal-section">
            <h4 class="project-modal-heading">Project Overview</h4>
            <p id="projectModalOverview" class="project-modal-text"></p>
          </div>

          <div class="project-modal-section">
            <h4 class="project-modal-heading">Objectives &amp; Purpose</h4>
            <p id="projectModalPurpose" class="project-modal-text"></p>
          </div>

          <div class="project-modal-section">
            <h4 class="project-modal-heading">Role &amp; Responsibilities</h4>
            <p id="projectModalRole" class="project-modal-text"></p>
          </div>

          <div class="project-modal-section">
            <h4 class="project-modal-heading">Technical Contributions</h4>
            <ul id="projectModalContributions" class="project-modal-list"></ul>
          </div>

          <div class="project-modal-section">
            <h4 class="project-modal-heading">Integrations &amp; Functionality</h4>
            <p id="projectModalIntegrations" class="project-modal-text"></p>
          </div>

          <div class="project-modal-section">
            <h4 class="project-modal-heading">Tech Stack</h4>
            <ul id="projectModalTech" class="project-tech"></ul>
          </div>

          <div id="projectModalLinks" class="project-modal-links"></div>
        </div>
      </div>
    </div>
  </div>
  <script>

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('contactForm');
    if (!form) return;

    const name = document.getElementById('name');
    const email = document.getElementById('email');
    const phone = document.getElementById('phone');
    const message = document.getElementById('message');

    const submitBtn = document.getElementById('contactSubmit');
    const feedback = document.getElementById('formFeedback');

    const fields = [
        { input: name, error: document.getElementById('nameError') },
        { input: email, error: document.getElementById('emailError') },
        { input: phone, error: document.getElementById('phoneError') },
        { input: message, error: document.getElementById('messageError') }
    ];

    // Show field error
    function showError(input, errorElement, text) {
        errorElement.textContent = text;
        input.classList.add('input-error');
        input.classList.remove('input-valid');
    }

    // Clear field error
    function showValid(input, errorElement) {
        errorElement.textContent = '';
        input.classList.remove('input-error');
        input.classList.add('input-valid');
    }

    // Name validation
    function validateName() {
        const value = name.value.trim();

        if (!value) {
            showError(name, fields[0].error, 'Please enter your name.');
            return false;
        }

        if (value.length < 2) {
            showError(name, fields[0].error, 'Name must contain at least 2 characters.');
            return false;
        }

        if (!/^[a-zA-Z\s.'-]+$/.test(value)) {
            showError(name, fields[0].error, 'Please enter a valid name.');
            return false;
        }

        showValid(name, fields[0].error);
        return true;
    }

    // Email validation
    function validateEmail() {
        const value = email.value.trim();

        if (!value) {
            showError(email, fields[1].error, 'Please enter your email address.');
            return false;
        }

        const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

        if (!pattern.test(value)) {
            showError(email, fields[1].error, 'Please enter a valid email address.');
            return false;
        }

        showValid(email, fields[1].error);
        return true;
    }

    // Phone validation
    function validatePhone() {
        const value = phone.value.trim();

        if (!value) {
            showError(phone, fields[2].error, 'Please enter your phone number.');
            return false;
        }

        if (!/^[0-9+\-\s()]+$/.test(value)) {
            showError(phone, fields[2].error, 'Please enter a valid phone number.');
            return false;
        }

        const digits = value.replace(/\D/g, '');

        if (digits.length < 7 || digits.length > 15) {
            showError(phone, fields[2].error, 'Phone number must contain 7 to 15 digits.');
            return false;
        }

        showValid(phone, fields[2].error);
        return true;
    }

    // Message validation
    function validateMessage() {
        const value = message.value.trim();

        if (!value) {
            showError(message, fields[3].error, 'Please enter your message.');
            return false;
        }

        if (value.length < 10) {
            showError(message, fields[3].error, 'Message must contain at least 10 characters.');
            return false;
        }

        if (value.length > 3000) {
            showError(message, fields[3].error, 'Message cannot exceed 3000 characters.');
            return false;
        }

        showValid(message, fields[3].error);
        return true;
    }

    // Live validation while typing
    name.addEventListener('input', validateName);
    email.addEventListener('input', validateEmail);
    phone.addEventListener('input', validatePhone);
    message.addEventListener('input', validateMessage);

    // AJAX form submission
    form.addEventListener('submit', async function (event) {

        event.preventDefault();

        feedback.textContent = '';
        feedback.className = 'form-feedback';

        const validationResults = [
            validateName(),
            validateEmail(),
            validatePhone(),
            validateMessage()
        ];

        if (validationResults.includes(false)) {

            const firstInvalid = fields.find(
                field => field.error.textContent !== ''
            );

            if (firstInvalid) {
                firstInvalid.input.focus();
            }

            return;
        }

        const originalButton = submitBtn.innerHTML;

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span>Sending...</span>';

        try {

            const token = form.querySelector('[name="_token"]').value;

            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new FormData(form)
            });

            const result = await response.json();

            // Laravel validation errors
            if (response.status === 422 && result.errors) {

                Object.entries(result.errors).forEach(([field, errors]) => {

                    const input = document.getElementById(field);
                    const errorElement = document.getElementById(field + 'Error');

                    if (input && errorElement) {
                        showError(input, errorElement, errors[0]);
                    }

                });

                feedback.textContent = result.message || 'Please correct the highlighted fields.';
                feedback.classList.add('error');

                const firstInvalid = fields.find(
                    field => field.error.textContent !== ''
                );

                if (firstInvalid) {
                    firstInvalid.input.focus();
                }

                return;
            }

            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Unable to send your message.');
            }

            // Email sent successfully
            feedback.textContent = result.message;
            feedback.classList.add('success');

            form.reset();

            fields.forEach(field => {
                field.input.classList.remove('input-error', 'input-valid');
                field.error.textContent = '';
            });

        } catch (error) {

            console.error('Contact form error:', error);

            feedback.textContent =
                error.message || 'Something went wrong. Please try again.';

            feedback.classList.add('error');

        } finally {

            submitBtn.disabled = false;
            submitBtn.innerHTML = originalButton;

            if (window.lucide) {
                lucide.createIcons();
            }

        }

    });

});

  </script>
@endsection
