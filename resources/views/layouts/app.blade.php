<!DOCTYPE html>
<html lang="en">

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Person",
  "name": "Aman Uniyal",
  "url": "https://amanuniyal.in/",
  "jobTitle": "PHP Laravel Backend Developer",
  "address": {
    "@type": "PostalAddress",
    "addressLocality": "Ludhiana",
    "addressRegion": "Punjab",
    "addressCountry": "IN"
  },
  "knowsAbout": [
    "PHP",
    "Laravel",
    "MySQL",
    "REST APIs",
    "Backend Development",
    "JavaScript"
  ]
}
</script>

<head>
    <!-- Basic Meta -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Primary SEO -->
    <title>@yield('title', 'Aman Uniyal | PHP & Laravel Backend Developer')</title>

    <meta name="description"
          content="Aman Uniyal is a PHP and Laravel Backend Developer specializing in Laravel, PHP, MySQL, REST APIs, backend architecture and scalable web applications. Explore his portfolio and projects.">

    <meta name="author" content="Aman Uniyal">
    <meta name="robots" content="index, follow">
    <meta name="googlebot" content="index, follow">

    <link rel="canonical" href="@yield('canonical', url()->current())">

    <!-- Open Graph / Social Media SEO -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('og_title', 'Aman Uniyal | PHP & Laravel Backend Developer')">
    <meta property="og:description" content="@yield('og_description', 'Explore the portfolio, skills and projects of Aman Uniyal, PHP & Laravel Backend Developer.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="Aman Uniyal Portfolio">
    <meta property="og:image" content="{{ asset('images/og-image.png') }}">
    <meta property="og:image:alt" content="Aman Uniyal - PHP Laravel Backend Developer">

    <!-- Twitter / X Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', 'Aman Uniyal | PHP & Laravel Backend Developer')">
    <meta name="twitter:description" content="@yield('og_description', 'PHP Laravel Backend Developer portfolio featuring projects, skills and experience.')">
    <meta name="twitter:image" content="{{ asset('images/og-image.png') }}">

    <!-- Theme -->
    <meta name="theme-color" content="#ffffff">

    <!-- Performance Optimization -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap"
          rel="stylesheet">

    <!-- Website CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>

<body> 
  <style>
    .logo-icon {
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.logo-icon img {
    width: 30px;
    height: 30px;
    object-fit: contain;
}
  </style>
  <!-- Sticky Navigation Header -->
  <header class="navbar" id="navbar">
    <div class="container nav-container">
      <a href="#home" class="nav-logo" aria-label="Aman Uniyal Home">
      <span class="logo-icon" aria-hidden="true">
        <img src="{{ asset('assets/images/aman-logo.png') }}" alt="">
      </span>
         <span class="logo-text">Aman Uniyal</span>
      


      </a>

      <button
        type="button"
        class="nav-toggle"
        id="navToggle"
        aria-label="Toggle navigation menu"
        aria-expanded="false"
        aria-controls="navMenu"
      >
        <i data-lucide="menu" id="navToggleIconMenu" class="nav-icon-menu" aria-hidden="true"></i>
        <i data-lucide="x" id="navToggleIconClose" class="nav-icon-close" aria-hidden="true"></i>
      </button>

      <nav class="nav-menu" id="navMenu" aria-label="Primary Navigation">
        <ul class="nav-list">
          <li><a href="#home" class="nav-link active">Home</a></li>
          <li><a href="#about" class="nav-link">About</a></li>
          <li><a href="#skills" class="nav-link">Skills</a></li>
          <li><a href="#projects" class="nav-link">Projects</a></li>
          <li><a href="#experience" class="nav-link">Experience</a></li>
          <li><a href="#education" class="nav-link">Education</a></li>
          <li><a href="#contact" class="nav-link">Contact</a></li>
        </ul>

        <a
          href="{{ asset('documents/Aman_Uniyal_Resume.pdf') }}"
          class="btn btn-primary btn-sm nav-resume"
          download="Aman_Uniyal_Resume.pdf"
          title="Download Resume PDF"
        >
          <i data-lucide="download" aria-hidden="true"></i>
          <span>Download Resume</span>
        </a>
      </nav>
    </div>
  </header>

  <!-- Page Content -->
  <main id="main-content">
    @yield('content')
  </main>

  <!-- Dark Navy Footer -->
  <footer class="footer">
    <div class="container footer-container">
      <div class="footer-top">
        <div class="footer-brand">
           <span class="logo-icon" aria-hidden="true">
        <img src="{{ asset('assets/images/aman-logo.png') }}" alt="">
      </span>
          <div>
            <p class="footer-name">Aman Uniyal</p>
            <p class="footer-role">Aman Uniyal | PHP Backend Developer</p>
          </div>
        </div>

        <nav class="footer-nav" aria-label="Footer Navigation">
          <a href="#home" class="footer-link">Home</a>
          <a href="#about" class="footer-link">About</a>
          <a href="#skills" class="footer-link">Skills</a>
          <a href="#projects" class="footer-link">Projects</a>
          <a href="#experience" class="footer-link">Experience</a>
          <a href="#education" class="footer-link">Education</a>
          <a href="#contact" class="footer-link">Contact</a>
        </nav>
      </div>

      <div class="footer-bottom">
        <div class="footer-contact-links">
          <a href="tel:+917528094514" class="footer-contact-link">
            <i data-lucide="phone" aria-hidden="true"></i>
            <span>+91 7528094514</span>
          </a>
          <a href="mailto:amanuniyal45@gmail.com" class="footer-contact-link">
            <i data-lucide="mail" aria-hidden="true"></i>
            <span>amanuniyal45@gmail.com</span>
          </a>
          <a
            href="https://www.linkedin.com/in/aman-laravel-developer"
            target="_blank"
            rel="noopener noreferrer"
            class="footer-contact-link"
          >
            <i data-lucide="linkedin" aria-hidden="true"></i>
            <span>LinkedIn</span>
          </a>
        </div>

        <p class="footer-copy">
          &copy; <span id="currentYear">{{ date('Y') }}</span> Aman Uniyal. All rights reserved.
        </p>
      </div>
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
    <span class="whatsapp-tooltip">Chat on WhatsApp</span>
    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
      <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824zm-3.423-14.416c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm.029 18.88c-1.161 0-2.305-.292-3.318-.844l-3.677.964.984-3.595c-.607-1.052-.927-2.246-.926-3.468.001-3.825 3.113-6.937 6.937-6.937 1.856.001 3.598.723 4.907 2.034 1.31 1.311 2.031 3.054 2.03 4.908-.001 3.825-3.113 6.938-6.937 6.938z"/>
    </svg>
  </a>

  <!-- Local Lucide Icons & Portfolio Scripts -->
  <script src="{{ asset('js/lucide.min.js') }}"></script>
  <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
