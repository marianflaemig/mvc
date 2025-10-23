<?php
// app/controller/ProductController.php
namespace App\controller;

use App\models\Product;
use App\views\View;
use App\core\FlashMessage;
use App\core\Request;
use App\core\Validator;

class ProductController {

    private Product $product;
    private Validator $validator;

    public function __construct($product, $validator) {
        $this->product = $product;
        $this->validator = $validator;
    }
    
    public function productList(Request $request) {
        $products = $this->product->getProducts(); 
        
        $data = [
            'page_title' => 'Our Product Catalog',
            'products'   => $products,
        ];

        $view = new View('product_list');
        $view->render($data);
    }

    // Method to display the insert form (GET)
    public function newProductForm(Request $request) {
        $data = ['page_title' => 'Add New Product'];
        $view = new View('product_insert_form');
        $view->render($data);
    }

    // Method to display the update form (GET)
    public function updateProductForm(Request $request) {
        // 1. Retrieve and sanitize POST data
        $id = (int) $request->post('product_id', 0);
        $name = $request->post('product_name', '');
        $price = (float) $request->post('product_price', 0);

        $data = [
            'page_title' => 'Update existing Product',
            'id' => $id,
            'name' => $name,
            'price' => $price
        ];
        $view = new View('product_update_form');
        $view->render($data);
    }

    // Method to handle save request (POST)
    public function saveProduct(Request $request) {        
        // 1. Retrieve and sanitize POST data
        $name = $request->post('product_name', '');
        $price = (float) $request->post('product_price', 0);
        
        $this->validator->string($name, 'Product Name');
        $this->validator->number($price, 'Price');

        if ($this->validator->fails()) {
            FlashMessage::set($this->validator->getFirstError());

            header("Location: " . BASE_PATH . "/products");
            exit;            
        }

        // 2. Call the Model to handle the business logic/saving
        $success = $this->product->saveNewProduct($name, $price);

        // 3. Post-Redirect-Get (PRG) Pattern
        if ($success) {
            // Set a success message in the FlashMessage before redirecting
            FlashMessage::set("Product '{$name}' added successfully!");
            // Redirect using the consistent BASE_PATH
            header("Location: " . BASE_PATH . "/products");
            exit;
        } else {
            // Set an error message
            FlashMessage::set("Error: Invalid input or failed to save product. Name: '{$name}', Price: '{$price}'.");
            // Redirect using the consistent BASE_PATH
            header("Location: " . BASE_PATH . "/products/new");
            exit;
        }
    }

    // Method to handle update request (POST)
    public function updateProduct(Request $request) {        
        // 1. Retrieve and sanitize POST data
        $id = (int) $request->post('product_id', 0);
        $name = $request->post('product_name', '');
        $price = (float) $request->post('product_price', 0);

        $this->validator->string($name, 'Product Name');
        $this->validator->number($price, 'Price');
        $this->validator->number($price, 'ID', 0);

        if ($this->validator->fails()) {
            FlashMessage::set($this->validator->getFirstError());
            
            header("Location: " . BASE_PATH . "/products");
            exit;            
        }

        // 2. Call the Model to handle the business logic/saving
        $success = $this->product->updateProduct($id, $name, $price);

        // 3. Post-Redirect-Get (PRG) Pattern
        if ($success) {
            // Set a success message in the FlashMessage before redirecting
            FlashMessage::set("Product '{$name}' updated successfully!");
            // Redirect using the consistent BASE_PATH
            header("Location: " . BASE_PATH . "/products");
            exit;
        } else {
            // Set an error message
            FlashMessage::set("Error: Invalid input or failed to update product. Name: '{$name}', Price: '{$price}'.");
            // Redirect using the consistent BASE_PATH
            header("Location: " . BASE_PATH . "/products");
            exit;
        }
    }

    // Handles POST request for deletion
    public function deleteProduct(Request $request) {        
        // 1. Retrieve and sanitize POST data
        $id = (int) $request->post('product_id', 0);
        
        // 2. Call the Model to handle the business logic/deleting
        $success = $this->product->deleteProduct($id);

        // 3. Post-Redirect-Get (PRG) Pattern
        if ($success) {
            // Set a success message in the session before redirecting
            FlashMessage::set("Product '{$id}' deleted successfully!");
        } else {
            // Set an error message
            FlashMessage::set($_SESSION['message'] = "Error: Invalid input or failed to delete product. Id: '{$id}'");
        }

        // Redirect using the consistent BASE_PATH
        header("Location: " . BASE_PATH . "/products");
        exit;
    }

}
