<!DOCTYPE html>
<html>
<head>
    <title>Your Order Has Been Shipped</title>
</head>
<body>
    <h2>Hello {{ $order->full_name }},</h2>
    <p>We are pleased to inform you that your order <strong>#{{ $order->order_id }}</strong> has been shipped.</p>

    <h4>Shipping Details:</h4>
    <ul>
        <li><strong>Order ID:</strong> {{ $order->order_id }}</li>
        <li><strong>Shipping Address:</strong> {{ $order->address }}, {{ $order->city }}, {{ $order->state }}, {{ $order->zip }}</li>
        <li><strong>Country:</strong> {{ $order->country }}</li>
        <li><strong>Phone:</strong> {{ $order->phone }}</li>
    </ul>

    <p>You can expect delivery within the next few days. If you have any questions, feel free to contact us.</p>

    <br>
    <p>Best Regards,<br>Your Company Name</p>
</body>
</html>
