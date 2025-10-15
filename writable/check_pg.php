<?php
$conn = @pg_connect("host=localhost port=5432 dbname=vgh2025 user=postgres password=1234");
if ($conn) {
    echo "OK";
    pg_close($conn);
    exit(0);
} else {
    $err = error_get_last();
    echo "FAIL: ";
    echo print_r($err, true);
    exit(1);
}
