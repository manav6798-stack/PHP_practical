<?php

$filename = "sample.txt";

$file = fopen($filename, "w");   
fwrite($file, "Hello Manav!\n");
fwrite($file, "This is a PHP File Handling Example.");
fclose($file);
echo "File created and data written successfully.<br>";

$file = fopen($filename, "r");
echo "<h3>Reading File Content:</h3>";
while(!feof($file)){
    echo fgets($file) . "<br>";
}
fclose($file);

if(file_exists($filename)){
    echo "File exists.<br>";
} else {
    echo "File does not exist.<br>";
}

$newname = "new_sample.txt";
if(rename($filename, $newname)){
    echo "File renamed to $newname <br>";
}

$dirname = "test_directory";

if(!file_exists($dirname)){
    mkdir($dirname);
    echo "Directory created.<br>";
}

if(is_dir($dirname)){
    $dir = opendir($dirname);
    echo "Directory opened successfully.<br>";
    closedir($dir);
}

if(file_exists($newname)){
    unlink($newname);
    echo "File deleted successfully.<br>";
}

if(file_exists($dirname)){
    rmdir($dirname);
    echo "Directory removed successfully.<br>";
}
?>