@extends("layouts.parentlayout")
@section("parent")
@section("parent")

<style>
/* ===== VACCINATION DATES ===== */
.vaccine-header{
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    color:#fff;
    padding:25px;
    border-radius:18px;
    box-shadow:var(--shadow);
    margin-bottom:25px;
}
.vaccine-header h2{
    font-family:'Raleway',sans-serif;
    font-weight:800;
    font-size:1.9rem;
}
.vaccine-header p{
    opacity:.9;
    margin-top:6px;
}

/* CARD */
.vaccine-card{
    background:#fff;
    border-radius:18px;
    padding:25px;
    box-shadow:0 15px 40px rgba(0,0,0,.08);
}

/* TABLE */
.vaccine-table{
    width:100%;
    border-collapse:separate;
    border-spacing:0 12px;
    margin-top:15px;
}
.vaccine-table th{
    text-align:left;
    padding:10px;
    color:#555;
    font-weight:600;
}
.vaccine-table tbody tr{
    background:#f9fbfd;
    border-radius:14px;
    transition:.3s;
}
.vaccine-table tbody tr:hover{
    background:#eefaf9;
    transform:scale(1.01);
}
.vaccine-table td{
    padding:14px 10px;
    font-weight:500;
}
.vaccine-table td:first-child{
    border-radius:14px 0 0 14px;
}
.vaccine-table td:last-child{
    border-radius:0 14px 14px 0;
}

/* BADGES */
.status{
    padding:6px 16px;
    border-radius:20px;
    font-size:.85rem;
    font-weight:600;
}
.upcoming{background:#e3f8f6;color:#0b8f88;}
.completed{background:#e6f6ee;color:#198754;}
.missed{background:#fdecea;color:#c62828;}

/* CHILD TAG */
.child-tag{
    background:#edf3ff;
    color:#1e40af;
    padding:5px 12px;
    border-radius:16px;
    font-size:.8rem;
    font-weight:600;
}

/* ACTION */
.book-btn{
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    color:#fff;
    border:none;
    padding:8px 18px;
    border-radius:20px;
    font-size:.85rem;
    font-weight:600;
    transition:.3s;
}
.book-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(15,185,177,.4);
}
</style>

<!-- HEADER -->
<div class="vaccine-header">
    <h2><i class="fas fa-calendar-check"></i> Vaccination Schedule</h2>
    <p>Track upcoming and completed vaccination dates</p>
</div>

<!-- CARD -->
<div class="vaccine-card">
    <h3 style="font-weight:700;">Vaccination Timeline</h3>

    <table class="vaccine-table">
        <thead>
            <tr>
                <th>Child</th>
                <th>Vaccine Name</th>
                <th>Scheduled Date</th>
                <th>Hospital</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>

            <!-- UPCOMING -->
      
         
            @foreach ($bookvaccine as $items )
            
            <tr>
                <td><span class="child-tag"> {{ $items->name }}</span></td>
                <td>{{ $items->vaccine }}</td>
                <td>{{ $items->booking_date }}</td>
                <td>{{ $items->hospital }}</td>
                <td><span class="status completed">{{ $items->status }}</span></td>
            </tr>
            @endforeach

            

        </tbody>
    </table>
</div>

@endsection

@endsection