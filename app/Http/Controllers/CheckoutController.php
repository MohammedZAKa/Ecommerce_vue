<?php

namespace App\Http\Controllers;

use App\Enums\CustomerStatus;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Helpers\Cart;
use App\Mail\NewOrderEmail;
use App\Models\CartItem;
use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class CheckoutController extends Controller
{
    //
    public function checkout(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        [$products, $cartItems] = Cart::getProductsAndCartItems();
        $address = CustomerAddress::where('customer_id', $user->id)->first();
        $orderItems = [];
        $lineItems = [];
        $totalPrice = 0;
        foreach ($products as $product) {
            $quantity = $cartItems[$product->id]['quantity'];
            $totalPrice += $product->price * $quantity;
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => $product->title,
                        //                        'images' => [$product->image]
                    ],
                    'unit_amount' => $product->price * 100,
                ],
                'quantity' => $quantity,
            ];
            $orderItems[] = [
                'product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $product->price
            ];
        }
        if ($address) {
            // Create Order
            $orderData = [
                'total_price' => $totalPrice,
                'status' => OrderStatus::Unpaid,
                'created_by' => $user->id,
                'updated_by' => $user->id,
            ];
            $order = Order::create($orderData);

            // Create Order Items
            foreach ($orderItems as $orderItem) {
                $orderItem['order_id'] = $order->id;
                OrderItem::create($orderItem);
            }

            // Create Payment
            $paymentData = [
                'order_id' => $order->id,
                'amount' => $totalPrice,
                'status' => PaymentStatus::Pending,
                'type' => 'cash',
                'created_by' => $user->id,
                'updated_by' => $user->id
            ];
            Payment::create($paymentData);
            $adminUsers = User::where('is_admin', 1)->get();
            $customeraddress = CustomerAddress::where('customer_id', $user->id)->first();
            $customer = Customer::where('user_id', $user->id)->first();
            if ($customer) {


                $customer->update([
                    'status' => CustomerStatus::Active->value,
                ]);
            } else {
                return redirect()->route('profile')->with('error', 'Please complete your profile before proceeding to checkout.');
            }
            OrderDetail::create([
                'id' => $order->id,
                'first_name' => $customer->first_name,
                'last_name' => $customer->last_name,
                'address1' => $customeraddress->address1,
                'city' => $customeraddress->city,
                'state' => $customeraddress?->state,
                'zipcode' => $customeraddress?->zipcode
            ]);
            foreach ([...$adminUsers, $order->user] as $user) {
                Mail::to($user)->send(new NewOrderEmail($order, (bool)$user->is_admin));
            }
            CartItem::where(['user_id' => $user->id])->delete();
            return view('checkout.success')->with('success', 'Thank you for your order! Your order has been placed successfully.');
        } else {
            $request->session()->flash('error', 'Please add a shipping address before proceeding to checkout.');
            return redirect()->route('profile');
        }
    }
}
