<?php 

require_once __DIR__ . "/../models/CourseModel.php";
require_once __DIR__ . "/../helper/responseJson.php";

class CourseController{
  private $courseModel;
  public function __construct($conn)
  {
    $this->courseModel = new CourseModel($conn);
  }
  public function getCourses(){
    $res = $this->courseModel->getCourses();
    responseJson($res);
  }
  public function popularCourses(){
    $res = $this->courseModel->popularCourses();
    responseJson($res);
  }
  public function getStudentCourses(){
    $jwtHandler = new JWTHandler();
    $data = $jwtHandler->verifyToken();
    $res = $this->courseModel->getStudentCourses($data->user->id);
    responseJson($res);
  }
}


?>