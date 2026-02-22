<?php 
require_once __DIR__ . "/../models/CategoriesModel.php";

class CategoriesController{
  private $categoriesModel;
  public function __construct($conn)
  {
    $this->categoriesModel = new CategoriesModel($conn);
  }
  public function getCategories(){
    $res = $this->categoriesModel->getCategories();
    responseJson($res);
  }
}


?>