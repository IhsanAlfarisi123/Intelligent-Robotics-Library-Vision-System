<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
body {
    font-family: DejaVu Sans;
    font-size: 11px;
    color: #333;
}

h2 {
    text-align: center;
    margin-bottom: 2px;
}

.subtitle {
    text-align: center;
    font-size: 12px;
    margin-bottom: 10px;
}

/* SUMMARY */
.summary {
    margin-bottom: 15px;
    padding: 8px;
    background: #f4f6f8;
    border: 1px solid #ddd;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    border: 1px solid #ccc;
    padding: 6px;
    text-align: left;
}

th {
    background: #2c3e50;
    color: #fff;
    font-size: 11px;
}

/* Zebra row */
tbody tr:nth-child(even) {
    background: #f9f9f9;
}

/* Status color */
.status-found {
    color: green;
    font-weight: bold;
}

.status-notfound {
    color: red;
    font-weight: bold;
}

/* Footer */
.footer {
    margin-top: 12px;
    font-size: 10px;
    text-align: right;
    border-top: 1px solid #ccc;
    padding-top: 5px;
}
</style>
</head>

<body>

<h2>IRLVS</h2>
<div class="subtitle">Intelligent Robotic Library Vision System</div>
<div class="subtitle"><strong>Scan Monitoring Report</strong></div>

<div class="summary">
<strong>Total:</strong> {{ $summary['total'] }} |
<strong>Found:</strong> {{ $summary['found'] }} |
<strong>Not Found:</strong> {{ $summary['not_found'] }}
</div>

<table>
<thead>
<tr>
<th>No</th>
<th>ISBN</th>
<th>Title</th>
<th>Source</th>
<th>Status</th>
<th>Confidence</th>
<th>Scan Time</th>
</tr>
</thead>
<tbody>

@foreach($logs as $i => $log)
<tr>
<td>{{ $i + 1 }}</td>
<td>{{ $log->isbn }}</td>
<td>{{ $log->title }}</td>
<td>{{ strtoupper($log->source) }}</td>

<td class="{{ $log->status == 'found' ? 'status-found' : 'status-notfound' }}">
    {{ strtoupper($log->status) }}
</td>

<td>{{ number_format($log->confidence, 2) }}</td>
<td>{{ \Carbon\Carbon::parse($log->created_at)->format('Y-m-d H:i') }}</td>
</tr>
@endforeach

</tbody>
</table>

<div class="footer">
Generated at: {{ \Carbon\Carbon::parse($summary['generated_at'])->format('Y-m-d H:i:s') }}
</div>

</body>
</html>