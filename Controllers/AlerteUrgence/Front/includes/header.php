
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des urgences</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background: #f3f5f9;
            margin: 0;
            padding: 30px;
            color: #263244;
        }
        .container {
            max-width: 1100px;
            margin: auto;
        }
        .card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px rgba(0,0,0,.06);
        }
        h1 { color: #b42332; }
        input, select, textarea {
            width: 100%;
            padding: 11px;
            margin: 7px 0 15px;
            border: 1px solid #d5dbe5;
            border-radius: 7px;
        }
        button, .btn {
            border: 0;
            padding: 10px 16px;
            border-radius: 7px;
            cursor: pointer;
            background: #b42332;
            color: white;
            text-decoration: none;
        }
        .secondary { background: #334155; }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }
        th { background: #f8fafc; }
        .actions { display: flex; gap: 7px; }
    </style>
</head>
<body>
<div class="container">
