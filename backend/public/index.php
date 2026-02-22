<?php 

header("access-control-allow-origin: *");
header("access-control-allow-methods: GET,POST,PUT,DELETE");
header("access-control-allow-headers: Content-Type, Authorization");

require_once __DIR__. "/../app/routes/api.php";


?>