
<?php

header("Content-Type: application/json");

require_once "db.php";

$sql = "SELECT id, name, category, price, image, description
        FROM menu_items
        WHERE availability = 1
        ORDER BY id ASC";

$result = $conn->query($sql);

$foods = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $row["price"] = (float)$row["price"];
        $foods[] = $row;
    }

    echo json_encode([
        "success" => true,
        "foods" => $foods
    ]);
} else {
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to fetch menu items."
    ]);
}

$conn->close();

?>
