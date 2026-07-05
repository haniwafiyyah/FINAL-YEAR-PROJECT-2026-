<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Revenue Report</title>

    <style>

        body{
            font-family: DejaVu Sans, sans-serif;
            font-size:12px;
            color:#333;
        }

        h1{
            text-align:center;
            color:#c5a059;
        }

        h2{
            margin-top:30px;
            color:#c5a059;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:15px;
        }

        table th,
        table td{
            border:1px solid #ccc;
            padding:8px;
            text-align:left;
        }

        table th{
            background:#c5a059;
            color:white;
        }

        .kpi{
            margin-top:20px;
        }

        .kpi p{
            margin:6px 0;
        }

    </style>

</head>

<body>

<h1>The RuMa Hotel</h1>

<h2>Revenue Analytics Report</h2>

<p>
    Generated:
    {{ now()->format('d M Y H:i') }}
</p>

<div class="kpi">

    <p><strong>Total Revenue:</strong>
        RM {{ number_format($totalRevenue,2) }}
    </p>

    <p><strong>Paid Revenue:</strong>
        RM {{ number_format($paidRevenue,2) }}
    </p>

    <p><strong>Pending Revenue:</strong>
        RM {{ number_format($pendingRevenue,2) }}
    </p>

    <p><strong>Total Invoices:</strong>
        {{ $totalInvoices }}
    </p>

    <p><strong>Total Services:</strong>
        {{ $totalServices }}
    </p>

</div>

<h2>Room Revenue</h2>

<table>

    <thead>

    <tr>

        <th>Room</th>

        <th>Paid</th>

        <th>Pending</th>

        <th>Total</th>

    </tr>

    </thead>

    <tbody>

    @foreach($roomBreakdown as $room)

    <tr>

        <td>{{ $room->room_category }}</td>

        <td>RM {{ number_format($room->paid,2) }}</td>

        <td>RM {{ number_format($room->pending,2) }}</td>

        <td>RM {{ number_format($room->total,2) }}</td>

    </tr>

    @endforeach

    </tbody>

</table>

<h2>Service Revenue</h2>

<table>

    <thead>

    <tr>

        <th>Category</th>

        <th>Paid</th>

        <th>Pending</th>

        <th>Total</th>

    </tr>

    </thead>

    <tbody>

    @foreach($serviceBreakdown as $service)

    <tr>

        <td>{{ $service->category_name }}</td>

        <td>RM {{ number_format($service->paid,2) }}</td>

        <td>RM {{ number_format($service->pending,2) }}</td>

        <td>RM {{ number_format($service->total,2) }}</td>

    </tr>

    @endforeach

    </tbody>

</table>

</body>
</html>