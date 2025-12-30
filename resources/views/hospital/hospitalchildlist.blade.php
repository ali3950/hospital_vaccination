@extends("layouts.hospitallayout")

@section("hospital")
<div class="hospital-child-list">
    <h2 style="margin-bottom:20px; color:#0a2540;">Registered Children</h2>
    
    <table style="width:100%; border-collapse:collapse; background:#fff; box-shadow:0 5px 15px rgba(0,0,0,0.1); border-radius:10px; overflow:hidden;">
        <thead style="background:linear-gradient(135deg,#0a2540,#0fb9b1); color:#fff; text-align:left;">
            <tr>
                <th style="padding:12px;">#</th>
                <th style="padding:12px;">Child Name</th>
                <th style="padding:12px;">Date of Birth</th>
                <th style="padding:12px;">Parent Name</th>
                <th style="padding:12px;">Last Vaccination</th>
                <th style="padding:12px;">Status</th>
                <th style="padding:12px;">Action</th>
            </tr>
        </thead>
        <!-- Example row -->
        <tbody>
            @foreach ($childmodel as $items )
                
            <tr style="border-bottom:1px solid #eee;">
                <td style="padding:12px;">{{ $items->id }}</td>
                <td style="padding:12px;">{{ $items->child }}</td>
                <td style="padding:12px;">{{ $items->booking_date }}</td>
                <td style="padding:12px;">{{ $items->parent_name }}</td>
                <td style="padding:12px;">BCG</td>
                <td style="padding:12px;">
                    <span style="background:#ffb300; color:#fff; padding:4px 10px; border-radius:6px;">{{ $items->status }}</span>
                </td>
                <td style="padding:12px; display:flex; gap:8px;">
                    <form action="/complete/child/  {{ $items->id }}" method="post">
                        @csrf
                    <button style="background:#0fb9b1; color:#fff; padding:6px 12px; border-radius:6px; border:none; cursor:pointer;">
                        Complete
                    </button>
                    </form>
                    <button style="background:#ff6b6b; color:#fff; padding:6px 12px; border-radius:6px; border:none; cursor:pointer;">
                        Pending
                    </button>
                </td>
            </tr>
            @endforeach
            <!-- Add more rows as needed -->
        </tbody>
    </table>
</div>

@endsection
