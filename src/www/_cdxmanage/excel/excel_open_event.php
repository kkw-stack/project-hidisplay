<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/common.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/auth_check.php';
$filename = urlencode("open_event");
$filename .= ".xls";
header('Content-Type: application/vnd.ms-excel;charset=utf-8');
header('Content-Disposition: attachment;filename="'.$filename.'"');
header('Cache-Control: max-age=0');
include $_SERVER['DOCUMENT_ROOT'] . '/PHPExcel/Classes/PHPExcel.php';
$objPHPExcel = new PHPExcel();

foreach ($_REQUEST as $key => $value){
    ${$key} = $value;
}

$where=" WHERE 1=1  and tm.tm_name is not null and tm.tm_type='C' and tm.tm_arrival ='open_event' ";
$queryTitle = "";

if(!empty($bCatagory)){
    if($bCatagory == "tm_name"){
        $where.= " and instr( tm.{$bCatagory},'".$searchTitle."') ";
        $queryTitle = "이름";
    }else{
        $where.= " and instr( tm.{$bCatagory},'".$enc->encrypt($searchTitle)."') ";
    }

    if($bCatagory == "tm_name"){
        $queryTitle = "이름";
    }else if($bCatagory == "tm_email"){
        $queryTitle = "이메일";
    }else if($bCatagory == "tm_phone"){
        $queryTitle = "연락처";
    }

}

if(!empty($tq_type)){
    $where.= " and tm.tq_type='{$tq_type}' ";
}


$query="SELECT tm.* , tmw.tm_withdraw_type, tmw.tm_withdraw_memo , tmw.tm_phone as withphone , tmw.tm_email as withemail  , tm_withdraw_date as tm_widthdate from tbl_member tm left join ".$_cfg3['db_database'].".tbl_member_withdraw_collab tmw on tm.tm_seq = tmw.tm_seq ";
$query.=$where;
$query.=" ORDER BY tm.regdate desc";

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

function member_phone($data){
    if($data['tm_isDel']=='TRUE'){
        return $data['withphone'];
    }else{
        return $data['tm_phone'];
    }
}

function member_email($data){
    if($data['tm_isDel']=='TRUE'){
        return $data['withemail'];
    }else{
        return $data['tm_email'];
    }
}

function member_with($data){
    if(!empty($data['tm_widthdate'] )){
        return $data['tm_widthdate'];
    }else{
        return '-';
    }
}


function member_agree($data){
    if($data['tm_agree3']=="Y"){
        return '동의';
    }else{
        return '미동의';
    }
}

$sheet = $objPHPExcel->getActiveSheet();
//$objPHPExcel->getActiveSheet()->getStyle('E1')->getAlignment()->setWrapText(true);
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

foreach($list as $key => $val){
    $cnt = $key*1+2;
//    $objPHPExcel->getActiveSheet()->getStyle('E'.$cnt)->getAlignment()->setWrapText(true);
    $objPHPExcel->setActiveSheetIndex(0)
        ->setCellValue('A'.$cnt, $numberling--)
        ->setCellValue('B'.$cnt, member_type($val['tm_isDel']))
        ->setCellValue('C'.$cnt, $val['tm_name'])
        ->setCellValue('D'.$cnt, $enc->decrypt(member_email($val)))
        ->setCellValue('E'.$cnt, $enc->decrypt(member_phone($val)))
        ->setCellValue('F'.$cnt, substr($val['regdate'],0,16))
        ->setCellValue('G'.$cnt, $val['tm_lastLogin'])
        ->setCellValue('H'.$cnt, member_with($val))
        ->setCellValue('I'.$cnt, member_agree($val));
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
            'color' => array('rgb'=>'f0f0f0')
        )
    ),
    'A1:I1'
);

$objPHPExcel->getActiveSheet()->setTitle('Sheet');
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('php://output');