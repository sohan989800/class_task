
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HealthCare - Hospital Management</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            color: #333;
        }

        :root {
            --primary: #087f8c;
            --secondary: #e9f8f8;
        }

        .navbar {
            background: white;
            box-shadow: 0 2px 12px rgba(0,0,0,.08);
        }

        .navbar-brand {
            font-size: 25px;
            font-weight: bold;
            color: var(--primary);
        }

        .nav-link {
            font-weight: 600;
            margin: 0 8px;
        }

        .nav-link:hover {
            color: var(--primary);
        }

        .hero {
            background: var(--secondary);
            padding: 100px 0;
        }

        .hero h1 {
            font-size: 48px;
            font-weight: bold;
            color: #173b4b;
        }

        .hero h1 span {
            color: var(--primary);
        }

        .hero img {
            width: 100%;
            border-radius: 20px;
        }

        .btn-main {
            background: var(--primary);
            color: white;
            padding: 12px 25px;
            border-radius: 7px;
            border: none;
        }

        .btn-main:hover {
            background: #05636d;
            color: white;
        }

        .section-title {
            text-align: center;
            margin-bottom: 45px;
        }

        .section-title h2 {
            font-weight: bold;
            color: #173b4b;
        }

        .service-card {
            padding: 30px 20px;
            border: none;
            box-shadow: 0 5px 25px rgba(0,0,0,.07);
            border-radius: 12px;
            transition: .3s;
            height: 100%;
        }

        .service-card:hover {
            transform: translateY(-8px);
        }

        .service-icon {
            font-size: 40px;
            color: var(--primary);
        }

        .about {
            background: var(--secondary);
        }

        .about img {
            width: 100%;
            border-radius: 15px;
        }

        .doctor-card {
            border: none;
            box-shadow: 0 5px 20px rgba(0,0,0,.08);
            border-radius: 12px;
            overflow: hidden;
            height: 100%;
        }

        .doctor-card img {
            height: 250px;
            width: 100%;
            object-fit: cover;
        }

        .appointment {
            background: #087f8c;
            color: white;
        }

        .appointment .form-control,
        .appointment .form-select {
            padding: 12px;
        }

        .stats {
            background: var(--secondary);
        }

        .stat-box h2 {
            color: var(--primary);
            font-weight: bold;
        }

        footer {
            background: #12323d;
            color: white;
            padding: 50px 0 20px;
        }

        footer a {
            color: #ddd;
            text-decoration: none;
            display: block;
            margin-bottom: 10px;
        }

        footer a:hover {
            color: white;
        }

        @media(max-width: 768px) {
            .hero {
                padding: 60px 0;
            }

            .hero h1 {
                font-size: 35px;
            }
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="#">
            <i class="bi bi-hospital"></i> HealthCare
        </a>

        <button class="navbar-toggler" data-bs-toggle="collapse"
            data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="/about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="/services">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="/doctors">Doctors</a></li>
                <li class="nav-item"><a class="nav-link" href="/contact">Contact</a></li>
                <li class="nav-item ms-lg-3">
                    <a href="/appointment" class="btn btn-main">Book Appointment</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero" id="home">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h1>Your Health Is Our <span>First Priority</span></h1>
                <p class="lead my-4">
                    We provide quality healthcare services with experienced
                    doctors, modern technology and compassionate care.
                </p>

                <a href="#appointment" class="btn btn-main me-2">
                    Book Appointment
                </a>

                <a href="#services" class="btn btn-outline-dark">
                    Our Services
                </a>
            </div>

            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1586773860418-d37222d8fce3?w=900"
                     alt="Hospital">
            </div>
        </div>
    </div>
</section>

<!-- Services -->
<section class="py-5" id="services">
    <div class="container">
        <div class="section-title">
            <p class="text-info fw-bold">OUR SERVICES</p>
            <h2>Our Medical Services</h2>
            <p>We provide the best medical services for your family.</p>
        </div>

        <div class="row g-4">

            <div class="col-md-6 col-lg-3">
                <div class="card service-card text-center">
                    <i class="bi bi-heart-pulse service-icon"></i>
                    <h5 class="mt-3">Cardiology</h5>
                    <p>Advanced heart care and cardiovascular treatment.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card service-card text-center">
                    <i class="bi bi-capsule service-icon"></i>
                    <h5 class="mt-3">Medicine</h5>
                    <p>Professional medical consultation and treatment.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card service-card text-center">
                    <i class="bi bi-clipboard2-pulse service-icon"></i>
                    <h5 class="mt-3">Diagnostics</h5>
                    <p>Modern laboratory and diagnostic facilities.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card service-card text-center">
                    <i class="bi bi-person-wheelchair service-icon"></i>
                    <h5 class="mt-3">Emergency Care</h5>
                    <p>24/7 emergency medical support and care.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- About -->
<section class="about py-5" id="about">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=900"
                     alt="Hospital medical team">
            </div>

            <div class="col-lg-6">
                <p class="text-info fw-bold">ABOUT OUR HOSPITAL</p>
                <h2 class="fw-bold">We Are Always Ready To Help Your Health</h2>

                <p class="my-4">
                    Our hospital is committed to delivering high-quality
                    healthcare services. Our experienced medical team
                    ensures the best treatment and patient satisfaction.
                </p>

                <div class="mb-3">
                    <i class="bi bi-check-circle-fill text-success"></i>
                    Experienced Doctors
                </div>

                <div class="mb-3">
                    <i class="bi bi-check-circle-fill text-success"></i>
                    Modern Medical Equipment
                </div>

                <div class="mb-3">
                    <i class="bi bi-check-circle-fill text-success"></i>
                    24/7 Emergency Services
                </div>

                <a href="#contact" class="btn btn-main mt-3">Learn More</a>
            </div>
        </div>
    </div>
</section>

<!-- Doctors -->
<section class="py-5" id="doctors">
    <div class="container">
        <div class="section-title">
            <p class="text-info fw-bold">OUR TEAM</p>
            <h2>Meet Our Expert Doctors</h2>
            <p>Our professional doctors are here to take care of you.</p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card doctor-card text-center">
                    <img src="https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?w=600"
                         alt="Doctor">
                    <div class="card-body">
                        <h5>Dr. John Smith</h5>
                        <p class="text-info">Cardiologist</p>
                        <p>10+ Years Experience</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card doctor-card text-center">
                    <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=600"
                         alt="Doctor">
                    <div class="card-body">
                        <h5>Dr. Sarah Johnson</h5>
                        <p class="text-info">Gynecologist</p>
                        <p>8+ Years Experience</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card doctor-card text-center">
                    <img src="https://images.unsplash.com/photo-1622253692010-333f2da6031d?w=600"
                         alt="Doctor">
                    <div class="card-body">
                        <h5>Dr. Michael Brown</h5>
                        <p class="text-info">Neurologist</p>
                        <p>12+ Years Experience</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Statistics -->
<section class="stats py-5">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-6 col-lg-3 stat-box">
                <h2>50+</h2>
                <p>Expert Doctors</p>
            </div>

            <div class="col-6 col-lg-3 stat-box">
                <h2>1000+</h2>
                <p>Happy Patients</p>
            </div>

            <div class="col-6 col-lg-3 stat-box">
                <h2>20+</h2>
                <p>Departments</p>
            </div>

            <div class="col-6 col-lg-3 stat-box">
                <h2>24/7</h2>
                <p>Emergency Support</p>
            </div>
        </div>
    </div>
</section>

<!-- Appointment -->
<section class="appointment py-5" id="appointment">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h2 class="fw-bold">Book An Appointment</h2>
                <p class="mb-4">
                    Schedule your appointment with our expert doctors.
                </p>

                <form class="row g-3 text-start"
                      onsubmit="event.preventDefault(); alert('Appointment request submitted!');">

                    <div class="col-md-6">
                        <input type="text" class="form-control"
                               placeholder="Your Name" required>
                    </div>

                    <div class="col-md-6">
                        <input type="email" class="form-control"
                               placeholder="Your Email" required>
                    </div>

                    <div class="col-md-6">
                        <input type="tel" class="form-control"
                               placeholder="Phone Number" required>
                    </div>

                    <div class="col-md-6">
                        <select class="form-select" required>
                            <option value="">Select Department</option>
                            <option>Cardiology</option>
                            <option>Medicine</option>
                            <option>Neurology</option>
                            <option>Gynecology</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <input type="date" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <input type="time" class="form-control" required>
                    </div>

                    <div class="col-12 text-center">
                        <button class="btn btn-light px-5 py-2 fw-bold"
                                type="submit">
                            Submit Appointment
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</section>

<!-- Contact -->
<section class="py-5" id="contact">
    <div class="container">
        <div class="section-title">
            <h2>Contact Us</h2>
            <p>We are always available to help you.</p>
        </div>

        <div class="row text-center g-4">
            <div class="col-md-4">
                <i class="bi bi-geo-alt-fill service-icon"></i>
                <h5 class="mt-3">Our Location</h5>
                <p>Dhaka, Bangladesh</p>
            </div>

            <div class="col-md-4">
                <i class="bi bi-telephone-fill service-icon"></i>
                <h5 class="mt-3">Call Us</h5>
                <p>+880 1234-567890</p>
            </div>

            <div class="col-md-4">
                <i class="bi bi-envelope-fill service-icon"></i>
                <h5 class="mt-3">Email Us</h5>
                <p>info@healthcare.com</p>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer>
    <div class="container">
        <div class="row g-4">

            <div class="col-md-4">
                <h4><i class="bi bi-hospital"></i> HealthCare</h4>
                <p class="mt-3">
                    Providing quality healthcare services
                    for a healthier and happier life.
                </p>
            </div>

            <div class="col-md-4">
                <h5>Quick Links</h5>
                <a href="#home">Home</a>
                <a href="#about">About Us</a>
                <a href="#services">Services</a>
                <a href="#doctors">Doctors</a>
            </div>

            <div class="col-md-4">
                <h5>Follow Us</h5>
                <a href="#"><i class="bi bi-facebook"></i> Facebook</a>
                <a href="#"><i class="bi bi-instagram"></i> Instagram</a>
                <a href="#"><i class="bi bi-linkedin"></i> LinkedIn</a>
            </div>

        </div>

        <hr class="border-secondary">

        <p class="text-center mb-0">
            © 2026 HealthCare Hospital. All Rights Reserved.
        </p>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
