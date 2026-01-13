
<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Update</title>
</head>
<body style="margin:0; padding:0; background-color:#f3f4f6; font-family:Arial, Helvetica, sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td align="center" style="padding:40px 0;">
            <table width="600" cellpadding="0" cellspacing="0"
                   style="background:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 4px 10px rgba(0,0,0,0.05);">

```
            <!-- Header -->
            <tr>
                <td style="background:#f59e0b; padding:24px; text-align:center;">
                    <h2 style="margin:0; color:#ffffff;">
                        Order Partially Ready
                    </h2>
                    <p style="margin:8px 0 0; color:#fffbeb; font-size:14px;">
                        Order #{{ $order->id }}
                    </p>
                </td>
            </tr>

            <!-- Body -->
            <tr>
                <td style="padding:30px;">
                    <p style="color:#374151; line-height:1.8; margin-top:0;">
                        Your order has been reviewed. Some items are available and accepted, while others are currently unavailable.
                    </p>

                    <!-- Accepted Items -->
                    <h4 style="margin:25px 0 10px; color:#166534;">
                        ✅ Accepted Items
                    </h4>
                    <table width="100%" cellpadding="0" cellspacing="0"
                           style="border:1px solid #bbf7d0; border-radius:6px; background:#f0fdf4;">
                        @foreach($acceptedItems as $item)
                            <tr>
                                <td style="padding:12px 16px; border-bottom:1px solid #bbf7d0; color:#14532d;">
                                    {{ $item->product_name }}
                                </td>
                            </tr>
                        @endforeach
                    </table>

                    <!-- Rejected Items -->
                    <h4 style="margin:25px 0 10px; color:#991b1b;">
                        ❌ Unavailable Items
                    </h4>
                    <table width="100%" cellpadding="0" cellspacing="0"
                           style="border:1px solid #fecaca; border-radius:6px; background:#fef2f2;">
                        @foreach($rejectedItems as $item)
                            <tr>
                                <td style="padding:12px 16px; border-bottom:1px solid #fecaca; color:#7f1d1d;">
                                    {{ $item->product_name }}
                                </td>
                            </tr>
                        @endforeach
                    </table>

                    <p style="margin-top:25px; color:#374151;">
                        You can proceed with the accepted items, and we apologize for any inconvenience caused by unavailable products.
                    </p>

                    <p style="margin-top:30px; color:#111827;">
                        Thank you for your understanding 🤍<br>
                        <strong>The Store Team</strong>
                    </p>
                </td>
            </tr>

            <!-- Footer -->
            <tr>
                <td style="background:#f9fafb; padding:16px; text-align:center; font-size:12px; color:#9ca3af;">
                    © {{ date('Y') }} Store App. All rights reserved.
                </td>
            </tr>

        </table>
    </td>
</tr>
```

</table>
</body>
</html>
