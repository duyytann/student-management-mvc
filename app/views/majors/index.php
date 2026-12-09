
<?php
require_once __DIR__ . '/../layouts/header.php';

function hienThi($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$messages = [
    'created' => 'Thêm chuyên ngành thành công!',
    'updated' => 'Cập nhật chuyên ngành thành công!',
    'deleted' => 'Xóa chuyên ngành thành công!'
];

$status = $_GET['status'] ?? '';
?>

<div class="col-12">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">QUẢN LÝ CHUYÊN NGÀNH</h3>
        <a href="index.php?action=students"
           class="btn btn-secondary">
            Quay lại sinh viên
        </a>
    </div>

    <?php if (isset($messages[$status])): ?>
        <div class="alert alert-success">
            <?= hienThi($messages[$status]) ?>
        </div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger">
            <?= hienThi($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($isAdmin): ?>

    <div class="card mb-4 shadow-sm">

        <div class="card-header bg-primary text-white">
            <strong>
                <?= $editMajor ? 'SỬA CHUYÊN NGÀNH' : 'THÊM CHUYÊN NGÀNH' ?>
            </strong>
        </div>

        <div class="card-body">

            <form method="post" action="index.php?action=majors">

                <input type="hidden"
                       name="csrf"
                       value="<?= hienThi($_SESSION['major_csrf']) ?>">

                <input type="hidden"
                       name="operation"
                       value="<?= $editMajor ? 'update' : 'create' ?>">

                <div class="mb-3">
                    <label class="form-label">Mã chuyên ngành</label>

                    <input type="text"
                           name="major_code"
                           class="form-control"
                           maxlength="5"
                           pattern="[A-Za-z0-9]{1,5}"
                           value="<?= hienThi($editMajor['major_code'] ?? '') ?>"
                           <?= $editMajor ? 'readonly' : '' ?>
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tên chuyên ngành</label>

                    <input type="text"
                           name="major_name"
                           class="form-control"
                           maxlength="100"
                           value="<?= hienThi($editMajor['major_name'] ?? '') ?>"
                           required>
                </div>

                <button type="submit" class="btn btn-success">
                    <?= $editMajor ? 'Lưu thay đổi' : 'Thêm chuyên ngành' ?>
                </button>

                <?php if ($editMajor): ?>
                    <a href="index.php?action=majors"
                       class="btn btn-secondary">
                        Hủy sửa
                    </a>
                <?php endif; ?>

            </form>

        </div>
    </div>

    <?php endif; ?>

    <div class="card shadow-sm">

        <div class="card-header bg-dark text-white">
            <strong>DANH SÁCH CHUYÊN NGÀNH</strong>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped mb-0 align-middle">

                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Mã ngành</th>
                        <th>Tên chuyên ngành</th>

                        <?php if ($isAdmin): ?>
                            <th>Thao tác</th>
                        <?php endif; ?>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($majors as $index => $major): ?>

                    <tr>
                        <td><?= $index + 1 ?></td>

                        <td>
                            <?= hienThi($major['major_code']) ?>
                        </td>

                        <td>
                            <?= hienThi($major['major_name']) ?>
                        </td>

                        <?php if ($isAdmin): ?>

                        <td>
                            <div class="d-flex gap-2">

                                <a class="btn btn-warning btn-sm"
                                   href="index.php?action=majors&amp;edit=<?= urlencode($major['major_code']) ?>">
                                    Sửa
                                </a>

                                <form method="post"
                                      action="index.php?action=majors"
                                      onsubmit="return confirm('Bạn chắc chắn muốn xóa chuyên ngành này?')">

                                    <input type="hidden"
                                           name="csrf"
                                           value="<?= hienThi($_SESSION['major_csrf']) ?>">

                                    <input type="hidden"
                                           name="operation"
                                           value="delete">

                                    <input type="hidden"
                                           name="major_code"
                                           value="<?= hienThi($major['major_code']) ?>">

                                    <button type="submit"
                                            class="btn btn-danger btn-sm">
                                        Xóa
                                    </button>
                                </form>

                            </div>
                        </td>

                        <?php endif; ?>
                    </tr>

                <?php endforeach; ?>

                <?php if (empty($majors)): ?>
                    <tr>
                        <td colspan="<?= $isAdmin ? 4 : 3 ?>"
                            class="text-center">
                            Chưa có chuyên ngành nào.
                        </td>
                    </tr>
                <?php endif; ?>

                </tbody>
            </table>
        </div>

    </div>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
