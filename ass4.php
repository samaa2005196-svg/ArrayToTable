<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students Cards</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #74ebd5 0%, #ACB6E5 100%);
            margin: 0;
            padding: 40px 20px;
            text-align: center;
        }
        h1 {
            color: #fff;
            margin-bottom: 30px;
        }
        .container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
            max-width: 1100px;
            margin: auto;
        }
        .card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
            padding: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            text-align: center;
        }
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 20px rgba(0,0,0,0.2);
        }
        .card h3 {
            margin: 0 0 10px;
            font-size: 22px;
            color: #333;
        }
        .card p {
            margin: 5px 0;
            font-size: 15px;
            color: #555;
        }
        /* ألوان مختلفة لكل كارت */
        .card:nth-child(1) { background: #FFDEE9; background: linear-gradient(135deg,#FFDEE9,#B5FFFC); }
        .card:nth-child(2) { background: #C9FFBF; background: linear-gradient(135deg,#C9FFBF,#FFAFBD); }
        .card:nth-child(3) { background: #FBC2EB; background: linear-gradient(135deg,#FBC2EB,#A6C1EE); }
        .card:nth-child(4) { background: #FFF6B7; background: linear-gradient(135deg,#FFF6B7,#F6416C); }
        .card:nth-child(5) { background: #FF9A9E; background: linear-gradient(135deg,#FF9A9E,#FAD0C4); }

        .footer {
            margin-top: 30px;
            font-weight: bold;
            color: #fff;
            font-size: 18px;
        }
    </style>
</head>
<body>

<h1>🎓 Students List</h1>

<?php
$students = [
    ["20003", "Ahmed Ali", "ahmed@gmail.com", 88.7],
    ["30304", "Mona Khalid", "mona@gmail.com", 78.5],
    ["10002", "Bilal Hmaza", "bilal@gmail.com", 98.7],
    ["10005", "Said Ali", "said@gmail.com", 98.7],
    ["10007", "Mohammed Ahmed", "mohamed@gmail.com", 98.7]
];
?>

<div class="container">
    <?php foreach ($students as $student): ?>
        <div class="card">
            <h3><?= $student[1] ?></h3>
            <p><strong>Student No:</strong> <?= $student[0] ?></p>
            <p><strong>Email:</strong> <?= $student[2] ?></p>
            <p><strong>GPA:</strong> <?= $student[3] ?></p>
        </div>
    <?php endforeach; ?>
</div>

<p class="footer">Total Students: <?= count($students) ?></p>

</body>
</html>
