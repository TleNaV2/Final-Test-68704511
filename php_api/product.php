<?php
header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

$host = "localhost";
$username = "root";
$password = "";
$dbname = "db_product";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $method = $_SERVER['REQUEST_METHOD'];
    $action = isset($_GET['action']) ? $_GET['action'] : '';
    $input = json_decode(file_get_contents("php://input"), true);
    if ($method == 'GET') {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $stmt = $conn->prepare("SELECT * FROM products WHERE id = :id");
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($result) {
                echo json_encode($result);
            } else {
                http_response_code(404);
                echo json_encode(["message" => "Product not found"]);
            }
        } else {
            $stmt = $conn->prepare("SELECT * FROM products ORDER BY id DESC");
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($result);
        }
    }
    else if ($method == 'POST') {
        if (isset($input['action']) && $input['action'] == 'create') {
            $name = isset($input['name']) ? $input['name'] : '';
            $description = isset($input['description']) ? $input['description'] : '';
            $price = isset($input['price']) ? $input['price'] : 0;
            $num = isset($input['num']) ? $input['num'] : 0;

            if (!$name || !$price || !$num) {
                http_response_code(400);
                echo json_encode(["success" => false, "message" => "Missing required fields"]);
                exit;
            }

            $stmt = $conn->prepare("INSERT INTO products (name, description, price, num) VALUES (:name, :description, :price, :num)");
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':price', $price);
            $stmt->bindParam(':num', $num);
            
            if ($stmt->execute()) {
                echo json_encode(["success" => true, "message" => "Product added successfully"]);
            } else {
                http_response_code(500);
                echo json_encode(["success" => false, "message" => "Failed to add product"]);
            }
        }
    }
    else if ($method == 'PUT') {
        $id = isset($input['id']) ? $input['id'] : (isset($_GET['id']) ? $_GET['id'] : null);
        if (!$id) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "ID is required"]);
            exit;
        }

        $name = isset($input['name']) ? $input['name'] : null;
        $description = isset($input['description']) ? $input['description'] : null;
        $price = isset($input['price']) ? $input['price'] : null;
        $num = isset($input['num']) ? $input['num'] : null;

        $updateFields = [];
        $params = array(':id' => $id);

        if ($name !== null) {
            $updateFields[] = "name = :name";
            $params[':name'] = $name;
        }
        if ($description !== null) {
            $updateFields[] = "description = :description";
            $params[':description'] = $description;
        }
        if ($price !== null) {
            $updateFields[] = "price = :price";
            $params[':price'] = $price;
        }
        if ($num !== null) {
            $updateFields[] = "num = :num";
            $params[':num'] = $num;
        }

        if (empty($updateFields)) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "No fields to update"]);
            exit;
        }

        $sql = "UPDATE products SET " . implode(", ", $updateFields) . " WHERE id = :id";
        $stmt = $conn->prepare($sql);
        
        if ($stmt->execute($params)) {
            echo json_encode(["success" => true, "message" => "Product updated successfully"]);
        } else {
            http_response_code(500);
            echo json_encode(["success" => false, "message" => "Failed to update product"]);
        }
    }
    else if ($method == 'DELETE') {
        $id = isset($input['id']) ? $input['id'] : (isset($_GET['id']) ? $_GET['id'] : null);
        if (!$id) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "ID is required"]);
            exit;
        }

        $stmt = $conn->prepare("DELETE FROM products WHERE id = :id");
        $stmt->bindParam(':id', $id);
        
        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "Product deleted successfully"]);
        } else {
            http_response_code(500);
            echo json_encode(["success" => false, "message" => "Failed to delete product"]);
        }
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Connection failed: " . $e->getMessage()
    ]);
}
?>
