@php
    $status = strtolower((string) ($complaint->status ?? 'pending'));
    $statusLabel = match ($status) {
        'pending' => 'Pending',
        'in_progress' => 'In progress',
        'resolved' => 'Resolved',
        'closed' => 'Closed',
        default => ucfirst(str_replace('_', ' ', $status)),
    };
    $statusStyles = [
        'pending' => 'background:#fef3c7;color:#92400e;',
        'in_progress' => 'background:#dbeafe;color:#1e3a8a;',
        'resolved' => 'background:#dcfce7;color:#166534;',
        'closed' => 'background:#e2e8f0;color:#334155;',
    ];
    $badgeStyle = $statusStyles[$status] ?? 'background:#e2e8f0;color:#334155;';
    $viewUrl = url('/track');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaint status update</title>
</head>
<body style="margin:0;padding:24px;background:#f1f5f9;font-family:Arial,Helvetica,sans-serif;color:#0f172a;">
    <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="max-width:600px;margin:0 auto;background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;">
        <tr>
            <td style="background:#1e3a8a;padding:16px 20px;color:#ffffff;">
                <h1 style="margin:0;font-size:20px;line-height:1.35;font-weight:700;">Complaint Hub</h1>
                <p style="margin:4px 0 0;font-size:13px;opacity:0.9;">Status update</p>
            </td>
        </tr>
        <tr>
            <td style="padding:20px;">
                <p style="margin:0 0 14px;font-size:15px;line-height:1.6;">Your complaint status changed. Details are below.</p>

                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border:1px solid #e2e8f0;border-radius:10px;overflow:hidden;">
                    <tr>
                        <td style="width:36%;padding:10px 12px;background:#f8fafc;border-bottom:1px solid #e2e8f0;font-size:13px;font-weight:700;color:#334155;">Complaint ID</td>
                        <td style="padding:10px 12px;border-bottom:1px solid #e2e8f0;font-size:13px;color:#0f172a;">{{ $complaint->complaint_id }}</td>
                    </tr>
                    <tr>
                        <td style="padding:10px 12px;background:#f8fafc;border-bottom:1px solid #e2e8f0;font-size:13px;font-weight:700;color:#334155;">Ticket Number</td>
                        <td style="padding:10px 12px;border-bottom:1px solid #e2e8f0;font-size:13px;color:#0f172a;">{{ $complaint->ticket_number ?? ('#' . $complaint->complaint_id) }}</td>
                    </tr>
                    <tr>
                        <td style="padding:10px 12px;background:#f8fafc;border-bottom:1px solid #e2e8f0;font-size:13px;font-weight:700;color:#334155;">Title</td>
                        <td style="padding:10px 12px;border-bottom:1px solid #e2e8f0;font-size:13px;color:#0f172a;">{{ $complaint->title }}</td>
                    </tr>
                    <tr>
                        <td style="padding:10px 12px;background:#f8fafc;border-bottom:1px solid #e2e8f0;font-size:13px;font-weight:700;color:#334155;vertical-align:top;">Description</td>
                        <td style="padding:10px 12px;border-bottom:1px solid #e2e8f0;font-size:13px;color:#0f172a;line-height:1.6;">{{ $complaint->description }}</td>
                    </tr>
                    <tr>
                        <td style="padding:10px 12px;background:#f8fafc;border-bottom:1px solid #e2e8f0;font-size:13px;font-weight:700;color:#334155;">Status</td>
                        <td style="padding:10px 12px;border-bottom:1px solid #e2e8f0;font-size:13px;color:#0f172a;">
                            <span style="display:inline-block;padding:4px 10px;border-radius:999px;font-size:12px;font-weight:700;{{ $badgeStyle }}">{{ $statusLabel }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:10px 12px;background:#f8fafc;font-size:13px;font-weight:700;color:#334155;">Staff contact</td>
                        <td style="padding:10px 12px;font-size:13px;color:#0f172a;">{{ optional($complaint->assignedUser)->name ?? 'Not assigned yet' }}</td>
                    </tr>
                </table>

                <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin-top:16px;">
                    <tr>
                        <td>
                            <a href="{{ $viewUrl }}" style="display:inline-block;background:#1e3a8a;color:#ffffff;text-decoration:none;font-size:13px;font-weight:700;padding:10px 16px;border-radius:8px;">View complaint</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td style="padding:14px 20px;background:#f8fafc;border-top:1px solid #e2e8f0;color:#64748b;font-size:12px;line-height:1.5;">
                This email was sent automatically by Complaint Hub.
            </td>
        </tr>
    </table>
</body>
</html>

