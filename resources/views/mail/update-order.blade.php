<div style="font-family: Arial, sans-serif; color: #1f2937; line-height: 1.6;">
    <h2 style="margin-bottom: 8px;">Order status updated</h2>
    <p style="margin-top: 0; color: #6b7280;">Your order status has been changed to <strong style="text-transform: capitalize;">{{ $order->status }}</strong>.</p>

    <table style="width: 100%; border-collapse: collapse; margin-bottom: 16px;">
        <tr>
            <td style="padding: 12px; background: #f9fafb; border: 1px solid #e5e7eb; font-weight: bold; width: 180px;">Order ID</td>
            <td style="padding: 12px; border: 1px solid #e5e7eb;">
                <a href="{{ route('order.view', $order, true) }}" style="color: #4f46e5; text-decoration: none;">#{{ $order->id }}</a>
            </td>
        </tr>
        <tr>
            <td style="padding: 12px; background: #f9fafb; border: 1px solid #e5e7eb; font-weight: bold;">New Status</td>
            <td style="padding: 12px; border: 1px solid #e5e7eb; text-transform: capitalize;">{{ $order->status }}</td>
        </tr>
        <tr>
            <td style="padding: 12px; background: #f9fafb; border: 1px solid #e5e7eb; font-weight: bold;">Total</td>
            <td style="padding: 12px; border: 1px solid #e5e7eb;">${{ number_format($order->total_price, 2) }}</td>
        </tr>
    </table>

    <p style="margin: 0;">You can view your order details here:</p>
    <p style="margin-top: 6px;">
        <a href="{{ route('order.view', $order, true) }}" style="background: #4f46e5; color: #ffffff; text-decoration: none; padding: 10px 16px; border-radius: 6px; display: inline-block;">
            View Order
        </a>
    </p>
</div>
