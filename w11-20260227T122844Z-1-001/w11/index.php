<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>6714421035 - Author Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Chakra Petch', sans-serif; }
        .glass-card { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(8px); }
        .hover-lift { transition: transform 0.2s ease, box-shadow 0.2s ease; }
        .hover-lift:hover { transform: translateY(-4px); box-shadow: 0 12px 24px -10px rgba(0,0,0,0.1); }
    </style>
</head>
<body class="bg-slate-100 min-h-screen">

    <?php include 'topbanner.php'; ?>
    <?php include 'menu.php'; ?>

    <div class="max-w-6xl mx-auto px-6 py-10">
        <!-- Header Section -->
        <section class="flex flex-col md:flex-row items-center justify-between gap-10 mb-16">
            <div class="flex-1 text-center md:text-left">
                <span class="bg-orange-100 text-orange-600 px-4 py-1.5 rounded-full text-sm font-bold tracking-wide uppercase">Author Portal</span>
                <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 mt-4 leading-tight">
                    ระบบพอร์ทัล<span class="text-teal-600 italic">จัดการนักเขียน</span>
                </h1>
                <p class="mt-6 text-slate-500 text-lg leading-relaxed">
                    เพิ่มประสิทธิภาพในการจัดเก็บและบริหารจัดการข้อมูลศิลปินและนักเขียนบทความอย่างเป็นระบบ รหัสประจำตัวนักศึกษา 6714421035
                </p>
                <div class="mt-8 flex flex-wrap justify-center md:justify-start gap-4">
                    <a href="topic_add.php" class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-3.5 rounded-2xl font-bold shadow-lg shadow-orange-500/20 transition-all">
                        เพิ่มข้อมูลใหม่
                    </a>
                    <a href="topic_list.php" class="bg-white border-2 border-slate-200 text-slate-700 hover:border-teal-500 hover:text-teal-600 px-8 py-3.5 rounded-2xl font-bold transition-all">
                        ดูรายชื่อทั้งหมด
                    </a>
                </div>
            </div>
            <div class="relative w-full max-w-sm">
                <div class="absolute -top-10 -left-10 w-40 h-40 bg-orange-200 rounded-full blur-3xl opacity-50"></div>
                <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-teal-200 rounded-full blur-3xl opacity-50"></div>
                <div class="relative glass-card border border-white rounded-[2.5rem] p-10 shadow-2xl overflow-hidden text-center">
                    <i class="fa-solid fa-microchip text-7xl text-teal-500 mb-6 drop-shadow-sm"></i>
                    <h3 class="text-2xl font-black text-slate-800">Workspace V1</h3>
                    <p class="text-slate-400 text-sm mt-2">6714421035</p>
                </div>
            </div>
        </section>

        <?php
        include 'connectdb.php';
        $stats_query = $conn->query("SELECT COUNT(*) as n FROM authors");
        $stats_data = $stats_query->fetch_assoc();
        $author_count = $stats_data['n'] ?? 0;
        $conn->close();
        ?>

        <!-- Grid Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="hover-lift glass-card border border-white rounded-3xl p-8 flex items-center gap-6 shadow-sm">
                <div class="w-16 h-16 bg-teal-50 text-teal-600 rounded-2xl flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-users-viewfinder"></i>
                </div>
                <div>
                    <span class="text-slate-400 text-sm font-semibold uppercase tracking-widest">Total Active</span>
                    <p class="text-3xl font-black text-slate-900"><?= number_format($author_count) ?></p>
                </div>
            </div>

            <div class="hover-lift glass-card border border-white rounded-3xl p-8 flex items-center gap-6 shadow-sm">
                <div class="w-16 h-16 bg-orange-50 text-orange-600 rounded-2xl flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-file-signature"></i>
                </div>
                <div>
                    <span class="text-slate-400 text-sm font-semibold uppercase tracking-widest">Register New</span>
                    <a href="topic_add.php" class="block text-xl font-bold text-orange-600 hover:text-orange-700 mt-1">ลงทะเบียน →</a>
                </div>
            </div>

            <div class="hover-lift glass-card border border-white rounded-3xl p-8 flex items-center gap-6 shadow-sm">
                <div class="w-16 h-16 bg-slate-900 text-white rounded-2xl flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-database"></i>
                </div>
                <div>
                    <span class="text-slate-400 text-sm font-semibold uppercase tracking-widest">Database</span>
                    <p class="text-xl font-bold text-slate-800 mt-1">Authors DB</p>
                </div>
            </div>
        </div>
    </div>

    <footer class="mt-20 border-t border-slate-200 py-10 text-center">
        <p class="text-slate-400 text-sm font-medium">© 2026 6714421035. พัฒนาด้วย PHP & Tailwind CSS.</p>
    </footer>

</body>
</html>
