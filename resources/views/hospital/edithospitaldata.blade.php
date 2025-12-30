@extends("layouts.hospitallayout")

@section("hospital")

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update Hospital Profile</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
:root{
    --primary:#0a2540;
    --secondary:#0fb9b1;
    --light:#f4f8fb;
    --radius:14px;
    --shadow:0 20px 45px rgba(10,37,64,.15);
}

*{margin:0;padding:0;box-sizing:border-box}

body{
    font-family:'Poppins',sans-serif;
    background:linear-gradient(135deg,#f4f8fb,#e7f2f8);
    min-height:100vh;
    display:flex;
    justify-content:center;    
}
.center{
    display: flex;
    justify-content: center;
}

.update-card{
    width:100%;
    max-width:520px;
    background:#fff;
    border-radius:22px;
    box-shadow:var(--shadow);
    overflow:hidden;
}

/* HEADER */
.update-header{
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    padding:20px;
    color:#fff;
    text-align:center;
}
.update-header h2{
    font-size:24px;
    font-weight:700;
}

/* FORM */
form{
    padding:25px;
    display:flex;
    flex-direction:column;
    gap:18px;
}

.form-group{
    display:flex;
    flex-direction:column;
}

label{
    font-weight:600;
    margin-bottom:6px;
    color:#333;
}

input, textarea{
    padding:12px 14px;
    border-radius:var(--radius);
    border:1px solid #ccc;
    font-size:15px;
    transition:.3s;
}

input:focus, textarea:focus{
    border-color:var(--secondary);
    box-shadow:0 0 0 3px rgba(15,185,177,.2);
    outline:none;
}

textarea{
    resize:none;
    min-height:90px;
}

/* BUTTON */
.update-btn{
    margin-top:10px;
    padding:14px;
    border:none;
    border-radius:60px;
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    color:#fff;
    font-size:16px;
    font-weight:700;
    cursor:pointer;
    transition:.35s;
}

.update-btn:hover{
    transform:translateY(-3px);
    box-shadow:0 25px 60px rgba(10,37,64,.35);
}
</style>
</head>

<body>
<div class="center">
<div class="update-card">

    <div class="update-header">
        <h2>Update Hospital Profile</h2>
    </div>

    <form action="/hospital/update/{{ $hospitalmodel->hospital_id }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Phone Number</label>
            <input 
                type="text" 
                name="name" 
                placeholder="Enter phone number"
                value="{{ $hospitalmodel->name }}">
        </div>
        <div class="form-group">
            <label>Phone Number</label>
            <input 
                type="text" 
                name="number" 
                placeholder="Enter phone number"
                value="{{ $hospitalmodel->number }}">
        </div>

        <div class="form-group">
            <label>Location / City</label>
            <input 
                type="text" 
                name="city" 
                placeholder="Enter city"
                value="{{ $hospitalmodel->city }}">
        </div>

        <div class="form-group">
            <label>Address</label>
            <textarea 
                name="address" 
                placeholder="Enter full address">{{ $hospitalmodel->address}}</textarea>
        </div>

        <button class="update-btn">
            Update Data
        </button>

    </form>

</div>
</div>

</body>
</html>
@endsection

