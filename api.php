<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, X-API-Key");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

include 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$id     = isset($_GET['id']) ? intval($_GET['id']) : null;
$type   = isset($_GET['type']) ? $_GET['type'] : null;
$input  = json_decode(file_get_contents("php://input"), true);

switch ($method) {
    case 'GET':
        if ($id) {
            $stmt = $conn->prepare("SELECT * FROM tasks WHERE id = :id");
            $stmt->execute(['id' => $id]);
            $task = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$task) {
                http_response_code(404);
                echo json_encode([
                    "status"  => "error",
                    "message" => "Task dengan ID $id tidak ditemukan."
                ]);
                exit;
            }

            http_response_code(200);
            echo json_encode([
                "status" => "success",
                "data"   => $task
            ]);
        } else {
            if ($type) {
                $stmt = $conn->prepare("SELECT * FROM tasks WHERE type = :type ORDER BY id DESC");
                $stmt->execute(['type' => $type]);
            } else {
                $stmt = $conn->prepare("SELECT * FROM tasks ORDER BY id DESC");
                $stmt->execute();
            }
            $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

            http_response_code(200);
            echo json_encode([
                "status" => "success",
                "data"   => $tasks
            ]);
        }
        break;

    case 'POST':
        $name        = isset($input['name']) ? trim($input['name']) : '';
        $description = isset($input['description']) ? trim($input['description']) : '';
        $status      = isset($input['status']) ? $input['status'] : 'Pending';
        $taskType    = isset($input['type']) ? $input['type'] : 'Personal';

        if ($name === '' || $description === '') {
            http_response_code(400);
            echo json_encode([
                "status"  => "error",
                "message" => "Field 'name' dan 'description' wajib diisi."
            ]);
            exit;
        }

        if (!in_array($status, ['Pending', 'Completed'])) {
            http_response_code(400);
            echo json_encode([
                "status"  => "error",
                "message" => "Status harus 'Pending' atau 'Completed'."
            ]);
            exit;
        }

        $sql = "INSERT INTO tasks (name, description, status, type) VALUES (:name, :description, :status, :type)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            'name'        => $name,
            'description' => $description,
            'status'      => $status,
            'type'        => $taskType
        ]);

        $newId = $conn->lastInsertId();

        $log = "[" . date('Y-m-d H:i:s') . "] [API POST] Tugas ditambahkan: $name ($taskType)\n";
        file_put_contents('log.txt', $log, FILE_APPEND);

        http_response_code(201);
        echo json_encode([
            "status"  => "success",
            "message" => "Tugas berhasil dibuat.",
            "data"    => [
                "id"          => intval($newId),
                "name"        => $name,
                "description" => $description,
                "status"      => $status,
                "type"        => $taskType
            ]
        ]);
        break;

    case 'PUT':
    case 'PATCH':
        if (!$id) {
            http_response_code(400);
            echo json_encode([
                "status"  => "error",
                "message" => "Parameter 'id' wajib disertakan pada URL."
            ]);
            exit;
        }

        $check = $conn->prepare("SELECT * FROM tasks WHERE id = :id");
        $check->execute(['id' => $id]);
        $existing = $check->fetch(PDO::FETCH_ASSOC);

        if (!$existing) {
            http_response_code(404);
            echo json_encode([
                "status"  => "error",
                "message" => "Task dengan ID $id tidak ditemukan."
            ]);
            exit;
        }

        $name        = isset($input['name']) ? trim($input['name']) : $existing['name'];
        $description = isset($input['description']) ? trim($input['description']) : $existing['description'];
        $status      = isset($input['status']) ? $input['status'] : $existing['status'];

        if ($name === '' || $description === '') {
            http_response_code(400);
            echo json_encode([
                "status"  => "error",
                "message" => "Field 'name' dan 'description' tidak boleh kosong."
            ]);
            exit;
        }

        if (!in_array($status, ['Pending', 'Completed'])) {
            http_response_code(400);
            echo json_encode([
                "status"  => "error",
                "message" => "Status tidak valid."
            ]);
            exit;
        }

        $sql = "UPDATE tasks SET name = :name, description = :description, status = :status WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            'name'        => $name,
            'description' => $description,
            'status'      => $status,
            'id'          => $id
        ]);

        http_response_code(200);
        echo json_encode([
            "status"  => "success",
            "message" => "Tugas berhasil diperbarui.",
            "data"    => [
                "id"          => $id,
                "name"        => $name,
                "description" => $description,
                "status"      => $status,
                "type"        => $existing['type']
            ]
        ]);
        break;

    case 'DELETE':
        if (!$id) {
            http_response_code(400);
            echo json_encode([
                "status"  => "error",
                "message" => "Parameter 'id' wajib disertakan pada URL."
            ]);
            exit;
        }

        $check = $conn->prepare("SELECT * FROM tasks WHERE id = :id");
        $check->execute(['id' => $id]);
        if (!$check->fetch(PDO::FETCH_ASSOC)) {
            http_response_code(404);
            echo json_encode([
                "status"  => "error",
                "message" => "Task dengan ID $id tidak ditemukan."
            ]);
            exit;
        }

        $stmt = $conn->prepare("DELETE FROM tasks WHERE id = :id");
        $stmt->execute(['id' => $id]);

        http_response_code(200);
        echo json_encode([
            "status"  => "success",
            "message" => "Tugas dengan ID $id berhasil dihapus."
        ]);
        break;

    default:
        http_response_code(405);
        echo json_encode([
            "status"  => "error",
            "message" => "Method $method tidak diizinkan."
        ]);
        break;
}
?>