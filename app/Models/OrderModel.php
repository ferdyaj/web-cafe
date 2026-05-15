<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table            = 'orders';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = ['table_id', 'order_number', 'customer_name', 'status', 'total_amount', 'payment_method', 'notes'];

    public function generateOrderNumber(): string
    {
        return 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
    }

    public function getOrdersWithTable($status = null)
    {
        $builder = $this->select('orders.*, tables.table_number')
                        ->join('tables', 'tables.id = orders.table_id')
                        ->orderBy('orders.created_at', 'DESC');

        if ($status) {
            $builder->where('orders.status', $status);
        }

        return $builder->findAll();
    }

    public function getOrderDetail(int $id)
    {
        return $this->select('orders.*, tables.table_number')
                    ->join('tables', 'tables.id = orders.table_id')
                    ->where('orders.id', $id)
                    ->first();
    }

    public function getTodayStats()
    {
        $today = date('Y-m-d');
        $builder = $this->db->table('orders');

        $totalOrders = $builder->where('DATE(created_at)', $today)->countAllResults(false);
        $totalRevenue = $builder->where('DATE(created_at)', $today)
                                ->where('status !=', 'cancelled')
                                ->selectSum('total_amount')
                                ->get()->getRow()->total_amount ?? 0;
        $pendingOrders = $this->where('status', 'pending')
                              ->where('DATE(created_at)', $today)
                              ->countAllResults(false);
        $completedOrders = $this->where('status', 'completed')
                                ->where('DATE(created_at)', $today)
                                ->countAllResults();

        return [
            'total_orders'    => $totalOrders,
            'total_revenue'   => $totalRevenue,
            'pending_orders'  => $pendingOrders,
            'completed_orders' => $completedOrders,
        ];
    }
}
