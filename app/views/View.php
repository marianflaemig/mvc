<?php
// app/view.php
namespace App\views;

class View {
    protected $template;

    public function __construct($template) {
        $this -> template = $template;        
    }

    public function render($data = []) {
        // extract variables from data array
        // e.g. $data['title'] becomes $title
        extract($data);

        // Render the specific template file into a variable
        ob_start();
        require "app/templates/{$this -> template}.php";
        $content = ob_get_clean();

        // Now, render the main layout, which will use the $content variable
        ob_start();
        require "app/templates/layout.php";
        echo ob_get_clean();
    }
}

?>