
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Our Doctors - HealthCare</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
:root {
    --primary:#087f8c;
    --dark:#173b4b;
    --light:#e9f8f8;
}

body {font-family:Arial,sans-serif;color:#555;}

.navbar {background:white;box-shadow:0 2px 12px #0001;}
.navbar-brand {font-size:25px;font-weight:bold;color:var(--primary);}
.nav-link {font-weight:600;margin:0 8px;}
.nav-link:hover,.nav-link.active {color:var(--primary);}

.btn-main {background:var(--primary);color:white;padding:10px 22px;}
.btn-main:hover {background:#05636d;color:white;}

.hero {
    background:linear-gradient(#064e5dcc,#064e5dcc),
    url('https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=1400');
    background-size:cover;
    background-position:center;
    padding:100px 0;
    color:white;
    text-align:center;
}

.hero h1 {font-size:45px;font-weight:bold;}

.section-title {text-align:center;margin-bottom:45px;}
.section-title h2 {color:var(--dark);font-weight:bold;}

.doctor-card {
    border:0;
    box-shadow:0 5px 25px #0001;
    border-radius:12px;
    overflow:hidden;
    height:100%;
    transition:.3s;
}

.doctor-card:hover {transform:translateY(-8px);}

.doctor-card img {
    height:270px;
    width:100%;
    object-fit:cover;
}

.doctor-card .social a {
    color:var(--primary);
    font-size:20px;
    margin:0 7px;
}

.specialty {
    background:var(--light);
    padding:12px 20px;
    border-radius:30px;
    display:inline-block;
    margin:5px;
    color:var(--primary);
    font-weight:bold;
}

.cta {background:var(--light);padding:65px 20px;}

footer {background:#12323d;color:white;padding:50px 0 20px;}
footer a {display:block;color:#ddd;text-decoration:none;margin-bottom:10px;}

@media(max-width:768px) {
    .hero h1 {font-size:34px;}
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg sticky-top">
<div class="container">

<a class="navbar-brand" href="/"><i class="bi bi-hospital"></i> HealthCare</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">
<ul class="navbar-nav ms-auto align-items-lg-center">
<li class="nav-item"><a class="nav-link" href="/">Home</a></li>
<li class="nav-item"><a class="nav-link" href="/about">About</a></li>
<li class="nav-item"><a class="nav-link" href="/services">Services</a></li>
<li class="nav-item"><a class="nav-link active" href="/doctors">Doctors</a></li>
<li class="nav-item"><a class="nav-link" href="/contact">Contact</a></li>
<li class="nav-item ms-lg-3"><a href="/appointment" class="btn btn-main">Book Appointment</a></li>
</ul>
</div>
</div>
</nav>

<!-- HERO -->
<section class="hero">
<div class="container">
<h1>Meet Our Expert Doctors</h1>
<p class="mt-3">Home / Doctors</p>
<p class="lead">Our Experienced Doctors Are Ready To Care For You.</p>
</div>
</section>

<!-- SPECIALIZATIONS -->
<section class="py-4 text-center">
<div class="container">
<h5 class="fw-bold mb-3">Our Specializations</h5>
<span class="specialty">Cardiology</span>
<span class="specialty">Medicine</span>
<span class="specialty">Neurology</span>
<span class="specialty">Gynecology</span>
<span class="specialty">Orthopedics</span>
<span class="specialty">Pediatrics</span>
</div>
</section>

<!-- DOCTORS -->
<section class="py-5">
<div class="container">

<div class="section-title">
<p class="text-info fw-bold">OUR MEDICAL TEAM</p>
<h2>Meet Our Professional Doctors</h2>
<p>Choose your preferred specialist and book an appointment.</p>
</div>

<div class="row g-4">

<div class="col-md-6 col-lg-4">
<div class="card doctor-card text-center">
<img src="https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?w=600" alt="Doctor">
<div class="card-body">
<h5 class="fw-bold">Dr. John Smith</h5>
<p class="text-info">Cardiologist</p>
<p>10+ Years Experience</p>
<p><i class="bi bi-star-fill text-warning"></i> 4.9 / 5</p>
<div class="social mb-3">
<a href="#"><i class="bi bi-facebook"></i></a>
<a href="#"><i class="bi bi-linkedin"></i></a>
<a href="#"><i class="bi bi-instagram"></i></a>
</div>
<a href="/appointment" class="btn btn-main">Book Appointment</a>
</div>
</div>
</div>

<div class="col-md-6 col-lg-4">
<div class="card doctor-card text-center">
<img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=600" alt="Doctor">
<div class="card-body">
<h5 class="fw-bold">Dr. Sarah Johnson</h5>
<p class="text-info">Gynecologist</p>
<p>8+ Years Experience</p>
<p><i class="bi bi-star-fill text-warning"></i> 4.8 / 5</p>
<div class="social mb-3">
<a href="#"><i class="bi bi-facebook"></i></a>
<a href="#"><i class="bi bi-linkedin"></i></a>
<a href="#"><i class="bi bi-instagram"></i></a>
</div>
<a href="/appointment" class="btn btn-main">Book Appointment</a>
</div>
</div>
</div>

<div class="col-md-6 col-lg-4">
<div class="card doctor-card text-center">
<img src="https://images.unsplash.com/photo-1622253692010-333f2da6031d?w=600" alt="Doctor">
<div class="card-body">
<h5 class="fw-bold">Dr. Michael Brown</h5>
<p class="text-info">Neurologist</p>
<p>12+ Years Experience</p>
<p><i class="bi bi-star-fill text-warning"></i> 4.9 / 5</p>
<div class="social mb-3">
<a href="#"><i class="bi bi-facebook"></i></a>
<a href="#"><i class="bi bi-linkedin"></i></a>
<a href="#"><i class="bi bi-instagram"></i></a>
</div>
<a href="/appointment" class="btn btn-main">Book Appointment</a>
</div>
</div>
</div>

<div class="col-md-6 col-lg-4">
<div class="card doctor-card text-center">
<img src="https://images.unsplash.com/photo-1622902046580-2b47f47f5471?w=600" alt="Doctor">
<div class="card-body">
<h5 class="fw-bold">Dr. David Wilson</h5>
<p class="text-info">Medicine Specialist</p>
<p>9+ Years Experience</p>
<div class="social mb-3">
<a href="#"><i class="bi bi-facebook"></i></a>
<a href="#"><i class="bi bi-linkedin"></i></a>
</div>
<a href="/appointment" class="btn btn-main">Book Appointment</a>
</div>
</div>
</div>

<div class="col-md-6 col-lg-4">
<div class="card doctor-card text-center">
<img src="https://images.unsplash.com/photo-1594824476967-48c8b964273f?w=600" alt="Doctor">
<div class="card-body">
<h5 class="fw-bold">Dr. Emily Davis</h5>
<p class="text-info">Pediatrician</p>
<p>7+ Years Experience</p>
<div class="social mb-3">
<a href="#"><i class="bi bi-facebook"></i></a>
<a href="#"><i class="bi bi-linkedin"></i></a>
</div>
<a href="/appointment" class="btn btn-main">Book Appointment</a>
</div>
</div>
</div>

<div class="col-md-6 col-lg-4">
<div class="card doctor-card text-center">
<img src="https://images.unsplash.com/photo-1612531386530-97286d97c2d2?w=600" alt="Doctor">
<div class="card-body">
<h5 class="fw-bold">Dr. Robert Wilson</h5>
<p class="text-info">Orthopedic Specialist</p>
<p>11+ Years Experience</p>
<div class="social mb-3">
<a href="#"><i class="bi bi-facebook"></i></a>
<a href="#"><i class="bi bi-linkedin"></i></a>
</div>
<a href="/appointment" class="btn btn-main">Book Appointment</a>
</div>
</div>
</div>

</div>
</div>
</section>

<!-- CTA -->
<section class="cta text-center">
<div class="container">
<h2 class="fw-bold" style="color:#173b4b">Need A Doctor Consultation?</h2>
<p class="my-3">Book an appointment with our expert doctors today.</p>
<a href="/appointment" class="btn btn-main">Book Appointment</a>
</div>
</section>

<!-- FOOTER -->
<footer>
<div class="container">
<div class="row g-4">
<div class="col-md-4">
<h4><i class="bi bi-hospital"></i> HealthCare</h4>
<p>Providing quality healthcare services for a healthier life.</p>
</div>
<div class="col-md-4">
<h5>Quick Links</h5>
<a href="index.html">Home</a>
<a href="about.html">About</a>
<a href="services.html">Services</a>
<a href="contact.html">Contact</a>
</div>
<div class="col-md-4">
<h5>Contact Us</h5>
<p>Dhaka, Bangladesh</p>
<p>+880 1234-567890</p>
<p>info@healthcare.com</p>
</div>
</div>
<hr>
<p class="text-center mb-0">© 2026 HealthCare Hospital. All Rights Reserved.</p>
</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
