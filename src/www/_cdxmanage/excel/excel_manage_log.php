<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/common.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/auth_check.php';
$filename = urlencode("manage_log");
$filename .= ".xls";
header('Content-Type: application/vnd.ms-excel;charset=utf-8');
header('Content-Disposition: attachment;filename="'.$filename.'"');
header('Cache-Control: max-age=0');
include $_SERVER['DOCUMENT_ROOT'] . '/PHPExcel/Classes/PHPExcel.php';
$objPHPExcel = new PHPExcel();

foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}

$where_query = '  where 1 = 1  ';

if(!empty($s_date)){
    $where_query.=" and date(ml_act_date) >='".$s_date."'";
}
if(!empty($e_date)){
    $where_query.=" and date(ml_act_date) <='".$e_date."'";
}


$query = "select * from tbl_manage_log as tml
join tbl_manager_member as tmm on tmm.mm_seq = tml.ml_mm_seq {$where_query} order by ml_act_date desc";
$list = _MQ_assoc($query);
$numberling = sizeof($list);
$total_cnt = $numberling+1;

$sheet = $objPHPExcel->getActiveSheet();
$objPHPExcel->getActiveSheet()->getStyle('E1')->getAlignment()->setWrapText(true);
$objPHPExcel->setActiveSheetIndex(0)
    ->setCellValue('A1', 'no')
    ->setCellValue('B1', '이름')
    ->setCellValue('C1', '이메일')
    ->setCellValue('D1', 'IP')
    ->setCellValue('E1', '내용')
    ->setCellValue('F1', '등록일'.chr(10).'처리일시');
foreach($list as $key => $val){
    $cnt = $key*1+2;
    $objPHPExcel->getActiveSheet()->getStyle('E'.$cnt)->getAlignment()->setWrapText(true);
    $objPHPExcel->setActiveSheetIndex(0)
        ->setCellValue('A'.$cnt, $numberling--)
        ->setCellValue('B'.$cnt, $val['mm_name'])
        ->setCellValue('C'.$cnt, $val['mm_email'])
        ->setCellValue('D'.$cnt, $val['ml_act_ip'])
        ->setCellValue('E'.$cnt, $val['ml_act_Type'])
        ->setCellValue('F'.$cnt, $val['ml_act_date']);
}

$sheet->getColumnDimension('A')->setWidth(15);
$sheet->getColumnDimension('B')->setWidth(15);
$sheet->getColumnDimension('C')->setWidth(30);
$sheet->getColumnDimension('D')->setWidth(15);
$sheet->getColumnDimension('E')->setWidth(30);
$sheet->getColumnDimension('F')->setWidth(30);

$sheet->getStyle('A1:F'.$total_cnt)
    ->getAlignment()
    ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

$sheet->getStyle('A1:F'.$total_cnt)
    ->getAlignment()
    ->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

$sheet->duplicateStyleArray(
    array(
        'fill' => array(
            'type'  => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => array('rgb'=>'f0f0f0')
        )
    ),
    'A1:F1'
);

$objPHPExcel->getActiveSheet()->setTitle('Sheet');
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('php://output');