<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Sistem Inventory' ?> | UD Jaya Lestari</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --success: #27ae60;
            --warning: #f39c12;
            --danger: #e74c3c;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
        }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%);
            color: #fff;
            position: fixed;
            width: 250px;
            left: 0;
            top: 0;
            overflow-y: auto;
            z-index: 100;
        }
        .sidebar .brand {
            padding: 20px;
            text-align: center;
            background: rgba(0,0,0,0.2);
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar .brand h4 {
            margin: 0;
            color: #fff;
            font-weight: 700;
        }
        .sidebar .brand small {
            color: #bdc3c7;
        }
        .sidebar .menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .sidebar .menu li a {
            display: block;
            padding: 12px 20px;
            color: #ecf0f1;
            text-decoration: none;
            border-left: 3px solid transparent;
            transition: all 0.3s;
        }
        .sidebar .menu li a:hover,
        .sidebar .menu li a.active {
            background: rgba(52, 152, 219, 0.2);
            border-left-color: #3498db;
            color: #fff;
        }
        .sidebar .menu li a i {
            width: 20px;
            margin-right: 10px;
        }
        .sidebar .menu .menu-header {
            padding: 15px 20px 5px;
            color: #95a5a6;
            font-size: 11px;
            text-transform: uppercase;
            font-weight: 700;
        }
        .main-content {
            margin-left: 250px;
            padding: 0;
        }
        .topbar {
            background: #fff;
            padding: 15px 25px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .page-content {
            padding: 25px;
        }
        .card {
            border: none;
            box-shadow: 0 0 1px rgba(0,0,0,0.1), 0 2px 4px rgba(0,0,0,0.05);
            border-radius: 8px;
        }
        .card-header {
            background: #fff;
            border-bottom: 1px solid #eef0f3;
            padding: 15px 20px;
            font-weight: 600;
        }
        .stat-card {
            border-radius: 10px;
            padding: 20px;
            color: #fff;
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
        }
        .stat-card i {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 60px;
            opacity: 0.2;
        }
        .stat-card h2 {
            font-size: 32px;
            font-weight: 700;
            margin: 5px 0;
        }
        .stat-card small {
            opacity: 0.8;
        }
        .bg-gradient-primary { background: linear-gradient(45deg, #4e73df 0%, #224abe 100%); }
        .bg-gradient-success { background: linear-gradient(45deg, #1cc88a 0%, #13855c 100%); }
        .bg-gradient-warning { background: linear-gradient(45deg, #f6c23e 0%, #dda20a 100%); }
        .bg-gradient-danger { background: linear-gradient(45deg, #e74a3b 0%, #be2615 100%); }
        .bg-gradient-info { background: linear-gradient(45deg, #36b9cc 0%, #258391 100%); }
        .bg-gradient-secondary { background: linear-gradient(45deg, #858796 0%, #5a5c69 100%); }
        .badge-role { font-size: 11px; padding: 4px 8px; }
        .table-actions a { margin-right: 5px; }
        @media (max-width: 768px) {
            .sidebar { width: 0; }
            .main-content { margin-left: 0; }
        }
    </style>
    <?= $this->renderSection('styles') ?>
</head>
<body>
