<?php


$students = [
    ['id' => '22015', 'name' => 'سارة عمر', 'email' => 'sara@example.com', 'gpa' => 95.5],
    ['id' => '21030', 'name' => 'أحمد زعرب', 'email' => 'ahmed@example.com', 'gpa' => 88.7],
    ['id' => '23005', 'name' => 'فاطمة الشيخ علي', 'email' => 'fatima@example.com', 'gpa' => 76.2],
    ['id' => '20012', 'name' => 'يوسف سعد', 'email' => 'yousef@example.com', 'gpa' => 65.8],
    ['id' => '22088', 'name' => 'ريم عوكل', 'email' => 'reem@example.com', 'gpa' => 91.3],
    ['id' => '21540', 'name' => 'خالد حجازي', 'email' => 'khaled@example.com', 'gpa' => 82.0],
    ['id' => '23110', 'name' => 'عمر النجار', 'email' => 'omar@example.com', 'gpa' => 58.4],
    ['id' => '20991', 'name' => 'نور الهدى', 'email' => 'nour@example.com', 'gpa' => 98.9],
];
?>




<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
     <title>لوحة تحكم الطلاب التفاعلية</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   

    <!-- 2. استدعاء الخطوط والأيقونات من الإنترنت (CDN) -->
    <!-- خط Cairo من Google Fonts لمظهر عربي جميل -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- مكتبة Font Awesome للأيقونات -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- 3. قسم CSS: كل أكواد التصميم هنا -->
    <style>
        /* --- إعدادات أساسية وتنسيق عام --- */
        :root {
            --primary-color: #00796b; /* اللون الأساسي */
            --accent-color: #00bfa5;  /* لون التمييز */
            --background-color: #f8f9fa; /* لون الخلفية */
            --card-background: #ffffff; /* لون البطاقات */
            --text-color: #495057; /* لون النصوص */
            --light-gray: #e9ecef; /* رمادي فاتح للحدود */
            --border-radius: 12px; /* لجعل الحواف دائرية بشكل جميل */
            --box-shadow: 0 4px 15px rgba(0, 0, 0, 0.07); /* ظل ناعم */
        }

        body {
            font-family: 'Cairo', sans-serif;
            background-color: var(--background-color);
            color: var(--text-color);
            margin: 0;
            padding: 20px;
        }

        /* --- الحاوية الرئيسية --- */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        header {
            text-align: center;
            margin-bottom: 40px;
        }

        header h1 {
            font-size: 2.5rem;
            color: var(--primary-color);
            font-weight: 700;
        }

        /* --- قسم التحكم (الفلترة والترتيب) --- */
        .controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            background-color: var(--card-background);
            padding: 15px;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            margin-bottom: 30px;
        }

        .filter-buttons button {
            background-color: transparent;
            color: var(--text-color);
            border: 1px solid var(--light-gray);
            padding: 8px 16px;
            margin: 5px;
            border-radius: 20px; /* أزرار دائرية */
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .filter-buttons button:hover {
            background-color: var(--light-gray);
            border-color: var(--primary-color);
        }

        .filter-buttons button.active {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        #sort-select {
            padding: 8px 12px;
            border: 1px solid var(--light-gray);
            border-radius: 8px;
            background-color:  #00796b;
            cursor: pointer;
        }

        /* --- شبكة عرض بطاقات الطلاب --- */
        .students-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
        }

        /* --- تصميم بطاقة الطالب --- */
        .student-card {
            background-color: var(--card-background);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex; /* لجعل البطاقة مرنة وتظهر وتختفي بسلاسة */
            flex-direction: column;
        }

        .student-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .card-header h3 {
            margin: 0;
            font-size: 1.4rem;
            color: var(--primary-color);
        }

        .card-body p {
            margin: 8px 0;
            display: flex;
            align-items: center;
        }

        .card-body i {
            margin-left: 10px; /* مسافة الأيقونة عن النص */
            color: var(--primary-color);
            width: 20px; /* لتوحيد عرض الأيقونات */
        }

        .card-footer {
            margin-top: auto; /* يدفع هذا الجزء لأسفل البطاقة دائماً */
            padding-top: 15px;
            border-top: 1px solid var(--light-gray);
            text-align: center;
        }

        .gpa-badge {
            padding: 5px 12px;
            border-radius: 15px;
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
        }

        /* ألوان مختلفة لتقييم المعدل */
        .gpa-excellent { background-color: #28a745; } /* أخضر */
        .gpa-very-good { background-color: #17a2b8; } /* أزرق سماوي */
        .gpa-good { background-color: #ffc107; color: #333; } /* أصفر */
        .gpa-fail { background-color: #dc3545; } /* أحمر */

        /* للتحكم في إخفاء وإظهار البطاقات بسلاسة */
        .student-card.hide {
            transform: scale(0.8);
            opacity: 0;
            padding: 0;
            margin: 0;
            width: 0;
            height: 0;
            overflow: hidden; /* مهم جداً لإخفاء المحتوى */
        }
    </style>
</head>
<body>

    <!-- 4. قسم HTML: هيكل الصفحة -->
    <div class="container">
        <header>
            <h1><i class="fas fa-users"></i> لوحة تحكم الطلاب</h1>
        </header>

        <!-- أزرار التحكم -->
        <div class="controls">
            <div class="filter-buttons">
                <button class="active" data-filter="all">الكل</button>
                <button data-filter="excellent">ممتاز (90+)</button>
                <button data-filter="very-good">جيد جداً (80-89)</button>
                <button data-filter="good">ناجح (60-79)</button>
                <button data-filter="fail">متابعة (&lt;60)</button>
            </div>
            <select id="sort-select">
                <option value="default">ترتيب حسب الرقم</option>
                <option value="gpa-desc">الأعلى معدلاً</option>
                <option value="gpa-asc">الأقل معدلاً</option>
                <option value="name-asc">الاسم (أ-ي)</option>
            </select>
        </div>

        <!-- شبكة عرض الطلاب -->
        <div class="students-grid" id="students-grid">
            <?php foreach ($students as $student): ?>
                <?php
                    // تحديد فئة المعدل للطالب
                    $gpa_class = '';
                    $gpa_status = '';
                    if ($student['gpa'] >= 90) {
                        $gpa_class = 'excellent';
                        $gpa_status = 'ممتاز';
                    } elseif ($student['gpa'] >= 80) {
                        $gpa_class = 'very-good';
                        $gpa_status = 'جيد جداً';
                    } elseif ($student['gpa'] >= 60) {
                        $gpa_class = 'good';
                        $gpa_status = 'ناجح';
                    } else {
                        $gpa_class = 'fail';
                        $gpa_status = 'يحتاج متابعة';
                    }
                ?>
                <!-- بطاقة الطالب: نستخدم data attributes لتخزين القيم التي سنحتاجها في JavaScript -->
                <div class="student-card" data-gpa-category="<?php echo $gpa_class; ?>" data-gpa-score="<?php echo $student['gpa']; ?>" data-name="<?php echo $student['name']; ?>">
                    <div class="card-header">
                        <h3><?php echo htmlspecialchars($student['name']); ?></h3>
                    </div>
                    <div class="card-body">
                        <p><i class="fas fa-id-card"></i>الرقم الجامعي: <?php echo htmlspecialchars($student['id']); ?></p>
                        <p><i class="fas fa-envelope"></i>البريد الالكتروني: <?php echo htmlspecialchars($student['email']); ?></p>
                        <p><i class="fas fa-graduation-cap"></i>المعدل: <?php echo htmlspecialchars($student['gpa']); ?></p>
                    </div>
                    <div class="card-footer">
                        <span class="gpa-badge gpa-<?php echo $gpa_class; ?>"><?php echo $gpa_status; ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- 5. قسم JavaScript: الكود التفاعلي -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            
            // --- تعريف المتغيرات والعناصر الأساسية ---
            const filterButtons = document.querySelectorAll('.filter-buttons button');
            const sortSelect = document.getElementById('sort-select');
            const studentsGrid = document.getElementById('students-grid');
            const studentCards = Array.from(studentsGrid.querySelectorAll('.student-card'));

            // --- وظيفة الفلترة ---
            function filterStudents(category) {
                studentCards.forEach(card => {
                    const cardCategory = card.getAttribute('data-gpa-category');
                    // إذا كان الفلتر هو "الكل" أو كانت فئة البطاقة تطابق الفلتر، نظهرها
                    if (category === 'all' || cardCategory === category) {
                        card.classList.remove('hide');
                    } else { // وإلا، نخفيها
                        card.classList.add('hide');
                    }
                });
            }

            // --- وظيفة الترتيب ---
            function sortStudents(sortBy) {
                let sortedCards; // مصفوفة لتخزين البطاقات بعد الترتيب

                switch (sortBy) {
                    case 'gpa-desc': // الأعلى معدلاً
                        sortedCards = studentCards.sort((a, b) => {
                            const gpaA = parseFloat(a.getAttribute('data-gpa-score'));
                            const gpaB = parseFloat(b.getAttribute('data-gpa-score'));
                            return gpaB - gpaA; // نطرح B من A للترتيب التنازلي
                        });
                        break;
                    case 'gpa-asc': // الأقل معدلاً
                        sortedCards = studentCards.sort((a, b) => {
                            const gpaA = parseFloat(a.getAttribute('data-gpa-score'));
                            const gpaB = parseFloat(b.getAttribute('data-gpa-score'));
                            return gpaA - gpaB; // نطرح A من B للترتيب التصاعدي
                        });
                        break;
                    case 'name-asc': // حسب الاسم أبجدياً
                        sortedCards = studentCards.sort((a, b) => {
                            const nameA = a.getAttribute('data-name');
                            const nameB = b.getAttribute('data-name');
                            return nameA.localeCompare(nameB, 'ar'); // نستخدم localeCompare للمقارنة الصحيحة للحروف العربية
                        });
                        break;
                    default: // الترتيب الافتراضي (حسب ما جاء من PHP)
                        // لا نحتاج لإعادة الترتيب، نرجعها كما كانت
                        sortedCards = studentCards;
                        break;
                }

                // بعد ترتيب المصفوفة، نعيد إضافتها إلى الحاوية بالترتيب الجديد
                sortedCards.forEach(card => studentsGrid.appendChild(card));
            }

            // --- ربط الأحداث مع الوظائف ---

            // عند الضغط على أحد أزرار الفلترة
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // نزيل كلاس 'active' من كل الأزرار
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    // نضيف كلاس 'active' للزر الذي تم الضغط عليه
                    this.classList.add('active');
                    
                    const filterCategory = this.getAttribute('data-filter');
                    filterStudents(filterCategory);
                });
            });

            // عند تغيير خيار الترتيب
            sortSelect.addEventListener('change', function() {
                const sortByValue = this.value;
                sortStudents(sortByValue);
            });
        });
    </script>

</body>
</html>