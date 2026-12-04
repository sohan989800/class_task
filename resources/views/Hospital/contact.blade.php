
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us - HealthCare</title>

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

.btn-main {background:var(--primary);color:white;padding:12px 25px;border:0;}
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

.contact-card {
    padding:30px 20px;
    border-radius:12px;
    box-shadow:0 5px 25px #0001;
    text-align:center;
    height:100%;
}

.contact-card i {font-size:40px;color:var(--primary);}

.form-box {
    background:white;
    padding:35px;
    border-radius:12px;
    box-shadow:0 5px 25px #0001;
}

.form-control {
    padding:13px;
}

.form-control:focus {
    border-color:var(--primary);
    box-shadow:0 0 0 .2rem #087f8c20;
}

.map iframe {
    width:100%;
    height:350px;
    border:0;
    border-radius:12px;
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
<li class="nav-item"><a class="nav-link" href="/services">Services</a></li>
<li class="nav-item"><a class="nav-link" href="/doctors">Doctors</a></li>
<li class="nav-item"><a class="nav-link active" href="/contact">Contact</a></li>
<li class="nav-item ms-lg-3"><a href="/appointment" class="btn btn-main">Book Appointment</a></li>
</ul>
</div>
</div>
</nav>

<!-- HERO -->
<section class="hero">
<div class="container">
<h1>Contact Us</h1>
<p class="mt-3">Home / Contact</p>
<p class="lead">We Are Always Here To Help You.</p>
</div>
</section>

<!-- CONTACT INFORMATION -->
<section class="py-5">
<div class="container">

<div class="section-title">
<p class="text-info fw-bold">GET IN TOUCH</p>
<h2>Contact Information</h2>
<p>Feel free to contact us for any medical assistance.</p>
</div>

<div class="row g-4">

<div class="col-md-4">
<div class="contact-card">
<i class="bi bi-geo-alt-fill"></i>
<h5 class="mt-3">Our Location</h5>
<p>Dhaka, Bangladesh</p>
</div>
</div>

<div class="col-md-4">
<div class="contact-card">
<i class="bi bi-telephone-fill"></i>
<h5 class="mt-3">Phone Number</h5>
<p>+880 1234-567890</p>
</div>
</div>

<div class="col-md-4">
<div class="contact-card">
<i class="bi bi-envelope-fill"></i>
<h5 class="mt-3">Email Address</h5>
<p>info@healthcare.com</p>
</div>
</div>

</div>
</div>
</section>

<!-- CONTACT FORM -->
<section class="py-5" style="background:#f8fafa;">
<div class="container">

<div class="row justify-content-center">
<div class="col-lg-8">

<div class="section-title">
<p class="text-info fw-bold">SEND MESSAGE</p>
<h2>Get In Touch With Us</h2>
</div>

<div class="form-box">

<form id="contactForm">

<div class="row g-3">

<div class="col-md-6">
<label class="form-label">Your Name</label>
<input type="text" class="form-control" placeholder="Enter your name" required>
</div>

<div class="col-md-6">
<label class="form-label">Your Email</label>
<input type="email" class="form-control" placeholder="Enter your email" required>
</div>

<div class="col-md-6">
<label class="form-label">Phone Number</label>
<input type="tel" class="form-control" placeholder="Enter phone number" required>
</div>

<div class="col-md-6">
<label class="form-label">Subject</label>
<input type="text" class="form-control" placeholder="Enter subject" required>
</div>

<div class="col-12">
<label class="form-label">Your Message</label>
<textarea class="form-control" rows="5" placeholder="Write your message..." required></textarea>
</div>

<div class="col-12">
<button type="submit" class="btn btn-main w-100">
Send Message
</button>
</div>

</div>
</form>

<div id="successMessage" class="alert alert-success mt-3 d-none">
Your message has been submitted successfully! (Demo only)
</div>

</div>
</div>
</div>
</div>
</section>

<!-- MAP -->
<section class="py-5">
<div class="container">

<div class="section-title">
<p class="text-info fw-bold">FIND US</p>
<h2>Our Hospital Location</h2>
</div>

<div class="map">
<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d20605.280508817286!2d89.37690884752445!3d24.86436799133978!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39fc551af65981d1%3A0x79362f623331af76!2sGovt.%20Mojibor%20Rahman%20Bhandari%20Women's%20College%2C%20Bogura!5e1!3m2!1sen!2sbd!4v1794811978588!5m2!1sen!2sbd" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin">
</iframe>
</div>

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

<script>
document.getElementById("contactForm").addEventListener("submit", function(e) {
    e.preventDefault();
    document.getElementById("successMessage").classList.remove("d-none");
    this.reset();
});
</script>

</body>
</html>
