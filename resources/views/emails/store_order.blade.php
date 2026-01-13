<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Order</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f8; font-family:Arial, Helvetica, sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f6f8; padding:30px 0;">
    <tr>
        <td align="center">

            <!-- Container -->
            <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:8px; overflow:hidden;">

                <!-- Header -->
                <tr>
                    <td style="background:#0d6efd; padding:20px; color:#ffffff;">
                        <h2 style="margin:0;">New Order Received</h2>
                        <p style="margin:5px 0 0; font-size:14px;">
                            Order #{{ $order->id }}
                        </p>
                    </td>
                </tr>

                <!-- Content -->
                <tr>
                    <td style="padding:20px; color:#333333;">

                        <p style="font-size:15px; margin-bottom:15px;">
                            Hello <strong>{{ $store->name }}</strong>,
                        </p>

                        <p style="font-size:14px; margin-bottom:20px;">
                            You have received a new order. Below are the items assigned to your store:
                        </p>

                        <!-- Items Table -->
                        <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                            <thead>
                                <tr style="background:#f1f3f5;">
                                    <th align="left" style="padding:10px; border:1px solid #e5e7eb;">Product</th>
                                    <th align="center" style="padding:10px; border:1px solid #e5e7eb;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($items as $item)
                                    <tr>
                                        <td style="padding:10px; border:1px solid #e5e7eb;">
                                            {{ $item->product_name }}
                                        </td>
                                        <td align="center" style="padding:10px; border:1px solid #e5e7eb;">
                                            <span style="
                                                padding:4px 10px;
                                                border-radius:12px;
                                                font-size:12px;
                                                color:#ffffff;
                                                background-color:
                                                {{ $item->status->value === 'pending' ? '#ffc107' : '' }}
                                                {{ $item->status->value === 'accepted' ? '#198754' : '' }}
                                                {{ $item->status->value === 'rejected' ? '#dc3545' : '' }}
                                            ">
                                                {{ strtoupper($item->status->value) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <!-- CTA -->
                        <p style="margin-top:25px; font-size:14px;">
                            Please log in to your dashboard to accept or reject the items.
                        </p>



                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td style="background:#f8f9fa; padding:15px; text-align:center; font-size:12px; color:#6c757d;">
                        © {{ date('Y') }} Store Platform. All rights reserved.
                    </td>
                </tr>

            </table>
            <!-- End Container -->

        </td>
    </tr>
</table>

</body>
</html>
