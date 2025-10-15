<?php
// Inspecciona la estructura y primeras filas de la tabla 'sectores'
$conn = @pg_connect("host=localhost port=5432 dbname=vgh2025 user=postgres password=1234");
if (!$conn) {
    echo json_encode(['error' => 'no connection']);
    exit(1);
}

$res = pg_query($conn, "SELECT * FROM sectores LIMIT 5");
if (!$res) {
    echo json_encode(['error' => pg_last_error($conn)]);
    pg_close($conn);
    exit(1);
}

$rows = [];
while ($row = pg_fetch_assoc($res)) {
    $rows[] = $row;
}

$columns = pg_fetch_all_columns($res); // won't work for assoc; instead use pg_field_name
$fields = [];
for ($i=0; $i<pg_num_fields($res); $i++) {
    $fields[] = pg_field_name($res, $i);
}

echo json_encode(['fields' => $fields, 'rows' => $rows], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
pg_close($conn);
