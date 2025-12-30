@extends("layouts.homelayout")
@section("home")

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hospital Registration | MedCare Connect</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Raleway:wght@700;800&display=swap" rel="stylesheet">

<style>
:root{
    --primary:#0a2540;
    --secondary:#0fb9b1;
    --accent:#2ecc71;
    --dark:#071826;
    --light:#f4f8fb;
    --glass:rgba(255,255,255,.92);

    --shadow-soft:0 20px 45px rgba(10,37,64,.15);
    --shadow-hover:0 35px 80px rgba(10,37,64,.3);

    --radius-lg:22px;
    --radius-md:14px;
}

*{margin:0;padding:0;box-sizing:border-box}

/* FORM CONTAINER */
.form-wrapper{
    width:100%;
    max-width:950px;
    background:var(--glass);
    border-radius:var(--radius-lg);
    box-shadow:var(--shadow-soft);
    overflow:hidden;
    
}

/* HEADER */
.form-header{
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    padding:1.5rem; /* chhoti height ke liye reduce kiya */
    text-align:center;
    color:#fff;
}
.form-header h1{
    font-family:'Raleway',sans-serif;
    font-size:2.2rem; /* thoda chhota */
    font-weight:800;
}
.form-header p{
    opacity:.9;
    margin-top:.3rem;
    font-size:1rem;
}

/* FORM BODY */
form{
    padding:1.8rem; /* chhota padding */
}
.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:1.5rem; /* thoda gap kam kiya */
}
.form-group{
    display:flex;
    flex-direction:column;
}
.form-group.full{
    grid-column:1 / -1;
}
label{
    font-weight:600;
    margin-bottom:.3rem;
    font-size:.95rem;
}
input, textarea{
    padding:.9rem 1rem; /* thoda chhota */
    border-radius:var(--radius-md);
    border:1px solid #ddd;
    font-size:.95rem;
    outline:none;
    transition:.3s;
}
textarea{
    resize:none;
    min-height:90px; /* chhoti height */
}
input:focus, textarea:focus{
    border-color:var(--secondary);
    box-shadow:0 0 0 3px rgba(15,185,177,.2);
}

/* INFO NOTE */
.note{
    grid-column:1 / -1;
    background:rgba(15,185,177,.12);
    border-left:5px solid var(--secondary);
    padding:.9rem;
    border-radius:var(--radius-md);
    font-size:.9rem;
}

/* SUBMIT */
.submit-btn{
    grid-column:1 / -1;
    padding:.95rem;
    border:none;
    border-radius:60px;
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    color:#fff;
    font-size:1rem;
    font-weight:700;
    cursor:pointer;
    transition:.35s;
}
.submit-btn:hover{
    transform:translateY(-3px);
    box-shadow:var(--shadow-hover);
}

/* FOOTER */
.form-footer{
    text-align:center;
    padding-bottom:1.8rem;
    font-size:.9rem;
}
.form-footer a{
    color:var(--secondary);
    font-weight:600;
    text-decoration:none;
}
.form-footer a:hover{
    text-decoration:underline;
}

/* RESPONSIVE */
@media(max-width:850px){
    .form-grid{
        grid-template-columns:1fr;
    }
    form{padding:1.5rem}
}
.form{
    display: flex;
    justify-content: center;
    padding: 30px 0px;
}
.required{
    display: flex;
    justify-content: center;
    color:red;
    padding-bottom: 20px;
}
</style>
</head>

<body>
<div class="form">
<div class="form-wrapper">

    <div class="form-header">
        <h1>🏥 Hospital Registration</h1>
        <p>Register your Hospital  with MedCare Connect</p>
    </div>
  
    <form action="/hospital/store" method="POST">
        @if (session("required"))
       <div class="required"> <div class="alert alert-danger"></div>
            {{ session("required") }}
            </div>
        @endif
        @csrf
        <div class="form-grid">

            <div class="form-group">
                <label>Hospital Name *</label>
                <input name="name" type="text" placeholder="Enter hospital name">
            </div>

            <div class="form-group">
                <label>Email Address *</label>
                <input name="email" type="email" placeholder="Enter email address">
                @if (session("emailerror"))
                <div style="color:red">{{ session("emailerror") }}</div>
                    
                @endif
            </div>

            <div class="form-group">
                <label>Phone Number *</label>
                <input name="number" type="text" placeholder="Enter phone number">
                 @if (session("numbererror"))
                <div style="color:red">{{ session("numbererror") }}</div>
                    
                @endif
            </div>

            <div class="form-group">
                <label>City / Location *</label>
                <input name="city" type="text" placeholder="Enter city or location">
            </div>

            <div class="form-group full">
                <label>Full Address *</label>
                <textarea name="address" placeholder="Enter complete hospital address"></textarea>
            </div>

            <div class="form-group">
                <label>Password *</label>
                <input name="password" type="password" placeholder="Create password">
            </div>

            <div class="form-group">
                <label>Confirm Password *</label>
                <input name="confirm_password" type="password" placeholder="Confirm password">
                @if(session("passworderror"))
                <div style="color:red">{{ session("passworderror") }}</div>
                @endif

            </div>

            <div class="note">
                ℹ️ <strong>Note:</strong> Your registration will be reviewed by our admin team.  
                You will receive an email once your hospital account is approved.
            </div>

            <button class="submit-btn">Register Parent</button>

        </div>
    </form>

    <div class="form-footer">
        Already have an account?
        <a href="/hospital/login">Login here</a>
    </div>

</div>
</div>
</body>
</html>
@endsection