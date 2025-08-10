<?php
Utils::check_admin_permission('open_event');

ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);

include $_SERVER['DOCUMENT_ROOT'] . '/PHPExcel/Classes/PHPExcel.php';

list($list, $total_count) = Container::instance()->resolve(EventMustadService::class)->search($_GET, null);

$objPHPExcel = new PHPExcel();
$sheet = $objPHPExcel->getActiveSheet();

// $objPHPExcel->getActiveSheet()->getStyle('E1')->getAlignment()->setWrapText(true);
$objPHPExcel->setActiveSheetIndex(0)
    ->setCellValue('A1', 'NO')
    ->setCellValue('B1', '매장 이름')
    ->setCellValue('C1', '매장 위치')
    ->setCellValue('D1', '매장 상세 위치')
    ->setCellValue('E1', '이메일')
    ->setCellValue('F1', '이름')
    ->setCellValue('G1', '휴대전화번호')
    ->setCellValue('H1', '제 3자 동의')
    ->setCellValue('I1', '신청일시');

foreach ($list as $key => $row) {
    $cnt = $key * 1 + 2;
    $objPHPExcel->setActiveSheetIndex(0)
        ->setCellValue('A' . $cnt, $total_count - $key)
        ->setCellValue('B' . $cnt, $row['tem_store_name'])
        ->setCellValue('C' . $cnt, $row['tem_store_location'])
        ->setCellValue('D' . $cnt, $row['tem_store_location_detail'])
        ->setCellValue('E' . $cnt, $row['tm_email'])
        ->setCellValue('F' . $cnt, $row['tm_name'])
        ->setCellValue('G' . $cnt, $row['tm_phone'])
        ->setCellValue('H' . $cnt, $row['tem_agree'] == 'Y' ? '동의' : '미동의')
        ->setCellValue('I' . $cnt, $row['tem_regdate']);
}

$sheet->getColumnDimension('A')->setWidth(15);
$sheet->getColumnDimension('B')->setWidth(30);
$sheet->getColumnDimension('C')->setWidth(30);
$sheet->getColumnDimension('D')->setWidth(15);
$sheet->getColumnDimension('E')->setWidth(30);
$sheet->getColumnDimension('F')->setWidth(15);
$sheet->getColumnDimension('G')->setWidth(20);
$sheet->getColumnDimension('H')->setWidth(15);
$sheet->getColumnDimension('I')->setWidth(30);

$sheet->getStyle('A1:I' . $total_count + 1)
    ->getAlignment()
    ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

$sheet->getStyle('A1:I' . $total_count + 1)
    ->getAlignment()
    ->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

$sheet->duplicateStyleArray(
    array(
        'fill' => array(
            'type'  => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => array('rgb' => 'D5D5D5'),
        ),
    ),
    'A1:I1'
);


$filename = sprintf('%s.xls', urlencode('mustad_event'));

header('Content-Type: application/vnd.ms-excel;charset=utf-8');
header('Content-Disposition: attachment;filename="' . $filename . '"');
header('Cache-Control: max-age=0');

$objPHPExcel->getActiveSheet()->setTitle('Sheet');
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('php://output');
