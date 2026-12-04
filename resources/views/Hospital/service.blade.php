
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Our Services - HealthCare</title>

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

.btn-main {background:var(--primary);color:white;padding:11px 25px;}
.btn-main:hover {background:#05636d;color:white;}

.hero {
    background:linear-gradient(#064e5dcc,#064e5dcc),
    url('https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=1400');
    background-size:cover;background-position:center;
    padding:100px 0;color:white;text-align:center;
}

.hero h1 {font-size:45px;font-weight:bold;}

.section-title {text-align:center;margin-bottom:45px;}
.section-title h2 {color:var(--dark);font-weight:bold;}

.service-card {
    padding:35px 25px;
    border:0;
    border-radius:12px;
    box-shadow:0 5px 25px #0001;
    height:100%;
    transition:.3s;
}

.service-card:hover {transform:translateY(-8px);}
.service-card i {font-size:45px;color:var(--primary);}

.department {background:var(--light);}

.department-box {
    background:white;
    padding:25px;
    border-radius:10px;
    height:100%;
}

.department-box i {font-size:30px;color:var(--primary);}

.emergency {
    background:var(--primary);
    color:white;
    padding:65px 20px;
}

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
<li class="nav-item"><a class="nav-link active" href="/services">Services</a></li>
<li class="nav-item"><a class="nav-link" href="/doctors">Doctors</a></li>
<li class="nav-item"><a class="nav-link" href="/contact">Contact</a></li>
<li class="nav-item ms-lg-3"><a href="/appointment" class="btn btn-main">Book Appointment</a></li>
</ul>
</div>
</div>
</nav>

<!-- HERO -->
<section class="hero">
<div class="container">
<h1>Our Medical Services</h1>
<p class="mt-3"><a href="index.html" class="text-white">Home</a> / Services</p>
<p class="lead">Professional Healthcare Services For Everyone.</p>
</div>
</section>

<!-- SERVICES -->
<section class="py-5">
<div class="container">

<div class="section-title">
<p class="text-info fw-bold">WHAT WE OFFER</p>
<h2>Our Best Medical Services</h2>
<p>We provide complete healthcare solutions for your family.</p>
</div>

<div class="row g-4">

<div class="col-md-6 col-lg-4">
<div class="service-card text-center">
<i class="bi bi-heart-pulse"></i>
<h4 class="mt-3">Cardiology</h4>
<p>Complete heart care, diagnosis and cardiovascular treatment.</p>
<a href="doctors.html" class="btn btn-main">Find Doctor</a>
</div>
</div>

<div class="col-md-6 col-lg-4">
<div class="service-card text-center">
<i class="bi bi-capsule"></i>
<h4 class="mt-3">Medicine</h4>
<p>Professional consultation and general medical treatment.</p>
<a href="doctors.html" class="btn btn-main">Find Doctor</a>
</div>
</div>

<div class="col-md-6 col-lg-4">
<div class="service-card text-center">
<i class="bi bi-clipboard2-pulse"></i>
<h4 class="mt-3">Diagnostics</h4>
<p>Modern laboratory, pathology and diagnostic facilities.</p>
<a href="contact.html" class="btn btn-main">Learn More</a>
</div>
</div>

<div class="col-md-6 col-lg-4">
<div class="service-card text-center">
<i class="bi bi-person-wheelchair"></i>
<h4 class="mt-3">Emergency Care</h4>
<p>Emergency medical assistance and patient support.</p>
<a href="contact.html" class="btn btn-main">Contact Us</a>
</div>
</div>

<div class="col-md-6 col-lg-4">
<div class="service-card text-center">
<i class="bi bi-activity"></i>
<h4 class="mt-3">Neurology</h4>
<p>Professional neurological consultation and treatment.</p>
<a href="doctors.html" class="btn btn-main">Find Doctor</a>
</div>
</div>

<div class="col-md-6 col-lg-4">
<div class="service-card text-center">
<i class="bi bi-person-hearts"></i>
<h4 class="mt-3">Gynecology</h4>
<p>Women's health and specialized maternity care.</p>
<a href="doctors.html" class="btn btn-main">Find Doctor</a>
</div>
</div>

</div>
</div>
</section>

<!-- DEPARTMENTS -->
<section class="department py-5">
<div class="container">

<div class="section-title">
<p class="text-info fw-bold">OUR DEPARTMENTS</p>
<h2>Medical Departments</h2>
</div>

<div class="row g-4">

<div class="col-md-4">
<div class="department-box">
<i class="bi bi-heart-pulse"></i>
<h5 class="mt-3">Cardiology Department</h5>
<p>Specialized heart care and cardiovascular services.</p>
</div>
</div>

<div class="col-md-4">
<div class="department-box">
<i class="bi bi-lungs"></i>
<h5 class="mt-3">Pulmonology Department</h5>
<p>Respiratory health consultation and treatment.</p>
</div>
</div>

<div class="col-md-4">
<div class="department-box">
<i class="bi bi-brain"></i>
<h5 class="mt-3">Neurology Department</h5>
<p>Advanced neurological healthcare services.</p>
</div>
</div>

</div>
</div>
</section>

<!-- EMERGENCY -->
<section class="emergency text-center">
<div class="container">
<i class="bi bi-telephone-inbound fs-1"></i>
<h2 class="fw-bold mt-3">Need Emergency Medical Help?</h2>
<p>Contact our hospital for emergency assistance.</p>
<a href="/contact" class="btn btn-light mt-3">Contact Us</a>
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
<a href="doctors.html">Doctors</a>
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
