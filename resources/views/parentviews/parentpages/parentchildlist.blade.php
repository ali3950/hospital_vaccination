@extends("layouts.parentlayout")
@section("parent")

<style>
/* ===== CHILD DETAILS ===== */
.child-header{
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    color:#fff;
    padding:25px;
    border-radius:18px;
    box-shadow:var(--shadow);
    margin-bottom:25px;
}
.child-header h2{
    font-family:'Raleway',sans-serif;
    font-weight:800;
    font-size:1.9rem;
}
.child-header p{
    opacity:.9;
    margin-top:6px;
}

/* CARD */
.child-card{
    background:#fff;
    border-radius:18px;
    padding:25px;
    box-shadow:0 15px 40px rgba(0,0,0,.08);
}

/* ADD BUTTON */
.add-child-btn{
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    color:#fff;
    border:none;
    padding:10px 22px;
    border-radius:30px;
    font-weight:600;
    transition:.3s;
}
.add-child-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(15,185,177,.4);
}

/* TABLE */
.child-table{
    width:100%;
    border-collapse:separate;
    border-spacing:0 12px;
    margin-top:20px;
}
.child-table thead th{
    text-align:left;
    padding:10px;
    color:#555;
    font-weight:600;
}
.child-table tbody tr{
    background:#f9fbfd;
    border-radius:14px;
    transition:.3s;
}
.child-table tbody tr:hover{
    background:#eefaf9;
    transform:scale(1.01);
}
.child-table td{
    padding:14px 10px;
    font-weight:500;
}
.child-table td:first-child{
    border-radius:14px 0 0 14px;
}
.child-table td:last-child{
    border-radius:0 14px 14px 0;
}

/* STATUS */
.badge{
    padding:6px 14px;
    border-radius:20px;
    font-size:.85rem;
    font-weight:600;
}
.badge.done{background:#dffaf1;color:#0a8f6a;}
.badge.pending{background:#fff2d6;color:#c27c00;}

/* ACTIONS */
.action-btn{
    border:none;
    padding:8px 12px;
    border-radius:50%;
    cursor:pointer;
    transition:.3s;
}
.edit{background:#e3f2fd;color:#1565c0;}
.delete{background:#fdecea;color:#c62828;}
.action-btn:hover{
    transform:scale(1.15);
}
</style>

<!-- HEADER -->
<div class="child-header">
    <h2><i class="fas fa-child"></i> Child Details</h2>
    <p>Manage your child vaccination records</p>
</div>

<!-- CARD -->
<div class="child-card">
    <div style="display:flex;justify-content:space-between;align-items:center;">
        <h3 style="font-weight:700;">Registered Children</h3>
        <a href="/parent/child/add">
            <button style="cursor: pointer" class="add-child-btn">
                <i  class="fas fa-plus"></i> Add Child
            </button>
        </a>
    </div>

    <!-- TABLE -->
    <table class="child-table">
        <thead>
            <tr>
                <th>Child Name</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Last Vaccine</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>

            <!-- SAMPLE ROW -->
            @foreach ($childmodel as $items )
                
            <tr>
                <td>{{ $items->name }}</td>
                <td>{{ $items->dob }}</td>
                <td>{{ $items->gender }}</td>
                <td>Polio</td>
                <td><span class="badge done">{{ $items->status }}</span></td>
                <td>
                    <a href="#"><button class="action-btn edit"><i class="fas fa-edit"></i></button></a>
                    <a href="/delete/child/{{ $items->child_id }}"><button class="action-btn delete"><i class="fas fa-trash"></i></button></a>
                </td>
            </tr>
            @endforeach

           

        </tbody>
    </table>
</div>

@endsection
