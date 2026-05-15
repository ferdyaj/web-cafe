<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\OrderItemModel;

class OrderController extends BaseController
{
    protected $orderModel;
    protected $orderItemModel;

    public function __construct()
    {
        $this->orderModel     = new OrderModel();
        $this->orderItemModel = new OrderItemModel();
    }

    public function index()
    {
        $status = $this->request->getGet('status');
        $orders = $this->orderModel->getOrdersWithTable($status);
        
        // Attach items to each order
        foreach ($orders as &$order) {
            $order['items'] = $this->orderItemModel->getItemsByOrder($order['id']);
        }

        $data = [
            'title'          => 'Kelola Pesanan',
            'orders'         => $orders,
            'current_status' => $status,
        ];
        return view('admin/orders/index', $data);
    }

    public function history()
    {
        // Get completed and cancelled orders
        $orders = $this->orderModel->groupStart()
                                   ->where('status', 'completed')
                                   ->orWhere('status', 'cancelled')
                                   ->groupEnd()
                                   ->orderBy('created_at', 'DESC')
                                   ->findAll();

        // Attach items to each order
        foreach ($orders as &$order) {
            $order['items'] = $this->orderItemModel->getItemsByOrder($order['id']);
        }

        $stats = $this->orderModel->getTodayStats();

        $data = [
            'title'  => 'Riwayat Pemesanan',
            'orders' => $orders,
            'stats'  => $stats
        ];
        return view('admin/orders/history', $data);
    }

    public function detail($id)
    {
        $order = $this->orderModel->getOrderDetail($id);
        if (!$order) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => 'Detail Pesanan #' . $order['order_number'],
            'order' => $order,
            'items' => $this->orderItemModel->getItemsByOrder($id),
        ];
        return view('admin/orders/detail', $data);
    }

    public function updateStatus($id)
    {
        $status = $this->request->getPost('status');
        $allowed = ['pending', 'processing', 'completed', 'cancelled'];

        if (!in_array($status, $allowed)) {
            return redirect()->back()->with('error', 'Status tidak valid.');
        }

        $this->orderModel->update($id, ['status' => $status]);
        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    /**
     * API endpoint for notification polling.
     * Returns JSON with pending order count and recent orders.
     */
    public function checkNotifications()
    {
        $pendingCount = $this->orderModel->where('status', 'pending')->countAllResults();

        $recentOrders = $this->orderModel
            ->select('orders.*, tables.table_number')
            ->join('tables', 'tables.id = orders.table_id', 'left')
            ->orderBy('orders.created_at', 'DESC')
            ->limit(10)
            ->findAll();

        $notifications = [];
        foreach ($recentOrders as $ro) {
            $items = $this->orderItemModel->getItemsByOrder($ro['id']);
            $itemSummary = '';
            if (!empty($items)) {
                $itemSummary = $items[0]['product_name'] . ' x' . $items[0]['quantity'];
                if (count($items) > 1) {
                    $itemSummary .= ' +' . (count($items) - 1) . ' lainnya';
                }
            }

            $notifications[] = [
                'id'             => $ro['id'],
                'order_number'   => $ro['order_number'],
                'customer_name'  => $ro['customer_name'] ?: 'Guest',
                'table_number'   => $ro['table_number'] ?? null,
                'status'         => $ro['status'],
                'total_amount'   => $ro['total_amount'],
                'payment_method' => $ro['payment_method'],
                'items_summary'  => $itemSummary,
                'created_at'     => $ro['created_at'],
            ];
        }

        return $this->response->setJSON([
            'pending_count'  => $pendingCount,
            'notifications'  => $notifications,
        ]);
    }
}
