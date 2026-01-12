<?php


$array = json_decode(file_get_contents("php://input"), true);

if (isset($array["name"]) && isset($array["age"])) {

    $array= [
        "status" => "success",
        "message" => "Data received",
        "data" => [
            "name" => $array["name"],
            "age" => $array["age"]
        ]
    ];
    echo json_encode($array);

    http_response_code(201);

} else {
    $arr = [
        "status" => "error",
        "error_type" => "name and age must sent using POST method only"
    ];
    http_response_code(400);
    echo json_encode($arr);
}

?>
