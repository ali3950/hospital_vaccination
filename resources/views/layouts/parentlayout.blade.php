<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Premium Admin Dashboard | MedCare Connect</title>

<!-- Google Fonts & FontAwesome Latest CDN -->
<!-- Google Fonts & FontAwesome --> <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Raleway:wght@700;800&display=swap" rel="stylesheet"> <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"><style>
:root{
    --primary:#0a2540;
    --secondary:#0fb9b1;
    --light:#f4f8fb;
    --sidebar-width:280px;
    --sidebar-mini-width:85px; 
    --radius:14px;
    --shadow:0 15px 40px rgba(0,0,0,0.2);
}

/* ===== GLOBAL ===== */
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:Poppins,sans-serif;background:var(--light);height:100vh;overflow:hidden;}
a{text-decoration:none;} ul{list-style:none;}

/* ===== DASHBOARD WRAPPER ===== */
.dashboard-wrapper{display:flex;height:100vh;width:100%;}

/* ===== SIDEBAR ===== */
.sidebar{
    width:var(--sidebar-width);
    background:linear-gradient(180deg,var(--primary),#0c2d4d);
    color:#fff;
    display:flex;
    flex-direction:column;
    transition:width 0.4s ease;
    flex-shrink:0;
    position:relative;
    z-index:1000;
    box-shadow:var(--shadow);
}
.sidebar.collapsed{width:var(--sidebar-mini-width);}

/* Sidebar header */
.sidebar .sidebar-header{
    display:flex;
    align-items:center;
    padding:25px 20px;
    gap:15px;
    border-bottom:1px solid rgba(255,255,255,0.1);
}
.sidebar .sidebar-header i{color:var(--secondary); font-size:1.8rem; min-width:30px;}
.sidebar .sidebar-header h3{
    font-family:'Raleway',sans-serif;
    font-weight:800;
    font-size:1.4rem;
    white-space: nowrap;
    transition:0.3s;
}
.sidebar.collapsed .sidebar-header h3{opacity:0; pointer-events:none; transform:translateX(-20px);}

/* Sidebar menu */
.sidebar-nav{flex:1; padding:20px 15px; overflow-y:auto; overflow-x:hidden;}
.sidebar-nav::-webkit-scrollbar{width:0px;}
.sidebar ul li{margin-bottom:8px;}
.sidebar ul li a{
    display:flex; align-items:center; padding:12px 15px; color:rgba(255,255,255,0.8);
    font-weight:500; border-radius:var(--radius); transition:all 0.3s ease; gap:15px;
}
.sidebar ul li a i{font-size:1.2rem; min-width:25px; text-align:center;}
.sidebar ul li a:hover{background:rgba(255,255,255,0.1);}
.sidebar ul li a.active{background:var(--secondary); color:#fff; box-shadow:0 4px 15px rgba(15,185,177,0.3);}
.sidebar.collapsed ul li a span{display:none;}

/* Logout button */
.logout{padding:20px; border-top:1px solid rgba(255,255,255,0.1);}
.logout a{
    display:flex; align-items:center; justify-content:center;
    padding:12px; color:#ff6b6b; font-weight:600; border:1px solid #ff6b6b;
    border-radius:var(--radius); transition:.3s; gap:10px; text-decoration:none; white-space: nowrap;
}
.logout a:hover{background:#ff6b6b; color:#fff;}
.sidebar.collapsed .logout a span{display:none;}
.sidebar.collapsed .logout a{border:none; font-size:1.3rem;}

/* ===== MAIN CONTENT ===== */
.main{
    flex:1;
    overflow-y:auto;
    padding:30px;
    position:relative;
    background:var(--light);
}
.toggle-btn{
    position:sticky; top:0; z-index:100;
    width:42px; height:42px;
    background:var(--secondary);
    border:none; border-radius:50%; cursor:pointer;
    display:flex; align-items:center; justify-content:center;
    margin-bottom:20px; box-shadow:0 4px 10px rgba(0,0,0,0.1);
}
.line{height:2px; width:20px; background:#fff; display:block; margin:4px 0; transition:.4s ease;}
.toggle-btn.active .line1{transform:rotate(45deg) translate(4px,5px);}
.toggle-btn.active .line2{opacity:0;}
.toggle-btn.active .line3{transform:rotate(-45deg) translate(4px,-5px);}

/* Responsive */
@media(max-width:768px){
    .sidebar{position:fixed; left:-100%; height:100%;}
    .sidebar.open{left:0; width:var(--sidebar-width) !important;}
    .main{padding:20px;}
}
</style>
</head>
<body>

<div class="dashboard-wrapper">
    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h3><i class="fas fa-crown" style="margin-right:8px;"></i>Parent Portal</h3>
        </div>
        <nav class="sidebar-nav">
            <ul>
               <li><a href="/parent/home" class="active"><i class="fas fa-home"></i><span>Dashboard</span></a></li>
<li><a href="/parent/child/list"><i class="fas fa-child"></i><span>Child Details</span></a></li>
<li><a href="/parent/vaccination/dates"><i class="fas fa-calendar-check"></i><span>Vaccination Dates</span></a></li>
<li><a href="/parent/book/hospital"><i class="fas fa-hospital"></i><span>Book Hospital</span></a></li>
<li><a href="/parent/vaccination/report"><i class="fas fa-file-medical-alt"></i><span>Vaccination Report</span></a></li>
<li><a href="/parent/request/hospital"><i class="fas fa-envelope-open-text"></i><span>Request Hospital</span></a></li>
<li><a href="/parent/profile"><i class="fas fa-user"></i><span>My Profile</span></a></li>

              
            </ul>
        </nav>
        <div class="logout">
            <a href="/parent/logout"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">
        <button class="toggle-btn" id="toggleBtn">
            <div class="lines">
                <span class="line line1"></span>
                <span class="line line2"></span>
                <span class="line line3"></span>
            </div>
        </button>

        <div class="admin-content">
            @yield("parent")
           
        </div>
    </main>
</div>

<script>
const toggleBtn = document.getElementById("toggleBtn");
const sidebar = document.getElementById("sidebar");

toggleBtn.addEventListener("click", () => {
    toggleBtn.classList.toggle("active");
    if(window.innerWidth <= 768){
        sidebar.classList.toggle("open");
    } else {
        sidebar.classList.toggle("collapsed");
    }
});
</script>

</body>
</html>
