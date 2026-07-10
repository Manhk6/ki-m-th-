<?php get_header(); get_sidebar(); ?>

<div id="content" class="fl-right">
    <div id="tradein-page-wp" style="padding: 0 10px;">

        <!-- Breadcrumb -->
        <div class="breadcrumb" style="font-size:14px; color:#666; margin-bottom:10px;">
            Thu mua điện thoại cũ
        </div>

        <!-- Banner giới thiệu -->
        <div style="background:linear-gradient(135deg,#e22929,#a80f0f); border-radius:8px; padding:26px 24px; color:#fff; margin-bottom:24px;">
            <h1 style="font-size:26px; margin:0 0 10px;">Thu mua điện thoại cũ - Lên đời nhanh chóng</h1>
            <p style="font-size:15px; margin:0; opacity:0.95;">
                Định giá minh bạch, thu mọi tình trạng máy, thanh toán ngay trong ngày.
                Đổi máy cũ lấy tiền mặt hoặc trừ thẳng vào đơn hàng mua máy mới tại WA Store.
            </p>
        </div>

        <?php
        $error = '';
        $success = '';
        $est_price = null;

        $models = get_all_tradein_models();
        $conditions = get_all_tradein_conditions();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $full_name = trim($_POST['full_name'] ?? '');
            $phone     = trim($_POST['phone'] ?? '');
            $model     = trim($_POST['model'] ?? '');
            $storage   = trim($_POST['storage'] ?? '');
            $condition = trim($_POST['condition'] ?? '');
            $note      = trim($_POST['note'] ?? '');

            if (empty($full_name) || empty($phone) || empty($model) || empty($storage) || empty($condition)) {
                $error = "Vui lòng điền đầy đủ thông tin bắt buộc!";
            } elseif (!preg_match('/^[0-9]{9,11}$/', $phone)) {
                $error = "Số điện thoại không hợp lệ!";
            } else {
                $est_price = calc_tradein_price($model, $storage, $condition);
                if ($est_price === false) {
                    $error = "Model hoặc dung lượng không hợp lệ, vui lòng chọn lại!";
                } else {
                    $saved = save_tradein_request(array(
                        'full_name' => $full_name,
                        'phone'     => $phone,
                        'model'     => $model,
                        'storage'   => $storage,
                        'condition' => $condition,
                        'est_price' => $est_price,
                        'note'      => $note,
                    ));
                    if ($saved) {
                        $success = "Gửi yêu cầu thành công! Nhân viên WA Store sẽ liên hệ số <strong>" . htmlspecialchars($phone) . "</strong> trong vòng 30 phút để xác nhận và hẹn lịch thu máy.";
                    } else {
                        $success = "Đã ghi nhận giá dự kiến bên dưới, tuy nhiên hệ thống chưa lưu được yêu cầu. Vui lòng gọi hotline để được hỗ trợ trực tiếp.";
                    }
                }
            }
        }
        ?>

        <div style="display:flex; gap:24px; align-items:flex-start; flex-wrap:wrap;">

            <!-- CỘT TRÁI -->
            <div style="flex:1.4; min-width:320px;">

                <!-- Quy trình 4 bước -->
                <div class="section" style="margin-bottom:26px;">
                    <h3 class="section-title" style="font-size:18px; margin-bottom:14px; border-bottom:2px solid #e22929; padding-bottom:8px;">
                        Quy trình thu cũ chỉ với 4 bước
                    </h3>
                    <div style="display:flex; gap:12px; flex-wrap:wrap;">
                        <?php
                        $steps = array(
                            array('Định giá máy cũ', 'Chọn model, dung lượng và tình trạng máy để nhận mức giá dự kiến.'),
                            array('Gửi yêu cầu', 'Điền thông tin liên hệ để nhân viên xác nhận và hẹn lịch.'),
                            array('Kiểm tra máy', 'Nhân viên kiểm tra, thẩm định lại máy tại cửa hàng hoặc tận nơi.'),
                            array('Nhận tiền / lên đời', 'Nhận tiền mặt ngay hoặc trừ thẳng vào đơn hàng máy mới.'),
                        );
                        foreach ($steps as $i => $s):
                        ?>
                        <div style="flex:1; min-width:130px; background:#f8f8f8; border-radius:6px; padding:14px; text-align:center;">
                            <div style="width:34px; height:34px; line-height:34px; border-radius:50%; background:#e22929; color:#fff; font-weight:bold; margin:0 auto 8px;">
                                <?php echo $i + 1; ?>
                            </div>
                            <p style="font-weight:600; font-size:14px; margin:0 0 6px;"><?php echo $s[0]; ?></p>
                            <p style="font-size:12.5px; color:#666; margin:0;"><?php echo $s[1]; ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Bảng giá thu cũ -->
                <div class="section" style="margin-bottom:26px;">
                    <h3 class="section-title" style="font-size:18px; margin-bottom:14px; border-bottom:2px solid #e22929; padding-bottom:8px;">
                        Bảng giá thu mua điện thoại cũ (tham khảo - máy đẹp 99%)
                    </h3>
                    <div style="overflow-x:auto;">
                        <table style="width:100%; border-collapse:collapse; font-size:14px;">
                            <thead>
                                <tr style="background:#e22929; color:#fff;">
                                    <th style="padding:10px; text-align:left;">Model</th>
                                    <th style="padding:10px; text-align:left;">Dung lượng</th>
                                    <th style="padding:10px; text-align:right;">Giá thu (đồng)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($models as $name => $storages): ?>
                                    <?php $first = true; foreach ($storages as $cap => $price): ?>
                                    <tr style="border-bottom:1px solid #eee;">
                                        <td style="padding:8px 10px; font-weight:<?php echo $first ? '600' : '400'; ?>; color:<?php echo $first ? '#c0392b' : '#333'; ?>;">
                                            <?php echo $first ? htmlspecialchars($name) : ''; ?>
                                        </td>
                                        <td style="padding:8px 10px;"><?php echo htmlspecialchars($cap); ?></td>
                                        <td style="padding:8px 10px; text-align:right;"><?php echo number_format($price, 0, ',', '.'); ?></td>
                                    </tr>
                                    <?php $first = false; endforeach; ?>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <p style="font-size:12.5px; color:#888; margin-top:10px;">
                        * Giá trên áp dụng cho máy còn hoạt động tốt, đầy đủ chức năng. Giá thực tế có thể thay đổi tùy tình trạng máy sau khi kiểm tra trực tiếp.
                    </p>
                </div>

                <!-- Cam kết -->
                <div class="section">
                    <h3 class="section-title" style="font-size:18px; margin-bottom:14px; border-bottom:2px solid #e22929; padding-bottom:8px;">
                        Vì sao nên bán máy cũ tại WA Store
                    </h3>
                    <ul style="font-size:14px; color:#444; line-height:1.8; padding-left:20px;">
                        <li><strong>Định giá minh bạch:</strong> báo giá rõ ràng ngay khi điền thông tin, không ép giá khi kiểm tra máy.</li>
                        <li><strong>Thu mọi tình trạng máy:</strong> kể cả máy trầy xước, chai pin, lỗi nhẹ vẫn được thu và định giá.</li>
                        <li><strong>Thanh toán nhanh:</strong> nhận tiền mặt hoặc chuyển khoản ngay sau khi thẩm định.</li>
                        <li><strong>Trừ thẳng vào đơn hàng mới:</strong> dùng giá trị máy cũ để lên đời sản phẩm mới tại WA Store.</li>
                    </ul>
                </div>

            </div>

            <!-- CỘT PHẢI: Form định giá -->
            <div style="flex: 0 0 340px; min-width:300px;">
                <div style="background:#fff; border:1px solid #eee; border-radius:8px; padding:20px; position:sticky; top:16px;">
                    <h3 style="font-size:16px; color:#c0392b; margin:0 0 14px;">Định giá &amp; gửi yêu cầu thu máy</h3>

                    <?php if ($error): ?>
                        <p style="color:#e22929; background:#fdecea; padding:10px; border-radius:4px; font-size:13.5px; margin-bottom:12px;"><?php echo htmlspecialchars($error); ?></p>
                    <?php endif; ?>
                    <?php if ($success): ?>
                        <p style="color:#1e7e34; background:#e9f7ef; padding:10px; border-radius:4px; font-size:13.5px; margin-bottom:6px;"><?php echo $success; ?></p>
                        <?php if ($est_price): ?>
                        <p style="font-size:14px; margin-bottom:12px;">
                            Giá dự kiến: <strong style="color:#e22929; font-size:17px;"><?php echo number_format($est_price, 0, ',', '.'); ?> đ</strong>
                        </p>
                        <?php endif; ?>
                    <?php endif; ?>

                    <form method="POST" style="display:flex; flex-direction:column; gap:10px;">
                        <input type="text" name="full_name" placeholder="Họ và tên"
                            value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>"
                            style="padding:9px; border:1px solid #ccc; border-radius:4px; font-size:14px;">

                        <input type="text" name="phone" placeholder="Số điện thoại"
                            value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>"
                            style="padding:9px; border:1px solid #ccc; border-radius:4px; font-size:14px;">

                        <select name="model" id="tradein-model" style="padding:9px; border:1px solid #ccc; border-radius:4px; font-size:14px;">
                            <option value="">-- Chọn model máy --</option>
                            <?php foreach ($models as $name => $storages): ?>
                                <option value="<?php echo htmlspecialchars($name); ?>"
                                    <?php echo (isset($_POST['model']) && $_POST['model'] === $name) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <select name="storage" id="tradein-storage" style="padding:9px; border:1px solid #ccc; border-radius:4px; font-size:14px;">
                            <option value="">-- Chọn dung lượng --</option>
                            <?php
                            $current_model = $_POST['model'] ?? '';
                            if ($current_model && isset($models[$current_model])):
                                foreach ($models[$current_model] as $cap => $price):
                            ?>
                                <option value="<?php echo htmlspecialchars($cap); ?>"
                                    <?php echo (isset($_POST['storage']) && $_POST['storage'] === $cap) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cap); ?>
                                </option>
                            <?php
                                endforeach;
                            endif;
                            ?>
                        </select>

                        <select name="condition" style="padding:9px; border:1px solid #ccc; border-radius:4px; font-size:14px;">
                            <option value="">-- Tình trạng máy --</option>
                            <?php foreach ($conditions as $key => $c): ?>
                                <option value="<?php echo htmlspecialchars($key); ?>"
                                    <?php echo (isset($_POST['condition']) && $_POST['condition'] === $key) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($c['label']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <textarea name="note" placeholder="Ghi chú thêm (tuỳ chọn): tình trạng pin, phụ kiện kèm theo..."
                            rows="3" style="padding:9px; border:1px solid #ccc; border-radius:4px; font-size:14px; resize:vertical;"><?php echo isset($_POST['note']) ? htmlspecialchars($_POST['note']) : ''; ?></textarea>

                        <button type="submit"
                            style="padding:11px; background:#e22929; color:#fff; border:none; border-radius:4px; cursor:pointer; font-size:15px; font-weight:600;">
                            Nhận báo giá ngay
                        </button>
                    </form>

                    <p style="font-size:12.5px; color:#888; margin-top:12px; line-height:1.6;">
                        Hotline hỗ trợ: <strong>1900 0000</strong> (7:30 - 21:30 tất cả các ngày trong tuần).
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
// Cập nhật danh sách dung lượng theo model được chọn (không cần load lại trang)
(function () {
    var modelsData = <?php echo json_encode($models); ?>;
    var modelSelect = document.getElementById('tradein-model');
    var storageSelect = document.getElementById('tradein-storage');

    modelSelect.addEventListener('change', function () {
        var selected = this.value;
        storageSelect.innerHTML = '<option value="">-- Chọn dung lượng --</option>';
        if (selected && modelsData[selected]) {
            Object.keys(modelsData[selected]).forEach(function (cap) {
                var opt = document.createElement('option');
                opt.value = cap;
                opt.textContent = cap;
                storageSelect.appendChild(opt);
            });
        }
    });
})();
</script>

<?php get_footer(); ?>
