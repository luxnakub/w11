<?php
session_start();
include 'connectdb.php';

$sql = "SELECT * FROM authors ORDER BY id DESC";
$result = $conn->query($sql);
$authors = [];
while ($row = $result->fetch_assoc()) {
    $authors[] = $row;
}
$conn->close();

// Flash message
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายชื่อผู้เขียน | ระบบจัดการผู้เขียนบทความ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Noto Sans Thai', sans-serif; }
        .card-hover { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .card-hover:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(0,0,0,0.12); }
        .fade-in { animation: fadeIn 0.5s ease forwards; opacity: 0; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        /* Responsive table on mobile */
        @media (max-width: 768px) {
            .responsive-table thead { display: none; }
            .responsive-table tbody tr {
                display: block; margin-bottom: 1rem; border-radius: 1rem;
                box-shadow: 0 4px 6px rgba(0,0,0,0.07); border: 1px solid #e2e8f0; overflow: hidden;
            }
            .responsive-table tbody td {
                display: flex; justify-content: space-between; align-items: center;
                padding: 0.75rem 1rem; border-bottom: 1px solid #f1f5f9;
            }
            .responsive-table tbody td::before {
                content: attr(data-label); font-weight: 600; color: #475569;
                margin-right: 1rem; flex-shrink: 0;
            }
            .responsive-table tbody td:last-child { border-bottom: none; justify-content: center; }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 min-h-screen flex flex-col">

    <?php include 'topbanner.php'; ?>
    <?php include 'menu.php'; ?>




    <main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
        <!-- Title & Controls -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-2xl font-extrabold text-slate-800">
                    <i class="fas fa-list-ul text-indigo-500 mr-2"></i>รายชื่อผู้เขียนบทความ
                </h2>
                <p class="text-slate-500 text-sm mt-1">ทั้งหมด <?= count($authors) ?> คน</p>
            </div>
            <div class="flex items-center gap-3">
                <!-- View Toggle -->
                <div class="bg-white rounded-xl p-1 flex shadow-sm border border-slate-200">
                    <button id="btnCard" onclick="switchView('card')" class="px-4 py-2 rounded-lg text-sm font-medium bg-indigo-100 text-indigo-700 transition-all">
                        <i class="fas fa-th-large mr-1"></i> Card
                    </button>
                    <button id="btnTable" onclick="switchView('table')" class="px-4 py-2 rounded-lg text-sm font-medium text-slate-500 hover:text-slate-700 transition-all">
                        <i class="fas fa-table mr-1"></i> Table
                    </button>
                </div>
                <!-- Search -->
                <div class="relative">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                    <input type="text" id="searchInput" oninput="filterData()" placeholder="ค้นหา..."
                        class="pl-9 pr-4 py-2.5 rounded-xl border border-slate-200 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 outline-none text-sm transition-all bg-white w-48 sm:w-64">
                </div>
                <!-- Add Button -->
                <a href="topic_add.php" class="bg-emerald-500 hover:bg-emerald-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-emerald-500/30 transition-all active:scale-95 flex items-center gap-2">
                    <i class="fas fa-plus"></i>
                    <span class="hidden sm:inline">เพิ่มผู้เขียน</span>
                </a>
            </div>
        </div>

        <!-- Flash Message -->
        <?php if ($flash): ?>
        <div id="flashMsg" class="mb-6 p-4 rounded-2xl flex items-center gap-3 shadow-sm
            <?= $flash['type'] === 'success' ? 'bg-emerald-50 border border-emerald-200 text-emerald-700' : 'bg-red-50 border border-red-200 text-red-700' ?>">
            <i class="fas <?= $flash['type'] === 'success' ? 'fa-check-circle text-emerald-500' : 'fa-exclamation-circle text-red-500' ?> text-lg"></i>
            <span class="font-medium"><?= htmlspecialchars($flash['message']) ?></span>
            <button onclick="document.getElementById('flashMsg').remove()" class="ml-auto text-slate-400 hover:text-slate-600"><i class="fas fa-times"></i></button>
        </div>
        <?php endif; ?>

        <?php if (empty($authors)): ?>
        <!-- Empty State -->
        <div class="text-center py-20">
            <div class="bg-white rounded-3xl p-12 max-w-md mx-auto shadow-sm">
                <div class="w-20 h-20 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-user-plus text-indigo-500 text-3xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-slate-700 mb-2">ยังไม่มีข้อมูลผู้เขียน</h3>
                <p class="text-slate-500 mb-6">เริ่มต้นเพิ่มข้อมูลผู้เขียนบทความกันเลย</p>
                <a href="topic_add.php" class="inline-block bg-emerald-500 hover:bg-emerald-600 text-white px-6 py-3 rounded-xl font-semibold shadow-lg shadow-emerald-500/30 transition-all">
                    <i class="fas fa-plus mr-2"></i>เพิ่มผู้เขียนคนแรก
                </a>
            </div>
        </div>
        <?php else: ?>

        <!-- Card View -->
        <div id="cardView">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" id="cardContainer">
                <?php foreach ($authors as $i => $a): ?>
                <div class="author-item card-hover bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden fade-in" style="animation-delay: <?= $i * 0.06 ?>s"
                     data-search="<?= htmlspecialchars(strtolower($a['prefix'].$a['firstname'].$a['lastname'].$a['email'].$a['phone'].$a['university'])) ?>">
                    <!-- Card Header -->
                    <div class="bg-gradient-to-r from-indigo-500 to-purple-500 px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center text-white font-bold text-lg backdrop-blur-sm">
                                <?= mb_substr($a['firstname'], 0, 1, 'UTF-8') ?>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-white font-bold truncate"><?= htmlspecialchars($a['prefix'].$a['firstname'].' '.$a['lastname']) ?></h3>
                                <p class="text-indigo-200 text-sm truncate"><?= htmlspecialchars($a['university']) ?></p>
                            </div>
                        </div>
                    </div>
                    <!-- Card Body -->
                    <div class="p-5 space-y-3">
                        <div class="flex items-center gap-3 text-sm">
                            <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-envelope text-blue-500 text-xs"></i>
                            </div>
                            <span class="text-slate-600 truncate"><?= htmlspecialchars($a['email']) ?></span>
                        </div>
                        <div class="flex items-center gap-3 text-sm">
                            <div class="w-8 h-8 bg-green-50 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-phone text-green-500 text-xs"></i>
                            </div>
                            <span class="text-slate-600"><?= htmlspecialchars($a['phone']) ?></span>
                        </div>
                        <div class="flex items-center gap-3 text-sm">
                            <div class="w-8 h-8 bg-purple-50 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-university text-purple-500 text-xs"></i>
                            </div>
                            <span class="text-slate-600 truncate"><?= htmlspecialchars($a['university']) ?></span>
                        </div>
                    </div>
                    <!-- Card Footer -->
                    <div class="px-5 py-4 bg-slate-50/50 border-t border-slate-100 flex gap-2">
                        <a href="topic_edit.php?id=<?= $a['id'] ?>" class="flex-1 bg-amber-400 hover:bg-amber-500 text-white py-2.5 rounded-xl font-semibold text-sm transition-all active:scale-95 flex items-center justify-center gap-1.5 shadow-sm">
                            <i class="fas fa-edit"></i> แก้ไข
                        </a>
                        <a href="topic_delete.php?id=<?= $a['id'] ?>" onclick="return confirm('ต้องการลบ \'<?= htmlspecialchars($a['prefix'].$a['firstname'].' '.$a['lastname']) ?>\' หรือไม่?')"
                           class="flex-1 bg-red-500 hover:bg-red-600 text-white py-2.5 rounded-xl font-semibold text-sm transition-all active:scale-95 flex items-center justify-center gap-1.5 shadow-sm">
                            <i class="fas fa-trash"></i> ลบ
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Table View -->
        <div id="tableView" class="hidden">
            <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-slate-100">
                <div class="overflow-x-auto">
                    <table class="w-full responsive-table">
                        <thead>
                            <tr class="bg-gradient-to-r from-slate-50 to-slate-100">
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">#</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">คำนำหน้า</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">ชื่อ</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">นามสกุล</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">อีเมล</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider hidden md:table-cell">โทรศัพท์</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider hidden lg:table-cell">มหาวิทยาลัย</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-slate-500 uppercase tracking-wider">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100" id="tableBody">
                            <?php foreach ($authors as $i => $a): ?>
                            <tr class="author-item hover:bg-indigo-50/50 transition-colors fade-in" style="animation-delay: <?= $i * 0.03 ?>s"
                                data-search="<?= htmlspecialchars(strtolower($a['prefix'].$a['firstname'].$a['lastname'].$a['email'].$a['phone'].$a['university'])) ?>">
                                <td data-label="#" class="px-6 py-4 text-sm text-slate-500 font-medium"><?= $i + 1 ?></td>
                                <td data-label="คำนำหน้า" class="px-6 py-4 text-sm text-slate-700"><?= htmlspecialchars($a['prefix']) ?></td>
                                <td data-label="ชื่อ" class="px-6 py-4 text-sm font-semibold text-slate-800"><?= htmlspecialchars($a['firstname']) ?></td>
                                <td data-label="นามสกุล" class="px-6 py-4 text-sm text-slate-700"><?= htmlspecialchars($a['lastname']) ?></td>
                                <td data-label="อีเมล" class="px-6 py-4 text-sm text-slate-600">
                                    <span class="inline-flex items-center gap-1"><i class="fas fa-envelope text-xs text-indigo-400"></i> <?= htmlspecialchars($a['email']) ?></span>
                                </td>
                                <td data-label="โทรศัพท์" class="px-6 py-4 text-sm text-slate-600 hidden md:table-cell"><?= htmlspecialchars($a['phone']) ?></td>
                                <td data-label="มหาวิทยาลัย" class="px-6 py-4 text-sm text-slate-600 hidden lg:table-cell">
                                    <span class="bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full text-xs font-medium"><?= htmlspecialchars($a['university']) ?></span>
                                </td>
                                <td data-label="" class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="topic_edit.php?id=<?= $a['id'] ?>" class="bg-amber-400 hover:bg-amber-500 text-white px-3 py-2 rounded-lg text-xs font-semibold transition-all active:scale-95" title="แก้ไข">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="topic_delete.php?id=<?= $a['id'] ?>" onclick="return confirm('ต้องการลบ \'<?= htmlspecialchars($a['prefix'].$a['firstname'].' '.$a['lastname']) ?>\' หรือไม่?')"
                                           class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg text-xs font-semibold transition-all active:scale-95" title="ลบ">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </main>

    <footer class="text-center py-6 text-slate-400 text-sm border-t border-slate-200/60">
        <p>&copy; 2026 Author Management System | PHP + MySQL + Tailwind CSS</p>
    </footer>

    <script>
        let currentView = 'card';

        function switchView(view) {
            currentView = view;
            const cardView = document.getElementById('cardView');
            const tableView = document.getElementById('tableView');
            const btnCard = document.getElementById('btnCard');
            const btnTable = document.getElementById('btnTable');

            if (view === 'card') {
                cardView?.classList.remove('hidden');
                tableView?.classList.add('hidden');
                btnCard.className = 'px-4 py-2 rounded-lg text-sm font-medium bg-indigo-100 text-indigo-700 transition-all';
                btnTable.className = 'px-4 py-2 rounded-lg text-sm font-medium text-slate-500 hover:text-slate-700 transition-all';
            } else {
                cardView?.classList.add('hidden');
                tableView?.classList.remove('hidden');
                btnTable.className = 'px-4 py-2 rounded-lg text-sm font-medium bg-indigo-100 text-indigo-700 transition-all';
                btnCard.className = 'px-4 py-2 rounded-lg text-sm font-medium text-slate-500 hover:text-slate-700 transition-all';
            }
        }

        function filterData() {
            const query = document.getElementById('searchInput').value.toLowerCase();
            document.querySelectorAll('.author-item').forEach(el => {
                const data = el.getAttribute('data-search') || '';
                el.style.display = data.includes(query) ? '' : 'none';
            });
        }

        // Auto-hide flash message
        const flash = document.getElementById('flashMsg');
        if (flash) setTimeout(() => { flash.style.opacity = '0'; flash.style.transition = 'opacity 0.5s'; setTimeout(() => flash.remove(), 500); }, 4000);
    </script>
</body>
</html>
