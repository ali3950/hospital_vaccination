@extends("layouts.adminlayout")

@extends("layouts.adminlayout")

@section("admin")
<div class="main-card" style="background:#fff; border-radius:14px; padding:25px; box-shadow:0 10px 25px rgba(0,0,0,0.1);">

    <h2 style="font-family:'Raleway',sans-serif; font-weight:700; color:#0a2540; margin-bottom:25px;">Booked Appointments</h2>

    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; font-family:'Poppins',sans-serif;">
            <thead>
                <tr style="background:linear-gradient(135deg,#0a2540,#0fb9b1); color:#fff; text-align:left;">
                    <th style="padding:12px; border-radius:6px 0 0 6px;">Child Name</th>
                    <th style="padding:12px;">Vaccine</th>
                    <th style="padding:12px;">Hospital</th>
                    <th style="padding:12px;">Booking Date</th>
                    <th style="padding:12px;">Notes</th>
                    <th style="padding:12px; border-radius:0 6px 6px 0;">Status</th>
                </tr>
            </thead>
            <tbody>
               @foreach ( $vaccinemodel as $items )
                   
               <tr style="border-bottom:1px solid #eee;">
                   <td style="padding:12px;"> {{ $items->child  }}</td>
                   <td style="padding:12px;">{{ $items->vaccine }}</td>
                   <td style="padding:12px;">{{ $items->name }}  </td>
                   <td style="padding:12px;">{{ $items->booking_date }}</td>
                   <td style="padding:12px;">{{ $items->notes }}</td>
                   <td style="padding:12px;">
                       <span style="padding:4px 12px; background:#ffecb3; color:#ff9800; border-radius:6px; font-weight:600;">{{ $items->status }}</span>
                   </td>
               </tr>
               @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection
