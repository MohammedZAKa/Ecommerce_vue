<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Enums\OrderStatus;

$orders = DB::table('orders AS o')
   ->select([
      'o.id',
      'o.total_price',
      'o.created_at',
      DB::raw('COUNT(oi.id) AS items'),
      'c.user_id',
      'c.first_name',
      'c.last_name'
   ])
   ->join('order_items AS oi', 'oi.order_id', '=', 'o.id')
   ->join('customers AS c', 'c.user_id', '=', 'o.created_by')
   ->where('o.status', OrderStatus::Paid->value)
   ->limit(10)
   ->orderBy('o.created_at', 'desc')
   ->groupBy('o.id', 'o.total_price', 'o.created_at', 'c.user_id', 'c.first_name', 'c.last_name')
   ->get();

echo 'latest orders rows: ' . count($orders) . PHP_EOL;
foreach ($orders as $o) {
   echo $o->id . ' | ' . $o->user_id . ' | ' . $o->first_name . ' ' . $o->last_name . ' | items=' . $o->items . PHP_EOL;
}
