<?php
define("PATH", dirname(__DIR__));
require_once(PATH."/src/Core/Router.php");




$route = new Router();
$route->redirection();