<?php

class CategoriesModel{
  private $conn;
  public function __construct($con)
  {
    $this->conn = $con;
  }
  public function getCategories(){
    $stmt = $this->conn->prepare("SELECT 
      categories.id,
      categories.name,
      COUNT(courses.id) AS total_courses

      FROM categories

      LEFT JOIN courses 
          ON courses.category_id = categories.id

      GROUP BY categories.id, categories.name

      ORDER BY categories.name ASC;
      "
    );
    $stmt->execute();
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return [
      "status"=>true,
      "message"=>"all categories are here",
      "categories"=>$categories
    ];
  }
}

?>