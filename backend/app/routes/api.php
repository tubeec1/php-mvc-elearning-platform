<?php 
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../controllers/CourseController.php";
require_once __DIR__ . "/../controllers/CategoriesController.php";
require_once __DIR__ . "/../controllers/AuthController.php";

$method = $_SERVER["REQUEST_METHOD"];
$url = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);

$base_url = "/mvc/backend/public";
$url = str_replace($base_url, "", $url);

$routes = [
  "GET" => [
    "/api/courses/{id}" => [CourseController::class, "getCourse"],
    "/api/courses" => [CourseController::class, "getCourses"],
     "/api/student_courses" => [CourseController::class, "getStudentCourses"],
    "/api/categories" => [CategoriesController::class, "getCategories"],
     "/api/popular_courses" => [CourseController::class, "popularCourses"],
     "/api/user/me" => [AuthController::class, "checkUser"]
  ],
  "POST" => [
    "/api/signup" => [AuthController::class, "signup"],
    "/api/login" => [AuthController::class, "login"],
    "/api/user"=>[AuthController::class, "updateUser"]
    
  ],
  "PUT" => [
   
  ]
];

foreach($routes[$method] as $routs => $handler){

  $pattern = preg_replace("#\{id\}#", "(\d+)", $routs);

  if(preg_match("#^$pattern$#", $url, $matches)){

    $id = $matches[1] ?? null;

    if($id){
      [$ControllerName,$action] = $handler; 
      $controller = new $ControllerName($conn);
      $controller->$action($id);
    } else {
      [$ControllerName,$action] = $handler; 
      $controller = new $ControllerName($conn);
      $controller->$action();
    }

  }
}

?>
