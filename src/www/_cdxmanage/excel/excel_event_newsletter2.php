<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/common.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/auth_check.php';
$filename = urlencode("newsletter_event");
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
    if($bCatagory == "ten_name"){
        $where.= " and instr( {$bCatagory},'".$searchTitle."') ";
        $queryTitle = "이름";
    }else{
        $where.= " and instr( {$bCatagory},'".$enc->encrypt($searchTitle)."') ";
    }

    if($bCatagory == "ten_name"){
        $queryTitle = "이름";
    }else if($bCatagory == "ten_email"){
        $queryTitle = "이메일";
    }else if($bCatagory == "ten_phone"){
        $queryTitle = "연락처";
    }

}

$query="SELECT * FROM tbl_event_newsletter2  {$where}";
$query.=" ORDER BY ten_regdate desc ";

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

foreach($list as $key => $val){
    $cnt = $key*1+2;
    $objPHPExcel->setActiveSheetIndex(0)
        ->setCellValue('A'.$cnt, $numberling--)
        ->setCellValue('B'.$cnt, $val['ten_first_name'])
        ->setCellValue('C'.$cnt, $val['ten_last_name'])
        ->setCellValue('D'.$cnt, $enc->decrypt($val['ten_email']))
        ->setCellValue('E'.$cnt, $enc->decrypt($val['ten_phone']))
        ->setCellValue('F'.$cnt, $val['ten_type1'])
        ->setCellValue('G'.$cnt, $val['ten_type2'])
        ->setCellValue('H'.$cnt, member_agree($val['ten_agree1']))
        ->setCellValue('I'.$cnt, member_agree($val['ten_agree2']))
        ->setCellValue('J'.$cnt, member_agree($val['ten_agree3']))
        ->setCellValue('K'.$cnt, $val['ten_regdate']);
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

$sheet->getStyle('A1:K'.$total_cnt)
    ->getAlignment()
    ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

$sheet->getStyle('A1:K'.$total_cnt)
    ->getAlignment()
    ->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

$sheet->duplicateStyleArray(
    array(
        'fill' => array(
            'type'  => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => array('rgb'=>'D5D5D5')
        )
    ),
    'A1:K1'
);

$objPHPExcel->getActiveSheet()->setTitle('Sheet');
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('php://output');