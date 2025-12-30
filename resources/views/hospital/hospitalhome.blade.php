@extends("layouts.hospitallayout")
@section("hospital")

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="hospital-dashboard">

  <!-- HEADER -->
  <div class="dash-header">
    <h1>Welcome, Ali</h1>
    <button class="btn-primary">
      <i class="fa fa-calendar"></i> View Appointments
    </button>
  </div>

  <!-- STATS -->
  <div class="stats-grid">
    <div class="stat-card g1">
      <h2>0</h2>
      <p>Total Appointments</p>
    </div>
    <div class="stat-card g2">
      <h2>0</h2>
      <p>Pending</p>
    </div>
    <div class="stat-card g3">
      <h2>0</h2>
      <p>Completed</p>
    </div>
    <div class="stat-card g4">
      <h2>0</h2>
      <p>Total Patients</p>
    </div>
  </div>

  <!-- MAIN GRID -->
  <div class="main-grid">

    <!-- QUICK ACTIONS -->
    <div class="box">
      <h3>Quick Actions</h3>
      <div class="actions">
        <button class="action-btn teal">
          <i class="fa fa-calendar-check"></i> Appointments
        </button>
        <button class="action-btn green">
          <i class="fa fa-users"></i> Patients
        </button>
        <button class="action-btn blue">
          <i class="fa fa-hospital"></i> Profile
        </button>
        <button class="action-btn red">
          <i class="fa fa-right-from-bracket"></i> Logout
        </button>
      </div>
    </div>

    <!-- INFO -->
    <div class="box">
      <h3>Hospital Information</h3>

      <div class="info-grid">
        <div>
          <label>Name</label>
          <p>Ali Hospital</p>
        </div>
        <div>
          <label>Email</label>
          <p>ali2412d@aptech.com</p>
        </div>
        <div>
          <label>Phone</label>
          <p>4594509</p>
        </div>
        <div>
          <label>Location</label>
          <p>Karachi</p>
        </div>
      </div>

      <span class="status approved">Approved</span>

      <button class="btn-outline">
        <i class="fa fa-pen"></i> Edit Profile
      </button>
    </div>

  </div>

  <!-- EMPTY STATE -->
  <div class="empty-box">
    <h3>No Appointments Yet</h3>
    <p>Patients will appear once booking starts.</p>
    <button class="btn-primary">
      <i class="fa fa-eye"></i> View Appointments
    </button>
  </div>

</div>

<style>
/* ===== BASE ===== */
.hospital-dashboard{
  font-family:'Poppins',sans-serif;
  color:#0a2540;
}

/* HEADER */
.dash-header{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:30px;
}
.dash-header h1{
  font-size:26px;
  font-weight:600;
}

/* PRIMARY BUTTON */
.btn-primary{
  background:linear-gradient(135deg,#0fb9b1,#38efc3);
  color:#fff;
  border:none;
  padding:12px 22px;
  border-radius:14px;
  font-weight:600;
  cursor:pointer;
  display:flex;
  align-items:center;
  gap:8px;
  transition:.3s;
}
.btn-primary:hover{
  transform:translateY(-3px);
  box-shadow:0 12px 25px rgba(15,185,177,.35);
}

/* STATS */
.stats-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
  gap:22px;
  margin-bottom:35px;
}
.stat-card{
  padding:24px;
  border-radius:18px;
  color:#fff;
  box-shadow:0 12px 30px rgba(0,0,0,.15);
  transition:.3s;
}
.stat-card:hover{
  transform:translateY(-6px);
}
.stat-card h2{
  font-size:34px;
}
.stat-card p{
  opacity:.9;
}
.g1{background:linear-gradient(135deg,#0fb9b1,#38efc3);}
.g2{background:linear-gradient(135deg,#ff9f43,#ff6b6b);}
.g3{background:linear-gradient(135deg,#5f27cd,#54a0ff);}
.g4{background:linear-gradient(135deg,#10ac84,#1dd1a1);}

/* MAIN GRID */
.main-grid{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:30px;
}

/* BOX */
.box{
  background:#fff;
  padding:28px;
  border-radius:20px;
  box-shadow:0 10px 25px rgba(0,0,0,.08);
}
.box h3{
  font-size:18px;
  margin-bottom:22px;
}

/* ACTION BUTTONS */
.actions{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:16px;
}
.action-btn{
  padding:14px;
  border-radius:16px;
  border:none;
  font-weight:600;
  cursor:pointer;
  display:flex;
  align-items:center;
  justify-content:center;
  gap:10px;
  color:#fff;
  transition:.3s;
}
.action-btn:hover{
  transform:translateY(-4px) scale(1.02);
  box-shadow:0 12px 25px rgba(0,0,0,.25);
}

.teal{background:#0fb9b1;}
.green{background:#1dd1a1;}
.blue{background:#54a0ff;}
.red{background:#ff6b6b;}

/* INFO */
.info-grid{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:18px;
}
label{
  font-size:12px;
  color:#888;
}
p{
  font-weight:600;
}

/* STATUS */
.status{
  display:inline-block;
  margin-top:18px;
  padding:6px 18px;
  border-radius:30px;
  font-size:13px;
  font-weight:600;
}
.status.approved{
  background:rgba(15,185,177,.15);
  color:#0fb9b1;
}

/* OUTLINE BUTTON */
.btn-outline{
  margin-top:18px;
  width:100%;
  padding:12px;
  border:2px solid #0fb9b1;
  background:none;
  color:#0fb9b1;
  border-radius:16px;
  font-weight:600;
  cursor:pointer;
  transition:.3s;
}
.btn-outline:hover{
  background:#0fb9b1;
  color:#fff;
  transform:translateY(-3px);
}

/* EMPTY */
.empty-box{
  margin-top:45px;
  padding:35px;
  text-align:center;
  background:#fff;
  border-radius:22px;
  box-shadow:0 10px 25px rgba(0,0,0,.08);
}
.empty-box h3{
  margin-bottom:6px;
}

@media(max-width:768px){
  .main-grid{grid-template-columns:1fr;}
}
</style>

@endsection
