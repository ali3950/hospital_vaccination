@extends("layouts.parentlayout")

@section("parent")

<style>
/* ===== PAGE HEADER ===== */
.req-header{
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    color:#fff;
    padding:25px;
    border-radius:18px;
    box-shadow:var(--shadow);
    margin-bottom:25px;
}
.req-header h2{
    font-family:'Raleway',sans-serif;
    font-weight:800;
    font-size:1.9rem;
}
.req-header p{
    opacity:.9;
    margin-top:6px;
}

/* ===== REQUEST FORM CARD ===== */
.req-card{
    background:#fff;
    padding:30px;
    border-radius:20px;
    box-shadow:0 20px 50px rgba(0,0,0,.1);
    max-width:900px;
}

/* GRID */
.req-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

/* INPUTS */
.req-card label{
    font-weight:600;
    margin-bottom:6px;
    display:block;
    font-size:.95rem;
}
.req-card input,
.req-card select,
.req-card textarea{
    width:100%;
    padding:13px;
    border-radius:12px;
    border:1px solid #ddd;
    font-size:.95rem;
    transition:.3s;
}
.req-card input:focus,
.req-card select:focus,
.req-card textarea:focus{
    outline:none;
    border-color:var(--secondary);
    box-shadow:0 0 0 3px rgba(15,185,177,.2);
}

/* FULL WIDTH */
.full{
    grid-column:1 / -1;
}

/* BUTTON */
.req-btn{
    margin-top:15px;
    padding:14px;
    border:none;
    border-radius:40px;
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    color:#fff;
    font-size:1rem;
    font-weight:700;
    cursor:pointer;
    transition:.35s;
}
.req-btn:hover{
    transform:translateY(-3px);
    box-shadow:0 15px 35px rgba(15,185,177,.45);
}

/* ===== REQUEST HISTORY ===== */
.history{
    margin-top:35px;
}
.history h3{
    font-family:'Raleway',sans-serif;
    font-weight:800;
    margin-bottom:15px;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    background:#fff;
    border-radius:16px;
    overflow:hidden;
    box-shadow:0 15px 40px rgba(0,0,0,.1);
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

/* STATUS */
.status{
    padding:6px 14px;
    border-radius:20px;
    font-size:.8rem;
    font-weight:700;
}
.pending{background:#fff3cd;color:#856404;}
.approved{background:#e6f6ee;color:#198754;}
.rejected{background:#fdecea;color:#c62828;}

/* RESPONSIVE */
@media(max-width:768px){
    .req-grid{
        grid-template-columns:1fr;
    }
}
</style>

<!-- HEADER -->
<div class="req-header">
    <h2><i class="fas fa-hospital"></i> Request Hospital</h2>
    <p>Send vaccination appointment request to hospital</p>
</div>

<!-- REQUEST FORM -->
<div class="req-card">
    <form action="/store/booke/vaccine" method="post">
        @csrf
        <div class="req-grid">
            <div>
                <label>Select Child</label>
                <select name="name">
                    <option value="">Choose Child</option>
                    <option>Ali Khan</option>
                    <option>Ayesha Khan</option>
                </select>
            </div>

            <div>
                <label>Select Hospital</label>
                <select name="hospital">
                    <option value="">Choose Hospital</option>
                    <option>City Care Hospital</option>
                    <option>MedCare Hospital</option>
                </select>
            </div>

            <div>
                <label>Vaccine Type</label>
                <select name="vaccine">
                    <option value="">Select Vaccine</option>
                    <option>Polio</option>
                    <option>BCG</option>
                    <option>Hepatitis B</option>
                </select>
            </div>

            <div>
                <label>Preferred Date</label>
                <input name="booking_date" type="date">
            </div>

            <div class="full">
                <label>Additional Notes</label>
                <textarea name="notes" rows="4" placeholder="Any special instruction..."></textarea>
            </div>

            <div class="full">
                <button class="req-btn">Send Request</button>
            </div>
        </div>
    </form>
</div>

<!-- REQUEST HISTORY -->
<div class="history">
    <h3>Request History</h3>

    <table>
        <thead>
            <tr>
                <th>Child</th>
                <th>Hospital</th>
                <th>Vaccine</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Ali Khan</td>
                <td>City Care Hospital</td>
                <td>Polio</td>
                <td>15 Aug 2025</td>
                <td><span class="status approved">Approved</span></td>
            </tr>
            <tr>
                <td>Ayesha Khan</td>
                <td>MedCare Hospital</td>
                <td>BCG</td>
                <td>02 Sep 2025</td>
                <td><span class="status pending">Pending</span></td>
            </tr>
        </tbody>
    </table>
</div>

@endsection
