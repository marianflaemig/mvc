<?php
// app/controller/HomeController.php
namespace App\controller;

use App\views\View;
use App\core\Request;

class HomeController {
    
    public function home(Request $request) {
        $data = [
            'page_title' => 'Welcome to Simple PHP MVC (Repository Pattern)',
            'content' => 'This is a small project that shows the Model-View-Controller Logic approach.',
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        $view = new View('home');
        $view->render($data);
    }
}
    