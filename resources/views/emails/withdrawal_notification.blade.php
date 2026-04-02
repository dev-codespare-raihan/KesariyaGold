<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f3f4f6;
            margin: 0;
            padding: 0;
        }

        .email-wrapper {
            width: 100%;
            background-color: #f3f4f6;
            padding: 40px 0;
        }

        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .email-header {
            text-align: center;
            padding: 30px 20px 20px;
            background-color: #ffffff;
        }

        .email-header img {
            max-height: 65px;
            width: auto;
        }

        .email-body {
            padding: 20px 40px 40px;
            color: #374151;
            line-height: 1.6;
            font-size: 16px;
        }

        .email-body h1 {
            color: #111827;
            font-size: 22px;
            text-align: center;
            margin-bottom: 20px;
        }

        .highlight-box {
            background-color: #FFF8E1;
            border: 1px solid #FFAB4C;
            padding: 15px;
            text-align: center;
            border-radius: 6px;
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 2px;
            color: #b45309;
            margin: 25px 0;
        }

        .btn-container {
            text-align: center;
            margin: 35px 0;
        }

        .btn {
            display: inline-block;
            padding: 14px 28px;
            background-color: #10B981;
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            font-size: 16px;
            box-shadow: 0 2px 4px rgba(16, 185, 129, 0.3);
        }

        .email-footer {
            background-color: #f9fafb;
            padding: 20px;
            text-align: center;
            font-size: 13px;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
        }

        /* Mobile Responsiveness */
        @media only screen and (max-width: 600px) {
            .email-body {
                padding: 20px;
            }

            .email-wrapper {
                padding: 20px 10px;
            }
        }

        .momo-signature-regular {
            font-family: "Momo Signature", cursive;
            font-weight: 400;
            font-style: normal;
        }
    </style>
</head>

<body>
    <div class="email-wrapper">
        <div class="email-container">
            <div class="email-header">
                <span class="sidebar-icon">
                    <img src="{{ asset('app/assets/img/brand/dark.png') }}" height="60" width="60" alt="Kesariya Logo">
                </span>
                <h2 class="mt-1 ms-1 sidebar-text momo-signature-regular">Kesariya Gold</h2>
            </div>
            <div class="email-body">
                <div style="padding: 30px;">
                    <p style="font-size: 16px; color: #374151;">Hello <strong>{{ $user->name }}</strong>,</p>

                    @if($statusType === 'pending')
                        <p style="font-size: 15px; color: #4b5563; line-height: 1.5;">Your payout has been successfully
                            calculated and is currently pending admin approval. Once approved, the funds will be transferred
                            to your registered bank account.</p>
                    @elseif($statusType === 'approved')
                        <p style="font-size: 15px; color: #4b5563; line-height: 1.5;">Great news! Your payout has been
                            approved. The net payable amount is currently being transferred to your registered bank account.
                            Please allow standard banking hours for the funds to reflect.</p>
                    @elseif($statusType === 'reject')
                        <p style="font-size: 15px; color: #4b5563; line-height: 1.5;">Your recent payout request was
                            rejected by the administration. Do not worry—your exact funds have been securely refunded to
                            your Kesariya Gold wallets.</p>
                    @endif

                    <div
                        style="background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; padding: 15px; margin: 25px 0;">
                        <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
                            <tr>
                                <td style="padding: 8px 0; color: #6b7280; border-bottom: 1px solid #e5e7eb;">Gross
                                    Amount (ROI & Referral):</td>
                                <td
                                    style="padding: 8px 0; color: #111827; text-align: right; border-bottom: 1px solid #e5e7eb;">
                                    ₹{{ number_format($grossAmount, 2) }}</td>
                            </tr>
                            <tr>
                                <td style="padding: 8px 0; color: #dc2626; border-bottom: 1px solid #e5e7eb;">Admin Fee
                                    (10%):</td>
                                <td
                                    style="padding: 8px 0; color: #dc2626; text-align: right; border-bottom: 1px solid #e5e7eb;">
                                    -₹{{ number_format($adminFee, 2) }}</td>
                            </tr>
                            <tr>
                                <td style="padding: 12px 0 4px; font-weight: bold; color: #111827;">Net Payable:</td>
                                <td
                                    style="padding: 12px 0 4px; font-weight: bold; color: #16a34a; text-align: right; font-size: 16px;">
                                    ₹{{ number_format($netPayable, 2) }}</td>
                            </tr>
                        </table>
                    </div>

                    <p style="font-size: 14px; color: #6b7280; margin-top: 30px;">If you have any questions regarding
                        this transaction, please contact our support team.</p>
                    <p style="font-size: 14px; color: #374151; font-weight: bold;">Regards,<br>Team Kesariya Gold</p>
                </div>
            </div>
            <div class="email-footer">
                &copy; {{ date('Y') }} Kesariya Gold. All rights reserved.
            </div>
        </div>

    </div>
    </div>
</body>

</html>