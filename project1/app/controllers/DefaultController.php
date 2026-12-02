<?php
require_once __DIR__ . '/ProductController.php';

class DefaultController
{
    public function index()
    {
        (new ProductController())->list();
    }
}
