<?php
/**
 * 페이지별 권한
 **/
$config['site'][] = array(1<<0,'고객 관리','/cdxmanage/member.php','🙎‍♂');
$config['site'][] = array(1<<1,'파트너 관리','/cdxmanage/partner.php','🧑‍🤝‍🧑');
$config['site'][] = array(1<<2,'설치 사례 관리','/cdxmanage/portfolio_list.php','🧑‍🤝‍🧑');
$config['site'][] = array(1<<3,'견적 관리','/cdxmanage/main.php','📋');
$config['site'][] = array(1<<4,'뉴스캐스트 관리','/cdxmanage/news.php','📺');
$config['site'][] = array(1<<5,'제휴 문의 관리','/cdxmanage/qna.php','📝');
$config['site'][] = array(1<<6,'이벤트 관리','/cdxmanage/event.php','🎉');
$config['site'][] = array(1<<7,'배너 관리','/cdxmanage/banner','🖼️');
$config['site'][] = array(1<<8,'공지사항 관리','/cdxmanage/notice','📡');
$config['site'][] = array(1<<9,'FAQ 관리','/cdxmanage/faq','❓');

$config['site_auth']['member'] = 1<<0;
$config['site_auth']['partner'] = 1<<1;
$config['site_auth']['portfolio_list'] = 1<<2;
$config['site_auth']['main'] = 1<<3;
$config['site_auth']['news'] = 1<<4;
$config['site_auth']['qna'] = 1<<5;
$config['site_auth']['event'] = 1<<6;
$config['site_auth']['banner'] = 1<<7;
$config['site_auth']['notice'] = 1<<8;
$config['site_auth']['faq'] = 1<<9;

$config['state']['Y'] = '노출';
$config['state']['N'] = '비노출';

$config['news_category'][1] = '컴포넌트';
$config['news_category'][2] = '산업동향';
$config['news_category'][3] = '우수사례';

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

$config['portfolio_solution'][1]='하드웨어';
$config['portfolio_solution'][2]='소프트웨어';
$config['portfolio_solution'][3]='콘텐츠';
$config['portfolio_solution'][4]='기구부';
$config['portfolio_solution'][5]='설치';
$config['portfolio_solution'][6]='유지보수';

$config['portfolio_real'][1] = '실제';
$config['portfolio_real'][2] = '가상';

$upload_max_filesize = 1000;
//공통
?>