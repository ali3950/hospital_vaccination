@extends("layouts.adminlayout")

@section("admin")
<style>
.main-content{
    flex-grow:1;
    padding:0px 30px;
    background: var(--light);
    transition:.3s;
    font-family:Poppins,sans-serif;
}

.content-header{
    font-size:1.8rem;
    color: var(--primary);
    margin-bottom:20px;
}

/* STATS CARDS */
.stats-cards-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
    margin-bottom:30px;
}
.stat-card{
    background:#fff;
    border-radius:var(--radius);
    padding:20px;
    box-shadow:var(--shadow);
    display:flex;
    align-items:center;
    justify-content:space-between;
    transition:.3s;
}
.stat-card:hover{transform:translateY(-4px);}
.card-icon{
    font-size:2rem;
    color:#fff;
    padding:15px;
    border-radius:50%;
}
.pink-gradient{background:linear-gradient(135deg,var(--secondary),#f06292);}
.teal-gradient{background:linear-gradient(135deg,var(--secondary),#4db6ac);}
.green-gradient{background:linear-gradient(135deg,#66bb6a,#81c784);}
.card-data h3{font-family:'Raleway',sans-serif;font-size:1.8rem;font-weight:800;}
.card-data span{font-size:0.9rem;font-weight:500;opacity:.8;}

/* QUICK ACTIONS */
.section-box{
    background:#fff;
    padding:25px;
    border-radius:var(--radius);
    box-shadow:var(--shadow);
    margin-bottom:30px;
}
.section-box h3 i{margin-right:8px;color:var(--secondary);}
.action-buttons-grid{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:15px;
}
.action-btn{
    display:block;
    text-align:center;
    padding:12px;
    background:#f4f8fb;
    border:1px solid var(--secondary);
    border-radius:var(--radius);
    color:var(--secondary);
    font-weight:600;
    text-decoration:none;
    transition:.3s;
}
.action-btn:hover{
    background:var(--secondary);
    color:#fff;
}

/* SYSTEM OVERVIEW */
.overview-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:15px;
    text-align:center;
}
.overview-item{
    background:#fff;
    padding:15px;
    border-radius:var(--radius);
    box-shadow:var(--shadow);
}
.overview-item .count{
    font-family:'Raleway',sans-serif;
    font-size:2rem;
    font-weight:800;
    display:block;
    margin-bottom:5px;
    color:var(--primary);
}
.overview-item .label{
    font-size:0.9rem;
    color:#555;
    font-weight:500;
}

/* RECENT ACTIVITY */
.activity-content{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    gap:20px;
    flex-wrap:wrap;
}
.no-activity-placeholder{
    background:#f4f8fb;
    border:1px solid #ddd;
    border-radius:var(--radius);
    padding:20px;
    text-align:center;
    color:#555;
    flex-grow:1;
}
.no-activity-placeholder i{
    font-size:1.8rem;
    margin-bottom:10px;
    color:var(--secondary);
}
.no-activity-placeholder p{font-weight:600;}
.view-all-btn{
    background:var(--secondary);
    color:#fff;
    padding:8px 15px;
    border-radius:var(--radius);
    text-decoration:none;
    transition:.3s;
}
.view-all-btn:hover{opacity:.85;}

/* SYSTEM HEALTH */
.system-health-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
    text-align:center;
}
.health-item-card{
    padding:15px;
    background:#fff;
    border-radius:var(--radius);
    box-shadow:var(--shadow);
    transition:.3s;
}
.health-item-card i{font-size:2rem;margin-bottom:5px;color:var(--secondary);}
.health-item-card p.status-text{font-weight:600;color:var(--primary);}

/* RESPONSIVE */
@media(max-width:1000px){
    .stats-cards-grid{grid-template-columns:1fr 1fr;}
    .overview-grid{grid-template-columns:repeat(2,1fr);}
    .system-health-grid{grid-template-columns:repeat(2,1fr);}
}
@media(max-width:600px){
    .stats-cards-grid,.overview-grid,.system-health-grid{grid-template-columns:1fr;}
    .action-buttons-grid{grid-template-columns:1fr;}
    .activity-content{flex-direction:column;}
    .view-all-btn{width:100%;margin-top:15px;}
}
</style>

<main class="main-content" id="main-content">
    <h2 class="content-header">Welcome to Admin Dashboard {{ session("user.email") }}</h2>

    <!-- STATS CARDS -->
    <div class="stats-cards-grid">
        <div class="stat-card pink-gradient">
            <i class="fas fa-users card-icon"></i>
            <div class="card-data">
                <h3>{{ $parentmodel }}</h3>
                <span>Total Patients</span>
            </div>
        </div>

        <div class="stat-card teal-gradient">
            <i class="fas fa-hospital card-icon"></i>
            <div class="card-data">
                <h3>{{ $hospitalmodel }}</h3>
                <span>Hospitals</span>
            </div>
        </div>

        <div class="stat-card green-gradient">
            <i class="fas fa-calendar-check card-icon"></i>
            <div class="card-data">
                <h3>{{ $bookedvaccine }}</h3>
                <span>Bookings</span>
            </div>
        </div>
    </div>

    <!-- QUICK ACTIONS -->
    <div class="section-box quick-actions-box">
        <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
        <div class="action-buttons-grid">
            <a href="/admin/parent/list" class="action-btn">Manage Patient</a>
            <a href="/admin/hospital/list" class="action-btn">Manage Hospital</a>
            <a href="#" class="action-btn">View Reports</a>
            <a href="/admin/bookings" class="action-btn">Manage Bookings</a>
        </div>
    </div>

    <!-- SYSTEM OVERVIEW -->
    <div class="section-box system-overview-box">
        <h3><i class="fas fa-desktop"></i> System Overview</h3>
        <div class="overview-grid">
            <div class="overview-item">
                <span class="count">2877</span>
                <span class="label">Complete</span>
            </div>
            <div class="overview-item">
                <span class="count">780</span>
                <span class="label">Pending Approval</span>
            </div>
            <div class="overview-item">
                <span class="count">920</span>
                <span class="label">Pending</span>
            </div>
            <div class="overview-item">
                <span class="count">150</span>
                <span class="label">Active Vaccines</span>
            </div>
        </div>
    </div>

    <!-- RECENT ACTIVITY -->
    <div class="section-box recent-activity-box">
        <h3><i class="fas fa-history"></i> Recent Activity</h3>
        <div class="activity-content">
            <div class="no-activity-placeholder">
                <i class="fas fa-info-circle"></i>
                <p>No recent activity</p>
                <small>All system activities and logs will appear here for review.</small>
            </div>
            <a href="#" class="view-all-btn">View All</a>
        </div>
    </div>

    <!-- SYSTEM HEALTH -->
    <div class="section-box system-health-box">
        <h3><i class="fas fa-heartbeat"></i> System Health</h3>
        <div class="system-health-grid">
            <div class="health-item-card status-ok">
                <i class="fas fa-cogs"></i>
                <p class="status-text">System OK</p>
            </div>
            <div class="health-item-card status-ok">
                <i class="fas fa-check-circle"></i>
                <p class="status-text">Healthy</p>
            </div>
            <div class="health-item-card status-health-p">
                <i class="fas fa-sync-alt"></i>
                <p class="status-text">Updating</p>
            </div>
            <div class="health-item-card status-error">
                <i class="fas fa-exclamation-triangle"></i>
                <p class="status-text">Error</p>
            </div>
        </div>
    </div>
</main>


@endsection
