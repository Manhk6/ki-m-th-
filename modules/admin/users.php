<?php
if (!isset($_SESSION['user'])) {
    redirect('?mod=auth&act=login');
}
get_header();
global $pdo;

$error   = '';
$success = '';
$edit_user = null;
$current_id = (int) $_SESSION['user']['id'];

// Xử lý SỬA tài khoản
if (isset($_POST['action']) && $_POST['action'] === 'edit') {
    $id        = (int) $_POST['id'];
    $full_name = trim($_POST['full_name']);
    $username  = trim($_POST['username']);
    $email     = trim($_POST['email']);
    $password  = trim($_POST['password']);

    if (empty($full_name) || empty($username) || empty($email)) {
        $error = "Vui lòng điền đầy đủ Họ tên, Tên đăng nhập và Email!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email không hợp lệ!";
    } elseif ($password !== '' && strlen($password) < 6) {
        $error = "Mật khẩu mới phải có ít nhất 6 ký tự!";
    } else {
        // Kiểm tra trùng username/email với tài khoản khác
        $check = $pdo->prepare("SELECT id FROM users WHERE (username = ? OR email = ?) AND id <> ?");
        $check->execute([$username, $email, $id]);
        if ($check->rowCount() > 0) {
            $error = "Tên đăng nhập hoặc email đã được tài khoản khác sử dụng!";
        } else {
            if ($password !== '') {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET full_name = ?, username = ?, email = ?, password = ? WHERE id = ?");
                $stmt->execute([$full_name, $username, $email, $hashed, $id]);
            } else {
                $stmt = $pdo->prepare("UPDATE users SET full_name = ?, username = ?, email = ? WHERE id = ?");
                $stmt->execute([$full_name, $username, $email, $id]);
            }
            // Nếu admin tự sửa tài khoản của chính mình, cập nhật luôn session
            if ($id === $current_id) {
                $_SESSION['user']['full_name'] = $full_name;
                $_SESSION['user']['username']  = $username;
                $_SESSION['user']['email']     = $email;
            }
            $success = "✅ Cập nhật tài khoản thành công!";
        }
    }
}

// Xử lý XÓA tài khoản
if (isset($_GET['delete_user'])) {
    $id = (int) $_GET['delete_user'];
    if ($id === $current_id) {
        $error = "❌ Không thể xóa tài khoản bạn đang đăng nhập!";
    } else {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $success = "✅ Xóa tài khoản thành công!";
    }
}

// Lấy thông tin tài khoản cần sửa
if (isset($_GET['edit_user'])) {
    $id = (int) $_GET['edit_user'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $edit_user = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Tìm kiếm theo tên/username/email
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
if ($keyword !== '') {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE full_name LIKE ? OR username LIKE ? OR email LIKE ? ORDER BY id DESC");
    $like = '%' . $keyword . '%';
    $stmt->execute([$like, $like, $like]);
} else {
    $stmt = $pdo->query("SELECT * FROM users ORDER BY id DESC");
}
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div id="content" style="padding:20px;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:10px;">
        <h2>Quản lý tài khoản người dùng</h2>
        <a href="?mod=admin&act=main"
           style="background:#555; color:#fff; padding:8px 16px; border-radius:4px;">
            ← Quản lý sản phẩm
        </a>
    </div>

    <?php if ($error): ?>
        <p style="color:red; background:#fff0f0; padding:10px; border-radius:4px; margin-bottom:15px;">
            <?php echo $error; ?>
        </p>
    <?php endif; ?>
    <?php if ($success): ?>
        <p style="color:green; background:#f0fff0; padding:10px; border-radius:4px; margin-bottom:15px;">
            <?php echo $success; ?>
        </p>
    <?php endif; ?>

    <div style="display:flex; gap:30px; align-items:flex-start; flex-wrap:wrap;">

        <?php if ($edit_user): ?>
        <!-- FORM SỬA TÀI KHOẢN -->
        <div style="width:320px; background:#f9f9f9; border:1px solid #ddd; border-radius:6px; padding:20px;">
            <h3 style="margin-bottom:15px;">✏️ Sửa tài khoản #<?php echo $edit_user['id']; ?></h3>
            <form method="POST">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" value="<?php echo $edit_user['id']; ?>">

                <label style="font-size:13px; color:#555;">Họ và tên</label>
                <input type="text" name="full_name"
                       value="<?php echo htmlspecialchars($edit_user['full_name']); ?>"
                       style="display:block; width:100%; padding:9px; border:1px solid #ccc; border-radius:4px; margin:6px 0 12px;">

                <label style="font-size:13px; color:#555;">Tên đăng nhập</label>
                <input type="text" name="username"
                       value="<?php echo htmlspecialchars($edit_user['username']); ?>"
                       style="display:block; width:100%; padding:9px; border:1px solid #ccc; border-radius:4px; margin:6px 0 12px;">

                <label style="font-size:13px; color:#555;">Email</label>
                <input type="email" name="email"
                       value="<?php echo htmlspecialchars($edit_user['email']); ?>"
                       style="display:block; width:100%; padding:9px; border:1px solid #ccc; border-radius:4px; margin:6px 0 12px;">

                <label style="font-size:13px; color:#555;">Mật khẩu mới (để trống nếu không đổi)</label>
                <input type="password" name="password" placeholder="Tối thiểu 6 ký tự"
                       style="display:block; width:100%; padding:9px; border:1px solid #ccc; border-radius:4px; margin:6px 0 12px;">

                <div style="display:flex; gap:8px;">
                    <button type="submit"
                            style="flex:1; padding:9px; background:#f0ad4e; color:#fff; border:none; border-radius:4px; cursor:pointer;">
                        Lưu thay đổi
                    </button>
                    <a href="?mod=admin&act=users"
                       style="flex:1; padding:9px; background:#ccc; color:#333; border-radius:4px; text-align:center;">
                        Hủy
                    </a>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <!-- DANH SÁCH TÀI KHOẢN -->
        <div style="flex:1; min-width:300px;">
            <form method="GET" style="margin-bottom:15px; display:flex; gap:8px;">
                <input type="hidden" name="mod" value="admin">
                <input type="hidden" name="act" value="users">
                <input type="text" name="keyword" placeholder="Tìm theo tên, username hoặc email..."
                       value="<?php echo htmlspecialchars($keyword); ?>"
                       style="flex:1; padding:9px; border:1px solid #ccc; border-radius:4px;">
                <button type="submit"
                        style="padding:9px 18px; background:#5bc0de; color:#fff; border:none; border-radius:4px; cursor:pointer;">
                    Tìm
                </button>
            </form>

            <h3 style="margin-bottom:15px;">📋 Danh sách tài khoản (<?php echo count($users); ?>)</h3>
            <?php if (empty($users)): ?>
                <p style="color:#999;">Không có tài khoản nào phù hợp.</p>
            <?php else: ?>
            <table style="width:100%; border-collapse:collapse; font-size:14px;">
                <thead>
                    <tr style="background:#f5f5f5;">
                        <th style="padding:10px; border:1px solid #ddd;">ID</th>
                        <th style="padding:10px; border:1px solid #ddd;">Họ và tên</th>
                        <th style="padding:10px; border:1px solid #ddd;">Tên đăng nhập</th>
                        <th style="padding:10px; border:1px solid #ddd;">Email</th>
                        <th style="padding:10px; border:1px solid #ddd;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td style="padding:10px; border:1px solid #ddd; text-align:center;"><?php echo $u['id']; ?></td>
                        <td style="padding:10px; border:1px solid #ddd;">
                            <?php echo htmlspecialchars($u['full_name']); ?>
                            <?php if ((int)$u['id'] === $current_id): ?>
                                <span style="background:#5bc0de; color:#fff; padding:1px 7px; border-radius:10px; font-size:11px; margin-left:6px;">Bạn</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding:10px; border:1px solid #ddd;"><?php echo htmlspecialchars($u['username']); ?></td>
                        <td style="padding:10px; border:1px solid #ddd;"><?php echo htmlspecialchars($u['email']); ?></td>
                        <td style="padding:10px; border:1px solid #ddd; text-align:center; white-space:nowrap;">
                            <a href="?mod=admin&act=users&edit_user=<?php echo $u['id']; ?>"
                               style="background:#f0ad4e; color:#fff; padding:4px 10px; border-radius:3px; margin-right:5px;">
                                Sửa
                            </a>
                            <?php if ((int)$u['id'] !== $current_id): ?>
                            <a href="?mod=admin&act=users&delete_user=<?php echo $u['id']; ?>"
                               style="background:#d9534f; color:#fff; padding:4px 10px; border-radius:3px;"
                               onclick="return confirm('Xóa tài khoản này? Hành động không thể hoàn tác!')">
                                Xóa
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php get_footer(); ?>
