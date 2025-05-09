<!DOCTYPE html>
<html>
<head>
    <title>Your Order Has Been Canceled</title>
</head>
<body>
    <h2>Hello {{ $order->full_name }},</h2>
    <p>We are sorry to inform you that your order <strong>#{{ $order->order_id }}</strong> has been canceled.</p>

    <h4>Order Details:</h4>
    <ul>
        <li><strong>Order ID:</strong> {{ $order->order_id }}</li>
        <li><strong>Full Name:</strong> {{ $order->full_name }}</li>
        <li><strong>Product Price:</strong> ${{ number_format($order->product_price, 2) }}</li>
        <li><strong>Total Amount:</strong> ${{ number_format($order->grand_total, 2) }}</li>
    </ul>

    <p>If you have any questions, please contact us for more information.</p>

    <br>
    <p>Best Regards,<br>Your Company Name</p>
</body>
</html>
