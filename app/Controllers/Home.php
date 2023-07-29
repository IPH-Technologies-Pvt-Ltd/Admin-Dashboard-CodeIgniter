<?php

namespace App\Controllers;

use \Hermawan\DataTables\DataTable;

class Home extends BaseController
{
    public function index()
    {
        return view('pages/login');
    }
    public function dashboard()
    {
        return view('pages/dashboard');
    }
    public function setting()
    {
        $db = \Config\Database::connect();

        $query = $db->query("SELECT * FROM `payment_method`");

        $results = $query->getResultArray();
        return view('pages/setting', ['payment_method' => $results['0']]);
    }

    public function myAccount()
    {
        return view('pages/myAccount');
    }
    public function orders()
    {
        return view('pages/orders');
    }
    public function products()
    {
        return view('pages/products');
    }
    public function productsList()
    {
        $db = db_connect();
        $builder = $db->table('products')->select('product_title,product_description,brand,price,category,product_image,product_gallery,id');
        $builder->orderBy('id', 'DESC');
        return DataTable::of($builder)
            ->toJson();
    }
    public function category()
    {
        return view('pages/category');
    }
    public function categorylist()
    {
        $db = db_connect();
        $builder = $db->table('category')->select('name, id');
        $builder->orderBy('id', 'DESC');
        return DataTable::of($builder)
            ->toJson();
    }

    public function Addcategory()
    {
        $name = $this->request->getVar('name');
        $db = db_connect();
        $query = $db->query("INSERT INTO `category`(`name`) VALUES ('$name')");
        if ($query) {
            echo json_encode(array(
                "statusCode" => 200,
                "msg" => "Category Successfully Added!"
            ));
        } else {
            echo json_encode(array(
                "statusCode" => 201,
                "msg" => "Error Please try again!"
            ));
        }
    }

    public function Deletecategory()
    {
        $db = db_connect();
        $id = $this->request->getVar('id');
        $builder = $db->table('category');
        $builder->where('id', $id);
        $result = $builder->delete();

        if ($result) {
            echo json_encode(array(
                "statusCode" => 200,
                "msg" => "Category Successfully Deleted!"
            ));
        } else {
            echo json_encode(array(
                "statusCode" => 201,
                "msg" => "Error Please try again!"
            ));
        }
    }

    public function Editcategory()
    {
        $db = db_connect();
        $name = $this->request->getVar('name');
        $id = $this->request->getVar('id');
        $builder = $db->table('category');
        $data = [
            'name'  => $name
        ];

        $builder->where('id', $id);
        $result = $builder->update($data);

        if ($result) {
            echo json_encode(array(
                "statusCode" => 200,
                "msg" => "Category Successfully Updated!"
            ));
        } else {
            echo json_encode(array(
                "statusCode" => 201,
                "msg" => "Error Please try again!"
            ));
        }
    }

    public function AddProduct()
    {
        $db = \Config\Database::connect();

        $query = $db->query("SELECT * FROM `category`");

        $results = $query->getResultArray();

        return view('pages/Add_products', ['catdata' => $results]);
    }

    public function AddProductAjax()
    {
        $db = db_connect();
        $request = $this->request->getFiles();
        $productIMG = $request['productIMG'];

        $productGalleryimg = array();

        foreach ($request['productGallery'] as $productGallery) {
            // Process each uploaded file
            if ($productGallery->isValid() && !$productGallery->hasMoved()) {
                $productGallery->move(PUBLIC_PATH . '/uploads/productGallery');
                array_push($productGalleryimg, $productGallery->getName());
            }
        }
        if ($productIMG->isValid() && !$productIMG->hasMoved()) {
            $productIMG->move(PUBLIC_PATH . '/uploads/productImg');
        }

        $productImgName = $productIMG->getName();

        $productname = $this->request->getVar('productname');
        $manufacturerbrand = $this->request->getVar('manufacturerbrand');
        $price = $this->request->getVar('price');
        $category = $this->request->getVar('category');
        $productdesc = $this->request->getVar('productdesc');
        $productGalleryimgJson = json_encode($productGalleryimg);


        $query = $db->query("INSERT INTO `products`(`product_title`, `product_description`, `brand`, `price`, `category`, `product_image`, `product_gallery`) VALUES ('$productname','$productdesc','$manufacturerbrand','$price','$category','$productImgName','$productGalleryimgJson')");
        if ($query) {
            echo json_encode(array(
                "statusCode" => 200,
                "msg" => "Product Successfully Added!"
            ));
        } else {
            echo json_encode(array(
                "statusCode" => 201,
                "msg" => "Error Please try again!"
            ));
        }
    }

    public function users()
    {
        return view('pages/users');
    }

    public function usersList()
    {
        $db = db_connect();
        $builder = $db->table('users')->select('name,email,type,id');
        $builder->orderBy('id', 'DESC');
        return DataTable::of($builder)
            ->toJson();
    }

    public function UpdatePaymentKey()
    {
        $db = db_connect();
        $key_id = $this->request->getVar('key_id');
        $Key_secret = $this->request->getVar('Key_secret');
        $builder = $db->table('payment_method');
        $data = [
            'key_id'  => $key_id,
            'Key_secret'  => $Key_secret,

        ];

        $builder->where('id', 1);
        $result = $builder->update($data);

        if ($result) {
            return redirect()->to(site_url('/admin/setting'))
                ->with('message', "Details Updated Successfully!");
        }
    }

    public function AddUser()
    {
        return view('pages/Add_user');
    }

    public function AddUsers()
    {
        $db = db_connect();
        $name = $this->request->getVar('name');
        $email = $this->request->getVar('email');
        $password = password_hash($this->request->getVar('password'), PASSWORD_DEFAULT);
        $type = 2;
        $result = $db->query("INSERT INTO `users`(`name`, `email`, `password`, `type`) VALUES ('$name','$email','$password','$type')");

        if ($result) {
            return redirect()->to(site_url('admin/users'))
                ->with('message', "User Added Successfully!");
        }
    }

    public function Home()
    {
        return view('pages/home_page');
    }
}
