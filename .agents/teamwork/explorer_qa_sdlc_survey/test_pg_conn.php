<?php
$conn = @pg_connect("host=localhost port=5432 dbname=vgh2025 user=postgres password=Naxo_85721");
if ($conn) {
    echo "CONNECTED TO POSTGRESQL SUCCESS\n";
    $res = pg_query($conn, "SELECT table_name FROM information_schema.tables WHERE table_schema='public'");
    $tables = [];
    while ($row = pg_fetch_assoc($res)) {
        $tables[] = $row['table_name'];
    }
    echo "Tables: " . implode(', ', $tables) . "\n";
    foreach ($tables as $t) {
        $cnt = pg_fetch_result(pg_query($conn, "SELECT count(*) FROM $t"), 0, 0);
        echo "  $t: $cnt rows\n";
    }
} else {
    echo "FAILED TO CONNECT: " . error_get_last()['message'] . "\n";
}
