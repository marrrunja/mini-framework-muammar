<?php

use App\Config\View;

require_once __DIR__ .'/../../Config/bootstrap.php';


$data = [
    "styles" => [
        render_styles("css/style.css"),
    ],
    "title" => "hello World",
];


?>



<?php View::render("welcome", $data) ?>