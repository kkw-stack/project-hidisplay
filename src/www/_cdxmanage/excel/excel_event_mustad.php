<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/common.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/auth_check.php';
$filename = urlencode("mustad_event");
$filename .= ".xls";
header('Content-Type: application/vnd.ms-excel;charset=utf-8');
header('Content-Disposition: attachment;filename="'.$filename.'"');
header('Cache-Control: max-age=0');
include $_SERVER['DOCUMENT_ROOT'] . '/PHPExcel/Classes/PHPExcel.php';
$objPHPExcel = new PHPExcel();

foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}

$where=" WHERE 1=1   ";
$queryTitle = "";

if(!empty($bCatagory)){
    $where.= " and instr( {$bCatagory},'".$searchTitle."') ";

    if($bCatagory == "tem_store_name"){
        $queryTitle = "이름";
    }else if($bCatagory == "tem_store_location"){
        $queryTitle = "위치";
    }
}

$query="SELECT * FROM tbl_event_mustad T1 left join tbl_member T2 on T1.tem_tmseq = T2.tm_seq   {$where}";
$query.=" ORDER BY tem_regdate desc ";

$list = _MQ_assoc($query);
$numberling = sizeof($list);
$total_cnt = $numberling+1;

function member_type($data){
    if($data=='FALSE'){
        return '일반';
    }else{
        return '회원탈퇴';
    }
}

function member_agree($data){
    if($data=="Y"){
        return '동의';
    }else{
        return '미동의';
    }
}

$sheet = $objPHPExcel->getActiveSheet();
//$objPHPExcel->getActiveSheet()->getStyle('E1')->getAlignment()->setWrapText(true);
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

foreach($list as $key => $val){
    $cnt = $key*1+2;
    $objPHPExcel->setActiveSheetIndex(0)
        ->setCellValue('A'.$cnt, $numberling--)
        ->setCellValue('B'.$cnt, $val['tem_store_name'])
        ->setCellValue('C'.$cnt, $val['tem_store_location'])
        ->setCellValue('D'.$cnt, $val['tem_store_location_detail'])
        ->setCellValue('E'.$cnt, $enc->decrypt($val['tm_email']))
        ->setCellValue('F'.$cnt, $val['tm_name'])
        ->setCellValue('G'.$cnt, $enc->decrypt($val['tm_phone']))
        ->setCellValue('H'.$cnt, member_agree($val['tem_agree']))
        ->setCellValue('I'.$cnt, $val['tem_regdate']);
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

$sheet->getStyle('A1:I'.$total_cnt)
    ->getAlignment()
    ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

$sheet->getStyle('A1:I'.$total_cnt)
    ->getAlignment()
    ->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

$sheet->duplicateStyleArray(
    array(
        'fill' => array(
            'type'  => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => array('rgb'=>'D5D5D5')
        )
    ),
    'A1:I1'
);

$objPHPExcel->getActiveSheet()->setTitle('Sheet');
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('php://output');