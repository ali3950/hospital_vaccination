<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MedCare Connect | Premium Hospital System</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Raleway:wght@700;800&display=swap" rel="stylesheet">

<style>
:root{
    --primary:#0a2540;
    --secondary:#0fb9b1;
    --accent:#2ecc71;
    --dark:#071826;
    --light:#f4f8fb;
    --glass:rgba(255,255,255,.9);

    --shadow-soft:0 20px 45px rgba(10,37,64,.12);
    --shadow-hover:0 35px 80px rgba(10,37,64,.28);

    --radius-lg:22px;
    --radius-md:16px;
}
*{margin:0;padding:0;box-sizing:border-box}
body{
    font-family:'Poppins',sans-serif;
    background:var(--light);
    color:var(--dark);
}

/* HEADER */
header{
    position:sticky;
    top:0;
    z-index:1000;
    padding:1.2rem 7%;
    backdrop-filter:blur(14px);
    background:rgba(255,255,255,.9);
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.logo{
    font-size:2.2rem;
    font-weight:800;
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}
.nav-btn{
    padding:.85rem 2.4rem;
    border:none;
    border-radius:60px;
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    color:#fff;
    font-weight:600;
    cursor:pointer;
}

/* HERO */
.hero{
    min-height:92vh;
    padding:8rem 7%;
    display:flex;
    align-items:center;
    gap:5rem;
    background:
      radial-gradient(circle at top right,#dff9fb,transparent 45%),
      linear-gradient(135deg,#f4f8fb,#e7f2f8);
}
.hero-text{
    flex:1;
}
.hero-text h1{
    font-size:4.9rem;
    line-height:1.1;
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}
.hero-text p{
    font-size:1.45rem;
    max-width:550px;
    color:#555;
    margin:2rem 0 3.2rem;
}
.hero-text a{
    padding:1.1rem 3.2rem;
    border-radius:60px;
    background:linear-gradient(135deg,var(--secondary),var(--accent));
    color:#fff;
    font-weight:600;
    text-decoration:none;
}

/* HERO IMAGE FIX */
.hero-img{
    flex:1;
    display:flex;
    justify-content:center;
}
.hero-visual{
    width:100%;
    max-width:680px;
    aspect-ratio:16/10;
    border-radius:var(--radius-lg);
    background:
        linear-gradient(135deg,#0a2540,#0fb9b1);
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-size:1.8rem;
    font-weight:700;
    box-shadow:var(--shadow-soft);
}

/* SECTION */
.section{
    padding:6.5rem 7%;
    text-align:center;
}
.section h2{
    font-size:3.2rem;
    margin-bottom:3.5rem;
}

/* CARDS (BIGGER) */
.cards{
    display:flex;
    gap:40px;
    justify-content:center;
    flex-wrap:wrap;
}
.card{
    background:var(--glass);
    padding:3.2rem 2.8rem;
    max-width:420px;
    width:100%;
    border-radius:var(--radius-lg);
    box-shadow:var(--shadow-soft);
    transition:.4s;
}
.card:hover{
    transform:translateY(-14px);
    box-shadow:var(--shadow-hover);
}
.card span{
    font-size:4.2rem;
    background:linear-gradient(135deg,var(--secondary),var(--accent));
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}
.card h3{
    margin:1.2rem 0;
    font-size:1.6rem;
}
.card p{
    font-size:1.05rem;
    color:#666;

}

/* ROLES */
.roles{
    background:#eef5fb;
}
.role-btn{
    margin-top:1.8rem;
    width:100%;
    padding:1rem;
    border:none;
    border-radius:var(--radius-md);
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    color:#fff;
    font-weight:600;
            cursor: pointer;

}

/* CTA REGISTER */
.cta{
    background:linear-gradient(135deg,var(--primary),#000c18);
    color:#fff;
    padding:6rem 7%;
    text-align:center;
}
.cta h2{
    font-size:3.3rem;
}
.cta p{
    font-size:1.3rem;
    max-width:600px;
    margin:1.5rem auto 3rem;
    opacity:.9;
}
.cta a{
    padding:1.1rem 3.2rem;
    border-radius:60px;
    background:linear-gradient(135deg,var(--secondary),var(--accent));
    color:#fff;
    font-weight:700;
    text-decoration:none;
    margin:0 .5rem;
}

/* STATS */
.stats{
    background:#000c18;
    color:#fff;
    padding:4rem 7%;
    display:flex;
    justify-content:space-around;
    flex-wrap:wrap;
    text-align:center;
}
.stats h3{
    font-size:3.3rem;
    background:linear-gradient(135deg,var(--secondary),var(--accent));
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

/* FOOTER */
footer{
    background:#000;
    color:#aaa;
    padding:1.5rem;
    text-align:center;
}

/* RESPONSIVE */
@media(max-width:900px){
    .hero{flex-direction:column;text-align:center}
    .hero-text h1{font-size:3.6rem}
}
/* ================= BUTTON HOVER EFFECTS ================= */

/* NAV BUTTON */
.nav-btn{
    transition:all .35s ease;
}
.nav-btn:hover{
    transform:translateY(-4px) scale(1.03);
    box-shadow:0 20px 45px rgba(15,185,177,.45);
}

/* HERO & CTA BUTTONS */
.hero-text a,
.cta a{
    transition:all .35s ease;
    position:relative;
    overflow:hidden;
}
.hero-text a:hover,
.cta a:hover{
    transform:translateY(-5px) scale(1.04);
    box-shadow:0 25px 60px rgba(46,204,113,.45);
}

/* ROLE BUTTONS */
.role-btn{
    transition:all .3s ease;
}
.role-btn:hover{
    transform:translateY(-3px);
    background:linear-gradient(135deg,var(--secondary),var(--accent));
    box-shadow:0 18px 45px rgba(10,37,64,.35);
}

/* CARD HOVER BUTTON INSIDE */
.card:hover .role-btn{
    transform:translateY(-5px);
}

/* BUTTON CLICK EFFECT (MICRO UX) */
.nav-btn:active,
.role-btn:active,
.hero-text a:active,
.cta a:active{
    transform:scale(.97);
}

</style>
</head>

<body>

<header>
    <div class="logo">🏥 MedCare Connect</div>
 <a href="#roles">   <button class="nav-btn">Login / Register</button></a>
</header>

<section class="hero">
    <div class="hero-text">
        <h1>Digitalizing Healthcare.<br>Simplified.</h1>
        <p>Enterprise-grade hospital management system for patients, doctors & administrators.</p>
        <a href="#roles">Get Started</a>
    </div>
    <div class="hero-img">
        <div class="hero-visual">Hospital Management Dashboard</div>
    </div>
</section>

<section class="section">
    <h2>System Features</h2>
    <div class="cards">
        <div class="card"><span>⚙️</span><h3>Admin Control</h3><p>Complete hospital operations, reports & security management.</p></div>
        <div class="card"><span>👤</span><h3>Patient Portal</h3><p>Appointments, reports, history & billing at one place.</p></div>
        <div class="card"><span>👨‍⚕️</span><h3>Doctor Workflow</h3><p>Smart scheduling, prescriptions & patient tracking.</p></div>
    </div>
</section>

<section class="section roles" id="roles">
    <h2>Choose Your Role</h2>
    <div class="cards">
        <div class="card"><h3>Patient</h3><p>Medical Profile Access</p><a href="/parent/register"><button class="role-btn">Register as Parent</button></a><a href="/parent/login"><button class="role-btn">Parent Login</button></a></div>
        <div class="card"><h3>Doctor</h3><p>Healthcare Staff</p><a href="/hospital/register"><button class="role-btn">Register as Hospital</button></a><a href="/hospital/login"><button class="role-btn">Hospital Login</button></a></div>
        <div class="card"><h3>Admin</h3><p>System Management</p><a href="/admin/login"><button class="role-btn">Login Admin</button></a></div>
        
    </div>
</section>

<section class="cta">   
    <h2>Join Thousands of Patients</h2>
    <p>Register today and experience secure, smart & modern healthcare management.</p>
    <a href="#">Register as Patient</a>
    <a href="#">Book Appointment</a>
</section>

<section class="stats">
    <div><h3>1000+</h3><p>Hospitals</p></div>
    <div><h3>50K+</h3><p>Patients</p></div>
    <div><h3>99.9%</h3><p>Uptime</p></div>
    <div><h3>24/7</h3><p>Support</p></div>
</section>

<footer>
    © 2025 MedCare Connect — Premium Hospital Solution
</footer>

</body>
</html>
