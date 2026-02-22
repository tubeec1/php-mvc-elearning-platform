<?php 

class AuthModel{
  private $conn;
  public function __construct($con)
  {
    $this->conn = $con;
  }
  public function findByEmail($email){
    $stmt = $this->conn->prepare("select * from users where email=:email");
    $stmt->execute([
      ":email"=>$email
    ]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
  }
  public function signup($data){
    $profile_image = $data["profile_image"] ?? "default.png";
    $role = "student";
    $hashedPassword = password_hash($data["password"], PASSWORD_DEFAULT);
    $stmt = $this->conn->prepare("insert into users(full_name, email, password, role, profile_image) values(:full_name, :email, :password, :role, :profile_image)");

    $stmt->execute([
      ":full_name"=>$data["full_name"],
      ":email"=>$data["email"],
      ":password"=>$hashedPassword,
      ":role"=>$role,
      ":profile_image"=>$profile_image
    ]);

    return [
      "status"=>true,
      "message"=>"successfully created this user",
      "data"=>[
        "full_name"=>$data["full_name"],
        "email"=>$data["email"],
        "role"=>$role,
        "profile_image"=>$profile_image
      ]
    ];

  }

  public function updateUser($email, $full_name, $profile_image){
    $stmt = $this->conn->prepare("update users set full_name=:full_name, profile_image=:profile_image where email=:email");
    $stmt->execute([
      "full_name"=>$full_name,
      "profile_image"=>$profile_image,
      "email"=>$email
    ]);
    return [
      "status"=>true,
      "message"=>"successfully updated this user $email"
    ];

  }

 
}


?>