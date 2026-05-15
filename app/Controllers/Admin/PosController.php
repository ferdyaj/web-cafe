<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\TableModel;

class PosController extends BaseController
{
    protected $productModel;
    protected $categoryModel;
    protected $orderModel;
    protected $orderItemModel;
    protected $tableModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->categoryModel = new CategoryModel();
        $this->orderModel = new OrderModel();
        $this->orderItemModel = new OrderItemModel();
        $this->tableModel = new TableModel();
    }

    public function index()
    {
        // Get all active categories for the filter pills
        $categories = $this->categoryModel->where('is_active', 1)
                                          ->orderBy('sort_order', 'ASC')
                                          ->findAll();

        // Get all available products, group by category using model method
        $productsByCategory = $this->productModel->getAvailableByCategory();

        // Get active tables
        $tables = $this->tableModel->where('is_active', 1)->orderBy('table_number', 'ASC')->findAll();

        $data = [
            'title' => 'Menu Kasir',
            'categories' => $categories,
            'productsByCategory' => $productsByCategory,
            'tables' => $tables
            // We use a dummy table for POS direct orders, or 'Kasir'
        ];

        return view('admin/pos/index', $data);
    }

    public function processOrder()
    {
        $json = $this->request->getJSON(true);
        
        $items = $json['items'] ?? [];
        $paymentMethod = $json['payment_method'] ?? 'tunai';
        $customerName = $json['customer_name'] ?? 'Pelanggan (Kasir)';
        $tableId = $json['table_id'] ?? null;
        
        if (empty($items)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Keranjang kosong'
            ]);
        }

        $totalAmount = 0;
        $orderItems = [];

        foreach ($items as $item) {
            $product = $this->productModel->find($item['product_id']);
            if ($product) {
                $subtotal = $product['price'] * $item['quantity'];
                $totalAmount += $subtotal;
                
                $orderItems[] = [
                    'product_id' => $product['id'],
                    'product_name' => $product['name'],
                    'price' => $product['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $subtotal,
                    'notes' => $item['notes'] ?? ''
                ];
            }
        }

        // Create Order
        $orderNumber = $this->orderModel->generateOrderNumber();
        
        $orderData = [
            'order_number' => $orderNumber,
            'table_id' => $tableId,
            'customer_name' => $customerName,
            'total_amount' => $totalAmount,
            // If ordered at cashier, it is usually completed immediately (paid)
            'status' => 'completed', 
            'payment_method' => $paymentMethod
        ];

        $orderId = $this->orderModel->insert($orderData);

        // Insert Order Items
        foreach ($orderItems as $idx => $oi) {
            $orderItems[$idx]['order_id'] = $orderId;
        }
        $this->orderItemModel->insertBatch($orderItems);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Pembayaran Berhasil!',
            'order_number' => $orderNumber,
            'total' => $totalAmount
        ]);
    }
}
