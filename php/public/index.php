<?php
require_once __DIR__ . '/../src/Database.php';
$db = new Database();
$conn = $db->connect();
$query = $conn->query('SELECT * FROM users');
$users = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Docker Project</title>
    <style>
        /* حركة الخلفية المتدرجة */
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* حركة دخول المربع الرئيسي */
        @keyframes fadeInUp {
            from { 
                opacity: 0; 
                transform: translateY(40px); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0); 
            }
        }

        /* حركة دخول عناصر القائمة */
        @keyframes slideInRight {
            from { 
                opacity: 0; 
                transform: translateX(-30px); 
            }
            to { 
                opacity: 1; 
                transform: translateX(0); 
            }
        }

        /* إعدادات الجسم والخلفية المتحركة */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            /* ألوان الخلفية المتدرجة */
            background: linear-gradient(-45deg, #3b82f6, #8b5cf6, #ec4899, #3b82f6);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
        }

        /* المربع الزجاجي (Glassmorphism) */
        .container {
            /* لون أبيض شبه شفاف */
            background: rgba(255, 255, 255, 0.85);
            /* تأثير التمويه على الخلفية */
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            
            width: 100%;
            max-width: 500px;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 35px;
            
            /* تفعيل حركة الدخول */
            animation: fadeInUp 0.8s ease-out forwards;
        }

        /* تنسيق العنوان */
        h1 {
            color: #1f2937;
            text-align: center;
            margin-top: 0;
            margin-bottom: 25px;
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -1px;
            border-bottom: 2px solid rgba(0, 0, 0, 0.05);
            padding-bottom: 15px;
        }

        /* تنسيق القائمة */
        ul {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }

        /* تنسيق كل مستخدم (البطاقة) */
        li {
            display: flex;
            flex-direction: column;
            padding: 18px;
            margin-bottom: 15px;
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            
            /* تفعيل حركة دخول القائمة */
            opacity: 0;
            animation: slideInRight 0.6s ease-out forwards;
        }

        /* إضافة تأخير بسيط لكل عنصر عشان يدخلون ورا بعض (اختياري بس يعطي شكل حلو) */
        li:nth-child(1) { animation-delay: 0.2s; }
        li:nth-child(2) { animation-delay: 0.3s; }
        li:nth-child(3) { animation-delay: 0.4s; }
        li:nth-child(4) { animation-delay: 0.5s; }
        li:nth-child(n+5) { animation-delay: 0.6s; } /* للبقية إذا كانوا أكثر */

        /* تأثير عند تمرير الماوس */
        li:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            background: #ffffff;
            border-color: #a78bfa;
        }

        /* تنسيق الاسم */
        .name {
            font-weight: 700;
            background: linear-gradient(90deg, #3b82f6, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 20px;
            margin-bottom: 8px;
        }

        /* تنسيق الإيميل */
        .email {
            color: #64748b;
            font-size: 14px;
            display: flex;
            align-items: center;
            font-weight: 500;
        }
        
        .email::before {
            content: "✉";
            margin-right: 8px;
            font-size: 16px;
            color: #8b5cf6;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Users</h1>
    <ul>
        <?php foreach ($users as $user): ?>
        <li>
            <div class="name"><?= $user['name'] ?></div>
            <div class="email"><?= $user['email'] ?></div>
        </li>
        <?php endforeach; ?>
    </ul>
</div>

</body>
</html>