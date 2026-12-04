
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Us | HealthCare Hospital</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
:root {
    --primary: #087f8c;
    --dark: #173b4b;
    --light: #e9f8f8;
}

body {
    font-family: Arial, sans-serif;
    color: #555;
}

.navbar {
    background: white;
    box-shadow: 0 2px 12px #00000012;
}

.navbar-brand {
    color: var(--primary);
    font-size: 25px;
    font-weight: bold;
}

.nav-link {
    font-weight: 600;
    margin: 0 8px;
}

.nav-link:hover,
.nav-link.active {
    color: var(--primary);
}

.btn-main {
    background: var(--primary);
    color: white;
    padding: 12px 25px;
    border-radius: 7px;
}

.btn-main:hover {
    background: #05636d;
    color: white;
}

.hero {
    background: linear-gradient(#064e5dcc,#064e5dcc),
    url('https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=1400');
    background-size: cover;
    background-position: center;
    padding: 110px 0;
    color: white;
    text-align: center;
}

.hero h1 {
    font-size: 48px;
    font-weight: bold;
}

.section-title {
    text-align: center;
    margin-bottom: 45px;
}

.section-title h2 {
    color: var(--dark);
    font-weight: bold;
}

.about-img {
    width: 100%;
    border-radius: 15px;
}

.feature-card {
    background: white;
    padding: 30px 20px;
    border-radius: 12px;
    box-shadow: 0 5px 25px #0000000d;
    height: 100%;
    transition: .3s;
}

.feature-card:hover {
    transform: translateY(-8px);
}

.feature-card i {
    font-size: 42px;
    color: var(--primary);
}

.stats {
    background: var(--primary);
    color: white;
}

.stats h2 {
    font-size: 38px;
    font-weight: bold;
}

.doctor-card {
    border: none;
    box-shadow: 0 5px 20px #00000012;
    border-radius: 12px;
    overflow: hidden;
    height: 100%;
}

.doctor-card img {
    width: 100%;
    height: 260px;
    object-fit: cover;
}

.cta {
    background: var(--light);
    padding: 65px 20px;
}

footer {
    background: #12323d;
    color: white;
    padding: 50px 0 20px;
}

footer a {
    display: block;
    color: #ddd;
    text-decoration: none;
    margin-bottom: 10px;
}

@media(max-width:768px) {
    .hero h1 {
        font-size: 34px;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg sticky-top">
<div class="container">

<a class="navbar-brand" href="/">
<i class="bi bi-hospital"></i> HealthCare
</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">
<ul class="navbar-nav ms-auto align-items-lg-center">
<li class="nav-item"><a class="nav-link" href="/">Home</a></li>
<li class="nav-item"><a class="nav-link active" href="/about">About</a></li>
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

<!-- HERO -->
<section class="hero">
<div class="container">
<h1>About Our Hospital</h1>
<p class="mt-3">
<a href="index.html" class="text-white text-decoration-none">Home</a>
/ About Us
</p>
<p class="lead">Caring For Your Health, Every Step Of The Way.</p>
</div>
</section>

<!-- ABOUT -->
<section class="py-5">
<div class="container">
<div class="row align-items-center g-5">

<div class="col-lg-6">
<img class="about-img"
src="https://images.unsplash.com/photo-1586773860418-d37222d8fce3?w=900"
alt="Hospital">
</div>

<div class="col-lg-6">
<p class="text-info fw-bold">WHO WE ARE</p>
<h2 class="fw-bold" style="color:#173b4b">
Providing Quality Healthcare For Everyone
</h2>

<p class="mt-4">
HealthCare Hospital is dedicated to providing high-quality
medical services with compassion, care and advanced medical technology.
</p>

<p>
Our experienced doctors and healthcare professionals work together
to ensure every patient receives personalized treatment.
</p>

<p><i class="bi bi-check-circle-fill text-success"></i> Experienced Doctors</p>
<p><i class="bi bi-check-circle-fill text-success"></i> Modern Medical Technology</p>
<p><i class="bi bi-check-circle-fill text-success"></i> Affordable Healthcare</p>
<p><i class="bi bi-check-circle-fill text-success"></i> 24/7 Emergency Support</p>

<a href="/appointment" class="btn btn-main mt-2">Book Appointment</a>
</div>

</div>
</div>
</section>

<!-- MISSION VISION -->
<section class="py-5" style="background:#f8fafa">
<div class="container">

<div class="section-title">
<p class="text-info fw-bold">OUR PURPOSE</p>
<h2>Our Mission & Vision</h2>
<p>Our commitment is to make healthcare better for everyone.</p>
</div>

<div class="row g-4">

<div class="col-md-6">
<div class="feature-card text-center">
<i class="bi bi-bullseye"></i>
<h4 class="mt-3">Our Mission</h4>
<p>To provide accessible, affordable and high-quality healthcare
services to every patient with compassion and professionalism.</p>
</div>
</div>

<div class="col-md-6">
<div class="feature-card text-center">
<i class="bi bi-eye"></i>
<h4 class="mt-3">Our Vision</h4>
<p>To become a trusted healthcare institution recognized for
excellence, innovation and outstanding patient care.</p>
</div>
</div>

</div>
</div>
</section>

<!-- WHY CHOOSE US -->
<section class="py-5">
<div class="container">

<div class="section-title">
<p class="text-info fw-bold">WHY CHOOSE US</p>
<h2>Why Patients Trust Us</h2>
</div>

<div class="row g-4">

<div class="col-md-6 col-lg-3">
<div class="feature-card text-center">
<i class="bi bi-person-badge"></i>
<h5 class="mt-3">Expert Doctors</h5>
<p>Experienced doctors providing professional treatment.</p>
</div>
</div>

<div class="col-md-6 col-lg-3">
<div class="feature-card text-center">
<i class="bi bi-heart-pulse"></i>
<h5 class="mt-3">Quality Care</h5>
<p>Patient-focused healthcare with compassionate service.</p>
</div>
</div>

<div class="col-md-6 col-lg-3">
<div class="feature-card text-center">
<i class="bi bi-clock-history"></i>
<h5 class="mt-3">24/7 Support</h5>
<p>Round-the-clock emergency medical assistance.</p>
</div>
</div>

<div class="col-md-6 col-lg-3">
<div class="feature-card text-center">
<i class="bi bi-hospital"></i>
<h5 class="mt-3">Modern Facility</h5>
<p>Advanced equipment and modern treatment facilities.</p>
</div>
</div>

</div>
</div>
</section>

<!-- STATISTICS -->
<section class="stats py-5">
<div class="container">
<div class="row text-center g-4">

<div class="col-6 col-lg-3">
<h2>50+</h2>
<p>Expert Doctors</p>
</div>

<div class="col-6 col-lg-3">
<h2>10K+</h2>
<p>Happy Patients</p>
</div>

<div class="col-6 col-lg-3">
<h2>20+</h2>
<p>Departments</p>
</div>

<div class="col-6 col-lg-3">
<h2>15+</h2>
<p>Years Experience</p>
</div>

</div>
</div>
</section>

<!-- DOCTORS -->
<section class="py-5">
<div class="container">

<div class="section-title">
<p class="text-info fw-bold">OUR TEAM</p>
<h2>Meet Our Professional Doctors</h2>
</div>

<div class="row g-4">

<div class="col-md-4">
<div class="card doctor-card text-center">
<img src="https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?w=600" alt="Doctor">
<div class="card-body">
<h5>Dr. John Smith</h5>
<p class="text-info">Cardiologist</p>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card doctor-card text-center">
<img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=600" alt="Doctor">
<div class="card-body">
<h5>Dr. Sarah Johnson</h5>
<p class="text-info">Gynecologist</p>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card doctor-card text-center">
<img src="https://images.unsplash.com/photo-1622253692010-333f2da6031d?w=600" alt="Doctor">
<div class="card-body">
<h5>Dr. Michael Brown</h5>
<p class="text-info">Neurologist</p>
</div>
</div>
</div>

</div>
</div>
</section>

<!-- CTA -->
<section class="cta text-center">
<div class="container">
<h2 class="fw-bold" style="color:#173b4b">
Your Health Is Our Responsibility
</h2>
<p class="my-3">Get the best medical care from our experienced doctors.</p>
<a href="/appointment" class="btn btn-main">Book An Appointment</a>
</div>
</section>

<!-- FOOTER -->
<footer>
<div class="container">
<div class="row g-4">

<div class="col-md-4">
<h4><i class="bi bi-hospital"></i> HealthCare</h4>
<p class="mt-3">Providing quality healthcare services for a healthier life.</p>
</div>

<div class="col-md-4">
<h5>Quick Links</h5>
<a href="index.html">Home</a>
<a href="about.html">About Us</a>
<a href="services.html">Services</a>
<a href="doctors.html">Doctors</a>
</div>

<div class="col-md-4">
<h5>Contact Information</h5>
<p><i class="bi bi-geo-alt"></i> Dhaka, Bangladesh</p>
<p><i class="bi bi-telephone"></i> +880 1234-567890</p>
<p><i class="bi bi-envelope"></i> info@healthcare.com</p>
</div>

</div>

<hr class="border-secondary">
<p class="text-center mb-0">© 2026 HealthCare Hospital. All Rights Reserved.</p>
</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
