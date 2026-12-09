document.addEventListener("DOMContentLoaded", () => {
  // 1. Single Lucide icon initialization
  if (typeof window.lucide !== "undefined") {
    window.lucide.createIcons();
  }

  // 2. Dynamic copyright year
  const yearEl = document.getElementById("currentYear");
  if (yearEl) {
    yearEl.textContent = String(new Date().getFullYear());
  }

  // 3. Mobile navigation menu toggle, outside-click, Escape, and link close
  const navToggle = document.getElementById("navToggle");
  const navMenu = document.getElementById("navMenu");
  const navLinks = document.querySelectorAll(".nav-link");
  const navResume = document.querySelector(".nav-resume");

  const closeMenu = () => {
    if (!navMenu || !navToggle) return;
    navMenu.classList.remove("open");
    navToggle.classList.remove("is-open");
    navToggle.setAttribute("aria-expanded", "false");
  };

  if (navToggle && navMenu) {
    navToggle.addEventListener("click", (event) => {
      event.stopPropagation();
      const isOpen = navMenu.classList.toggle("open");
      navToggle.classList.toggle("is-open", isOpen);
      navToggle.setAttribute("aria-expanded", String(isOpen));
    });

    navLinks.forEach((link) => {
      link.addEventListener("click", closeMenu);
    });

    if (navResume) {
      navResume.addEventListener("click", closeMenu);
    }

    document.addEventListener("click", (event) => {
      if (
        navMenu.classList.contains("open") &&
        !navMenu.contains(event.target) &&
        !navToggle.contains(event.target)
      ) {
        closeMenu();
      }
    });

    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && navMenu.classList.contains("open")) {
        closeMenu();
        navToggle.focus();
      }
    });
  }

  // 4. Smooth section navigation (respects prefers-reduced-motion)
  const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener("click", (event) => {
      const targetId = anchor.getAttribute("href");
      if (!targetId || targetId === "#") return;
      const targetEl = document.querySelector(targetId);
      if (!targetEl) return;
      event.preventDefault();
      targetEl.scrollIntoView({
        behavior: prefersReducedMotion ? "auto" : "smooth",
        block: "start",
      });
    });
  });

  // 5. Scroll-spy: Highlight active section link in navbar
  const sections = document.querySelectorAll("main section[id]");
  const setActiveLink = (id) => {
    navLinks.forEach((link) => {
      const isMatch = link.getAttribute("href") === `#${id}`;
      link.classList.toggle("active", isMatch);
    });
  };

  const updateActiveNav = () => {
    if (!sections.length) return;
    const scrollPos = window.scrollY + 120;
    const atBottom =
      window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 24;

    if (atBottom) {
      setActiveLink(sections[sections.length - 1].getAttribute("id"));
      return;
    }

    sections.forEach((section) => {
      const top = section.offsetTop;
      const height = section.offsetHeight;
      if (scrollPos >= top && scrollPos < top + height) {
        setActiveLink(section.getAttribute("id"));
      }
    });
  };

  window.addEventListener("scroll", updateActiveNav, { passive: true });
  updateActiveNav();

  // 6. Contact form validation (honest preview notice, no fake submission)
  const contactForm = document.getElementById("contactForm");
  const formFeedback = document.getElementById("formFeedback");

  if (contactForm && formFeedback) {
    contactForm.addEventListener("submit", (event) => {
      event.preventDefault();

      const name = document.getElementById("name").value.trim();
      const email = document.getElementById("email").value.trim();
      const message = document.getElementById("message").value.trim();
      const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

      formFeedback.classList.remove("is-error", "is-info");

      if (!name || !email || !message) {
        formFeedback.textContent = "Please fill in your name, email, and message.";
        formFeedback.classList.add("visible", "is-error");
        return;
      }

      if (!emailPattern.test(email)) {
        formFeedback.textContent = "Please enter a valid email address.";
        formFeedback.classList.add("visible", "is-error");
        return;
      }

      formFeedback.textContent =
        "Frontend preview only — no backend mail service is connected yet. Please reach out directly via WhatsApp.";
      formFeedback.classList.add("visible", "is-info");
    });
  }

  // 7. Full Project Details Modal
  const projectModal = document.getElementById("projectModal");
  const projectModalClose = document.getElementById("projectModalClose");
  const projectTriggers = document.querySelectorAll("[data-project-modal]");

  if (projectModal && projectTriggers.length) {
    const projectsData = {
      "career-mudhra": {
        title: "Career Mudhra",
        subtitle: "Education, NEET Rank Prediction & Admission Counselling Platform",
        status: "Live Production",
        statusClass: "status-live",
        image: "/images/projects/careermudhra.png",
        imageAlt: "Career Mudhra education and NEET counselling platform screenshot",
        overview:
          "Career Mudhra is an education and admission counselling platform providing NEET rank prediction, college discovery, and student counselling services across web and mobile applications.",
        purpose:
          "Help medical aspirants predict NEET ranks, explore eligible colleges using historical counselling records, and book virtual counselling sessions with academic advisors.",
        role:
          "PHP & Laravel Backend Developer — responsible for architecting core backend modules, versioned RESTful APIs, database queries, authentication, and third-party service integrations.",
        contributions: [
          "Architected core backend modules and versioned RESTful APIs using PHP and Laravel for web and native Android/iOS applications.",
          "Developed dynamic NEET rank and college prediction engines using student score datasets and historical counselling records in MySQL.",
          "Integrated Zoho Meeting API for virtual counsellor booking and appointment scheduling.",
          "Implemented JWT authentication and authorization controls for secure API access.",
          "Implemented online payment gateway workflows for premium counselling packages.",
        ],
        integrations:
          "Versioned RESTful APIs for web, Android, and iOS clients; Zoho Meeting API for automated virtual counselling scheduling; JWT authentication; and online payment gateway workflows.",
        tech: ["PHP", "Laravel", "MySQL", "REST APIs", "JWT", "Zoho Meeting API"],
        links: [
          {
            label: "Visit Website",
            url: "https://careermudhra.in",
            variant: "btn-primary",
            icon: "external-link",
          },
          {
            label: "Download on App Store",
            url: "https://apps.apple.com/us/app/career-mudhra/id6787344755",
            variant: "btn-store",
            storeIcon: "apple",
          },
          {
            label: "Get it on Google Play",
            url: "https://play.google.com/store/apps/details?id=in.careermudhra.careermudhra",
            variant: "btn-store",
            storeIcon: "play",
          },
        ],
      },
      esimbook: {
        title: "EsimBook",
        subtitle: "Travel eSIM & Digital Connectivity Platform",
        status: "Live Production",
        statusClass: "status-live",
        image: "/images/projects/esimbook.png",
        imageAlt: "EsimBook travel eSIM and digital connectivity platform screenshot",
        overview:
          "EsimBook is a travel eSIM and digital connectivity platform designed for international travellers seeking prepaid mobile data plans abroad.",
        purpose:
          "Provide international travellers with a seamless checkout experience featuring localized currency pricing and flexible payment options.",
        role:
          "PHP & Laravel Backend Developer — engineered checkout workflows, payment gateway routing, geolocation detection, and multi-currency conversion.",
        contributions: [
          "Engineered backend checkout and payment workflows using PHP and Laravel.",
          "Implemented dynamic payment gateway routing to support regional payment processing.",
          "Integrated Google Pay for streamlined checkout payments.",
          "Implemented multi-currency management for international transactions.",
          "Built IP-based geolocation detection to identify user countries and localized currency conversion during checkout.",
        ],
        integrations:
          "Dynamic payment gateway routing, Google Pay integration, IP-based geolocation country detection, and localized multi-currency checkout conversion.",
        tech: ["PHP", "Laravel", "MySQL", "JavaScript", "Google Pay"],
        links: [
          {
            label: "Visit Website",
            url: "https://esimbook.com",
            variant: "btn-primary",
            icon: "external-link",
          },
        ],
      },
      estorra: {
        title: "eStorra Partner Portal",
        subtitle: "Partner-facing Web Frontend • TMD Software Pvt. Ltd.",
        status: "Project Experience",
        statusClass: "status-completed",
        image: null,
        neutralBadge: "TMD Software Pvt. Ltd.",
        neutralTitle: "eStorra Partner Portal",
        neutralMeta: "Partner-facing Web Frontend",
        overview:
          "A partner-facing web frontend developed using Next.js and TypeScript, integrating with backend services through RESTful APIs.",
        purpose:
          "Provide partners with a structured, responsive web interface to interact with backend services reliably through typed API integrations.",
        role:
          "Frontend Developer (Project Experience at TMD Software Pvt. Ltd.) — built frontend modules, REST API integrations, and server-state caching.",
        contributions: [
          "Developed and maintained the partner-facing frontend using Next.js App Router, JSX, and TypeScript.",
          "Integrated backend services using RESTful APIs.",
          "Structured the codebase using module-based and service-layer architecture.",
          "Used TanStack Query for server-state management, response caching, and background refetching.",
          "Implemented structured API response validation and error handling.",
        ],
        integrations:
          "RESTful API service-layer integration with TanStack Query caching, background refetching, and structured response validation.",
        tech: ["Next.js App Router", "JSX", "TypeScript", "TanStack Query", "REST APIs"],
        links: [],
      },
    };

    const modalMedia = document.getElementById("projectModalMedia");
    const modalTitle = document.getElementById("projectModalTitle");
    const modalSubtitle = document.getElementById("projectModalSubtitle");
    const modalStatus = document.getElementById("projectModalStatus");
    const modalOverview = document.getElementById("projectModalOverview");
    const modalPurpose = document.getElementById("projectModalPurpose");
    const modalRole = document.getElementById("projectModalRole");
    const modalContributions = document.getElementById("projectModalContributions");
    const modalIntegrations = document.getElementById("projectModalIntegrations");
    const modalTech = document.getElementById("projectModalTech");
    const modalLinks = document.getElementById("projectModalLinks");
    const modalBody = projectModal.querySelector(".project-modal-body");

    let lastTrigger = null;

    const getStoreSvg = (type) => {
      if (type === "apple") {
        return `<svg class="store-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M15.97 6.33c.64-.78 1.08-1.86.96-2.94-.93.04-2.06.62-2.72 1.4-.58.68-1.1 1.78-.96 2.84 1.04.08 2.08-.52 2.72-1.3z"/></svg>`;
      }
      return `<svg class="store-icon" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M3.61 1.814L13.793 12 3.61 22.186a1.75 1.75 0 0 1-.46-1.2V3.014c0-.46.17-.89.46-1.2z"/><path fill="#34A853" d="M17.207 8.586L13.793 12l3.414 3.414 3.84-2.188c.68-.387.68-1.065 0-1.452l-3.84-2.188z"/><path fill="#FBBC05" d="M3.61 22.186L13.793 12l3.414 3.414-12.164 6.93c-.52.297-1.09.2-1.433-.158z"/><path fill="#EA4335" d="M3.61 1.814c.343-.358.913-.455 1.433-.158l12.164 6.93L13.793 12 3.61 1.814z"/></svg>`;
    };

    const openProjectModal = (key, triggerEl) => {
      const data = projectsData[key];
      if (!data) return;

      lastTrigger = triggerEl || null;

      if (data.image) {
        modalMedia.innerHTML = `<img src="${data.image}" alt="${data.imageAlt}" />`;
      } else {
        modalMedia.innerHTML = `
          <div class="project-neutral-preview">
            <span class="neutral-preview-badge">${data.neutralBadge}</span>
            <p class="neutral-preview-title">${data.neutralTitle}</p>
            <p class="neutral-preview-meta">${data.neutralMeta}</p>
          </div>
        `;
      }

      modalTitle.textContent = data.title;
      modalSubtitle.textContent = data.subtitle;
      modalStatus.textContent = data.status;
      modalStatus.className = `status-badge ${data.statusClass}`;
      modalOverview.textContent = data.overview;
      modalPurpose.textContent = data.purpose;
      modalRole.textContent = data.role;
      modalIntegrations.textContent = data.integrations;

      modalContributions.innerHTML = data.contributions
        .map(
          (item) =>
            `<li><i data-lucide="check-circle-2" aria-hidden="true"></i><span>${item}</span></li>`
        )
        .join("");

      modalTech.innerHTML = data.tech.map((tech) => `<li>${tech}</li>`).join("");

      if (data.links.length) {
        modalLinks.style.display = "flex";
        modalLinks.innerHTML = data.links
          .map((link) => {
            const iconHtml = link.storeIcon
              ? getStoreSvg(link.storeIcon)
              : `<i data-lucide="${link.icon}" aria-hidden="true"></i>`;
            return `<a href="${link.url}" target="_blank" rel="noopener noreferrer" class="btn ${link.variant} btn-sm">${iconHtml}<span>${link.label}</span></a>`;
          })
          .join("");
      } else {
        modalLinks.style.display = "none";
        modalLinks.innerHTML = "";
      }

      if (typeof window.lucide !== "undefined") {
        window.lucide.createIcons();
      }

      if (modalBody) modalBody.scrollTop = 0;

      projectModal.classList.add("is-open");
      projectModal.setAttribute("aria-hidden", "false");
      document.body.classList.add("modal-open");

      if (projectModalClose) {
        projectModalClose.focus();
      }
    };

    const closeProjectModal = () => {
      if (!projectModal.classList.contains("is-open")) return;
      projectModal.classList.remove("is-open");
      projectModal.setAttribute("aria-hidden", "true");
      document.body.classList.remove("modal-open");
      if (lastTrigger && typeof lastTrigger.focus === "function") {
        lastTrigger.focus();
      }
    };

    projectTriggers.forEach((btn) => {
      btn.addEventListener("click", () => {
        openProjectModal(btn.getAttribute("data-project-modal"), btn);
      });
    });

    projectModal.querySelectorAll("[data-modal-close]").forEach((el) => {
      el.addEventListener("click", closeProjectModal);
    });

    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && projectModal.classList.contains("is-open")) {
        closeProjectModal();
      }
    });
  }
});
