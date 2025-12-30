@extends("layouts.parentlayout")

@section("parent")

<style>
/* ===== HEADER ===== */
.form-header{
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    color:#fff;
    padding:20px 25px;
    border-radius:18px;
    margin-bottom:25px;
    box-shadow:var(--shadow);
}
.form-header h2{
    font-family:'Raleway',sans-serif;
    font-weight:800;
    font-size:1.8rem;
}
.form-header p{
    opacity:.9;
    margin-top:5px;
    font-size:.95rem;
}

/* ===== FORM CARD ===== */
.form-card{
    background:#fff;
    padding:25px 30px;
    border-radius:20px;
    box-shadow:0 20px 50px rgba(0,0,0,.1);
    max-width:900px;
}

/* FORM GRID */
.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

/* LABEL & INPUT */
.form-card label{
    display:block;
    margin-bottom:6px;
    font-weight:600;
    font-size:.95rem;
}
.form-card input,
.form-card select,
.form-card textarea{
    width:100%;
    padding:12px;
    border-radius:12px;
    border:1px solid #ddd;
    font-size:.95rem;
    transition:.3s;
}
.form-card input:focus,
.form-card select:focus,
.form-card textarea:focus{
    outline:none;
    border-color:var(--secondary);
    box-shadow:0 0 0 3px rgba(15,185,177,.2);
}

/* FULL WIDTH ELEMENT */
.full{
    grid-column:1 / -1;
}

/* SUBMIT BUTTON */
.submit-btn{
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
.submit-btn:hover{
    transform:translateY(-3px);
    box-shadow:0 15px 35px rgba(15,185,177,.45);
}

/* RESPONSIVE */
@media(max-width:768px){
    .form-grid{
        grid-template-columns:1fr;
    }
}
</style>

<!-- HEADER -->
<div class="form-header">
    <h2><i class="fas fa-child"></i> Add Child</h2>
    <p>Fill in the details of your child for vaccination tracking</p>
</div>

<!-- FORM CARD -->
<div class="form-card">
    <form action="/parent/child/store" method="POST">
        @csrf
        <div class="form-grid">
            <div>
                <label>Child Name</label>
                <input type="text" name="name" placeholder="Enter child's full name" required>
            </div>

            <div>
                <label>Date of Birth</label>
                <input type="date" name="dob" required>
            </div>

            <div>
                <label>Gender</label>
                <select name="gender" required>
                    <option value="">Select Gender</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <div>
                <label>Blood Group</label>
                <select name="bloodgroup">
                    <option value="">Select Blood Group</option>
                    <option value="A+">A+</option>
                    <option value="A-">A-</option>
                    <option value="B+">B+</option>
                    <option value="B-">B-</option>
                    <option value="O+">O+</option>
                    <option value="O-">O-</option>
                    <option value="AB+">AB+</option>
                    <option value="AB-">AB-</option>
                </select>
            </div>

            <div class="full">
                <label>Allergies / Notes</label>
                <textarea name="notes" rows="4" placeholder="Any allergies or special notes"></textarea>
            </div>

            <div class="full">
                <button class="submit-btn"><i class="fas fa-plus"></i> Add Child</button>
            </div>
        </div>
    </form>
</div>

@endsection
