<?php
Utils::check_admin_permission('manage_log');

ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);

include_once $_SERVER['DOCUMENT_ROOT'] . '/PHPExcel/Classes/PHPExcel.php';

set_time_limit(0);
ini_set('memory_limit', '512M');

list($list, $totalCount) = Container::instance()->resolve(AdminLoggerService::class)->search($_GET, null);

$objPHPExcel = new PHPExcel();
$objPHPExcel->setActiveSheetIndex(0)
    ->setCellValue('A1', 'no')
    ->setCellValue('B1', '이름')
    ->setCellValue('C1', '이메일')
    ->setCellValue('D1', 'IP')
    ->setCellValue('E1', '내용')
    ->setCellValue('F1', '등록일' . chr(10) . '처리일시');

foreach ($list as $key => $val) {
    $cnt = $key * 1 + 2;
    $objPHPExcel->getActiveSheet()->getStyle('E' . $cnt)->getAlignment()->setWrapText(true);
    $objPHPExcel->setActiveSheetIndex(0)
        ->setCellValue('A' . $cnt, $totalCount - $key)
        ->setCellValue('B' . $cnt, $val['mm_name'])
        ->setCellValue('C' . $cnt, $val['mm_email'])
        ->setCellValue('D' . $cnt, $val['ml_act_ip'])
        ->setCellValue('E' . $cnt, $val['ml_act_Type'])
        ->setCellValue('F' . $cnt, $val['ml_act_date']);
}
$objPHPExcel->getActiveSheet()->getStyle('E1')->getAlignment()->setWrapText(true);

$sheet = $objPHPExcel->getActiveSheet();
$sheet->getColumnDimension('A')->setWidth(15);
$sheet->getColumnDimension('B')->setWidth(15);
$sheet->getColumnDimension('C')->setWidth(30);
$sheet->getColumnDimension('D')->setWidth(15);
$sheet->getColumnDimension('E')->setWidth(30);
$sheet->getColumnDimension('F')->setWidth(30);

$sheet->getStyle('A1:F' . ($totalCount + 1))
    ->getAlignment()
    ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

$sheet->getStyle('A1:F' . ($totalCount + 1))
    ->getAlignment()
    ->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

$sheet->duplicateStyleArray(
    array(
        'fill' => array(
            'type'  => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => array('rgb' => 'f0f0f0')
        )
    ),
    'A1:F1'
);


$filename = urlencode('manage_log') . '.xls';

header('Content-Type: application/vnd.ms-excel;charset=utf-8');
header('Content-Disposition: attachment;filename="' . $filename . '"');
header('Cache-Control: max-age=0');

$objPHPExcel->getActiveSheet()->setTitle('Sheet');
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('php://output');
