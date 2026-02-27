<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Transaction Information</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f7; margin: 0; padding: 0;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f4f7; padding: 40px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; padding: 30px; box-shadow: 0 0 10px rgba(0,0,0,0.05);">
                    
                    <!-- Header -->
                    <tr>
                        <td style="text-align: center; padding-bottom: 20px;">
                            <h2 style="color: #333333; font-size: 24px; margin: 0;">Transaction Notification</h2>
                        </td>
                    </tr>

                    <!-- Greeting -->
                    <tr>
                        <td style="padding-bottom: 20px;">
                            <p style="font-size: 16px; color: #555555; margin: 0;">
                                Dear {{ $transaction->account->customer->name }},
                            </p>
                            <p style="font-size: 16px; color: #555555; margin: 5px 0 0 0;">
                                A new transaction has been recorded in your account <strong>{{ $transaction->account->account_number }}</strong>.
                            </p>
                        </td>
                    </tr>

                    <!-- Customer Info -->
                    <tr>
                        <td>
                            <p style="margin: 5px 0;"><strong>Customer:</strong> {{ $transaction->account->customer->name }}</p>
                            <p style="margin: 5px 0;"><strong>Email:</strong> {{ $transaction->account->customer->email }}</p>
                            <p style="margin: 5px 0;"><strong>Account No:</strong> {{ $transaction->account->account_number }}</p>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <hr style="border: none; border-top: 1px solid #e0e0e0; margin: 20px 0;">
                        </td>
                    </tr>

                    <!-- Transaction Info -->
                    <tr>
                        <td>
                            <p style="margin: 5px 0;"><strong>Transaction No:</strong> {{ $transaction->transaction_number }}</p>
                            <p style="margin: 5px 0;"><strong>Type:</strong> {{ ucfirst($transaction->type) }}</p>
                            <p style="margin: 5px 0; color: {{ $transaction->type === 'disbursement' ? '#d32f2f' : '#388e3c' }};">
                                <strong>Amount:</strong> ₱{{ number_format($transaction->amount, 2) }}
                            </p>
                            <p style="margin: 5px 0;"><strong>Date:</strong> {{ $transaction->transaction_date->format('M d, Y') }}</p>
                            <p style="margin: 5px 0;"><strong>Balance After:</strong> ₱{{ number_format($transaction->balance_after, 2) }}</p>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <hr style="border: none; border-top: 1px solid #e0e0e0; margin: 20px 0;">
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="text-align: center; color: #777777; font-size: 12px;">
                            <p style="margin: 0;">This is an automatically generated transaction email.</p>
                            <p style="margin: 0;">&copy; {{ date('Y') }} Your Company Name. All rights reserved.</p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
