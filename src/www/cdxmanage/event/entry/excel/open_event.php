<?php
Utils::check_admin_permission('open_event');

ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);

include $_SERVER['DOCUMENT_ROOT'] . '/PHPExcel/Classes/PHPExcel.php';

list($list, $total_count) = Container::instance()->resolve(MemberService::class)->search($_GET, null);

$objPHPExcel = new PHPExcel();
$sheet = $objPHPExcel->getActiveSheet();

// $objPHPExcel->getActiveSheet()->getStyle('E1')->getAlignment()->setWrapText(true);
$objPHPExcel->setActiveSheetIndex(0)
    ->setCellValue('A1', 'NO')
    ->setCellValue('B1', '상태')
    ->setCellValue('C1', '이름')
    ->setCellValue('D1', '이메일')
    ->setCellValue('E1', '연락처')
    ->setCellValue('F1', '회원가입 일시')
    ->setCellValue('G1', '최근 로그인')
    ->setCellValue('H1', '탈퇴 일시')
    ->setCellValue('I1', '제3자 동의');

foreach($list as $key => $row){
    $cnt = $key * 1 + 2;
    // $objPHPExcel->getActiveSheet()->getStyle('E'.$cnt)->getAlignment()->setWrapText(true);
    $objPHPExcel->setActiveSheetIndex(0)
        ->setCellValue('A' . $cnt, $total_count - $key)
        ->setCellValue('B' . $cnt, $row['tm_isDel'] == 'FALSE' ? '일반' : '회원탈퇴')
        ->setCellValue('C' . $cnt, $row['tm_name'])
        ->setCellValue('D' . $cnt, $row['tm_email'])
        ->setCellValue('E' . $cnt, $row['tm_phone'])
        ->setCellValue('F' . $cnt, substr($row['regdate'], 0, 16))
        ->setCellValue('G' . $cnt, $row['tm_lastLogin'])
        ->setCellValue('H' . $cnt, !empty($row['tm_widthdate']) ? $row['tm_widthdate'] : '-')
        ->setCellValue('I' . $cnt, $row['tm_agree3'] == 'Y' ? '동의' : '미동의');
}

$sheet->getColumnDimension('A')->setWidth(15);
$sheet->getColumnDimension('B')->setWidth(15);
$sheet->getColumnDimension('C')->setWidth(15);
$sheet->getColumnDimension('D')->setWidth(30);
$sheet->getColumnDimension('E')->setWidth(30);
$sheet->getColumnDimension('F')->setWidth(30);
$sheet->getColumnDimension('G')->setWidth(30);
$sheet->getColumnDimension('H')->setWidth(30);
$sheet->getColumnDimension('I')->setWidth(15);

$sheet->getStyle('A1:I' . $total_count + 1)
    ->getAlignment()
    ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

$sheet->getStyle('A1:I' . $total_count + 1)
    ->getAlignment()
    ->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

$sheet->duplicateStyleArray(
    array(
        'fill'  => array(
            'type'  => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => array('rgb'=>'f0f0f0'),
        ),
    ),
    'A1:I1'
);


$filename = sprintf('%s.xls', urlencode('open_event'));
header('Content-Type: application/vnd.ms-excel;charset=utf-8');
header('Content-Disposition: attachment;filename="' . $filename . '"');
header('Cache-Control: max-age=0');

$objPHPExcel->getActiveSheet()->setTitle('Sheet');
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('php://output');
