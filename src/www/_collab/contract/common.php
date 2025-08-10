<?php
 $checks = false;
 if($_SESSION['member_info']['tm_type'] =='P'){
     if(!empty($tq_seq)){
         $query = "select * from tbl_quotation_master where tq_seq = {$tq_seq} and (tq_pseq = {$_SESSION['member_info']['tm_refPartner']} or FIND_IN_SET('{$_SESSION['member_info']['tm_refPartner']}',tq_quotation_pseq) )";
         $check_page = _MQ($query);
         if(empty($check_page)){
             $checks = true;
         }
     }
 }else{
     if(!empty($tq_seq)){
         $query = "select * from tbl_quotation_master where tq_seq = {$tq_seq} and tq_mseq = {$_SESSION['tm_seq']}";
         $check_page = _MQ($query);
         if(empty($check_page)){
             $checks = true;
         }
     }
 }

 if($checks){
     page_back('잘못된 접근입니다.');
 }
?>