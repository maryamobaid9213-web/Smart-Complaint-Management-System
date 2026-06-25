@php
    $ticket = $complaint->ticket_number ?? ('#' . $complaint->complaint_id);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff resolved complaint</title>
</head>
<body style="margin:0;padding:24px;background:#f1f5f9;font-family:Arial,Helvetica,sans-serif;color:#0f172a;">
    <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="max-width:600px;margin:0 auto;background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;">
        <tr>
            <td style="background:#1e3a8a;padding:16px 20px;color:#ffffff;">
                <h1 style="margin:0;font-size:20px;line-height:1.35;font-weight:700;">Complaint Hub</h1>
                <p style="margin:4px 0 0;font-size:13px;opacity:0.9;">Resolved by staff</p>
            </td>
        </tr>
        <tr>
            <td style="padding:20px;">
                <p style="margin:0 0 14px;font-size:15px;line-height:1.6;">A staff member has marked a complaint as resolved. The details are below.</p>

                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border:1px solid #e2e8f0;border-radius:10px;overflow:hidden;">
                    <tr>
                        <td style="width:36%;padding:10px 12px;background:#f8fafc;border-bottom:1px solid #e2e8f0;font-size:13px;font-weight:700;color:#334155;">Complaint ID</td>
                        <td style="padding:10px 12px;border-bottom:1px solid #e2e8f0;font-size:13px;color:#0f172a;">{{ $complaint->complaint_id }}</td>
                    </tr>
                    <tr>
                        <td style="padding:10px 12px;background:#f8fafc;border-bottom:1px solid #e2e8f0;font-size:13px;font-weight:700;color:#334155;">Ticket Number</td>
                        <td style="padding:10px 12px;border-bottom:1px solid #e2e8f0;font-size:13px;color:#0f172a;">{{ $ticket }}</td>
                    </tr>
                    <tr>
                        <td style="padding:10px 12px;background:#f8fafc;border-bottom:1px solid #e2e8f0;font-size:13px;font-weight:700;color:#334155;">Resolved by</td>
                        <td style="padding:10px 12px;border-bottom:1px solid #e2e8f0;font-size:13px;color:#0f172a;">{{ $staff->name ?? $staff->email }}</td>
                    </tr>
                    <tr>
                        <td style="padding:10px 12px;background:#f8fafc;border-bottom:1px solid #e2e8f0;font-size:13px;font-weight:700;color:#334155;">Title</td>
                        <td style="padding:10px 12px;border-bottom:1px solid #e2e8f0;font-size:13px;color:#0f172a;">{{ $complaint->title }}</td>
                    </tr>
                    <tr>
                        <td style="padding:10px 12px;background:#f8fafc;font-size:13px;font-weight:700;color:#334155;">Summary</td>
                        <td style="padding:10px 12px;font-size:13px;color:#0f172a;line-height:1.6;">{{ $complaint->resolution ?? 'No resolution details were provided.' }}</td>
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
