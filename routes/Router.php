
<?php
class Router {
    private $routes = [];

    public function __construct() {
        $this->addRoute('login', 'AuthController', 'login');
        $this->addRoute('logout', 'AuthController', 'logout');

        $this->addRoute('students', 'StudentController', 'index');
        $this->addRoute('student-detail', 'StudentController', 'detail');
        $this->addRoute('student-create', 'StudentController', 'create');
        $this->addRoute('student-edit', 'StudentController', 'edit');
        $this->addRoute('student-delete', 'StudentController', 'delete');

        $this->addRoute('majors', 'MajorController', 'index');
    }

    private function addRoute($action, $controller, $method) {
        $this->routes[$action] = [
            'controller' => $controller,
            'method' => $method
        ];
    }

    public function dispatch() {
        $action = $_GET['action'] ?? 'students';

        if (array_key_exists($action, $this->routes)) {
            $controllerName = $this->routes[$action]['controller'];
            $methodName = $this->routes[$action]['method'];

            $controllerFile = __DIR__
                . "/../app/controllers/"
                . $controllerName
                . ".php";

            if (file_exists($controllerFile)) {
                require_once $controllerFile;

                $controllerObject = new $controllerName();

                $id = $_GET['id'] ?? null;

                if ($id !== null) {
                    $controllerObject->$methodName($id);
                } else {
                    $controllerObject->$methodName();
                }
            } else {
                die("Lỗi hệ thống: Không tìm thấy Controller: "
                    . $controllerName);
            }
        } else {
            http_response_code(404);

            echo "<h1 style='text-align:center; margin-top:50px;'>
                404 - Trang bạn yêu cầu không tồn tại!
            </h1>";
        }
    }
}
