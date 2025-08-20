<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Cancellation</title>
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
            background-color: #ef4444;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .content {
            background-color: #f9fafb;
            padding: 30px;
            border-radius: 0 0 8px 8px;
        }
        .booking-details {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #ef4444;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e5e7eb;
        }
        .detail-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        .detail-label {
            font-weight: bold;
            color: #374151;
        }
        .detail-value {
            color: #6b7280;
        }
        .price {
            font-size: 24px;
            font-weight: bold;
            color: #ef4444;
        }
        .status {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-cancelled {
            background-color: #fee2e2;
            color: #991b1b;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 14px;
        }
        .button {
            display: inline-block;
            background-color: #3b82f6;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>❌ Booking Cancelled</h1>
        <p>Your space reservation has been cancelled</p>
    </div>

    <div class="content">
        <p>Dear {{ $booking->user->name }},</p>
        
        <p>We're writing to confirm that your booking has been successfully cancelled as requested.</p>

        <div class="booking-details">
            <h3 style="margin-top: 0; color: #374151;">📋 Cancelled Booking Details</h3>
            
            <div class="detail-row">
                <span class="detail-label">Booking ID:</span>
                <span class="detail-value">#{{ $booking->id }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Space:</span>
                <span class="detail-value">{{ $booking->space->title }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Type:</span>
                <span class="detail-value">{{ ucfirst($booking->space->type) }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Date:</span>
                <span class="detail-value">{{ $booking->start_time->format('l, F d, Y') }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Time:</span>
                <span class="detail-value">{{ $booking->start_time->format('g:i A') }} - {{ $booking->end_time->format('g:i A') }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Duration:</span>
                <span class="detail-value">{{ $booking->duration_hours }} {{ Str::plural('hour', $booking->duration_hours) }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Status:</span>
                <span class="detail-value">
                    <span class="status status-cancelled">{{ ucfirst($booking->status) }}</span>
                </span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Original Price:</span>
                <span class="detail-value price">${{ $booking->total_price }}</span>
            </div>
        </div>

        <h3 style="color: #374151;">💡 What's Next?</h3>
        <ul style="background-color: white; padding: 20px; border-radius: 6px; margin: 15px 0;">
            <li>Your booking has been cancelled and the time slot is now available for others</li>
            <li>No further action is required from your side</li>
            <li>You can make a new booking anytime through our platform</li>
            <li>If you have any questions, please don't hesitate to contact us</li>
        </ul>

        <div style="text-align: center;">
            <a href="{{ route('spaces.index') }}" class="button">
                Browse Available Spaces
            </a>
        </div>

        <p>We're sorry to see this booking cancelled, but we hope to serve you again in the future!</p>
        
        <p>If you cancelled by mistake or need to make a new booking, you can easily do so through our website.</p>
        
        <p>Best regards,<br>
        <strong>The CoWork Space Team</strong></p>
    </div>

    <div class="footer">
        <p>This is an automated email. Please do not reply to this message.</p>
        <p>© {{ date('Y') }} CoWork Space. All rights reserved.</p>
    </div>
</body>
</html>
