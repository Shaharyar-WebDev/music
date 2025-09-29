<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>{{ $grn->grn_no }} - Goods Received Note</title>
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
        <h1>Goods Received Note (GRN)</h1>
        <h3>GRN Number: {{ $grn->grn_no }}</h3>

        <div class="section">
            <h3>GRN Details</h3>
            <table>
                <tr>
                    <th>Purchase Order</th>
                    <td>{{ $grn->purchaseOrder->po_no ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Supplier</th>
                    <td>{{ $grn->supplier->name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Raw Material</th>
                    <td>{{ $grn->rawMaterial->name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Brand</th>
                    <td>{{ $grn->brand->name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Unit</th>
                    <td>{{ $grn->unit->name ?? 'N/A' }}</td>
                </tr>
            </table>
        </div>

        <div class="section">
            <h3>Quantities</h3>
            <table>
                <tr>
                    <th>Expected Quantity</th>
                    <td>{{ $grn->expected_quantity }} {{ $grn->unit->name ?? '' }}</td>
                </tr>
                <tr>
                    <th>Verified Quantity</th>
                    <td>{{ $grn->verified_quantity }} {{ $grn->unit->name ?? '' }}</td>
                </tr>
                <tr>
                    <th>Wastage Quantity</th>
                    <td>{{ $grn->wastage_qty }} {{ $grn->unit->name ?? '' }}</td>
                </tr>
                <tr>
                    <th>Shortage Quantity</th>
                    <td>{{ $grn->shortage_qty }} {{ $grn->unit->name ?? '' }}</td>
                </tr>
            </table>
        </div>

        <div class="section">
            <h3>Other Information</h3>
            <table>
                <tr>
                    <th>Expected Date</th>
                    <td>{{ $grn->purchaseOrder?->expected_delivery_date ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Received Date</th>
                    <td>{{ $grn->received_date ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Invoice Reference</th>
                    <td>{{ $grn->invoice_ref ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>{{ ucfirst($grn->status) }}</td>
                </tr>
                <tr>
                    <th>Remarks</th>
                    <td>{{ $grn->remarks ?? '-' }}</td>
                </tr>
            </table>
        </div>

        <div class="section small">
            <p>Generated on: {{ now()->format('m/d/Y H:i') }}</p>
        </div>
    </div>
</body>

</html>
