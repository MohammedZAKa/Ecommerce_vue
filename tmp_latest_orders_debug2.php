<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Enums\OrderStatus;

function dumpColumns($table)
{
   echo "\nColumns of $table:\n";
   $columns = DB::select("SHOW COLUMNS FROM $table");
   foreach ($columns as $col) {
      echo $col->Field . ' ' . $col->Type . ' ' . $col->Null . ' ' . $col->Key . ' ' . $col->Extra . PHP_EOL;
   }
}

dumpColumns('orders');
dumpColumns('order_items');
dumpColumns('customers');

echo "\nCounts:\n";
echo 'orders count: ' . DB::table('orders')->count() . PHP_EOL;
echo 'paid orders count: ' . DB::table('orders')->where('status', OrderStatus::Paid->value)->count() . PHP_EOL;
echo 'order_items count: ' . DB::table('order_items')->count() . PHP_EOL;
echo 'customers count: ' . DB::table('customers')->count() . PHP_EOL;

echo "\nPaid orders with items count on direct join:\n";
$rows = DB::select("SELECT COUNT(DISTINCT o.id) AS count FROM orders o JOIN order_items oi ON oi.order_id=o.id WHERE o.status='" . OrderStatus::Paid->value . "'");
echo $rows[0]->count . PHP_EOL;

$rows = DB::select("SELECT COUNT(DISTINCT o.id) AS count FROM orders o JOIN customers c ON c.user_id=o.created_by WHERE o.status='" . OrderStatus::Paid->value . "'");
echo 'paid orders with matching customer count: ' . $rows[0]->count . PHP_EOL;

$rows = DB::select("SELECT COUNT(DISTINCT o.id) AS count FROM orders o JOIN order_items oi ON oi.order_id=o.id JOIN customers c ON c.user_id=o.created_by WHERE o.status='" . OrderStatus::Paid->value . "'");
echo 'paid orders with items and customer count: ' . $rows[0]->count . PHP_EOL;

$orders = DB::select("SELECT o.id, o.created_by, o.status, oi.id AS item_id, c.user_id AS customer_user_id FROM orders o LEFT JOIN order_items oi ON oi.order_id=o.id LEFT JOIN customers c ON c.user_id=o.created_by WHERE o.status='" . OrderStatus::Paid->value . "' LIMIT 20");

echo "\nSample paid order join output:\n";
foreach ($orders as $o) {
   echo implode(' | ', [(string)$o->id, (string)$o->created_by, (string)$o->status, (string)$o->item_id, (string)$o->customer_user_id]) . PHP_EOL;
}
