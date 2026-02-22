<?php

require_once __DIR__ . "/../models/AuthModel.php";
require_once __DIR__ ."/../helper/JWTHandler.php";

class AuthController{
  private $authModel;
  public function __construct($conn)
  {
    $this->authModel = new AuthModel($conn);
  }
  public function signup()
  {
      $full_name = $_POST["full_name"] ?? "";
      $email     = $_POST["email"] ?? "";
      $password  = $_POST["password"] ?? "";

      // ✅ Validation
      if (empty($full_name) || empty($email) || empty($password)) {
          responseJson([
              "status" => false,
              "message" => "Full name, email, password are required"
          ]);
          exit;
      }

      // ✅ Check if email exists
      $existingUser = $this->authModel->findByEmail($email);

      if ($existingUser) {
          responseJson([
              "status" => false,
              "message" => "This email already exists"
          ]);
          exit;
      }

      // ✅ Default image
      $profile_path = "default.png";

      // ✅ Upload Image
      if (isset($_FILES["profile_image"]) && $_FILES["profile_image"]["error"] === 0) {

          $allowedTypes = ["image/jpeg", "image/png", "image/jpg"];

          if (!in_array($_FILES["profile_image"]["type"], $allowedTypes)) {
              responseJson([
                  "status" => false,
                  "message" => "Only JPG and PNG images allowed"
              ]);
              exit;
          }

          $uploadDir = __DIR__ . "/../../public/storage/img/";

          if (!is_dir($uploadDir)) {
              mkdir($uploadDir, 0777, true);
          }

          $fileName = time() . "_" . basename($_FILES["profile_image"]["name"]);
          $targetFile = $uploadDir . $fileName;

          if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $targetFile)) {
              $profile_path = "storage/img/" . $fileName;
          }
      }

      // ✅ Save User
      $res = $this->authModel->signup([
          "full_name" => $full_name,
          "email" => $email,
          "password" => $password,
          "profile_image" => $profile_path
      ]);

      responseJson($res);
  }


  public function login(){
    $data = json_decode(file_get_contents("php://input"),true);
    if(!isset($data["email"], $data["password"])){
      responseJson([
        "status"=>false,
        "message"=>"email, password all are requires"
      ]);
      exit;
    }

    $existingUser = $this->authModel->findByEmail($data["email"]);

    if(!$existingUser){
       responseJson([
        "status"=>false,
        "message"=>"this email is not exist",
        "email"=>$data["email"]
      ]);
      exit;
    }

    $isPasswordCorrect = password_verify($data["password"], $existingUser["password"]);
    if($isPasswordCorrect == false){
      responseJson([
        "status"=>false,
        "message"=>"password is incorrect",
        "password"=>$data["password"]
      ]);
      exit;
    }

    $jwtHandler = new JWTHandler();

    $token = $jwtHandler->generateToken($existingUser);
    

    responseJson([
      "status"=>true,
      "message"=>"successfully logged in",
      "token"=>$token,
      "data"=>[
        "id"=>$existingUser["id"],
        "full_name"=>$existingUser["full_name"],
        "email"=>$existingUser["email"],
        "role"=>$existingUser["role"],
        "profile_image"=>$existingUser["profile_image"]
      ]
    ]);
  }

  public function checkUser(){
    $jwtHandler = new JWTHandler();
    $user = $jwtHandler->verifyToken();
     if (!$user) {
        return responseJson([
            "status" => false,
            "message" => "Invalid or missing token"
        ], 401);
    }

   
    

    $fullUserInfo = $this->authModel->findByEmail($user->user->email);



    return responseJson([
        "status" => true,
        "user" => [
          "id"=>$fullUserInfo["id"],
          "full_name"=>$fullUserInfo["full_name"],
          "email"=>$fullUserInfo["email"],
          "role"=>$fullUserInfo["role"],
          "profile_image"=>$fullUserInfo["profile_image"]
        ]
    ]);
  }

  public function updateUser(){
    $email = $_POST["email"];
    $full_name = $_POST["full_name"];
    $profile = $_FILES["profile_image"];
    $profile_img = "";
    if(isset($profile["name"]) && $profile["error"] == 0){
      $uploadDir = __DIR__ . "/../../public/storage/img/";

      if(!is_dir($uploadDir)){
        mkdir($uploadDir, 0777, true);
      }
      $fileName = time() . "_" . basename($profile["name"]);
      $targetFile = $uploadDir . $fileName;
      if(move_uploaded_file($profile["tmp_name"], $targetFile)){
        $profile_img = "storage/img/". $fileName;
      }
    }
    $user = $this->authModel->findByEmail($email);
    if(!$user){
      responseJson([
        "status"=>false,
        "message"=>"This user not exist"
      ]);
    }

    $res = $this->authModel->updateUser($email, $full_name, $profile_img);
    responseJson($res);
  }
}



?>