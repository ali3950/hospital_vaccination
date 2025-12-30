@extends("layouts.parentlayout")

@section("parent")

<style>
/* ===== REPORT HEADER ===== */
.report-header{
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    color:#fff;
    padding:25px;
    border-radius:18px;
    box-shadow:var(--shadow);
    margin-bottom:25px;
}
.report-header h2{
    font-family:'Raleway',sans-serif;
    font-weight:800;
    font-size:1.9rem;
}
.report-header p{
    opacity:.9;
    margin-top:6px;
}

/* FILTER BAR */
.report-filter{
    background:#fff;
    padding:20px;
    border-radius:18px;
    box-shadow:0 15px 40px rgba(0,0,0,.08);
    display:grid;
    grid-template-columns:1fr 1fr 1fr auto;
    gap:15px;
    margin-bottom:30px;
}
.report-filter select{
    padding:12px;
    border-radius:12px;
    border:1px solid #ddd;
    font-size:.95rem;
}
.report-filter select:focus{
    outline:none;
    border-color:var(--secondary);
    box-shadow:0 0 0 3px rgba(15,185,177,.2);
}
.filter-btn{
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    color:#fff;
    border:none;
    border-radius:30px;
    padding:12px 24px;
    font-weight:600;
    cursor:pointer;
    transition:.3s;
}
.filter-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(15,185,177,.4);
}

/* TABLE CARD */
.table-card{
    background:#fff;
    padding:25px;
    border-radius:20px;
    box-shadow:0 20px 50px rgba(0,0,0,.1);
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
}
thead{
    background:var(--primary);
    color:#fff;
}
th,td{
    padding:14px;
    text-align:left;
    font-size:.95rem;
}
tbody tr{
    transition:.3s;
}
tbody tr:hover{
    background:#f4f8fb;
}

/* STATUS BADGES */
.status{
    padding:6px 14px;
    border-radius:20px;
    font-size:.8rem;
    font-weight:700;
}
.completed{background:#e6f6ee;color:#198754;}
.pending{background:#fff3cd;color:#856404;}
.cancelled{background:#fdecea;color:#c62828;}

/* VIEW BTN */
.view-btn{
    padding:6px 14px;
    border-radius:20px;
    border:none;
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    color:#fff;
    font-size:.8rem;
    font-weight:600;
    cursor:pointer;
    transition:.3s;
}
.view-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 20px rgba(15,185,177,.4);
}

/* RESPONSIVE */
@media(max-width:768px){
    .report-filter{
        grid-template-columns:1fr;
    }
    table,thead,tbody,tr,td,th{
        font-size:.85rem;
    }
}
</style>

<!-- HEADER -->
<div class="report-header">
    <h2><i class="fas fa-file-medical-alt"></i> Vaccination Report</h2>
    <p>Track completed and pending vaccinations of your child</p>
</div>

<!-- FILTER -->
<div class="report-filter">
    <select>
        <option value="">Select Child</option>
        <option>Ali Khan</option>
        <option>Ayesha Khan</option>
    </select>
    <select>
        <option value="">Select Vaccine</option>
        <option>Polio</option>
        <option>BCG</option>
        <option>Hepatitis B</option>
    </select>
    <select>
        <option value="">Status</option>
        <option>Completed</option>
        <option>Pending</option>
    </select>
    <button class="filter-btn">Filter</button>
</div>

<!-- REPORT TABLE -->
<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>Child Name</th>
                <th>Vaccine</th>
                <th>Hospital</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
           @foreach ($bookvaccine as $items )
               
           <tr>
               <td> {{ $items->name }}</td>
               <td>{{ $items->vaccine }}</td>
               <td>{{ $items->hospital }}</td>
               <td>{{ $items->booking_date }}</td>
               <td><span class="status pending">{{ $items->status }}</span></td>
           </tr>
           @endforeach
        </tbody>
    </table>
</div>

@endsection
