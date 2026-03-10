<?php
// Array with names
$a[] = "Aerizt";
$a[] = "Aprillana";
$a[] = "Ahmad Faruk";
$a[] = "Caroline";
$a[] = "Dave";         
$a[] = "Denis";
$a[] = "Dharma";
$a[] = "Felix";
$a[] = "Fenny";
$a[] = "Forbe";
$a[] = "Gabriel";
$a[] = "Gerald";
$a[] = "Jo Calvin";
$a[] = "John";
$a[] = "Jordan";
$a[] = "Joshua";
$a[] = "Juan";
$a[] = "Keeyleen";
$a[] = "loVieko";
$a[] = "Marvel";
$a[] = "Moshe";
$a[] = "Nathanael";
$a[] = "Nicholas";
$a[] = "Nur Azira";
$a[] = "Puspita";
$a[] = "Quincey";
$a[] = "Radhit";
$a[] = "Regina";
$a[] = "Reynard";
$a[] = "Ryo";
$a[] = "Samuel";
$a[] = "Valentino";
$a[] = "Zanvil Kendru";

// get the q parameter from URL
$q = $_REQUEST["q"];

$hint = "";

// lookup all hints from array if $q is different from ""
if ($q !== "") {
  $q = strtolower($q);
  $len=strlen($q);
  foreach($a as $name) {
    if (stristr($q, substr($name, 0, $len))) {
      if ($hint === "") {
        $hint = $name;
      } else {
        $hint .= ", $name";
      }
    }
  }
}

// Output "no suggestion" if no hint was found or output correct values
echo $hint === "" ? "no suggestion" : $hint;

?>