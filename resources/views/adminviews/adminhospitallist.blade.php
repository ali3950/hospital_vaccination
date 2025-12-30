@extends("layouts.adminlayout")
@section("admin")
@extends("layouts.adminlayout")
@section("admin")
<!-- MANAGE PATIENTS -->
<div class="patients-page">

  <div class="page-header">
    <h2>Manage Patients</h2>
    <button onclick="history.back()">Back</button>
  </div>

  <!-- STATS -->
  <div class="stats">
    <div class="card c1">
      <h3 id="total">{{ $totalhospitals }}</h3>
      <p>Total Hospital</p>
    </div>
    <div class="card c2">
      <h3 id="active">{{ $approvedhospitals }}</h3>
      <p>Approved Hospital</p>
    </div>
    <div class="card c3">
      <h3 id="male">{{ $pendinghospitals }}</h3>
      <p>Pending Hospital</p>
    </div>
    <div class="card c4">
      <h3 id="female">{{ $rejectedhospitals }}</h3>
      <p>Rejected Hospital</p>
    </div>
  </div>

  <!-- FILTER -->
  <form action="/filter/hospital" class="filter-box" method="post">
    @csrf 
    <input name="name" type="text" id="search" placeholder="Search patient">
    
    <select name="status" id="status">
      <option value="">All Status</option>
      <option value="pending">Pending</option>
      <option value="approved">Approved</option>
      <option value="rejected">rejected</option>
    </select>
    <button onclick="filterPatients()">Filter</button>
  </form>

  <!-- TABLE -->
  <!-- TABLE -->
<div class="table-box">
  <table>
    <thead>
      <tr>
        <th>Hospitan Name</th>
        <th>Email</th>
        <th>Number</th>
        <th>Status</th>
        <th>Registered</th>
        <th>Actions</th> <!-- NEW -->
      </tr>
    </thead>
    
    <tbody id="patientTable">
        @foreach ($hospitalmodel as $items )
            
        <tr>
          <td>{{ $items->name}}</td>
          <td>{{ $items->email }}</td>
          <td>{{ $items->number }}</td>
          <td>{{ $items->created_at }}</td>
          <td><span class="badge active">{{ $items->status }}</span></td>
  
          <!-- ACTION BUTTONS -->
          <td class="action-btns">
            <form action="/hospital/approve/{{ $items->hospital_id }}" method="post" style="display:inline;">
              @csrf
             <a href="/approve?status='approved'"> <button class="btn approve">Approve</button></a>
            </form>
  
            <form action="/hospital/reject/{{ $items->hospital_id }}" method="post" style="display:inline;">
              @csrf
              <button class="btn reject">Reject</button>
            </form>
          </td>
        </tr>
        @endforeach
    </tbody>
  </table>
</div>


</div>

<style>
/* ===== PAGE ===== */
.action-btns{
  display:flex;
  gap:10px;
}

.btn{
  padding:6px 14px;
  border:none;
  border-radius:8px;
  font-size:13px;
  font-weight:600;
  cursor:pointer;
}

.btn.approve{
  background:#1dd1a1;
  color:#fff;
}

.btn.reject{
  background:#ff6b6b;
  color:#fff;
}

.patients-page{
  font-family:Poppins,sans-serif;
  color:#0a2540;
}

/* HEADER */
.page-header{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:25px;
}
.page-header button{
  background:#0fb9b1;
  color:#fff;
  border:none;
  padding:10px 18px;
  border-radius:10px;
  cursor:pointer;
  font-weight:600;
}

/* STATS */
.stats{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
  gap:20px;
  margin-bottom:30px;
}
.card{
  padding:22px;
  border-radius:14px;
  color:#fff;
  box-shadow:0 10px 25px rgba(0,0,0,0.15);
}
.card h3{font-size:32px;margin-bottom:5px;}
.c1{background:linear-gradient(135deg,#0fb9b1,#38efc3);}
.c2{background:linear-gradient(135deg,#ff6b6b,#ff9f43);}
.c3{background:linear-gradient(135deg,#54a0ff,#5f27cd);}
.c4{background:linear-gradient(135deg,#1dd1a1,#10ac84);}

/* FILTER */
.filter-box{
  background:#fff;
  padding:20px;
  border-radius:14px;
  box-shadow:0 8px 20px rgba(0,0,0,0.08);
  display:grid;
  grid-template-columns:1fr 1fr 1fr auto;
  gap:15px;
  margin-bottom:30px;
}
.filter-box input,
.filter-box select{
  padding:10px;
  border-radius:10px;
  border:1px solid #ccc;
}
.filter-box button{
  background:#0fb9b1;
  border:none;
  color:#fff;
  padding:10px 20px;
  border-radius:10px;
  font-weight:600;
  cursor:pointer;
}

/* TABLE */
.table-box{
  background:#fff;
  border-radius:14px;
  box-shadow:0 8px 20px rgba(0,0,0,0.08);
  overflow:hidden;
}
table{
  width:100%;
  border-collapse:collapse;
}
th,td{
  padding:14px;
  text-align:left;
}
th{
  background:#f4f8fb;
}
.badge{
  padding:6px 14px;
  border-radius:20px;
  font-size:13px;
  font-weight:600;
}
.badge.active{
  background:rgba(15,185,177,0.15);
  color:#0fb9b1;
}
.badge.inactive{
  background:rgba(255,107,107,0.15);
  color:#ff6b6b;
}
.empty{
  text-align:center;
  color:#777;
}
</style>

<script>

</script>

@endsection

@endsection