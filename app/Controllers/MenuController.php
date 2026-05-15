<?php

namespace App\Controllers;

use App\Models\TableModel;
use App\Models\ProductModel;
use App\Models\OrderModel;
use App\Models\OrderItemModel;

class MenuController extends BaseController
{
    public function index($qrToken)
    {
        $tableModel   = new TableModel();
        $productModel = new ProductModel();

        $table = $tableModel->getByToken($qrToken);
        if (!$table) {
            return view('customer/invalid_table');
        }

        $data = [
            'table'          => $table,
            'qr_token'       => $qrToken,
            'productsByCategory' => $productModel->getAvailableByCategory(),
        ];
        return view('customer/menu', $data);
    }

    public function order($qrToken)
    {
        $tableModel     = new TableModel();
        $productModel   = new ProductModel();
        $orderModel     = new OrderModel();
        $orderItemModel = new OrderItemModel();

        $table = $tableModel->getByToken($qrToken);
        if (!$table) {
            return redirect()->to('/');
        }

        $items = $this->request->getPost('items');
        $customerName = $this->request->getPost('customer_name');
        $notes = $this->request->getPost('notes');
        $paymentMethod = $this->request->getPost('payment_method') ?? 'cash';

        if (empty($items)) {
            return redirect()->back()->with('error', 'Pilih minimal satu item.');
        }

        // Calculate total
        $totalAmount = 0;
        $orderItems = [];

        foreach ($items as $item) {
            if (empty($item['quantity']) || $item['quantity'] <= 0) {
                continue;
            }
            $product = $productModel->find($item['product_id']);
            if (!$product || !$product['is_available']) {
                continue;
            }

            $subtotal = $product['price'] * $item['quantity'];
            $totalAmount += $subtotal;

            $orderItems[] = [
                'product_id'   => $product['id'],
                'product_name' => $product['name'],
                'quantity'     => (int) $item['quantity'],
                'price'        => $product['price'],
                'subtotal'     => $subtotal,
                'notes'        => $item['notes'] ?? null,
                'created_at'   => date('Y-m-d H:i:s'),
            ];
        }

        if (empty($orderItems)) {
            return redirect()->back()->with('error', 'Pilih minimal satu item.');
        }

        // Create order
        $orderNumber = $orderModel->generateOrderNumber();
        $orderModel->save([
            'table_id'       => $table['id'],
            'order_number'   => $orderNumber,
            'customer_name'  => $customerName,
            'status'         => 'pending',
            'total_amount'   => $totalAmount,
            'payment_method' => $paymentMethod,
            'notes'          => $notes,
        ]);

        $orderId = $orderModel->getInsertID();

        // Create order items
        foreach ($orderItems as &$oi) {
            $oi['order_id'] = $orderId;
        }
        $orderItemModel->insertBatch($orderItems);

        return redirect()->to('/order/success/' . $orderNumber);
    }

    public function orderSuccess($orderNumber)
    {
        $orderModel     = new OrderModel();
        $orderItemModel = new OrderItemModel();

        $order = $orderModel->where('order_number', $orderNumber)->first();
        if (!$order) {
            return redirect()->to('/');
        }

        $tableModel = new TableModel();
        $table = $tableModel->find($order['table_id']);

        $data = [
            'order' => $order,
            'table' => $table,
            'items' => $orderItemModel->getItemsByOrder($order['id']),
        ];
        return view('customer/order_success', $data);
    }
}
