<?php
Utils::check_admin_permission('open_event');

ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);

include $_SERVER['DOCUMENT_ROOT'] . '/PHPExcel/Classes/PHPExcel.php';

list($list, $total_count) = Container::instance()->resolve(EventNewsLetter2Service::class)->search($_GET, null);

$objPHPExcel = new PHPExcel();
$sheet = $objPHPExcel->getActiveSheet();

// $objPHPExcel->getActiveSheet()->getStyle('E1')->getAlignment()->setWrapText(true);
$objPHPExcel->setActiveSheetIndex(0)
    ->setCellValue('A1', 'NO')
    ->setCellValue('B1', '성')
    ->setCellValue('C1', '이름')
    ->setCellValue('D1', '이메일')
    ->setCellValue('E1', '연락처')
    ->setCellValue('F1', '사업종류')
    ->setCellValue('G1', '활동산업')
    ->setCellValue('H1', '개인정보 동의')
    ->setCellValue('I1', '마케팅 동의 동의')
    ->setCellValue('J1', '제3자 동의')
    ->setCellValue('K1', '신청일시');

foreach ($list as $key => $row) {
    $cnt = $key * 1 + 2;
    $objPHPExcel->setActiveSheetIndex(0)
        ->setCellValue('A' . $cnt, $total_count - $key)
        ->setCellValue('B' . $cnt, $row['ten_first_name'])
        ->setCellValue('C' . $cnt, $row['ten_last_name'])
        ->setCellValue('D' . $cnt, $row['ten_email'])
        ->setCellValue('E' . $cnt, $row['ten_phone'])
        ->setCellValue('F' . $cnt, $row['ten_type1'])
        ->setCellValue('G' . $cnt, $row['ten_type2'])
        ->setCellValue('H' . $cnt, ($row['ten_agree1'] == 'Y' ? '동의' : '미동의'))
        ->setCellValue('I' . $cnt, ($row['ten_agree2'] == 'Y' ? '동의' : '미동의'))
        ->setCellValue('J' . $cnt, ($row['ten_agree3'] == 'Y' ? '동의' : '미동의'))
        ->setCellValue('K' . $cnt, $row['ten_regdate']);
}

$sheet->getColumnDimension('A')->setWidth(15);
$sheet->getColumnDimension('B')->setWidth(15);
$sheet->getColumnDimension('C')->setWidth(15);
$sheet->getColumnDimension('D')->setWidth(30);
$sheet->getColumnDimension('E')->setWidth(30);
$sheet->getColumnDimension('F')->setWidth(30);
$sheet->getColumnDimension('G')->setWidth(30);
$sheet->getColumnDimension('H')->setWidth(20);
$sheet->getColumnDimension('I')->setWidth(20);
$sheet->getColumnDimension('J')->setWidth(20);
$sheet->getColumnDimension('K')->setWidth(30);

$sheet->getStyle('A1:K' . $total_count + 1)
    ->getAlignment()
    ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

$sheet->getStyle('A1:K' . $total_count + 1)
    ->getAlignment()
    ->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

$sheet->duplicateStyleArray(
    array(
        'fill' => array(
            'type'  => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => array('rgb' => 'D5D5D5'),
        ),
    ),
    'A1:K1'
);

$filename = sprintf('%s.xls', urlencode('newsletter_event'));
header('Content-Type: application/vnd.ms-excel;charset=utf-8');
header('Content-Disposition: attachment;filename="' . $filename . '"');
header('Cache-Control: max-age=0');


$objPHPExcel->getActiveSheet()->setTitle('Sheet');
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('php://output');
