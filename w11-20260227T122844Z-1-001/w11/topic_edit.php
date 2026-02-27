<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขผู้เขียน | ระบบจัดการผู้เขียนบทความ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>body { font-family: 'Noto Sans Thai', sans-serif; }</style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 min-h-screen flex flex-col">

    <?php include 'topbanner.php'; ?>
    <?php include 'menu.php'; ?>

    <?php
    include 'connectdb.php';

    $id = intval($_GET['id'] ?? 0);
    $error = null;
    $author = null;

    // Handle update
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = intval($_POST['id'] ?? 0);
        $prefix = trim($_POST['prefix'] ?? '');
        $firstname = trim($_POST['firstname'] ?? '');
        $lastname = trim($_POST['lastname'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $university = trim($_POST['university'] ?? '');

        if ($prefix && $firstname && $lastname && $email && $phone && $university) {
            $stmt = $conn->prepare("UPDATE authors SET prefix=?, firstname=?, lastname=?, email=?, phone=?, university=? WHERE id=?");
            $stmt->bind_param("ssssssi", $prefix, $firstname, $lastname, $email, $phone, $university, $id);
            if ($stmt->execute()) {
                session_start();
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'แก้ไขข้อมูลสำเร็จ!'];
                header("Location: topic_list.php");
                exit;
            } else {
                $error = "เกิดข้อผิดพลาด: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error = "กรุณากรอกข้อมูลให้ครบทุกช่อง";
        }
        // Keep POST data for re-display
        $author = [
            'id' => $id, 'prefix' => $prefix, 'firstname' => $firstname,
            'lastname' => $lastname, 'email' => $email, 'phone' => $phone, 'university' => $university
        ];
    } else {
        // Load existing data
        $stmt = $conn->prepare("SELECT * FROM authors WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $author = $result->fetch_assoc();
        $stmt->close();

        if (!$author) {
            session_start();
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'ไม่พบข้อมูลผู้เขียน'];
            header("Location: topic_list.php");
            exit;
        }
    }
    $conn->close();

    $prefixes = ['นาย','นาง','นางสาว','อ.','อ.ดร.','ผศ.','ผศ.ดร.','รศ.','รศ.ดร.','ศ.','ศ.ดร.'];
    ?>

    <main class="flex-1 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
        <div class="mb-6">
            <a href="topic_list.php" class="text-indigo-500 hover:text-indigo-700 text-sm font-medium transition-colors">
                <i class="fas fa-arrow-left mr-1"></i> กลับไปรายชื่อ
            </a>
            <h2 class="text-2xl font-extrabold text-slate-800 mt-2">
                <i class="fas fa-user-edit text-amber-500 mr-2"></i>แก้ไขข้อมูลผู้เขียน
            </h2>
        </div>

        <?php if ($error): ?>
        <div class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 flex items-center gap-3 shadow-sm">
            <i class="fas fa-exclamation-circle text-red-500 text-lg"></i>
            <span class="font-medium"><?= htmlspecialchars($error) ?></span>
        </div>
        <?php endif; ?>

        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="bg-gradient-to-r from-amber-400 to-orange-400 px-6 py-5">
                <h3 class="text-white font-bold text-lg flex items-center gap-2">
                    <i class="fas fa-edit"></i> แก้ไขข้อมูล
                </h3>
            </div>
            <form method="POST" class="p-6 space-y-5">
                <input type="hidden" name="id" value="<?= $author['id'] ?>">

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        <i class="fas fa-id-badge text-indigo-500 mr-1"></i> คำนำหน้าชื่อ <span class="text-red-400">*</span>
                    </label>
                    <select name="prefix" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-amber-400 focus:ring-2 focus:ring-amber-200 outline-none transition-all bg-slate-50">
                        <option value="">-- เลือกคำนำหน้า --</option>
                        <?php foreach ($prefixes as $p): ?>
                        <option value="<?= $p ?>" <?= $author['prefix'] === $p ? 'selected' : '' ?>><?= $p ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            <i class="fas fa-user text-indigo-500 mr-1"></i> ชื่อ <span class="text-red-400">*</span>
                        </label>
                        <input type="text" name="firstname" required placeholder="กรอกชื่อ" value="<?= htmlspecialchars($author['firstname']) ?>"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-amber-400 focus:ring-2 focus:ring-amber-200 outline-none transition-all bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            <i class="fas fa-user-tag text-indigo-500 mr-1"></i> นามสกุล <span class="text-red-400">*</span>
                        </label>
                        <input type="text" name="lastname" required placeholder="กรอกนามสกุล" value="<?= htmlspecialchars($author['lastname']) ?>"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-amber-400 focus:ring-2 focus:ring-amber-200 outline-none transition-all bg-slate-50">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        <i class="fas fa-envelope text-indigo-500 mr-1"></i> อีเมล <span class="text-red-400">*</span>
                    </label>
                    <input type="email" name="email" required placeholder="example@email.com" value="<?= htmlspecialchars($author['email']) ?>"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-amber-400 focus:ring-2 focus:ring-amber-200 outline-none transition-all bg-slate-50">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        <i class="fas fa-phone text-indigo-500 mr-1"></i> โทรศัพท์ <span class="text-red-400">*</span>
                    </label>
                    <input type="tel" name="phone" required placeholder="0xx-xxx-xxxx" value="<?= htmlspecialchars($author['phone']) ?>"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-amber-400 focus:ring-2 focus:ring-amber-200 outline-none transition-all bg-slate-50">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        <i class="fas fa-university text-indigo-500 mr-1"></i> มหาวิทยาลัย <span class="text-red-400">*</span>
                    </label>
                    <input type="text" name="university" required placeholder="กรอกชื่อมหาวิทยาลัย" value="<?= htmlspecialchars($author['university']) ?>"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-amber-400 focus:ring-2 focus:ring-amber-200 outline-none transition-all bg-slate-50">
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="submit" class="flex-1 bg-amber-400 hover:bg-amber-500 text-white py-3 rounded-xl font-semibold shadow-lg shadow-amber-400/30 transition-all active:scale-95 flex items-center justify-center gap-2">
                        <i class="fas fa-save"></i> อัปเดต
                    </button>
                    <a href="topic_list.php" class="px-6 py-3 rounded-xl border-2 border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold transition-all text-center active:scale-95">
                        ยกเลิก
                    </a>
                </div>
            </form>
        </div>
    </main>

    <footer class="text-center py-6 text-slate-400 text-sm border-t border-slate-200/60">
        <p>&copy; 2026 Author Management System | PHP + MySQL + Tailwind CSS</p>
    </footer>
</body>
</html>
