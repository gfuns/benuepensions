<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payroll Authorization Request</title>
    <style>
        /* CSS Styles */
        body {
            font-family: Arial, sans-serif;
            line-height: 1.5;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo {
            max-width: 150px;
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
        }

        p {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: left;
            font-size: 13px;
        }

        th {
            background-color: #f5f5f5;
        }

        .verification-code {
            margin-top: 30px;
            padding: 15px;
            background-color: #f9f9f9;
            border-radius: 8px;
            font-size: 20px;
            font-weight: bold;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <img class="logo" src="{{ $message->embed(public_path('images/logo.png')) }}"
                alt="{{ env('APP_NAME') }} Logo" style="max-height: 70px">
        </div>

        <h2>Payroll authorization Request</h2>

        <p>Dear {{ $user->first_name . ' ' . $user->surname }},</p>

        <p>This is to notify you that I have reviewed and accepted the payroll for the payment period: {{ $file->period }} which is
            currently awaiting further review and possible payment authorization from you. Details of the payroll include:</p>

        <table>
            <tbody>
               <tr>
                    <th>Period</th>
                    <td>{{ $file->period }}</td>
                </tr>
                <tr>
                    <th>Head Count</th>
                    <td>{{ number_format($file->head_count, 0) }}</td>
                </tr>
                <tr>
                    <th>Gross Pay</th>
                    <td>&#8358;{{ number_format($file->gross_pay, 2) }}</td>
                </tr>
                <tr>
                    <th>Total Deductions</th>
                    <td>&#8358;{{ number_format($file->total_deductions, 2) }}</td>
                </tr>
                <tr>
                    <th>Net Pay</th>
                    <td>&#8358;{{ number_format($file->net_pay, 2) }}</td>
                </tr>
                <tr>
                    <th>Narration</th>
                    <td>BENUE PAY - {{ $file->period }} Pension Payment</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>{{ ucwords($file->approval_flow) }}</td>
                </tr>

                <tr>
                    <th>Date Created</th>
                    <td>{{ date_format($file->created_at, 'jS M, Y g:i a') }}</td>
                </tr>
            </tbody>
        </table>

        <p>Looking forward to your prompt response.</p>

        <div class="">
            <p>Best regards,<br>
                {{ $file->approver->first_name . ' ' . $file->approver->surname }}</p>
        </div>


    </div>
</body>

</html>
