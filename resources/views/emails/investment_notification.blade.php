<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: Arial, sans-serif; background-color: #f3f4f6; margin: 0; padding: 0; }
        .email-wrapper { width: 100%; background-color: #f3f4f6; padding: 40px 0; }
        .email-container { max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); overflow: hidden; }
        .email-header { text-align: center; padding: 30px 20px 20px; background-color: #ffffff; }
        .email-header img { max-height: 65px; width: auto; }
        .email-body { padding: 20px 40px 40px; color: #374151; line-height: 1.6; font-size: 16px; }
        .email-body h1 { color: #111827; font-size: 22px; text-align: center; margin-bottom: 20px; }
        .highlight-box { background-color: #f8fafc; border: 1px solid #e2e8f0; padding: 15px; text-align: center; border-radius: 6px; font-size: 18px; color: #1e293b; margin: 25px 0; }
        .amount-text { font-size: 24px; font-weight: bold; color: #10B981; display: block; margin-top: 5px; }
        .btn-container { text-align: center; margin: 35px 0; }
        .btn { display: inline-block; padding: 14px 28px; background-color: #10B981; color: #ffffff !important; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 16px; }
        .btn-danger { background-color: #EF4444; }
        .email-footer { background-color: #f9fafb; padding: 20px; text-align: center; font-size: 13px; color: #6b7280; border-top: 1px solid #e5e7eb; }
        @media only screen and (max-width: 600px) {
            .email-body { padding: 20px; }
            .email-wrapper { padding: 20px 10px; }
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
                
                @if($type === 'active')
                    <p>Great news! Your investment payment has been verified, and your <strong>30-Month Gold ROI Contract</strong> is officially <strong style="color: #10B981;">Active</strong>.</p>
                    <p>Your daily ROI generation will begin immediately. You can track your daily earnings and ledger history directly from your dashboard.</p>
                
                @elseif($type === 'completed')
                    <p>Congratulations! Your 30-Month Gold ROI Contract has successfully reached its <strong style="color: #3B82F6;">Completion Date</strong>.</p>
                    <p>Thank you for trusting Kesariya Gold. Your final ROI has been credited, and this specific contract is now closed. Log in to view your final ledger or start a new investment!</p>
                
                @elseif($type === 'stop')
                    <p>This is a notification that your Investment Contract has been <strong style="color: #EF4444;">Stoped</strong> by the administration team.</p>
                    <p>Daily ROI generation for this contract has been halted. If you believe this is an error or need clarification, please contact our support team immediately.</p>

                @elseif($type === 'reject')
                    <p>This is a notification that your Investment Contract has been <strong style="color: #EF4444;">Rejected</strong> by the administration team.</p>
                    <p>If you believe this is an error or need clarification, please contact our support team immediately.</p>

                @elseif($type === 'pending')
                    <p>This is a notification that your Investment Contract has been successfully Submited but <strong style="color: #eec02b;">Pending, </strong> awating approved by the administration team.</p>
                    <p>If you believe this is an error or need clarification, please contact our support team immediately.</p>
                @endif

                <div class="highlight-box">
                    <strong>Principal Investment Amount:</strong>
                    <span class="amount-text">₹{{ number_format($investment->amount) }}</span>
                    <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 15px 0;">
                    <span style="font-size: 14px; color: #64748b;">Transaction ID: <br><strong style="color: #1e293b; font-family: monospace; font-size: 16px;">{{ $investment->tnx_id }}</strong></span>
                    <span style="font-size: 14px; color: #64748b;">Investment ID: <br><strong style="color: #1e293b; font-family: monospace; font-size: 16px;">{{ $investment->invest_id }}</strong></span>
                </div>
                
                <div class="btn-container">
                    <a href="{{ route('display_login_page') }}" class="btn {{ $type === 'cancelled' ? 'btn-danger' : '' }}">
                        Access Your Dashboard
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