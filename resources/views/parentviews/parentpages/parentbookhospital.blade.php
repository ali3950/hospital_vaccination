@extends("layouts.parentlayout")

@section("parent")

<style>
/* ===== BOOK HOSPITAL ===== */
.book-header{
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    color:#fff;
    padding:25px;
    border-radius:18px;
    box-shadow:var(--shadow);
    margin-bottom:25px;
}
.book-header h2{
    font-family:'Raleway',sans-serif;
    font-weight:800;
    font-size:1.9rem;
}
.book-header p{
    opacity:.9;
    margin-top:6px;
}

/* FILTER BAR */
.filter-bar{
    background:#fff;
    padding:20px;
    border-radius:18px;
    box-shadow:0 15px 40px rgba(0,0,0,.08);
    display:grid;
    grid-template-columns:1.5fr 1fr 1fr auto;
    gap:15px;
    margin-bottom:30px;
}
.filter-bar input,
.filter-bar select{
    padding:12px;
    border-radius:12px;
    border:1px solid #ddd;
    font-size:.95rem;
}
.filter-bar input:focus,
.filter-bar select:focus{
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

/* HOSPITAL GRID */
.hospital-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:25px;
}

/* CARD */
.hospital-card{
    background:#fff;
    padding:22px;
    border-radius:20px;
    box-shadow:0 15px 40px rgba(0,0,0,.08);
    transition:.35s;
}
.hospital-card:hover{
    transform:translateY(-6px);
    box-shadow:0 25px 60px rgba(0,0,0,.15);
}
.hospital-card h3{
    font-weight:700;
    font-size:1.2rem;
}
.hospital-card p{
    font-size:.9rem;
    margin:6px 0;
    color:#555;
}
.hospital-card i{
    color:var(--secondary);
    margin-right:6px;
}

/* BADGES */
.badge{
    display:inline-block;
    padding:6px 14px;
    border-radius:18px;
    font-size:.8rem;
    font-weight:600;
    margin-top:10px;
}
.available{background:#e6f6ee;color:#198754;}
.full{background:#fdecea;color:#c62828;}

/* BOOK BTN */
.book-btn{
    width:100%;
    margin-top:18px;
    padding:10px;
    border:none;
    border-radius:30px;
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    color:#fff;
    font-weight:700;
    cursor:pointer;
    transition:.3s;
}
.book-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(15,185,177,.4);
}
</style>

<!-- HEADER -->
<div class="book-header">
    <h2><i class="fas fa-hospital"></i> Book Hospital</h2>
    <p>Select a hospital and schedule vaccination for your child</p>
</div>

<!-- FILTER BAR -->
<div class="filter-bar">
    <input type="text" placeholder="Search hospital name">
    <select>
        <option value="">Select City</option>
        <option>Karachi</option>
        <option>Lahore</option>
        <option>Islamabad</option>
    </select>
    <select>
        <option value="">Select Vaccine</option>
        <option>Polio</option>
        <option>BCG</option>
        <option>Hepatitis B</option>
    </select>
    <button class="filter-btn">Search</button>
</div>

<!-- HOSPITAL LIST -->
<div class="hospital-grid">
@foreach ($hospitalmodel as $items )
    
<form action="/parent/book/page/{{ $items->hospital_id }}" method="get"  class="hospital-card">
    <h3>{{ $items->name }}</h3>
    <p><i class="fas fa-map-marker-alt"></i> {{ $items->city }}</p>
    <p><i class="fas fa-syringe"></i> {{ $items->address }}</p>
    <span class="badge available">{{ $items->status }}</span>
    <a href="/parent/book/confirm">
        <button class="book-btn">Book Appointment</button>
    </a>
</form>
@endforeach

</div>

@endsection
