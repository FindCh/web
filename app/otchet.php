<?php
require 'fpdf/fpdf.php';
require "db.php";

// 1. ОПРЕДЕЛЯЕМ ФУНКЦИЮ В НАЧАЛЕ ФАЙЛА
function toWin($text) {
    // Конвертируем из UTF-8 (база) в Windows-1251 (кодировка шрифта)
    return iconv('UTF-8', 'windows-1251//IGNORE', $text);
}

$pdf = new FPDF('P', 'mm', array(350, 500));
$pdf->AddPage();

// Убедитесь, что файлы DejaVuSans.php и .z лежат в папке fpdf/font/
$pdf->AddFont('DejaVu', '', 'DejaVuSans.php');
$pdf->SetFont('DejaVu', '', 16);

// 2. ИСПОЛЬЗУЕМ ФУНКЦИЮ ДЛЯ ЗАГОЛОВКОВ
$pdf->Cell(0, 10, toWin('Отчет по пользователям'), 0, 1, 'C');

$pdf->Cell(20, 10, 'ID', 1);
$pdf->Cell(80, 10, toWin('Имя'), 1);
$pdf->Cell(90, 10, 'Email', 1);
$pdf->Cell(120, 10, toWin('Роль'), 1);
$pdf->Ln();

$sql = "SELECT * FROM users";
if ($result = $conn->query($sql)) {
    foreach($result as $row) {
        $pdf->Cell(20, 10, $row['user_id'], 1);
        
        // 3. ОБЕРТЫВАЕМ ДАННЫЕ ИЗ БАЗЫ В ФУНКЦИЮ
        $pdf->Cell(80, 10, toWin($row['user_name']), 1);
        $pdf->Cell(90, 10, $row['user_email'], 1); // Email можно не конвертировать (там латиница)
        $pdf->Cell(120, 10, toWin($row['user_role']), 1);
        
        $pdf->Ln();
    }
} else {
    $pdf->Cell(0, 10, toWin('Нет данных'), 1, 1, 'C');
}

$pdf->Output('D', 'report.pdf');
?>