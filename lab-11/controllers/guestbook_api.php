<?php

class Guestbook_Api extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("myguestbookmodel");
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
        header("Content-Type: application/json");    
    }

    public function index($id = null) {
        $method = $_SERVER['REQUEST_METHOD'];

        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit;
        }

        switch ($method) {

            // GET /guestbookapi
            // GET /guestbookapi/{id}
            case 'GET':
                if ($id === null) {
                    echo json_encode($this->model->readAll());
                } else {
                    $data = $this->model->readById($id);
                    if ($data) echo json_encode($data);
                    else {
                        http_response_code(404);
                        echo json_encode(["error" => "Entry not found"]);
                    }
                }
                break;

            // POST /guestbookapi
            case 'POST':
                $raw = file_get_contents("php://input");
                parse_str($raw, $input);

                if (!$input) {
                    http_response_code(400);
                    echo json_encode(["error" => "Missing body"]);
                    return;
                }

                $this->model->create($input);
                http_response_code(201);
                echo json_encode(["status" => "created"]);
                break;

            // PUT /guestbookapi/{id}
            case 'PUT':
                if ($id === null) {
                    http_response_code(400);
                    echo json_encode(["error" => "Missing ID"]);
                    return;
                }

                $raw = file_get_contents("php://input");
                parse_str($raw, $input);

                $ok = $this->model->update($input);
                if ($ok) echo json_encode(["status" => "updated"]);
                else {
                    http_response_code(404);
                    echo json_encode(["error" => "Entry not found"]);
                }
                break;

            // DELETE /guestbookapi/{id}
            case 'DELETE':
                if ($id === null) {
                    http_response_code(400);
                    echo json_encode(["error" => "Missing ID"]);
                    return;
                }

                $ok = $this->model->delete($id);
                if ($ok) echo json_encode(["status" => "deleted"]);
                else {
                    http_response_code(404);
                    echo json_encode(["error" => "Entry not found"]);
                }
                break;

            default:
                http_response_code(405);
                echo json_encode(["error" => "Method not allowed"]);
        }
    }
}

?>