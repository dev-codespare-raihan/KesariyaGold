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
                <h1>Hello {{ $user->name }},</h1>
                
                @if($type === 'pending')
                    <p>We have successfully received your ₹1,000 booking request and payment proof. Our admin team is currently reviewing your transaction.</p>
                    <p>Once verified, your network position will be officially activated and your 90-day timer will begin.</p>
                
                @elseif($type === 'active')
                    <p>Great news! Your ₹1,000 booking has been <strong style="color: #10B981;">approved and activated</strong>.</p>
                    <p>Your position in the network is now fully active. You have 90 days to upgrade to a full Gold Investment package to secure your spot permanently.</p>
                
                @elseif($type === 'upgraded')
                    <p>Congratulations! Your booking has been successfully <strong style="color: #f59e0b;">upgraded to a full investment</strong>.</p>
                    <p>Your 90-day expiry timer has been removed, your position is permanently secured, and your 30-month daily ROI contract is now active.</p>

                @elseif($type === 'reject')
                    <p>Unfortunately, your recent booking request has been <strong style="color: #EF4444;">rejected</strong> by our admin team, and the pending position has been removed.</p>
                    <p>This usually happens if the payment screenshot was unclear or the transaction ID did not match. Please log in and submit a new booking with the correct details.</p>

                @elseif($type === 'expired')
                    <p>We regret to inform you that your 90-day network position has <strong style="color: #EF4444;">expired</strong>.</p>
                    <p>Because the position was not upgraded to a full investment package within the 90-day window, your network position and access have been blocked.</p>
                @endif
                @if($type === "upgraded")
                <div class="highlight-box">
                    <strong>Investment ID:</strong> <br>
                    <span style="font-family: monospace; font-size: 20px; color: #b45309;">{{ $booking->upgraded_investment_id ?? 'N/A' }}</span>
                </div>
                @endif
                
                <div class="btn-container">
                    <a href="{{ route('display_login_page') }}" class="btn {{ $type === 'reject' ? 'btn-danger' : '' }}">
                        {{ $type === 'reject' ? 'Submit New Booking' : 'Access Your Dashboard' }}
                    </a>
                </div>
                
                <p>If you have any questions, our support team is always available to assist you.</p>
                <p style="margin-top: 30px;">Best Regards,<br><strong style="color: #111827;">The Kesariya Team</strong></p>
            </div>

            <div class="email-footer">
                &copy; {{ date('Y') }} Kesariya Gold. All rights reserved.
            </div>

        </div>
    </div>
</body>

</html>