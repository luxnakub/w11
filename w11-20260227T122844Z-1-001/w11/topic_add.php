<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มผู้เขียน | ระบบจัดการผู้เขียนบทความ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>body { font-family: 'Noto Sans Thai', sans-serif; }</style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 min-h-screen flex flex-col">

    <?php include 'topbanner.php'; ?>
    <?php include 'menu.php'; ?>

    <?php
    // Handle form submit
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        include 'connectdb.php';
        $prefix = trim($_POST['prefix'] ?? '');
        $firstname = trim($_POST['firstname'] ?? '');
        $lastname = trim($_POST['lastname'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $university = trim($_POST['university'] ?? '');

        if ($prefix && $firstname && $lastname && $email && $phone && $university) {
            $stmt = $conn->prepare("INSERT INTO authors (prefix, firstname, lastname, email, phone, university) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $prefix, $firstname, $lastname, $email, $phone, $university);
            if ($stmt->execute()) {
                session_start();
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'เพิ่มข้อมูลผู้เขียนสำเร็จ!'];
                header("Location: topic_list.php");
                exit;
            } else {
                $error = "เกิดข้อผิดพลาด: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error = "กรุณากรอกข้อมูลให้ครบทุกช่อง";
        }
        $conn->close();
    }
    ?>

    <main class="flex-1 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
        <!-- Page Title -->
        <div class="mb-6">
            <a href="topic_list.php" class="text-indigo-500 hover:text-indigo-700 text-sm font-medium transition-colors">
                <i class="fas fa-arrow-left mr-1"></i> กลับไปรายชื่อ
            </a>
            <h2 class="text-2xl font-extrabold text-slate-800 mt-2">
                <i class="fas fa-user-plus text-emerald-500 mr-2"></i>เพิ่มผู้เขียนใหม่
            </h2>
        </div>

        <?php if (isset($error)): ?>
        <div class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 flex items-center gap-3 shadow-sm">
            <i class="fas fa-exclamation-circle text-red-500 text-lg"></i>
            <span class="font-medium"><?= htmlspecialchars($error) ?></span>
        </div>
        <?php endif; ?>

        <!-- Form Card -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="bg-gradient-to-r from-emerald-500 to-teal-500 px-6 py-5">
                <h3 class="text-white font-bold text-lg flex items-center gap-2">
                    <i class="fas fa-file-alt"></i> กรอกข้อมูลผู้เขียน
                </h3>
            </div>
            <form method="POST" class="p-6 space-y-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        <i class="fas fa-id-badge text-indigo-500 mr-1"></i> คำนำหน้าชื่อ <span class="text-red-400">*</span>
                    </label>
                    <select name="prefix" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-200 outline-none transition-all bg-slate-50">
                        <option value="">-- เลือกคำนำหน้า --</option>
                        <option value="นาย">นาย</option>
                        <option value="นาง">นาง</option>
                        <option value="นางสาว">นางสาว</option>
                        <option value="อ.">อ.</option>
                        <option value="อ.ดร.">อ.ดร.</option>
                        <option value="ผศ.">ผศ.</option>
                        <option value="ผศ.ดร.">ผศ.ดร.</option>
                        <option value="รศ.">รศ.</option>
                        <option value="รศ.ดร.">รศ.ดร.</option>
                        <option value="ศ.">ศ.</option>
                        <option value="ศ.ดร.">ศ.ดร.</option>
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            <i class="fas fa-user text-indigo-500 mr-1"></i> ชื่อ <span class="text-red-400">*</span>
                        </label>
                        <input type="text" name="firstname" required placeholder="กรอกชื่อ" value="<?= htmlspecialchars($_POST['firstname'] ?? '') ?>"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-200 outline-none transition-all bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            <i class="fas fa-user-tag text-indigo-500 mr-1"></i> นามสกุล <span class="text-red-400">*</span>
                        </label>
                        <input type="text" name="lastname" required placeholder="กรอกนามสกุล" value="<?= htmlspecialchars($_POST['lastname'] ?? '') ?>"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-200 outline-none transition-all bg-slate-50">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        <i class="fas fa-envelope text-indigo-500 mr-1"></i> อีเมล <span class="text-red-400">*</span>
                    </label>
                    <input type="email" name="email" required placeholder="example@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-200 outline-none transition-all bg-slate-50">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        <i class="fas fa-phone text-indigo-500 mr-1"></i> โทรศัพท์ <span class="text-red-400">*</span>
                    </label>
                    <input type="tel" name="phone" required placeholder="0xx-xxx-xxxx" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-200 outline-none transition-all bg-slate-50">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        <i class="fas fa-university text-indigo-500 mr-1"></i> มหาวิทยาลัย <span class="text-red-400">*</span>
                    </label>
                    <input type="text" name="university" required placeholder="กรอกชื่อมหาวิทยาลัย" value="<?= htmlspecialchars($_POST['university'] ?? '') ?>"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-200 outline-none transition-all bg-slate-50">
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-3 pt-4">
                    <button type="submit" class="flex-1 bg-emerald-500 hover:bg-emerald-600 text-white py-3 rounded-xl font-semibold shadow-lg shadow-emerald-500/30 transition-all active:scale-95 flex items-center justify-center gap-2">
                        <i class="fas fa-save"></i> บันทึก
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
