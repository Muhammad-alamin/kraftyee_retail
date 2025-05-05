<!DOCTYPE html>
<html>
<head>
    <title>Product Sold Notification</title>
</head>
<body>
    <h2>Hello {{ $vendor->name }},</h2>
    <p>Good news! One of your products has been sold.</p>

    <p><strong>Order ID:</strong> {{ $order->order_id }}</p>
    <p><strong>Customer Name:</strong> {{ $order->full_name }}</p>
    <p><strong>Product Price:</strong> ${{ number_format($order->product_price, 2) }}</p>
    <p><strong>Total Amount:</strong> ${{ number_format($order->grand_total, 2) }}</p>

    <p>Please check your vendor dashboard for more details.</p>

    <br>
    <p>Best regards,<br>Your Company Name</p>
</body>
</html>
