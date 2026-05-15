<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\CategoryModel;

class ProductController extends BaseController
{
    protected $productModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->productModel  = new ProductModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $data = [
            'title'    => 'Kelola Produk',
            'products' => $this->productModel->getProductsWithCategory(),
        ];
        return view('admin/products/index', $data);
    }

    public function create()
    {
        $data = [
            'title'      => 'Tambah Produk',
            'categories' => $this->categoryModel->orderBy('name', 'ASC')->findAll(),
        ];
        return view('admin/products/form', $data);
    }

    public function store()
    {
        $rules = [
            'name'        => 'required|min_length[2]|max_length[150]',
            'category_id' => 'required|integer',
            'price'       => 'required|numeric',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = $this->request->getPost('name');
        $productData = [
            'name'         => $name,
            'slug'         => url_title($name, '-', true) . '-' . time(),
            'category_id'  => (int) $this->request->getPost('category_id'),
            'description'  => $this->request->getPost('description'),
            'price'        => (float) $this->request->getPost('price'),
            'is_available' => $this->request->getPost('is_available') ? 1 : 0,
            'sort_order'   => (int) $this->request->getPost('sort_order'),
        ];

        // Handle image upload
        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $newName = $image->getRandomName();
            $image->move('uploads/products', $newName);
            $productData['image'] = $newName;
        }

        $this->productModel->save($productData);
        return redirect()->to('/admin/products')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $product = $this->productModel->find($id);
        if (!$product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title'      => 'Edit Produk',
            'product'    => $product,
            'categories' => $this->categoryModel->orderBy('name', 'ASC')->findAll(),
        ];
        return view('admin/products/form', $data);
    }

    public function update($id)
    {
        $rules = [
            'name'        => 'required|min_length[2]|max_length[150]',
            'category_id' => 'required|integer',
            'price'       => 'required|numeric',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = $this->request->getPost('name');
        $productData = [
            'name'         => $name,
            'category_id'  => (int) $this->request->getPost('category_id'),
            'description'  => $this->request->getPost('description'),
            'price'        => (float) $this->request->getPost('price'),
            'is_available' => $this->request->getPost('is_available') ? 1 : 0,
            'sort_order'   => (int) $this->request->getPost('sort_order'),
        ];

        // Handle image upload
        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            // Delete old image
            $oldProduct = $this->productModel->find($id);
            if ($oldProduct['image'] && file_exists('uploads/products/' . $oldProduct['image'])) {
                unlink('uploads/products/' . $oldProduct['image']);
            }
            $newName = $image->getRandomName();
            $image->move('uploads/products', $newName);
            $productData['image'] = $newName;
        }

        $this->productModel->update($id, $productData);
        return redirect()->to('/admin/products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function delete($id)
    {
        $product = $this->productModel->find($id);
        if ($product && $product['image'] && file_exists('uploads/products/' . $product['image'])) {
            unlink('uploads/products/' . $product['image']);
        }
        $this->productModel->delete($id);
        return redirect()->to('/admin/products')->with('success', 'Produk berhasil dihapus.');
    }
}
