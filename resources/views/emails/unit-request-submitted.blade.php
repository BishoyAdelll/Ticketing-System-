<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            line-height: 1.6;
            background-color: #f4f6f8;
            padding: 20px;
        }

        .container {
            max-width: 650px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            overflow: hidden;
        }

        .header {
            background-color: #1e40af;
            color: #ffffff;
            padding: 16px 24px;
        }

        .header h2 {
            margin: 0;
            font-size: 18px;
        }

        .content {
            padding: 24px;
        }

        .notes-box {
            background-color: #f8fafc;
            border-left: 4px solid #2563eb;
            padding: 14px;
            margin: 16px 0;
            border-radius: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 14px;
        }

        td.label {
            font-weight: bold;
            width: 35%;
            color: #475569;
        }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            background: #dbeafe;
            color: #1e40af;
            border-radius: 12px;
            font-weight: bold;
            font-size: 12px;
        }

        .sla-badge {
            display: inline-block;
            padding: 4px 10px;
            background: #fef3c7;
            color: #92400e;
            border-radius: 12px;
            font-weight: bold;
            font-size: 12px;
        }

        .footer {
            background-color: #f9fafb;
            padding: 14px 24px;
            font-size: 12px;
            color: #64748b;
        }
    </style>
</head>

<body>
    @php
        $units = is_array($unitRequest->item_ids)
            ? implode(', ', $unitRequest->item_ids)
            : ($unitRequest->item_id ?? 'N/A');
    @endphp

    <div class="container">
        <div class="header">
            <h2>New Unit Request Submitted</h2>
        </div>

        <div class="content">
            {{-- <p>
                Hello <strong>{{ $unitRequest->department?->name ?? 'Team' }}</strong>,<br>
                A new unit request has been registered and assigned to your department for action.
            </p> --}}

            {{-- <table>
                <tr>
                    <td class="label">Request Number:</td>
                    <td><strong>{{ $unitRequest->request_number }}</strong></td>
                </tr>
                <tr>
                    <td class="label">Status:</td>
                    <td><span class="badge">{{ $unitRequest->status ?? 'Pending' }}</span></td>
                </tr>
                <tr>
                    <td class="label">Company (Data Area):</td>
                    <td>{{ $unitRequest->data_area_id ?? '—' }}</td>
                </tr>
                <tr>
                    <td class="label">Client Code:</td>
                    <td>{{ $unitRequest->order_account }}</td>
                </tr>
                <tr>
                    <td class="label">Client Name:</td>
                    <td>{{ $unitRequest->client_name ?? '—' }}</td>
                </tr>
                <tr>
                    <td class="label">Unit(s):</td>
                    <td><strong>{{ $units }}</strong></td>
                </tr>
                <tr>
                    <td class="label">Total Contract Value:</td>
                    <td>{{ number_format((float) $unitRequest->contract_value, 2) }}</td>
                </tr>
                <tr>
                    <td class="label">Category / Type / Source:</td>
                    <td>
                        {{ $unitRequest->category?->name ?? '—' }} /
                        {{ $unitRequest->requestType?->name ?? '—' }} /
                        {{ $unitRequest->source?->name ?? '—' }}
                    </td>
                </tr>
                <tr>
                    <td class="label">Assigned To:</td>
                    <td>{{ $unitRequest->assignee?->name ?? '—' }}</td>
                </tr>
                <tr>
                    <td class="label">Request Date:</td>
                    <td>{{ $unitRequest->request_date ? $unitRequest->request_date->format('d-m-Y') : '—' }}</td>
                </tr>
                @if($unitRequest->due_date)
                    <tr>
                        <td class="label">SLA Due Date:</td>
                        <td><span class="sla-badge">{{ $unitRequest->due_date->format('d-m-Y') }}</span></td>
                    </tr>
                @endif
            </table> --}}

            @if($unitRequest->notes)
                <div class="notes-box">
                    <strong>Request Notes:</strong>
                    <div style="margin-top: 8px;">{!! $unitRequest->notes !!}</div>
                </div>
            @endif
        </div>

        <div class="footer">
            Best Regards,<br>
            Real Estate Requests System
            @if(!empty($unitRequest->attachments))
                <br><em>* {{ count($unitRequest->attachments) }} attachment(s) included with this email.</em>
            @endif
        </div>
    </div>
</body>

</html>