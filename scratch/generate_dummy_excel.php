<?php

require __DIR__ . '/../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Data Member');

// Style Header
$headerStyle = [
    'font' => [
        'bold' => true,
        'color' => ['rgb' => 'FFFFFF'],
        'size' => 11,
    ],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER,
        'vertical' => Alignment::VERTICAL_CENTER,
    ],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['rgb' => 'F26822'], // Oranye Hasya Gym
    ],
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
            'color' => ['rgb' => 'D0D4DC'],
        ],
    ],
];

// Style Data Rows
$dataStyle = [
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
            'color' => ['rgb' => 'E2E8F0'],
        ],
    ],
];

// Set Headings
$sheet->setCellValue('A1', 'Nama Lengkap');
$sheet->setCellValue('B1', 'Akun Instagram');
$sheet->setCellValue('C1', 'Usia');
$sheet->setCellValue('D1', 'Paket');
$sheet->setCellValue('E1', 'Kunjungan');
$sheet->setCellValue('F1', 'Perpanjangan');
$sheet->setCellValue('G1', 'Masa Aktif');

$sheet->getStyle('A1:G1')->applyFromArray($headerStyle);
$sheet->getRowDimension(1)->setRowHeight(25);

// Set Data (Dummy Member Perempuan dengan variasi data lengkap - Maksimal 5 Orang)
$data = [
    ["Clara Angelica", "clara_angel", "24", "UMUM", "12", "0", "2026-07-24"],
    ["Diana Putri", "diana_putri", "21", "PELAJAR & LANSIA", "5", "1", "2026-07-15"],
    ["Evelyn Wijaya", "evelyn_wijaya", "27", "UMUM", "24", "4", "2026-06-30"], 
    ["Fiona Siregar", "", "19", "HARIAN", "1", "0", "2026-06-24"], // Harian: Instagram dikosongkan
    ["Indah Permata", "indah_pmt", "25", "PELAJAR & LANSIA", "15", "3", "2026-07-02"], 
];

$row = 2;
foreach ($data as $item) {
    $sheet->setCellValue('A' . $row, $item[0]);
    $sheet->setCellValue('B' . $row, $item[1]);
    $sheet->setCellValue('C' . $row, $item[2]);
    $sheet->setCellValue('D' . $row, $item[3]);
    $sheet->setCellValue('E' . $row, $item[4]);
    $sheet->setCellValue('F' . $row, $item[5]);
    $sheet->setCellValue('G' . $row, $item[6]);
    $sheet->getRowDimension($row)->setRowHeight(20);
    $row++;
}

$sheet->getStyle('A2:G' . ($row - 1))->applyFromArray($dataStyle);

// Auto size columns
foreach (range('A', 'G') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

$writer = new Xlsx($spreadsheet);
$destPath = __DIR__ . '/../public/Dummy_Member_Perempuan.xlsx';
$writer->save($destPath);

echo "Success! File generated at: " . realpath($destPath) . "\n";
