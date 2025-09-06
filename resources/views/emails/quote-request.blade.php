<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New Quote Request - Folk Logistics</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #1e40af;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .content {
            background-color: #f8fafc;
            padding: 30px;
            border: 1px solid #e2e8f0;
        }
        .field {
            margin-bottom: 20px;
        }
        .field-label {
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 5px;
        }
        .field-value {
            background-color: white;
            padding: 10px;
            border-radius: 4px;
            border: 1px solid #e2e8f0;
        }
        .footer {
            background-color: #1e40af;
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 0 0 8px 8px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>New Quote Request</h1>
        <p>Folk Logistics - European Transport Solutions</p>
    </div>
    
    <div class="content">
        <p>You have received a new quote request through the Folk Logistics website.</p>
        
        <div class="field">
            <div class="field-label">Full Name:</div>
            <div class="field-value">{{ $name }}</div>
        </div>
        
        <div class="field">
            <div class="field-label">Email Address:</div>
            <div class="field-value">{{ $email }}</div>
        </div>
        
        @if($phone)
        <div class="field">
            <div class="field-label">Phone Number:</div>
            <div class="field-value">{{ $phone }}</div>
        </div>
        @endif
        
        @if($company)
        <div class="field">
            <div class="field-label">Company:</div>
            <div class="field-value">{{ $company }}</div>
        </div>
        @endif
        
        <div class="field">
            <div class="field-label">Transport Details:</div>
            <div class="field-value">{{ $message }}</div>
        </div>
        
        <p><strong>Submitted on:</strong> {{ date('F j, Y \a\t g:i A') }}</p>
    </div>
    
    <div class="footer">
        <p>Folk Logistics - Terneuzen, Zeeland, The Netherlands</p>
        <p>Phone: +31616081362 | Email: sales@folklogistics.nl</p>
    </div>
</body>
</html>

