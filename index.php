<?php 
$development_mode = true;
$production_mode = false;
if($development_mode){
    ini_set('display_errors', 1);
}
include 'core/functions.php';
include 'routes/web.php';
