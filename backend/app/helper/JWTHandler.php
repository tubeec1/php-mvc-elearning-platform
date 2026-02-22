<?php 

require_once __DIR__ . "/../../vendor/autoload.php";

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JWTHandler{
  private $secretKey = "mohamedSuleyman813@1HabibaMohamudAli@70aminaIbrahim@2";
  public function generateToken($user){
    $payload = [
      "iat"=>time(),
      "exp"=>time()+3600,
      "user"=>[
        "id"=>$user["id"],
        "full_name"=>$user["full_name"],
        "email"=>$user["email"],
        "role"=>$user["role"]
      ]
    ];

    $token = JWT::encode($payload, $this->secretKey, "HS256");
    return $token;
  }

  public function verifyToken(){
    $headers = getallheaders();
    if(!isset($headers["Authorization"])){
      return [
         "status" => false,
         "message" => "Token expired or invalid"
      ];
    }

    $authorization = $headers["Authorization"];
    $token = trim(str_replace("Bearer ", "", $authorization));
    try{
      return JWT::decode($token, new Key($this->secretKey, "HS256"));
    }catch(Exception $e){
      return false;
    }
  }
}


?>