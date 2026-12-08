<?php
require_once __DIR__ . "/session.php";
start_lab_session();
$pageTitle = $pageTitle ?? "Week 12 PHP Lab";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></title>
    <style>
        body { max-width: 760px; margin: 0 auto; padding: 24px; color: #1f2937; font: 16px/1.6 Arial, sans-serif; }
        nav { display: flex; flex-wrap: wrap; gap: 16px; margin-bottom: 24px; }
        input { display: block; width: 100%; max-width: 420px; min-height: 42px; margin: 4px 0 12px; padding: 8px; font: inherit; }
        button { min-height: 42px; padding: 8px 16px; font: inherit; cursor: pointer; }
        :focus-visible { outline: 3px solid #b45309; outline-offset: 3px; }
        .errors { color: #b91c1c; }
        table { border-collapse: collapse; }
        th, td { padding: 8px 12px; border: 1px solid #64748b; text-align: left; }
    </style>
</head>
<body>
    <header>
        <h1>Week 12 PHP Lab</h1>
        <nav aria-label="Lab pages">
            <a href="a1.php">A1</a>
            <a href="search.php">Search</a>
            <a href="register.php">Register</a>
        </nav>
    </header>
    <main>
