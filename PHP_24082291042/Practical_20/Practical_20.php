<?php
function checkNumber($num) {
    if($num < 0) {
        throw new Exception("Number cannot be negative.");
    }
    return $num;
}

try {
    $number = -5;
    $result = checkNumber($number);
    echo "Number is: " . $result;

} catch(Exception $e) {
    echo "Exception Message: " . $e->getMessage();

} finally {
    echo "<br>Execution completed.";
}
?>