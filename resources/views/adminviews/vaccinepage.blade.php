@extends("layouts.adminlayout")

@section("admin")

<div class="main-card">
    <!-- HEADER -->
    <div class="card-header">
        <h2>Manage Vaccines</h2>
       
    </div>

    <!-- TABLE -->
    <div class="table-wrapper">
        <table class="vaccine-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Vaccine Name</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($vaccinemodel as $items )
                    
                <tr>
                    <td>{{ $items->vaccine_id }}</td>
                    <td>{{ $items->name }}</td>
                    <td>{{ $items->desc }}</td>
                    <td>
                        <span class="status active">{{ $items->status}}</span>
                    </td>
                    <td class="actions">
                        <button class="btn edit"><i class="fas fa-edit"></i></button>
                        <a href="/delete/admin/vaccine/{{ $items->vaccine_id }}"><button class="btn delete"><i class="fas fa-trash"></i></button></a>
                    </td>
                </tr>
                @endforeach

            </tbody>
        </table>
    </div>
</div>

<style>
/* ===== CARD ===== */
.main-card{
    background:#fff;
    padding:25px;
    border-radius:18px;
    box-shadow:0 15px 35px rgba(0,0,0,.1);
    font-family:'Poppins',sans-serif;
}

/* HEADER */
.card-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}
.card-header h2{
    font-size:22px;
    font-weight:700;
    color:#0a2540;
}
.add-btn{
    background:linear-gradient(135deg,#0fb9b1,#38efc3);
    color:#fff;
    border:none;
    padding:10px 18px;
    border-radius:12px;
    font-weight:600;
    cursor:pointer;
    display:flex;
    gap:8px;
}
.add-btn:hover{
    opacity:.9;
}

/* TABLE */
.table-wrapper{
    overflow-x:auto;
}
.vaccine-table{
    width:100%;
    border-collapse:collapse;
}
.vaccine-table thead{
    background:linear-gradient(135deg,#0a2540,#0fb9b1);
    color:#fff;
}
.vaccine-table th,
.vaccine-table td{
    padding:14px;
    text-align:left;
}
.vaccine-table tbody tr{
    border-bottom:1px solid #eee;
}
.vaccine-table tbody tr:hover{
    background:#f9fefe;
}

/* STATUS */
.status{
    padding:5px 14px;
    border-radius:20px;
    font-size:13px;
    font-weight:600;
}
.status.active{
    background:rgba(29,209,161,.15);
    color:#1dd1a1;
}
.status.inactive{
    background:rgba(255,107,107,.15);
    color:#ff6b6b;
}

/* ACTION BUTTONS */
.actions{
    display:flex;
    gap:10px;
}
.btn{
    border:none;
    padding:8px 10px;
    border-radius:10px;
    cursor:pointer;
    font-size:14px;
}
.btn.edit{
    background:rgba(15,185,177,.15);
    color:#0fb9b1;
}
.btn.delete{
    background:rgba(255,107,107,.15);
    color:#ff6b6b;
}
.btn:hover{
    transform:translateY(-2px);
}
</style>

@endsection
