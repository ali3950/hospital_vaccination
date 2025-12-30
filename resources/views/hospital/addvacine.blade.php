@extends("layouts.hospitallayout")
@section("hospital")
<div style="background:#fff; padding:30px; border-radius:14px; box-shadow:0 15px 40px rgba(0,0,0,0.1); max-width:700px; margin:auto;">
    <h2 style="font-family:'Raleway',sans-serif; font-size:24px; color:#0a2540; margin-bottom:25px;">Add New Vaccine</h2>

    <form action="/store/vaccine" method="POST">
        @csrf
        <div style="display:flex; flex-direction:column; gap:20px;">
            <!-- Vaccine Name -->
            <div>
                <label style="font-weight:600; margin-bottom:5px; display:block;">Vaccine Name *</label>
                <input name="name" type="text" placeholder="Enter vaccine name" style="width:100%; padding:12px 15px; border-radius:12px; border:1px solid #ddd; font-size:14px;">
            </div>

            <!-- Description -->
            <div>
                <label style="font-weight:600; margin-bottom:5px; display:block;">Description</label>
                <input name="desc" type="text" placeholder="Optional description" style="width:100%; padding:12px 15px; border-radius:12px; border:1px solid #ddd; font-size:14px;">
            </div>

            <!-- Status -->
            <div>
                <label style="font-weight:600; margin-bottom:5px; display:block;">Status *</label>
                <select name="status" style="width:100%; padding:12px 15px; border-radius:12px; border:1px solid #ddd; font-size:14px;">
                    <option value="available">Available</option>
                    <option value="unavailable">Unavailable</option>
                </select>
            </div>

            <!-- Submit Button -->
            <button type="submit" style="padding:12px 25px; border:none; border-radius:12px; background:linear-gradient(135deg,#0a2540,#0fb9b1); color:#fff; font-weight:600; cursor:pointer; font-size:15px;">
                <i class="fas fa-plus" style="margin-right:8px;"></i> Add Vaccine
            </button>
        </div>
    </form>
</div>

@endsection