<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Navbar with iframe and href links</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body, html {
      height: 100%;
      margin: 0;
    }
    body {
      padding-top: 56px; /* navbar height */
      overflow: hidden;
    }
    iframe {
      border: none;
      width: 100%;
      height: calc(100vh - 56px);
      display: block;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container">
      <a class="navbar-brand" href="about:blank" target="contentFrame">ZOMBIES</a>
      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarNav"
        aria-controls="navbarNav"
        aria-expanded="false"
        aria-label="Toggle navigation"
      >
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link active" href="about:blank" target="contentFrame">Home</a>
          </li>
          <li class="nav-item">
            <a
              class="nav-link"
              href="https://pockkky.github.io/Personal-Info/"
              target="contentFrame"
              >Portfolio</a
            >
          </li>
          <li class="nav-item">
            <a class="nav-link" href="https://rheythegreat12345.github.io/rhey-portfolio" target="contentFrame">Page 2</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="page3.html" target="contentFrame">Page 3</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- iframe to load content -->
  <iframe name="contentFrame" srcdoc="<h1>Welcome</h1>
    <p>This is the home page.</p>"></iframe>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Optional: handle active class toggling on nav links
    const navLinks = document.querySelectorAll('.nav-link');

    navLinks.forEach(link => {
      link.addEventListener('click', () => {
        navLinks.forEach(l => l.classList.remove('active'));
        link.classList.add('active');
      });
    });
  </script>
</body>
</html>
