<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>{{ $purchaseOrder->po_no }} - Purchase Order</title>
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
            font-size: 20px;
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
        <h1>Purchase Order</h1>
        <h3>PO Number: {{ $purchaseOrder->po_no }}</h3>

        <div class="section">
            <h3>Purchase Order Details</h3>
            <table>
                <tr>
                    <th>Raw Material</th>
                    <td>{{ $purchaseOrder->rawMaterial->name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Supplier</th>
                    <td>{{ $purchaseOrder->supplier->name_with_type ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Unit</th>
                    <td>{{ $purchaseOrder->unit->name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Ordered Quantity</th>
                    <td>{{ $purchaseOrder->ordered_quantity }} {{ $purchaseOrder->unit->name ?? '' }}</td>
                </tr>
                <tr>
                    <th>Rate Per Unit</th>
                    <td>PKR {{ number_format($purchaseOrder->rate_per_unit, 2) }} Per
                        {{ $purchaseOrder->unit->name ?? '' }}</td>
                </tr>
                <tr>
                    <th>Total Amount</th>
                    <td>PKR {{ number_format($purchaseOrder->total_amount, 2) }}</td>
                </tr>
            </table>
        </div>

        <div class="section">
            <h3>Additional Information</h3>
            <table>
                <tr>
                    <th>Invoice Ref</th>
                    <td>{{ $purchaseOrder->invoice_ref ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Expected Delivery Date</th>
                    <td>{{ $purchaseOrder->expected_delivery_date ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>{{ ucfirst($purchaseOrder->status) }}</td>
                </tr>
                <tr>
                    <th>Remarks</th>
                    <td>{{ $purchaseOrder->remarks ?? '-' }}</td>
                </tr>
            </table>
        </div>

        <div class="section small">
            <p>Generated on: {{ now()->format('m/d/Y H:i') }}</p>
        </div>
    </div>
</body>

</html>
