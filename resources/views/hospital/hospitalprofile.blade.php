@extends("layouts.hospitallayout")
@section("hospital")

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="hospital-profile">

  <div class="profile-card">

    <!-- HEADER -->
    <div class="card-header">
      <i class="fa fa-hospital"></i>
      <span>Hospital Profile</span>
    </div>

    <!-- CONTENT -->
    <div class="card-content">

      <!-- LEFT -->
      <div class="profile-left">
        <div class="hospital-icon">
          <i class="fa fa-hospital-user"></i>
        </div>
        <h2>{{ Session()->get("name") }} Hospital</h2>
        <span class="badge approved">Approved</span>
      </div>

      <!-- RIGHT -->
      <div class="profile-right">
        <h3>Hospital Information</h3>

        <div class="info-grid">
          <div class="info-box">
            <label>Hospital Name</label>
            <p>{{ session()->get("name") }} Hospital</p>
          </div>

          <div class="info-box">
            <label>Email Address</label>
            <p>{{ session()->get("email") }}</p>
          </div>

          <div class="info-box">
            <label>Phone Number</label>
            <p>{{ session()->get("number") }}</p>
          </div>

          <div class="info-box">
            <label>Location</label>
            <p>{{ session()->get("city") }}</p>
          </div>

          <div class="info-box full">
            <label>Address</label>
            <p>{{ session()->get("address") }}</p>
          </div>

          <div class="info-box">
            <label>Status</label>
            <span class="pill approved">Approved</span>
          </div>

          <div class="info-box">
            <label>Active Status</label>
            <span class="pill active">Active</span>
          </div>
        </div>
      </div>
    </div>

    <!-- FOOTER -->
    <div class="card-footer">
      <button class="btn btn-primary">
       <a href="edit/hospital/{{ session()->get("id") }}"> <i class="fa fa-pen"></i> Edit Profile</a>
      </button>
      <button class="btn btn-warning">
      <a href="/update/hospital/password/{{ session()->get("id") }}">  <i class="fa fa-key"></i> Change Password</a>
      </button>
    </div>

  </div>
</div>

<style>
/* ===== BASE ===== */
.hospital-profile{
  font-family:'Poppins',sans-serif;
  display:flex;
  justify-content:center;
  padding:0px 15px;
  color:#0a2540;
}

/* CARD */
.profile-card{
  background:#fff;
  width:100%;
  max-width:900px;
  border-radius:22px;
  overflow:hidden;
  box-shadow:0 20px 40px rgba(0,0,0,.12);
  transition:.3s;
}
.profile-card:hover{
  transform:translateY(-4px);
}

/* HEADER */
.card-header{
  background:linear-gradient(135deg,#0fb9b1,#38efc3);
  color:#fff;
  padding:18px 30px;
  font-size:20px;
  font-weight:600;
  display:flex;
  align-items:center;
  gap:12px;
}

/* CONTENT */
.card-content{
  display:flex;
  gap:40px;
  padding:40px;
}

/* LEFT */
.profile-left{
  flex:1;
  text-align:center;
  border-right:1px solid #eee;
}
.hospital-icon{
  font-size:85px;
  color:#0fb9b1;
  margin-bottom:15px;
}
.profile-left h2{
  margin:10px 0;
  font-size:24px;
  text-transform:capitalize;
}
.badge{
  display:inline-block;
  padding:6px 18px;
  border-radius:30px;
  font-size:13px;
  font-weight:600;
}
.badge.approved{
  background:rgba(15,185,177,.15);
  color:#0fb9b1;
}

/* RIGHT */
.profile-right{
  flex:2;
}
.profile-right h3{
  margin-top:0;
  margin-bottom:25px;
  font-size:20px;
}

/* INFO GRID */
.info-grid{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:22px;
}
.info-box label{
  font-size:12px;
  color:#777;
}
.info-box p{
  font-size:15px;
  font-weight:600;
}
.info-box.full{
  grid-column:span 2;
}

/* PILLS */
.pill{
  display:inline-block;
  padding:5px 14px;
  border-radius:20px;
  font-size:13px;
  font-weight:600;
}
.pill.approved{
  background:rgba(15,185,177,.15);
  color:#0fb9b1;
}
.pill.active{
  background:rgba(29,209,161,.15);
  color:#1dd1a1;
}

/* FOOTER */
.card-footer{
  padding:25px 40px 35px;
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:20px;
}

/* BUTTONS */
.btn{
  padding:14px;
  border:none;
  border-radius:16px;
  font-size:15px;
  font-weight:600;
  cursor:pointer;
  display:flex;
  align-items:center;
  justify-content:center;
  gap:10px;
  transition:.3s;
}
.btn-primary{
  background:linear-gradient(135deg,#0fb9b1,#38efc3);
  color:#fff;
}
.btn-warning{
  background:linear-gradient(135deg,#ff9f43,#ff6b6b);
  color:#fff;
}
.btn:hover{
  transform:translateY(-3px);
  box-shadow:0 12px 25px rgba(0,0,0,.25);
}

/* RESPONSIVE */
@media(max-width:768px){
  .card-content{
    flex-direction:column;
    gap:30px;
  }
  .profile-left{
    border-right:none;
    border-bottom:1px solid #eee;
    padding-bottom:25px;
  }
  .card-footer{
    grid-template-columns:1fr;
  }
}
</style>

@endsection
