<!DOCTYPE html>
<html>
<head>
    <title>Plant Inventory Report</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; }
        .footer { margin-top: 30px; text-align: right; font-size: 12px; color: #555; }
    </style>
</head>
<body>
    <h2>Plant Nursery Inventory Report</h2>
    <p>Generated on: {{ date('F j, Y, g:i a') }}</p>
    
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Category</th>
                <th>Unit Price (₱)</th>
                <th>Stock Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($plants as $plant)
            <tr>
                <td>{{ $plant->name }}</td>
                <td>{{ ucfirst($plant->category) }}</td>
                <td>₱{{ number_format($plant->unit_price, 2) }}</td>
                <td>{{ ucfirst($plant->stock_status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Total Plants Listed: {{ count($plants) }}
    </div>
</body>
</html>