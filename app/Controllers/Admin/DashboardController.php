<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\TableModel;
use App\Models\CategoryModel;
use App\Models\OrderItemModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $orderModel     = new OrderModel();
        $productModel   = new ProductModel();
        $tableModel     = new TableModel();
        $categoryModel  = new CategoryModel();
        $orderItemModel = new OrderItemModel();

        $recent_orders = $orderModel->getOrdersWithTable();
        
        // Attach items to each order
        foreach ($recent_orders as &$order) {
            $order['items'] = $orderItemModel->getItemsByOrder($order['id']);
        }

        $data = [
            'title'           => 'Dashboard',
            'stats'           => $orderModel->getTodayStats(),
            'total_products'  => $productModel->countAll(),
            'total_tables'    => $tableModel->countAll(),
            'total_categories'=> $categoryModel->countAll(),
            'recent_orders'   => array_slice($recent_orders, 0, 10),
        ];

        return view('admin/dashboard', $data);
    }
}
