@php
    $receipt = $twistingReceipt;
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>{{ $receipt->receipt_no }} - Twisting Receipt</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 90%;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ddd;
        }

        h1,
        h2,
        h3 {
            margin: 0;
            padding-bottom: 10px;
        }

        h1 {
            font-size: 22px;
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }

        .section {
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            padding: 8px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: #f3f3f3;
        }

        .total {
            font-weight: bold;
        }

        .small {
            font-size: 11px;
            color: #555;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Twisting Receipt</h1>
        <h3>Receipt Number: {{ $receipt->receipt_no }}</h3>

        <div class="section">
            <h3>Job Details</h3>
            <table>
                <tr>
                    <th>Twisting Job ID</th>
                    <td>{{ $receipt->twisting_job_id ?? 'N/A' }}</td>
                </tr>
            </table>
        </div>

        <div class="section">
            <h3>Quantities</h3>
            <table>
                <tr>
                    <th>Quantity Processed</th>
                    <td>{{ $receipt->quantity_processed }}</td>
                </tr>
                <tr>
                    <th>Quantity Spoiled</th>
                    <td>{{ $receipt->quantity_spoiled }}</td>
                </tr>
                <tr>
                    <th>Quantity Consumed</th>
                    <td>{{ $receipt->quantity_consumed }}</td>
                </tr>
            </table>
        </div>

        <div class="section">
            <h3>Financials & Remarks</h3>
            <table>
                <tr>
                    <th>Service Charges</th>
                    <td>PKR {{ number_format($receipt->service_charges, 2) }}</td>
                </tr>
                <tr>
                    <th>Remarks</th>
                    <td>{{ $receipt->remarks ?? '-' }}</td>
                </tr>
            </table>
        </div>

        <div class="section small">
            <p>Generated on: {{ now()->format('m/d/Y H:i') }}</p>
        </div>
    </div>
</body>

</html>
