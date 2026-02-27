<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<nav class="bg-white/80 backdrop-blur-md border-b border-slate-200 sticky top-0 z-40 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-14">
            <!-- Menu Links -->
            <div class="flex items-center gap-1">
                <a href="index.php" 
                   class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition-all
                   <?= ($currentPage == 'index.php') ? 'bg-indigo-100 text-indigo-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-800' ?>">
                    <i class="fas fa-home text-xs"></i>
                    <span class="hidden sm:inline">หน้าหลัก</span>
                </a>
                <a href="topic_list.php" 
                   class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition-all
                   <?= ($currentPage == 'topic_list.php') ? 'bg-indigo-100 text-indigo-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-800' ?>">
                    <i class="fas fa-list text-xs"></i>
                    <span class="hidden sm:inline">รายชื่อผู้เขียน</span>
                </a>
                <a href="topic_add.php" 
                   class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition-all
                   <?= ($currentPage == 'topic_add.php') ? 'bg-emerald-100 text-emerald-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-800' ?>">
                    <i class="fas fa-user-plus text-xs"></i>
                    <span class="hidden sm:inline">เพิ่มผู้เขียน</span>
                </a>
            </div>
            <!-- Add Button (quick action) -->
            <a href="topic_add.php" class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-xl text-sm font-semibold shadow-lg shadow-emerald-500/30 transition-all active:scale-95 flex items-center gap-2">
                <i class="fas fa-plus"></i>
                <span class="hidden sm:inline">เพิ่มข้อมูล</span>
            </a>
        </div>
    </div>
</nav>
