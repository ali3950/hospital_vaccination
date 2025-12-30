@extends("layouts.homelayout")
@section("home")
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hospital Login | MedCare Connect</title>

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
body{
    font-family:'Poppins',sans-serif;
    background:
      radial-gradient(circle at top right,#dff9fb,transparent 45%),
      linear-gradient(135deg,#f4f8fb,#e7f2f8);
    min-height:100vh;
}

/* FORM CONTAINER */
.form-wrapper{
    width:100%;
    max-width:450px;
    background:var(--glass);
    border-radius:var(--radius-lg);
    box-shadow:var(--shadow-soft);
    overflow:hidden;
    transition:0.3s;
    height: 510px;
}

/* HEADER */
.form-header{
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    padding:1.5rem;
    text-align:center;
    color:#fff;
}
.form-header h1{
    font-family:'Raleway',sans-serif;
    font-size:2.2rem;
    font-weight:800;
}
.form-header p{
    opacity:.9;
    margin-top:.3rem;
    font-size:1rem;
}

/* FORM BODY */
form{
    padding:1.8rem;
    display:flex;
    flex-direction:column;
    gap:1.3rem;
}
.form-group{
    display:flex;
    flex-direction:column;
}
label{
    font-weight:600;
    margin-bottom:.3rem;
    font-size:.95rem;
}
input{
    padding:.9rem 1rem;
    border-radius:var(--radius-md);
    border:1px solid #ddd;
    font-size:.95rem;
    outline:none;
    transition:.3s;
}
input:focus{
    border-color:var(--secondary);
    box-shadow:0 0 0 3px rgba(15,185,177,.2);
}

/* SUBMIT */
.submit-btn{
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
    padding-top:1.2rem;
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
@media(max-width:500px){
    .form-wrapper{
        width:100%;
        padding:0;
    }
    form{
        padding:1.2rem;
    }
    .form-header h1{
        font-size:1.8rem;
    }
    .form-header p{
        font-size:.9rem;
    }
    input{
        font-size:.9rem;
        padding:.8rem .9rem;
    }
    .submit-btn{
        font-size:.95rem;
        padding:.85rem;
    }
}
.form{
    display:flex;
    justify-content: center;
    padding:40px 0px;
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
<h1>  🏥 Hospital Login</h1>
        <p>Login to your MedCare Connect account</p>
    </div>

    <form action="/match/hospital/login" method="POST">
        @csrf
        <div class="form-group">
            <label>Email Address *</label>
            <input name="email" type="email" placeholder="Enter email address">
             @if(session("emailerror"))
                <div style="color:red">{{ session("emailerror") }}</div>
                @endif
        </div>

        <div class="form-group">
            <label>Password *</label>
            <input name="password" type="password" placeholder="Enter password">
            @if(session("passworderror"))
                <div style="color:red">{{ session("passworderror") }}</div>
                @endif
        </div>

        <button class="submit-btn">Login</button>
    </form>

    <div class="form-footer">
        Don't have an account?
        <a href="/hospital/register">Register here</a>
    </div>
       
</div>
</div>
@if (session("pendingerror"))
         <div class="required">>   
                    {{ session("pendingerror") }}</>
                </div>
           
       @endif
</body>
</html>
@endsection