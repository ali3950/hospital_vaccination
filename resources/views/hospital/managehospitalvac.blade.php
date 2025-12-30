@extends("layouts.hospitallayout")
@section("hospital")
<div class="card" style="background:#fff; border-radius:14px; box-shadow:0 15px 40px rgba(0,0,0,0.1); padding:30px;">
    <h2 style="font-family:'Raleway',sans-serif; font-size:24px; margin-bottom:25px; color:#0a2540;">Manage Vaccines</h2>

    <!-- Add Vaccine Form -->
    <form style="margin-bottom:40px;">
        <div style="display:flex; flex-wrap:wrap; gap:20px;">
            <div style="flex:1; min-width:200px;">
                <label style="font-weight:600; margin-bottom:5px; display:block;">Vaccine Name</label>
                <input type="text" placeholder="Enter vaccine name" style="width:100%; padding:10px 12px; border-radius:12px; border:1px solid #ddd;">
            </div>
            <div style="flex:1; min-width:200px;">
                <label style="font-weight:600; margin-bottom:5px; display:block;">Description</label>
                <input type="text" placeholder="Description (optional)" style="width:100%; padding:10px 12px; border-radius:12px; border:1px solid #ddd;">
            </div>
            <div style="flex:1; min-width:150px;">
                <label style="font-weight:600; margin-bottom:5px; display:block;">Status</label>
                <select style="width:100%; padding:10px 12px; border-radius:12px; border:1px solid #ddd;">
                    <option>Available</option>
                    <option>Unavailable</option>
                </select>
            </div>
        </div>
        <button type="button" style="margin-top:20px; padding:12px 25px; border:none; border-radius:12px; background:linear-gradient(135deg,#0a2540,#0fb9b1); color:#fff; font-weight:600; cursor:pointer;">
         <a href="/add/vaccine">   <i class="fas fa-plus"></i> Add Vaccine</a>
        </button>
    </form>

    <!-- Existing Vaccines Table -->
    <table style="width:100%; border-collapse:collapse; font-family:'Poppins',sans-serif;">
        <thead>
            <tr style="background:#0fb9b1; color:#fff; text-align:left;">
                <th style="padding:12px 15px; border-radius:12px 0 0 12px;">Vaccine Name</th>
                <th style="padding:12px 15px;">Description</th>
                <th style="padding:12px 15px;">Status</th>
                <th style="padding:12px 15px; border-radius:0 12px 12px 0;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($vaccinemodel as $items )
                
            <tr style="border-bottom:1px solid #eee;">
                <td style="padding:12px 15px;">{{ $items->name }}</td>
                <td style="padding:12px 15px;">{{ $items->desc }}</td>
                <td style="padding:12px 15px;"><span style="background:#fee2e2; color:#b91c1c; padding:5px 12px; border-radius:12px;">{{ $items->status }}</span></td>
                <td style="padding:12px 15px;">
                    <button style="padding:6px 12px; background:#0a2540; color:#fff; border-radius:8px; margin-right:5px;">Edit</button>
                    <a href="/delete/vaccine/{{ $items->vaccine_id }}"><button style="cursor:pointer;padding:6px 12px; background:#ff4d4f; color:#fff; border-radius:8px;">Delete</button></a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection