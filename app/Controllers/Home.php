<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('home');
    }

    public function products()
    {
        return view("products");
    }

    public function saveProduct()
    {
        $data = $this->request->getPost([
            "pro_code",
            "pro_title",
            "pro_price"
        ]);

        $productModel = model("ProductsModel");

        $productModel->insert($data);

        return redirect()->to("products")->with("success", "successfully added");
    }
}
