@extends("layouts.parentlayout")
@section("parent")
<div style="padding:30px; background:var(--light); min-height:100vh;">

    <!-- Dashboard Header -->
    <h1 style="font-family:'Raleway',sans-serif; font-weight:800; font-size:28px; margin-bottom:30px;">
        Welcome, {{ session('user.name') }}!
    </h1>

    <!-- Stats Cards -->
    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:20px; margin-bottom:30px;">
        <div style="padding:25px; border-radius:var(--radius); background:linear-gradient(135deg,#27ae60,#2ecc71); color:white; text-align:center; box-shadow:var(--shadow);">
            <h2 style="font-size:36px; margin:0;">{{ $child }}</h2>
            <p>Total Children</p>
        </div>
        <div style="padding:25px; border-radius:var(--radius); background:linear-gradient(135deg,#2980b9,#3498db); color:white; text-align:center; box-shadow:var(--shadow);">
            <h2 style="font-size:36px; margin:0;">1</h2>
            <p>Upcoming Vaccinations</p>
        </div>
        <div style="padding:25px; border-radius:var(--radius); background:linear-gradient(135deg,#d35400,#e67e22); color:white; text-align:center; box-shadow:var(--shadow);">
            <h2 style="font-size:36px; margin:0;"></h2>
            <p>Completed Vaccinations</p>
        </div>
        <div style="padding:25px; border-radius:var(--radius); background:linear-gradient(135deg,#8e44ad,#9b59b6); color:white; text-align:center; box-shadow:var(--shadow);">
            <h2 style="font-size:36px; margin:0;">2</h2>
            <p>Pending Requests</p>
        </div>
    </div>

    <!-- Quick Action Buttons -->
    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:20px; margin-bottom:30px;">
        <button style="padding:15px; border:none; border-radius:var(--radius); font-weight:600; cursor:pointer; background:linear-gradient(135deg,#1a8a59,#27ae60); color:white; font-family:'Poppins',sans-serif; display:flex; align-items:center; justify-content:center; gap:10px; box-shadow:var(--shadow); transition:0.3s;">
            <i class="fas fa-hospital"></i> Book Hospital
        </button>

        <button style="padding:15px; border:none; border-radius:var(--radius); font-weight:600; cursor:pointer; background:linear-gradient(135deg,#2980b9,#3498db); color:white; font-family:'Poppins',sans-serif; display:flex; align-items:center; justify-content:center; gap:10px; box-shadow:var(--shadow); transition:0.3s;">
            <i class="fas fa-file-alt"></i> View Reports
        </button>

        <button style="padding:15px; border:none; border-radius:var(--radius); font-weight:600; cursor:pointer; background:linear-gradient(135deg,#d35400,#e67e22); color:white; font-family:'Poppins',sans-serif; display:flex; align-items:center; justify-content:center; gap:10px; box-shadow:var(--shadow); transition:0.3s;">
            <i class="fas fa-user"></i> Update Profile
        </button>
    </div>

    <!-- Notifications -->
    <div style="background:white; border-radius:var(--radius); padding:30px; box-shadow:0 8px 25px rgba(0,0,0,0.05); font-family:'Poppins',sans-serif;">
        <h3 style="margin-top:0; font-weight:600;">Notifications</h3>
        <p>No new notifications yet. All vaccination updates will appear here.</p>
    </div>

</div>
@endsection

