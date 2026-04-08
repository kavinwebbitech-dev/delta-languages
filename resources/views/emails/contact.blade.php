<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Contact Message</title>
</head>

<body style="margin:0; padding:0; background-color:#f4f6f8; font-family:Arial, sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f6f8; padding:20px;">
        <tr>
            <td align="center">

                <!-- Main Container -->
                <table width="600" cellpadding="0" cellspacing="0"
                    style="background:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

                    <!-- Header -->
                    <tr>
                        <td style="background:#001E40; padding:20px; text-align:center; color:#ffffff;">
                            <h2 style="margin:0;">New Contact Message</h2>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:20px;">

                            <table width="100%" cellpadding="10" cellspacing="0" style="border-collapse:collapse;">

                                <tr style="background:#f9f9f9;">
                                    <td style="font-weight:bold; width:150px;">Name</td>
                                    <td>{{ $data['name'] }}</td>
                                </tr>

                                <tr>
                                    <td style="font-weight:bold;">Email</td>
                                    <td>{{ $data['email'] }}</td>
                                </tr>

                                @if (!empty($data['phone']))
                                    <tr>
                                        <td style="font-weight:bold;">Phone</td>
                                        <td>{{ $data['phone'] }}</td>
                                    </tr>
                                @endif

                                @if (!empty($data['subject']))
                                    <tr>
                                        <td style="font-weight:bold;">Subject</td>
                                        <td>{{ $data['subject'] }}</td>
                                    </tr>
                                @endif

                                <tr style="background:#f9f9f9;">
                                    <td style="font-weight:bold; vertical-align:top;">Message</td>
                                    <td style="line-height:1.6;">
                                        {{ $data['message'] }}
                                    </td>
                                </tr>

                            </table>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background:#f1f1f1; padding:15px; text-align:center; font-size:12px; color:#777;">
                            © {{ date('Y') }} Delta CNC Global. All rights reserved.
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>

</html>
