<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookHaven - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">BookHaven</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.html">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Categories
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="fiction.html">Fiction</a></li>
                            <li><a class="dropdown-item" href="nonfiction.html">Non-Fiction</a></li>
                            <li><a class="dropdown-item" href="scifi.html">Sci-Fi</a></li>
                            <li><a class="dropdown-item" href="mystery.html">Mystery</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.html">Register</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact-form">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Sliding Banner -->
    <div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="https://images.unsplash.com/photo-1519681393784-d120267933ba" class="d-block w-100" alt="Stack of classic books">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Timeless Classics</h5>
                    <p>Discover enduring stories.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f" class="d-block w-100" alt="Cozy bookstore interior">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Cozy Bookstore</h5>
                    <p>Browse in a warm, inviting space.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://images.unsplash.com/photo-1497633762265-9d179a990aa6" class="d-block w-100" alt="Person reading a book in a cozy setting">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Relax and Read</h5>
                    <p>Enjoy books anywhere.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://images.unsplash.com/photo-1509266272358-7701da638078" class="d-block w-100" alt="Numbered book stack">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Top Picks</h5>
                    <p>Explore our curated book collections.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://images.unsplash.com/photo-1521587760476-6c30a4ab6e30" class="d-block w-100" alt="Library with numbered shelves">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Library Treasures</h5>
                    <p>Discover books in our vast collection.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://images.unsplash.com/photo-1532012197267-da84d127e765" class="d-block w-100" alt="Book with numbered pages">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Engaging Reads</h5>
                    <p>Dive into captivating stories.</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!-- Main Content -->
    <div class="container my-5">
        <h1>Welcome to BookHaven</h1>
        <p>Explore a wide range of books from various genres. Register today to get personalized recommendations!</p>
        <button id="shareButton" class="btn btn-secondary my-3">Share BookHaven</button>
    </div>

    <!-- Contact Form -->
    <div class="container my-5" id="contact-form">
        <h2>Contact Us</h2>
        <form id="contactForm" novalidate>
            <div class="mb-3">
                <label for="contactName" class="form-label">Name</label>
                <input type="text" class="form-control" id="contactName" required>
                <div class="invalid-feedback">Please enter your name.</div>
            </div>
            <div class="mb-3">
                <label for="contactEmail" class="form-label">Email</label>
                <input type="email" class="form-control" id="contactEmail" required>
                <div class="invalid-feedback">Please enter a valid email address.</div>
            </div>
            <div class="mb-3">
                <label for="contactSubject" class="form-label">Subject</label>
                <input type="text" class="form-control" id="contactSubject" required>
                <div class="invalid-feedback">Please enter a subject.</div>
            </div>
            <div class="mb-3">
                <label for="contactMessage" class="form-label">Message</label>
                <textarea class="form-control" id="contactMessage" rows="5" required></textarea>
                <div class="invalid-feedback">Please enter a message (at least 10 characters).</div>
            </div>
            <button type="submit" class="btn btn-primary">Send Message</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
    <script>
      document.getElementById('shareButton')?.addEventListener('click', async () => {
        const shareData = {
          title: 'BookHaven',
          text: 'Explore books at BookHaven!',
          url: window.location.href
        };
        try {
          await navigator.share(shareData);
        } catch (err) {
          if (err.name !== 'AbortError') {
            window.open(`https://twitter.com/intent/tweet?text=${encodeURIComponent(shareData.text)}&url=${encodeURIComponent(shareData.url)}`, '_blank');
          }
        }
      });
    </script>
</body>
</html>