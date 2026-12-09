
<?php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/MajorModel.php';

class MajorController {
    private $majorModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit;
        }

        $this->majorModel = new MajorModel(new DataBase());
    }

    public function index() {
        $isAdmin = $_SESSION['user']['role'] === 'admin';
        $error = '';

        if (empty($_SESSION['major_csrf'])) {
            $_SESSION['major_csrf'] = bin2hex(random_bytes(32));
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$isAdmin) {
                http_response_code(403);
                exit("Bạn không có quyền thực hiện chức năng này.");
            }

            $token = $_POST['csrf'] ?? '';

            if (
                !is_string($token) ||
                !hash_equals($_SESSION['major_csrf'], $token)
            ) {
                http_response_code(403);
                exit("Yêu cầu không hợp lệ.");
            }

            $operation = $_POST['operation'] ?? '';
            $code = strtoupper(trim($_POST['major_code'] ?? ''));
            $name = trim($_POST['major_name'] ?? '');

            try {
                if ($operation === 'create') {
                    if (!preg_match('/^[A-Z0-9]{1,5}$/', $code)) {
                        $error = "Mã ngành phải có 1 đến 5 ký tự chữ hoặc số.";
                    } elseif ($name === '' || mb_strlen($name) > 100) {
                        $error = "Tên ngành phải có từ 1 đến 100 ký tự.";
                    } elseif ($this->majorModel->findById($code)) {
                        $error = "Mã chuyên ngành đã tồn tại.";
                    } else {
                        $this->majorModel->create($code, $name);
                        header("Location: index.php?action=majors&status=created");
                        exit;
                    }
                } elseif ($operation === 'update') {
                    if (!$this->majorModel->findById($code)) {
                        $error = "Không tìm thấy chuyên ngành.";
                    } elseif ($name === '' || mb_strlen($name) > 100) {
                        $error = "Tên ngành phải có từ 1 đến 100 ký tự.";
                    } else {
                        $this->majorModel->update($code, $name);
                        header("Location: index.php?action=majors&status=updated");
                        exit;
                    }
                } elseif ($operation === 'delete') {
                    if (!$this->majorModel->findById($code)) {
                        $error = "Không tìm thấy chuyên ngành.";
                    } elseif ($this->majorModel->hasClasses($code)) {
                        $error = "Không thể xóa vì chuyên ngành đang có lớp học.";
                    } else {
                        $this->majorModel->delete($code);
                        header("Location: index.php?action=majors&status=deleted");
                        exit;
                    }
                } else {
                    $error = "Thao tác không hợp lệ.";
                }
            } catch (PDOException $e) {
                $error = "Không thể lưu dữ liệu. Vui lòng kiểm tra lại.";
            }
        }

        $majors = $this->majorModel->all();
        $editMajor = null;

        if ($isAdmin && isset($_GET['edit'])) {
            $editMajor = $this->majorModel->findById($_GET['edit']);
        }

        require __DIR__ . '/../views/majors/index.php';
    }
}
