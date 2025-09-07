<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>ZOMBIES - Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    html, body {
      margin: 0;
      padding: 0;
      height: 100%;
      overflow: hidden;
      background-color: #1d1d1d;
      color: white;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      padding-top: 56px;
    }

    .navbar {
      transition: background-color 0.3s ease, box-shadow 0.3s ease;
    }

    .navbar.scrolled {
      background-color: #111 !important;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.6);
    }

    .navbar .nav-link {
      color: #ccc !important;
      margin-left: 15px;
      transition: color 0.3s ease;
    }

    .navbar .nav-link:hover,
    .navbar .nav-link.active {
      color: #ffffff !important;
    }

    .navbar-brand {
      font-weight: bold;
      letter-spacing: 1px;
      font-size: 1.5rem;
      color: #ffffff !important;
    }

    .fade-section {
      opacity: 0;
      transition: opacity 0.8s ease;
      position: absolute;
      top: 56px;
      left: 0;
      right: 0;
      bottom: 0;
      display: none;
    }

    .fade-section.show {
      display: block;
      opacity: 1;
    }

    #homeSection {
      background: linear-gradient(135deg, #1d1d1d, #3a3a3a);
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      text-align: center;
      z-index: 1;
    }

    #homeSection h1 {
      font-size: 3.5rem;
      font-weight: bold;
      animation: slideFade 1.2s ease forwards;
    }

    #homeSection p {
      font-size: 1.2rem;
      max-width: 600px;
      animation: slideFade 1.8s ease forwards;
    }

    @keyframes slideFade {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    #contentFrame {
      border: none;
      width: 100%;
      height: calc(100vh - 56px);
      background-color: #ffffff;
      z-index: 0;
    }

  </style>
</head>
<body>

  <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container">
      <span class="navbar-brand">ZOMBIES</span>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <span class="nav-link active" id="homeLink">Home</span>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="https://pockkky.github.io/Personal-Info/" data-link="page1">Edwardo</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="https://rheythegreat12345.github.io/rhey-portfolio" data-link="page2">Rhey</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="page3.html" data-link="page3">Gen rev
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <section id="homeSection" class="fade-section show">
    <h1>Welcome to ZOMBIES</h1>
    <p>Your ultimate destination for creepy adventures and portfolio showcases. Explore if you dare.</p>
  </section>

  <iframe id="contentFrame" name="contentFrame" class="fade-section"></iframe>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    const homeLink = document.getElementById('homeLink');
    const homeSection = document.getElementById('homeSection');
    const iframe = document.getElementById('contentFrame');
    const navLinks = document.querySelectorAll('.nav-link');
    const navbar = document.querySelector('.navbar');

    window.addEventListener('scroll', () => {
      if (window.scrollY > 10) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });

    homeLink.addEventListener('click', () => {
      switchToSection('home');
      setActive(homeLink);
    });

    navLinks.forEach(link => {
      const url = link.getAttribute('href');
      const isIframe = link.hasAttribute('data-link');

      if (isIframe) {
        link.addEventListener('click', e => {
          e.preventDefault();
          switchToSection('iframe', url);
          setActive(link);
        });
      }
    });

    function setActive(activeLink) {
      navLinks.forEach(link => link.classList.remove('active'));
      activeLink.classList.add('active');
    }

    function switchToSection(type, url = '') {
    
      homeSection.classList.remove('show');
      iframe.classList.remove('show');

      setTimeout(() => {
        if (type === 'home') {
          homeSection.classList.add('show');
        } else {
          iframe.src = url;
          iframe.classList.add('show');
        }
      }, 300); 
    }
  </script>
</body>
</html>
