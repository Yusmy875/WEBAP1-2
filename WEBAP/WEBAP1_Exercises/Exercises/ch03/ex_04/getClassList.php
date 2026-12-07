<?php
$classes = array("4TPIF", "3TPIF", "2TPIF", "1TPIF", "4GIG", "3GIG", "2GIG", "1GIG");

$result="";
foreach ($classes as $class) {
    $result .= "<li>" . $class . "</li>";
}
echo $result;
?>
