
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Book Appointment - HealthCare Hospital</title>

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
    background: #f8fafa;
}

/* Navbar */
.navbar {
    background: white;
    box-shadow: 0 2px 12px #0001;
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

.nav-link:hover,
.nav-link.active {
    color: var(--primary);
}

.btn-main {
    background: var(--primary);
    color: white;
    padding: 12px 25px;
    border: none;
    border-radius: 7px;
}

.btn-main:hover {
    background: #05636d;
    color: white;
}

/* Hero */
.hero {
    background:
    linear-gradient(#064e5dcc,#064e5dcc),
    url('https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=1400');

    background-size: cover;
    background-position: center;
    padding: 90px 0;
    color: white;
    text-align: center;
}

.hero h1 {
    font-size: 45px;
    font-weight: bold;
}

/* Appointment */
.appointment-section {
    padding: 70px 0;
}

.appointment-box {
    background: white;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 5px 30px #00000010;
}

.appointment-title {
    color: var(--dark);
    font-weight: bold;
}

.form-label {
    font-weight: 600;
    color: #333;
}

.form-control,
.form-select {
    padding: 13px;
    border-radius: 7px;
}

.form-control:focus,
.form-select:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 .2rem #087f8c20;
}

.form-heading {
    color: var(--primary);
    font-weight: bold;
    border-bottom: 1px solid #eee;
    padding-bottom: 12px;
    margin-bottom: 20px;
}

/* Info */
.info-box {
    background: var(--primary);
    color: white;
    padding: 30px;
    border-radius: 12px;
    height: 100%;
}

.info-box i {
    font-size: 35px;
}

.info-item {
    display: flex;
    gap: 15px;
    margin-top: 25px;
}

.info-item i {
    font-size: 25px;
}

/* Footer */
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

footer a:hover {
    color: white;
}

@media(max-width:768px) {
    .hero h1 {
        font-size: 34px;
    }

    .appointment-box {
        padding: 22px;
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

<li class="nav-item">
<a class="nav-link" href="/">Home</a>
</li>

<li class="nav-item">
<a class="nav-link" href="/about">About</a>
</li>

<li class="nav-item">
<a class="nav-link" href="/services">Services</a>
</li>

<li class="nav-item">
<a class="nav-link" href="/doctors">Doctors</a>
</li>

<li class="nav-item">
<a class="nav-link" href="/contact">Contact</a>
</li>

<li class="nav-item ms-lg-3">
<a class="btn btn-main active" href="/appointment">
Book Appointment
</a>
</li>

</ul>
</div>
</div>
</nav>

<!-- HERO -->
<section class="hero">
<div class="container">

<h1>Book An Appointment</h1>

<p class="mt-3">
<a href="index.html" class="text-white text-decoration-none">Home</a>
/ Appointment
</p>

<p class="lead">
Schedule Your Appointment With Our Expert Doctors.
</p>

</div>
</section>

<!-- APPOINTMENT SECTION -->
<section class="appointment-section">
<div class="container">

<div class="row g-4">

<!-- FORM -->
<div class="col-lg-8">

<div class="appointment-box">

<div class="text-center mb-4">
<p class="text-info fw-bold">ONLINE APPOINTMENT</p>
<h2 class="appointment-title">Book Your Appointment</h2>
<p>Fill out the form below to schedule your visit.</p>
</div>

<form id="appointmentForm">

<!-- Patient Information -->
<h5 class="form-heading">
<i class="bi bi-person-circle"></i>
Patient Information
</h5>

<div class="row g-3">

<div class="col-md-6">
<label class="form-label">Full Name *</label>
<input type="text" class="form-control"
placeholder="Enter your full name" required>
</div>

<div class="col-md-6">
<label class="form-label">Email Address *</label>
<input type="email" class="form-control"
placeholder="Enter your email" required>
</div>

<div class="col-md-6">
<label class="form-label">Phone Number *</label>
<input type="tel" class="form-control"
placeholder="01XXXXXXXXX"
pattern="01[0-9]{9}" required>
</div>

<div class="col-md-6">
<label class="form-label">Gender *</label>
<select class="form-select" required>
<option value="">Select Gender</option>
<option>Male</option>
<option>Female</option>
<option>Other</option>
</select>
</div>

<div class="col-md-6">
<label class="form-label">Date Of Birth</label>
<input type="date" class="form-control">
</div>

<div class="col-md-6">
<label class="form-label">Patient Age</label>
<input type="number" class="form-control"
placeholder="Enter age" min="0" max="120">
</div>

</div>

<!-- Appointment Details -->
<h5 class="form-heading mt-4">
<i class="bi bi-calendar-check"></i>
Appointment Details
</h5>

<div class="row g-3">

<div class="col-md-6">
<label class="form-label">Select Department *</label>
<select class="form-select" id="department" required>
<option value="">Choose Department</option>
<option>Cardiology</option>
<option>Medicine</option>
<option>Neurology</option>
<option>Gynecology</option>
<option>Orthopedics</option>
<option>Pediatrics</option>
</select>
</div>

<div class="col-md-6">
<label class="form-label">Select Doctor *</label>
<select class="form-select" id="doctor" required>
<option value="">Choose Doctor</option>
<option>Dr. John Smith</option>
<option>Dr. Sarah Johnson</option>
<option>Dr. Michael Brown</option>
<option>Dr. David Wilson</option>
<option>Dr. Emily Davis</option>
<option>Dr. Robert Wilson</option>
</select>
</div>

<div class="col-md-6">
<label class="form-label">Appointment Date *</label>
<input type="date" id="appointmentDate"
class="form-control" required>
</div>

<div class="col-md-6">
<label class="form-label">Appointment Time *</label>
<select class="form-select" required>
<option value="">Select Time</option>
<option>09:00 AM</option>
<option>10:00 AM</option>
<option>11:00 AM</option>
<option>12:00 PM</option>
<option>02:00 PM</option>
<option>03:00 PM</option>
<option>04:00 PM</option>
<option>05:00 PM</option>
</select>
</div>

<div class="col-12">
<label class="form-label">Your Message</label>
<textarea class="form-control" rows="4"
placeholder="Describe your problem or symptoms..."></textarea>
</div>

<div class="col-12">
<div class="form-check">
<input class="form-check-input" type="checkbox"
id="terms" required>
<label class="form-check-label" for="terms">
I agree to the appointment terms and conditions.
</label>
</div>
</div>

<div class="col-12">
<button type="submit" class="btn btn-main w-100">
<i class="bi bi-calendar-check"></i>
Confirm Appointment
</button>
</div>

</div>
</form>

<div id="successMessage"
class="alert alert-success mt-4 d-none">
<h5><i class="bi bi-check-circle-fill"></i>
Appointment Request Submitted!</h5>
<p class="mb-0">
This is a demo confirmation. Connect a backend to save your appointment.
</p>
</div>

</div>
</div>

<!-- RIGHT INFORMATION -->
<div class="col-lg-4">

<div class="info-box">

<i class="bi bi-hospital"></i>

<h3 class="mt-3">Why Choose Us?</h3>

<p class="mt-3">
We provide professional healthcare services
with experienced doctors and modern facilities.
</p>

<hr>

<div class="info-item">
<i class="bi bi-clock"></i>
<div>
<h6>Opening Hours</h6>
<p>Saturday - Thursday</p>
<p>09:00 AM - 08:00 PM</p>
</div>
</div>

<div class="info-item">
<i class="bi bi-telephone"></i>
<div>
<h6>Emergency Contact</h6>
<p>+880 1234-567890</p>
</div>
</div>

<div class="info-item">
<i class="bi bi-envelope"></i>
<div>
<h6>Email Address</h6>
<p>info@healthcare.com</p>
</div>
</div>

<div class="info-item">
<i class="bi bi-geo-alt"></i>
<div>
<h6>Hospital Address</h6>
<p>Dhaka, Bangladesh</p>
</div>
</div>

<hr>

<h5>Need Immediate Help?</h5>
<a href="/contact" class="btn btn-light mt-2 w-100">
Contact Hospital
</a>

</div>
</div>

</div>
</div>
</section>

<!-- FOOTER -->
<footer>
<div class="container">

<div class="row g-4">

<div class="col-md-4">
<h4><i class="bi bi-hospital"></i> HealthCare</h4>
<p class="mt-3">
Providing quality healthcare services for a healthier life.
</p>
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

<hr class="border-secondary">

<p class="text-center mb-0">
© 2026 HealthCare Hospital. All Rights Reserved.
</p>

</div>
</footer>

<!-- JAVASCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

// Set minimum appointment date to today
const dateInput = document.getElementById("appointmentDate");

const today = new Date();
const localDate = new Date(
    today.getTime() - today.getTimezoneOffset() * 60000
).toISOString().split("T")[0];

dateInput.min = localDate;

// Appointment Form
document.getElementById("appointmentForm")
.addEventListener("submit", function(e) {

    e.preventDefault();

    document.getElementById("successMessage")
    .classList.remove("d-none");

    this.reset();

    window.scrollTo({
        top: document.getElementById("successMessage").offsetTop - 100,
        behavior: "smooth"
    });

});

</script>

</body>
</html>
