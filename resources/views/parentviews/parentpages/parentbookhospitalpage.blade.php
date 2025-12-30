@extends("layouts.parentlayout")

@section("parent")
<div class="main-card" style="background:#fff; border-radius:14px; padding:25px; box-shadow:0 10px 25px rgba(0,0,0,0.1); max-width:600px; margin:50px auto;">

    <h2 style="font-family:'Raleway',sans-serif; font-weight:700; color:#0a2540; text-align:center; margin-bottom:25px;">Book Hospital Appointment</h2>

    <form action="/parent/book/confirm/" method="POST">
        @csrf

        <!-- Hospital Name readonly -->
        <div style="margin-bottom:20px;">
            <label style="font-weight:600; display:block; margin-bottom:6px;">Hospital Name</label>
            <input name="name" type="text" value="{{ $hospitalmodel->name }}" readonly style="width:100%; padding:12px; border-radius:12px; border:1px solid #ddd; font-size:.95rem; background:#f1f1f1;">
        </div>

        <!-- Select Child -->
        <div style="margin-bottom:20px;">
            <label style="font-weight:600; display:block; margin-bottom:6px;">Select Child</label>
            <select name="child" required style="width:100%; padding:12px; border-radius:12px; border:1px solid #ddd; font-size:.95rem;">
                <option value="">-- Select Child --</option>
                <option value="Ali Khan">Ali Khan</option>
                <option value="Sara Khan">Sara Khan</option>
                <option value="Ahmed Ali">Ahmed Ali</option>
            </select>
        </div>

        <!-- Select Vaccine -->
        <div style="margin-bottom:20px;">
            <label style="font-weight:600; display:block; margin-bottom:6px;">Vaccine</label>
            <select name="vaccine" required style="width:100%; padding:12px; border-radius:12px; border:1px solid #ddd; font-size:.95rem;">
                <option value="">-- Select Vaccine --</option>
                <option value="polio">Polio</option>
                <option value="hepatitis">Hepatitis B</option>
                <option value="Dtp">DTP</option>
                <option value="MMR">MMR</option>
            </select>
        </div>

        <!-- Booking Date -->
        <div style="margin-bottom:20px;">
            <label style="font-weight:600; display:block; margin-bottom:6px;">Booking Date</label>
            <input type="date" name="booking_date" required style="width:100%; padding:12px; border-radius:12px; border:1px solid #ddd; font-size:.95rem;">
        </div>

        <!-- Notes -->
        <div style="margin-bottom:20px;">
            <label style="font-weight:600; display:block; margin-bottom:6px;">Notes</label>
            <textarea name="notes" placeholder="Additional information" style="width:100%; padding:12px; border-radius:12px; border:1px solid #ddd; font-size:.95rem; resize:none;"></textarea>
        </div>

        <!-- Submit Button -->
        <button type="submit" style="width:100%; padding:14px; border:none; border-radius:30px; background:linear-gradient(135deg,#0fb9b1,#38efc3); color:#fff; font-weight:700; cursor:pointer; transition:.3s; font-size:1rem;">Book Appointment</button>

    </form>
</div>
@endsection
