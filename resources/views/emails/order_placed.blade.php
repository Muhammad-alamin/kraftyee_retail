<!DOCTYPE html>
<html>
<head>
    <title>Thank You for Your Order</title>
</head>
<body>
    <h2>Hello {{ $order->full_name }},</h2>
    <p>Thank you for placing an order with us!</p>

    <p><strong>Order ID:</strong> {{ $order->order_id }}</p>
    <p><strong>Total:</strong> ${{ number_format($order->grand_total, 2) }}</p>

    <p>We'll notify you when your items are on their way.</p>

    <br>
    <p>Best regards,<br>Your Company Name</p>
</body>
</html>
