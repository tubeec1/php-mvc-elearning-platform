<?php

function responseJson($data, $code=200){
  http_response_code($code);
  echo json_encode($data, JSON_PRETTY_PRINT);
}


?>