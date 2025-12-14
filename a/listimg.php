<?php

include 'setup.php';

$d = dir($sp['imgfiles']);

while ( $entry = $d->read() ) {
   $file_parts = pathinfo($entry);
   if($file_parts['extension']) {
    $imgs[$file_parts["filename"]] = $file_parts["filename"] . '.' . $file_parts['extension'];
   }
}
$d->close();

krsort($imgs); //сортировка в обрате

//foreach (array_reverse($imgs) as $value) {
foreach ($imgs as $fn) {
  $file_parts = pathinfo($fn);
  $s = '<img src="' . $sp['imgwww'] . $fn;
  $s = $s . '" width="100%" onclick="si(' . $file_parts['filename'] . ')"><br>' . PHP_EOL;
  echo $s;
}

?>