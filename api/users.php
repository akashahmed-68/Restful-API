<?php

header('Content-Type: application/json');

require_once '../config/database.php';
require_once '../model/user.php';

$db = (new Database())->connection();

$user = new User($db);

$method = $_SERVER['REQUEST_METHOD'];

try {

    switch ($method) {

        case 'GET':

            if (isset($_GET['id'])) {

                $result = $user->getById(
                    (int) $_GET['id']
                );

                if (!$result) {

                    http_response_code(404);

                    echo json_encode([
                        'success' => false,
                        'message' => 'User not found'
                    ]);

                    exit;
                }

                echo json_encode([
                    'success' => true,
                    'data' => $result
                ]);

            } else {

                echo json_encode([
                    'success' => true,
                    'data' => $user->getAll()
                ]);
            }

        break;

        case 'POST':

            $data = json_decode(
                file_get_contents('php://input'),
                true
            );

            if (
                empty($data['name']) ||
                empty($data['email'])
            ) {

                http_response_code(422);

                echo json_encode([
                    'success' => false,
                    'message' => 'Name and Email required'
                ]);

                exit;
            }

            $user->create(
                $data['name'],
                $data['email']
            );

            http_response_code(201);

            echo json_encode([
                'success' => true,
                'message' => 'User created successfully'
            ]);

        break;

        case 'PUT':

            if (!isset($_GET['id'])) {

                http_response_code(400);

                echo json_encode([
                    'success' => false,
                    'message' => 'User ID required'
                ]);

                exit;
            }

            $data = json_decode(
                file_get_contents('php://input'),
                true
            );

            if (
                empty($data['name']) ||
                empty($data['email'])
            ) {

                http_response_code(422);

                echo json_encode([
                    'success' => false,
                    'message' => 'Name and Email required'
                ]);

                exit;
            }

            $user->update(
                (int) $_GET['id'],
                $data['name'],
                $data['email']
            );

            echo json_encode([
                'success' => true,
                'message' => 'User updated successfully'
            ]);

        break;

        case 'DELETE':

            if (!isset($_GET['id'])) {

                http_response_code(400);

                echo json_encode([
                    'success' => false,
                    'message' => 'User ID required'
                ]);

                exit;
            }

            $user->delete(
                (int) $_GET['id']
            );

            echo json_encode([
                'success' => true,
                'message' => 'User deleted successfully'
            ]);

        break;

        default:

            http_response_code(405);

            echo json_encode([
                'success' => false,
                'message' => 'Method Not Allowed'
            ]);
    }

} catch (Exception $e) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}