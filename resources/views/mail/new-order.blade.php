<div style="font-family: Arial, sans-serif; color: #1f2937; line-height: 1.6;">
    <h2 style="margin-bottom: 8px;">New order created</h2>
    <p style="margin-top: 0; color: #6b7280;">A new order has been placed and is ready for review.</p>

    <table style="width: 100%; border-collapse: collapse; margin-bottom: 24px;">
        <tr>
            <td style="padding: 12px; background: #f9fafb; border: 1px solid #e5e7eb; font-weight: bold; width: 180px;">Order ID</td>
            <td style="padding: 12px; border: 1px solid #e5e7eb;">
                <a href="{{ $forAdmin ? env('BACKEND_URL').'/app/orders/'.$order->id : route('order.view', $order, true) }}" style="color: #4f46e5; text-decoration: none;">
                    #{{ $order->id }}
                </a>
            </td>
        </tr>
        <tr>
            <td style="padding: 12px; background: #f9fafb; border: 1px solid #e5e7eb; font-weight: bold;">Status</td>
            <td style="padding: 12px; border: 1px solid #e5e7eb; text-transform: capitalize;">{{ $order->status }}</td>
        </tr>
        <tr>
            <td style="padding: 12px; background: #f9fafb; border: 1px solid #e5e7eb; font-weight: bold;">Total</td>
            <td style="padding: 12px; border: 1px solid #e5e7eb;">${{ number_format($order->total_price, 2) }}</td>
        </tr>
        <tr>
            <td style="padding: 12px; background: #f9fafb; border: 1px solid #e5e7eb; font-weight: bold;">Date</td>
            <td style="padding: 12px; border: 1px solid #e5e7eb;">{{ $order->created_at }}</td>
        </tr>
    </table>

    <h3 style="margin-bottom: 12px;">Customer information</h3>
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 24px;">
        <tr>
            <td style="padding: 12px; background: #f9fafb; border: 1px solid #e5e7eb; font-weight: bold; width: 180px;">Name</td>
            <td style="padding: 12px; border: 1px solid #e5e7eb;">{{ $order->user->name ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td style="padding: 12px; background: #f9fafb; border: 1px solid #e5e7eb; font-weight: bold;">Email</td>
            <td style="padding: 12px; border: 1px solid #e5e7eb;">{{ $order->user->email ?? 'N/A' }}</td>
        </tr>
    </table>

    <h3 style="margin-bottom: 12px;">Order items</h3>
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f3f4f6;">
                <th style="padding: 10px; border: 1px solid #e5e7eb; text-align: left;">Image</th>
                <th style="padding: 10px; border: 1px solid #e5e7eb; text-align: left;">Product</th>
                <th style="padding: 10px; border: 1px solid #e5e7eb; text-align: left;">Qty</th>
                <th style="padding: 10px; border: 1px solid #e5e7eb; text-align: left;">Price</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">
                        <img src="{{ $item->product->image ?? '' }}" alt="{{ $item->product->title ?? 'Product' }}" style="width: 80px; height: auto; border-radius: 6px;">
                    </td>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">{{ $item->product->title ?? 'Product' }}</td>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">{{ $item->quantity }}</td>
                    <td style="padding: 10px; border: 1px solid #e5e7eb;">${{ number_format($item->unit_price * $item->quantity, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
