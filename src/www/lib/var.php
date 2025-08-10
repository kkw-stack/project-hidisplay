<?php
$site_https_link = 'https://stg.hidipl.com/';
    $get_tq_type = array('1'=>'홈페이지 이용','2'=>'견적 문의 관련','3'=>'파트너 등록 관련','4'=>'기타');
$get_tq_type2 = array('Y'=>'전화상담O','N'=>'전화상담X'); // '2'=>'견적 문의 관련',
    $getColor_tq_status = array('N'=>'red','I'=>'black','C'=>'blue');
    $get_te_status = array('Y'=>'진행중','W'=>'대기중','N'=>'완료');
    $get_te_show = array('Y'=>'노출','N'=>'비노출');
    $getColor_te_status = array('Y'=>'blue','W'=>'green','N'=>'black');
$site_name = '하이디플';


//$manage_phone_number[] = '01020361733';
//$manage_qna_phone_number[] = '01020361733';

//관리자 전화번호
//$manage_phone_number[] = '01075280619';
//$manage_phone_number[] = '01040896388';
//$manage_phone_number[] = '01058997608';
//$manage_phone_number[] = '01052170527';
//$manage_phone_number[] = '01020361733'; // 2022-12-29 한봄 개발자 제외
$manage_phone_number[] = '01031642533';

/*
$manage_qna_phone_number[] = '01075280619';
$manage_qna_phone_number[] = '01040896388';
//$manage_qna_phone_number[] = '01058997608'; // 2022-12-28 장국희 제외
$manage_qna_phone_number[] = '01052170527';
$manage_qna_phone_number[] = '01076352433';
//$manage_qna_phone_number[] = '01020361733'; // 2022-12-29 한봄 개발자 제외
$manage_qna_phone_number[] = '01054326120'; // 2022-12-28 신희재 추가
//$manage_qna_phone_number[] = '01036170566';
*/

// 2023-01-02 JJW TEST MODE
$manage_qna_phone_number[] = '01031642533';

/**
 * 페이지별 권한
 **/
$config['site'][] = array(1<<0,'메인 관리','/cdxmanage/main_resource','📰');
$config['site'][] = array(1<<1,'메인 배너 관리','/cdxmanage/banner','🖼️');
$config['site'][] = array(1<<2,'고객 관리','/cdxmanage/member','🙎‍♂');
$config['site'][] = array(1<<3,'파트너 관리','/cdxmanage/partner','🧑‍🤝‍🧑');
$config['site'][] = array(1<<4,'부품업체 관리','/cdxmanage/parts','🔩');
$config['site'][] = array(1<<5,'설치 사례 관리','/cdxmanage/portfolio_list','💶');
$config['site'][] = array(1<<6,'견적 관리','/cdxmanage/quotation_v2','📋');
$config['site'][] = array(1<<7,'팝업 관리','/cdxmanage/popup','🔔');
$config['site'][] = array(1<<8,'D 이야기 관리','/cdxmanage/news','📺');
$config['site'][] = array(1<<9,'문의 하기 관리','/cdxmanage/qna','📝');
$config['site'][] = array(1<<10,'견적 상담하기 관리','/cdxmanage/qna2','📝');
$config['site'][] = array(1<<11,'이벤트 관리','/cdxmanage/event','🎉');
$config['site'][] = array(1<<12,'이벤트 신청 내역 관리','/cdxmanage/event_member','🎉');
$config['site'][] = array(1<<13,'공지사항 관리','/cdxmanage/notice','📡');
$config['site'][] = array(1<<14,'FAQ 관리','/cdxmanage/faq','❓');
$config['site'][] = array(1<<15,'활성화 숫자 관리','/cdxmanage/number','📡');
$config['site'][] = array(1<<16,'관리자 접속로그 관리','/cdxmanage/manage_log','🧑‍🤝‍🧑');
$config['site'][] = array(1<<17,'메일 로그 관리','/cdxmanage/mail_log','✉');
$config['site'][] = array(1<<18,'약관 관리','/cdxmanage/agreement','📋');


$config['site_auth']['main_resource'] = 1<<0;
$config['site_auth']['banner'] = 1<<1;
$config['site_auth']['member'] = 1<<2;
$config['site_auth']['partner'] = 1<<3;
$config['site_auth']['parts'] = 1<<4;
$config['site_auth']['portfolio_list'] = 1<<5;
$config['site_auth']['quotation_v2'] = 1<<6;
$config['site_auth']['popup'] = 1<<7;
$config['site_auth']['news'] = 1<<8;
$config['site_auth']['qna'] = 1<<9;
$config['site_auth']['qna2'] = 1<<10;
$config['site_auth']['event'] = 1<<11;
$config['site_auth']['open_event'] = 1<<12;
$config['site_auth']['notice'] = 1<<13;
$config['site_auth']['faq'] = 1<<14;
$config['site_auth']['number'] = 1<<15;
$config['site_auth']['manage_log'] = 1<<16;
$config['site_auth']['mail_log'] = 1<<17;
$config['site_auth']['agreement'] = 1<<18;

$config['state']['Y'] = '노출';
$config['state']['N'] = '비노출';


$config['tp_recommend']['Y'] = '추천';
$config['tp_recommend']['N'] = '추천안함';

$config['news_category'][1] = 'Component'; // 220614 컴포넌트 > Component 변경
$config['news_category'][2] = '정책동향'; // 220614 산업동향 > 정책동향 변경
$config['news_category'][3] = '우수사례';

$config['tn_categori'][1]='사례';
$config['tn_categori'][2]='동향';

$config['tn_industry'][1]='기업';
$config['tn_industry'][2]='상업시설';
$config['tn_industry'][3]='문화/공공';
$config['tn_industry'][4]='교육';
$config['tn_industry'][5]='주거/숙박';
$config['tn_industry'][6]='병원';
$config['tn_industry'][7]='교통';
$config['tn_industry'][8]='기타';


$config['tn_product'][1]='in-TOUCH';
$config['tn_product'][2]='비디오월';
$config['tn_product'][3]='아웃도어';
$config['tn_product'][4]='OLED';
$config['tn_product'][5]='투명 OLED';
$config['tn_product'][6]='사이니지';


$config['field'][1]='하드웨어';
$config['field'][2]='소프트웨어';
$config['field'][3]='콘텐츠';
$config['field'][4]='기구부';
$config['field'][5]='설치';
$config['field'][6]='유지보수';

$config['portfolio_type'][1] = '맞춤형';
$config['portfolio_type'][2] = '표준형';

$config['portfolio_use'][1] = '판매/행사';
$config['portfolio_use'][2] = '광고매체';
$config['portfolio_use'][3] = '전시';
$config['portfolio_use'][4] = '인테리어';
$config['portfolio_use'][5] = '기타';

$config['portfolio_use_where'][1] = '상가/매장';
$config['portfolio_use_where'][2] = '사무실';
$config['portfolio_use_where'][3] = '숙박/병원';
$config['portfolio_use_where'][4] = '문화/공공';
$config['portfolio_use_where'][5] = '가정';
$config['portfolio_use_where'][6] = '기타';

//업종
$config['tp_business'][1] = '기업';
$config['tp_business'][2] = '상업시설';
$config['tp_business'][3] = '문화/공공';
$config['tp_business'][4] = '교육';
$config['tp_business'][5] = '주거/숙박';
$config['tp_business'][6] = '병원';
$config['tp_business'][7] = '교통';
$config['tp_business'][8] = '기타';
//기술
$config['tp_skill'][1] = 'LCD';
$config['tp_skill'][2] = 'OLED';
$config['tp_skill'][3] = '투명OLED';
$config['tp_skill'][4] = 'LED';
// 렌탈가능여부
$config['tp_rental_use'][1] = '가능';
$config['tp_rental_use'][2] = '불가능';
$config['tp_rental_type'][1] = '가능';
$config['tp_rental_type'][2] = '불가능';

$config['parts_type'][1] = '디스플레이 SET';
$config['parts_type'][2] = '기구';
$config['parts_type'][3] = '회로 BOARD';
$config['parts_type'][4] = '케이블';
$config['parts_type'][5] = '콘텐츠';
$config['parts_type'][6] = '소프트웨어';
$config['parts_type'][7] = '설치';
$config['parts_type'][8] = '유지보수';

$config['portfolio_solution'][1]='하드웨어';
$config['portfolio_solution'][2]='소프트웨어';
$config['portfolio_solution'][3]='콘텐츠';
$config['portfolio_solution'][4]='기구부';
$config['portfolio_solution'][5]='설치';
$config['portfolio_solution'][6]='유지보수';

$config['portfolio_price'][1] = '3천만원 이하';
$config['portfolio_price'][2] = '3천~5천만원 이하';
$config['portfolio_price'][3] = '5천만원~1억';
$config['portfolio_price'][4] = '1억 이상';
$config['portfolio_price'][5] = '비공개';

$config['portfolio_rental_price'][1] = '2백만원 이하';
$config['portfolio_rental_price'][2] = '2백~5백만원 이하';
$config['portfolio_rental_price'][3] = '5백만원~1천만원 이하';
$config['portfolio_rental_price'][4] = '1천만원 이상';
$config['portfolio_rental_price'][5] = '비공개';


$config['quotation_resolution'][1] = '4K';
$config['quotation_resolution'][2] = 'FHD';
$config['quotation_resolution'][3] = 'HD';

$config['quotation_time'][1] = '~1분';
$config['quotation_time'][5] = '5분';
$config['quotation_time'][10] = '~10분';

$config['quotation_informal'][1] = '이미지';
$config['quotation_informal'][2] = '동영상';

$config['quotation_graphics'][1] = 'CG';
$config['quotation_graphics'][2] = '실사';
$config['quotation_graphics'][3] = '모두';

$config['whether']['Y'] = 'O';
$config['whether']['N'] = 'X';

$config['yes_no']['1'] = 'YES';
$config['yes_no']['2'] = 'NO';

$config['payment'][1] = '선급';
$config['payment'][2] = '후급';

$config['product_type'][1] = '독립형';
$config['product_type'][2] = '원격형';

$config['rental_product_type'][1] = '연결형';
$config['rental_product_type'][2] = '독립형';

$config['os'][1] = 'Android';
$config['os'][2] = 'Windows';

$config['product_ratio'][1] = '가로';
$config['product_ratio'][2] = '세로';

$config['display_resolution'][1] = "HD" ;
$config['display_resolution'][2] = "FHD" ;
$config['display_resolution'][3] = "QHD" ;
$config['display_resolution'][4] = "4K UHD" ;
$config['display_resolution'][5] = "8K UHD" ;

$config['date_en']['01'] = 'JAN';
$config['date_en']['02'] = 'FEB';
$config['date_en']['03'] = 'MAR';
$config['date_en']['04'] = 'APR';
$config['date_en']['05'] = 'MAY';
$config['date_en']['06'] = 'JUN';
$config['date_en']['07'] = 'JUL';
$config['date_en']['08'] = 'AUG';
$config['date_en']['09'] = 'SEP';
$config['date_en']['10'] = 'OCT';
$config['date_en']['11'] = 'NOV';
$config['date_en']['12'] = 'DEC';

$config['tq_step']['1']='견적제출';
$config['tq_step']['2']='견적';
$config['tq_step']['3']='실사요청';
$config['tq_step']['4']='실사';
$config['tq_step']['5']='계약요청';
$config['tq_step']['6']='계약';
$config['tq_step']['7']='완료';

$config['tq_step_c']['1'] = '견적요청';
$config['tq_step_c']['2'] = '견적수신';
$config['tq_step_c']['3'] = '진행요청';
$config['tq_step_c']['4'] = '견적문의완료';

$config['tq_step_p']['1'] = '견적요청';
$config['tq_step_p']['2'] = '진행대기';
$config['tq_step_p']['3'] = '진행요청';
$config['tq_step_p']['4'] = '견적문의완료';

$config['data_faq']['1']='자주 묻는 질문';
$config['data_faq']['2']='일반';
$config['data_faq']['3']='회원가입';
$config['data_faq']['4']='파트너';
$config['data_faq']['5']='설치 사례';
$config['data_faq']['6']='견적 의뢰하기';

$config['quotation_type'][1] = '맞춤형';
$config['quotation_type'][2] = '표준형';

$config['location']['서울'] = '서울';
$config['location']['경기도'] = '경기도';
$config['location']['전라도'] = '전라도';
$config['location']['경상도'] = '경상도';
$config['location']['충청도'] = '충청도';
$config['location']['제주도'] = '제주도';
$config['location']['ALL'] = 'ALL';

$config['qna_status']['N'] = '요청완료';
$config['qna_status']['I'] = '문의중';
$config['qna_status']['C'] = '답변완료';

$upload_max_filesize = 1000;
//공통

?>
