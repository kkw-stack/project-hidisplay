<?php
function db_con($conInfo){ //db 접속
    try{
        $conDb=new PDO($conInfo[0],$conInfo[1],$conInfo[2],array(PDO::MYSQL_ATTR_USE_BUFFERED_QUERY=>true));
        return $conDb;
    }catch(PDOException $e){  //관리자메일 및 sms전송 추가 할것
        echo  $e->getMessage();
        echo"죄송합니다. 접속량이 많아 접속이 원할하지 않습니다. 잠시 후에 다시 접속해 주십시요. [code:m0001]";
        exit;
    }
}

// 하나
function _MQ($query, $var_con=null) {
    global $db ;
    $arr = array();
    if( !$var_con ) { $var_con = $db ; }
    $res =  pdo_query( $var_con,$query ) or msg_Error( $query );
    return $res ->fetch(PDO::FETCH_ASSOC);
}

// 실행
function _MQ_noreturn($query , $var_con=null) {
    global $db ;
    if( !$var_con ) { $var_con = $db ; }
    $res = pdo_query( $var_con,$query ) or msg_Error( $query );
    return $res;
}

// array
function _MQ_assoc($query , $var_con=null) {
    global $db ;
    $arr = array();
    if( !$var_con ) { $var_con = $db ; }
    $res = pdo_query( $var_con,$query ) or msg_Error( $query );
    for($i=0;$r= $res ->fetch(PDO::FETCH_ASSOC); $i++){
        foreach($r as $k=>$v) {
            $arr[$i][$k] = $v;
        }
    }
    mysqli_free_result($res);
    return $arr ;
}

/**
 * axios post 데이터처리
 *
 *
 */

function getRequestDataBody()
{
    $body = file_get_contents('php://input');
    if (empty($body)) {
        return [];
    }
    // Parse json body and notify when error occurs
    $data = json_decode($body, true);
    if (json_last_error()) {
        trigger_error(json_last_error_msg());
        return [];
    }
    return $data;
}

class session{
    public $db;

    public function __destruct(){
        session_write_close();
    }

    public function open($path,$name){
        global $_cfg;
        $this->db=db_con($_cfg[whatsup_dsn]);
        $this->db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        return true;
    }

    public function close(){
        return true;
    }


    public function read($session_id){
        $ps=$this->db->prepare("select session_value from whatsup_session where session_id=?");
        $ps->execute(array($session_id));
        return $ps->fetchColumn();
    }

    public function write($session_id,$session_value){
        try{
            $ps=$this->db->prepare("insert into whatsup_session (session_id,session_value,r_date) values (?,?,now())");
            $ps->execute(array($session_id,$session_value));
        }catch(PDOException $e){
            $ps=$this->db->prepare("update whatsup_session set session_value=?,r_date=now() where session_id=?");
            $ps->execute(array($session_value,$session_id));
        }
    }

    public function destroy($session_id){
        $ps=$this->db->prepare("delete from whatsup_session where session_id=?");
        $result=$ps->execute(array($session_id));
        return $result;
    }

    public function gc($maxlifetime){
        $ps=$this->db->prepare("delete from whatsup_session where r_date < ?");
        $result=$ps->execute(array(date("Y-m-d H:i:s",$_SERVER[REQUEST_TIME]-$maxlifetime)));
        return $result;
    }
}

//--------------------------------------------------------------------------------------------------
// 실행시간 체크
//--------------------------------------------------------------------------------------------------

/**
 * microtime 반환
 */
function getmicrotime() {

    list($usec, $sec) = explode(' ', microtime());

    return (float)$usec.'.'.(float)$sec;
}

function null_hyphen($data){
    if(empty($data)){
        return '-';
    }else{
        return $data;
    }
}

//--------------------------------------------------------------------------------------------------

/**
 * 배열의 내용을 <xmp>태그를 이용하여 출력
 *
 * @param array print_array						출력 배열
 */
function print_x($print_array) {

    echo('<xmp>');
    print_r($print_array);
    echo('</xmp>');

}

//--------------------------------------------------------------------------------------------------
// URL 이동 관련 함수
//--------------------------------------------------------------------------------------------------

/**
 * 페이지 뒤로 이동
 *
 * @param string msg					값이 있는 경우 에러메시지 출력
 */
function page_back($msg) {

    $script = '';

    //메시지가 있는 경우 메시지 출력..
    if (empty($msg) === FALSE) {
        $script = 'window.alert("'.$msg.'");';
    }

    $script .= 'history.back(-1);';

    javascript($script);
    exit;

}

//--------------------------------------------------------------------------------------------------

/**
 * javascript 실행 함수
 *
 * @param string script					실행할 javascript 명령어
 */
function javascript($script) {

    echo('<meta http-equiv="Content-Type" content="text/html; charset=utf-8">');
    echo('<script type="text/javascript">');
    echo($script);
    echo('</script>');

}

//--------------------------------------------------------------------------------------------------

/**
 * 페이지 이동 함수
 *
 * @param string url					이동할 URL
 * @param string msg					값이 있는 경우 에러메시지 출력
 */
function page_move($url='', $msg = '') {

    $script = '';

    //메시지가 있는 경우 메시지 출력..
    if (empty($msg) === FALSE) {
        $script = 'window.alert("'.$msg.'");';
    }

    $script .= 'document.location.href="'.$url.'";';

    javascript($script);
    exit;

}

function page_open($url='', $msg = '') {

    $script = '';

    //메시지가 있는 경우 메시지 출력..
    if (empty($msg) === FALSE) {
        $script = 'window.alert("'.$msg.'");';
    }

    $script .= 'window.open("'.$url.'")';

    javascript($script);
    exit;

}

//--------------------------------------------------------------------------------------------------

/**
 * 페이지 닫는 함수
 *
 * @param string msg					값이 있는 경우 에러메시지 출력
 */
function page_close($msg = '') {

    //메시지가 있는 경우 메시지 출력..
    if (empty($msg) === FALSE) {
        $script = 'window.alert("'.$msg.'");';
    }

    $script .= 'window.close();';

    javascript($script);
    exit;

}

//--------------------------------------------------------------------------------------------------

/**
 * 페이지 새로고침으로 이동 함수
 *
 * @param string url					이동할 URL
 * @param string msg					값이 있는 경우 에러메시지 출력
 * @param string target					이동 target
 */
function page_replace($url='', $msg = '', $target = '') {

    $script = '';

    //메시지가 있는 경우 메시지 출력..
    if (empty($msg) === FALSE) {
        $script = 'window.alert("'.$msg.'");';
    }

    if (empty($target) === FALSE) {
        $script = 'if ( window.'.$target.' ) { ';
        $script.= $target.'.document.location.replace("'.$url.'");';
        $script.= '} else { ';
        $script.= 'document.location.replace("'.$url.'");';
        $script.= '}';

    } else {
        $script .= 'document.location.replace("'.$url.'");';

    }

    javascript($script);
    exit;

}



/*
 * 경고창 띄우기
 *
 * @param string msg					에러메시지 출력
 */

function alert($msg){

    $script = 'alert("'.$msg.'");';

    javascript($script);
    exit;

}

//--------------------------------------------------------------------------------------------------
// HTML Form 관련 함수
//--------------------------------------------------------------------------------------------------

/**
 * checked
 * @param mix value												원본값
 * @param mix value												비교값 (배열)
 * @param string type											in => in_array, out => out_array 일경우 check
 * return string												선택여부
 */
function checked($ori, $value, $type = 'in') {
    $in_flag = FALSE;					//비교조건이 포함되는지여부

    if (is_array($value) === TRUE) {

        if (in_array($ori, $value) === TRUE) {
            $in_flag = TRUE;
        }

        if($type == 'equal') {
            if ($ori == $value) {
                $in_flag = TRUE;
            }
        }

    } else {

        if ($ori == $value) {
            $in_flag = TRUE;
        }

    }

    if ( ($type == 'in' && $in_flag == TRUE) || ($type == 'out' && $in_flag == FALSE) || ($type == 'equal' && $in_flag == TRUE) ) {
        echo 'checked="checked"';
    }

}

//--------------------------------------------------------------------------------------------------

/**
 * option 값 selected
 * @param mix value												원본값
 * @param mix value												비교값
 * @param string option											in => value에 값이 있는 경우 selected (기본값)
 *																out => value에 값이 없을경우 selected
 * return string												선택여부
 */
function selected($ori, $value, $option = 'in') {
    $selected_html = '';
    if (is_array($value) === FALSE) {
        $value = array($value);
    }

    $flag = $option == 'in' ? TRUE : FALSE;

    if (in_array($ori, $value) === $flag) {
        $selected_html = 'selected="selected"';
    }

    return $selected_html;
}

//--------------------------------------------------------------------------------------------------

/**
 * disabled check
 * @param mix value											원본값
 * @param mix value											비교값
 * @param string option										in => value에 값이 있는 경우 disabled (기본값)
 *															out => value에 값이 없을경우 disabled
 * return string											선택여부
 */
function disabled($ori, $value, $option = 'in') {

    if (is_array($value) === FALSE) {
        $value = array($value);
    }

    $flag = $option == 'in' ? TRUE : FALSE;

    if (in_array($ori, $value) === $flag) {
        $disabled_html = 'disabled="disabled"';
    }

    return $disabled_html;

}

//--------------------------------------------------------------------------------------------------
// 목록 데이터의 Pageing 처리 함수
//--------------------------------------------------------------------------------------------------

/**
 * 목록용 html 가져오기
 *
 * @param int page							페이지 번호
 * @return string							페이징 HTML
 */
function get_page_html($page, $total_rows, $list_max, $page_max = 10, $str = '') {

    @$url = load_class('/lib/url');
    if ($total_rows > 0) {
        //전체 페이지수를 구한다.
        $total_page = ceil($total_rows / $list_max);
    } else {
        $total_page = 0;
    }

    if ($total_page <= 0) {
        $total_page = 1;
    }

    if ($page <= 0) {
        $page = 1;
    }

    //시작 페이지 번호를 구한다.
    $start_page = (floor(($page-1) / $page_max) * $page_max ) + 1;

    //종료 페이지 번호를 구한다.
    $end_page = $start_page + $page_max - 1;
    if ($end_page > $total_page) {
        $end_page = $total_page;
    }

    //이전 페이지 번호를 만든다.
    $before_page = $page - 1;
    if ($before_page < 1) {
        $before_page = 1;
    }

    //이전 page_max 의 번호를 구한다.
    $before_before_page = $page - $page_max;
    $before_before_page = (floor(($before_before_page-1) / $page_max) * $page_max ) + 1;
    if ($before_before_page < 1) {
        $before_before_page = 1;
    }

    //다음 페이지 번호를 만든다.
    $next_page = $page + 1;
    if ($next_page > $total_page) {
        $next_page = $total_page;
    }

    //다음 page_max 의 번호를 구한다.
    $next_next_page = $page + $page_max;
    $next_next_page = (floor(($next_next_page-1) / $page_max) * $page_max ) + 1;

    if ($next_next_page > $total_page) {
        $next_next_page = $total_page;
    }

    $page_array = array();

    //페이지 html 생성
    for($i=$start_page;$i<=$end_page;$i=$i+1) {

        if ($page == $i) {
            $page_array[$i] = '<a class="on" href="javascript:void(0);">'.$i.'</strong>';
        } else {
            $page_array[$i] = '<a class="btn small " href="'.$url->replace_url(array('page'=>$i)).$str.'">'.$i.'</a>';
        }
    }

    if (is_array($page_array) === TRUE && sizeof($page_array) > 0) {
        $page_html = implode('', $page_array).'';
    } else {
        $page_html = '<span class="btn small accent">1</span>';
    }

    $_page_html = '<div class="number ">';
    $_page_html.= '<a  class="pre_end"  href="'.$url->replace_url(array('page'=>1)).$str.'">← First</a>';
    $_page_html.= '<a  class="pre"  href="'.$url->replace_url(array('page'=>$before_page)).$str.'">이전</a>';
    $_page_html.= $page_html;
    $_page_html.= '<a  class="next"  href="'.$url->replace_url(array('page'=>$next_page)).$str.'">다음</a>';
    $_page_html.= '<a  class="next_end"  href="'.$url->replace_url(array('page'=>$total_page)).$str.'">Last →</a>';
    $_page_html.= '</div>';

    return $_page_html;

}

/**
 * 목록용 html 가져오기
 *
 * @param int page							페이지 번호
 * @return string							페이징 HTML
 */
function get_page_html_v2($page, $total_rows, $list_max, $page_max = 10, $str = '') {

    @$url = load_class('/lib/url');
    if ($total_rows > 0) {
        //전체 페이지수를 구한다.
        $total_page = ceil($total_rows / $list_max);
    } else {
        $total_page = 0;
    }

    if ($total_page <= 0) {
        $total_page = 1;
    }

    if ($page <= 0) {
        $page = 1;
    }

    //시작 페이지 번호를 구한다.
    $start_page = (floor(($page-1) / $page_max) * $page_max ) + 1;

    //종료 페이지 번호를 구한다.
    $end_page = $start_page + $page_max - 1;
    if ($end_page > $total_page) {
        $end_page = $total_page;
    }

    //이전 페이지 번호를 만든다.
    $before_page = $page - 1;
    if ($before_page < 1) {
        $before_page = 1;
    }

    //이전 page_max 의 번호를 구한다.
    $before_before_page = $page - $page_max;
    $before_before_page = (floor(($before_before_page-1) / $page_max) * $page_max ) + 1;
    if ($before_before_page < 1) {
        $before_before_page = 1;
    }

    //다음 페이지 번호를 만든다.
    $next_page = $page + 1;
    if ($next_page > $total_page) {
        $next_page = $total_page;
    }

    //다음 page_max 의 번호를 구한다.
    $next_next_page = $page + $page_max;
    $next_next_page = (floor(($next_next_page-1) / $page_max) * $page_max ) + 1;

    if ($next_next_page > $total_page) {
        $next_next_page = $total_page;
    }

    $page_array = array();

    //페이지 html 생성
    for($i=$start_page;$i<=$end_page;$i=$i+1) {

        if ($page == $i) {
            $page_array[$i] = '<a page ="'.$i.'" href="javascript:void(0);" class="active btn_ajax_page">'.$i.'</a>';
        } else {
            $page_array[$i] = '<a page ="'.$i.'" class="btn_ajax_page" href="'.$url->replace_url(array('page'=>$i)).$str.'">'.$i.'</a>';
        }
    }

    if (is_array($page_array) === TRUE && sizeof($page_array) > 0) {
        $page_html = implode('&nbsp;&nbsp;', $page_array).'&nbsp;&nbsp;';
    } else {
        $page_html = '&nbsp;&nbsp;<span class="btn small accent page">1</span>&nbsp;&nbsp;';
    }

    $_page_html = '<div class="pagination">';
//	$_page_html.= '<a  class="first"  href="'.$url->replace_url(array('page'=>1)).$str.'">&lt;&lt;</a>&nbsp;&nbsp;';
    $_page_html.= '<a page ="'.$before_page.'" class="btn prev btn_ajax_page"  href="'.$url->replace_url(array('page'=>$before_page)).$str.'"><i class="ico prev"></i></a>';
    $_page_html.= $page_html;
    $_page_html.= ' <a  page ="'.$next_page.'" class="btn next btn_ajax_page"  href="'.$url->replace_url(array('page'=>$next_page)).$str.'"><i class="ico next"></i></a>';
//	$_page_html.= ' <a  class="last"  href="'.$url->replace_url(array('page'=>$total_page)).$str.'">&gt;&gt;</a>';
    $_page_html.= '</div>';

    return $_page_html;

}
function get_page_html_v3($page, $total_rows, $list_max, $page_max = 10, $str = '') {

    @$url = load_class('/lib/url');
    if ($total_rows > 0) {
        //전체 페이지수를 구한다.
        $total_page = ceil($total_rows / $list_max);
    } else {
        $total_page = 0;
    }

    if ($total_page <= 0) {
        $total_page = 1;
    }

    if ($page <= 0) {
        $page = 1;
    }

    //시작 페이지 번호를 구한다.
    $start_page = (floor(($page-1) / $page_max) * $page_max ) + 1;

    //종료 페이지 번호를 구한다.
    $end_page = $start_page + $page_max - 1;
    if ($end_page > $total_page) {
        $end_page = $total_page;
    }

    //이전 페이지 번호를 만든다.
    $before_page = $page - 1;
    if ($before_page < 1) {
        $before_page = 1;
    }

    //이전 page_max 의 번호를 구한다.
    $before_before_page = $page - $page_max;
    $before_before_page = (floor(($before_before_page-1) / $page_max) * $page_max ) + 1;
    if ($before_before_page < 1) {
        $before_before_page = 1;
    }

    //다음 페이지 번호를 만든다.
    $next_page = $page + 1;
    if ($next_page > $total_page) {
        $next_page = $total_page;
    }

    //다음 page_max 의 번호를 구한다.
    $next_next_page = $page + $page_max;
    $next_next_page = (floor(($next_next_page-1) / $page_max) * $page_max ) + 1;

    if ($next_next_page > $total_page) {
        $next_next_page = $total_page;
    }

    $page_array = array();

    //페이지 html 생성
    for($i=$start_page;$i<=$end_page;$i=$i+1) {

        if ($page == $i) {
            $page_array[$i] = '<a page ="'.$i.'" href="javascript:void(0);" class="active btn_ajax_page">'.$i.'</a>';
        } else {
            $page_array[$i] = '<a page ="'.$i.'" class="btn_ajax_page" href="'.$url->replace_url2(array('page'=>$i)).'&'.$str.'">'.$i.'</a>';
        }
    }

    if (is_array($page_array) === TRUE && sizeof($page_array) > 0) {
        $page_html = implode('&nbsp;&nbsp;', $page_array).'&nbsp;&nbsp;';
    } else {
        $page_html = '&nbsp;&nbsp;<span class="btn small accent page">1</span>&nbsp;&nbsp;';
    }

    $_page_html = '<div class="pagination">';
//	$_page_html.= '<a  class="first"  href="'.$url->replace_url(array('page'=>1)).$str.'">&lt;&lt;</a>&nbsp;&nbsp;';
    $_page_html.= '<a page ="'.$before_page.'" class="btn prev btn_ajax_page"  href="'.$url->replace_url2(array('page'=>$before_page)).'&'.$str.'"><i class="ico prev"></i></a>';
    $_page_html.= $page_html;
    $_page_html.= ' <a  page ="'.$next_page.'" class="btn next btn_ajax_page"  href="'.$url->replace_url2(array('page'=>$next_page)).'&'.$str.'"><i class="ico next"></i></a>';
//	$_page_html.= ' <a  class="last"  href="'.$url->replace_url(array('page'=>$total_page)).$str.'">&gt;&gt;</a>';
    $_page_html.= '</div>';

    return $_page_html;

}

function get_page_html_for_admin($page, $total_rows, $list_max, $page_max = 10, $str = '') {

    @$url = load_class('/lib/url');

    if ($total_rows > 0) {
        //전체 페이지수를 구한다.
        $total_page = ceil($total_rows / $list_max);
    } else {
        $total_page = 0;
    }

    if ($total_page <= 0) {
        $total_page = 1;
    }

    if ($page <= 0) {
        $page = 1;
    }

    //시작 페이지 번호를 구한다.
    $start_page = (floor(($page-1) / $page_max) * $page_max ) + 1;

    //종료 페이지 번호를 구한다.
    $end_page = $start_page + $page_max - 1;
    if ($end_page > $total_page) {
        $end_page = $total_page;
    }

    //이전 페이지 번호를 만든다.
    $before_page = $page - 1;
    if ($before_page < 1) {
        $before_page = 1;
    }

    //이전 page_max 의 번호를 구한다.
    $before_before_page = $page - $page_max;
    $before_before_page = (floor(($before_before_page-1) / $page_max) * $page_max ) + 1;
    if ($before_before_page < 1) {
        $before_before_page = 1;
    }

    //다음 페이지 번호를 만든다.
    $next_page = $page + 1;
    if ($next_page > $total_page) {
        $next_page = $total_page;
    }

    //다음 page_max 의 번호를 구한다.
    $next_next_page = $page + $page_max;
    $next_next_page = (floor(($next_next_page-1) / $page_max) * $page_max ) + 1;

    if ($next_next_page > $total_page) {
        $next_next_page = $total_page;
    }

    $page_array = array();

    //페이지 html 생성
    for($i=$start_page;$i<=$end_page;$i=$i+1) {
        // <li class="active"><a href="#" data-link="http://adm.yg-producer.com/applicant/list#">1</a></li>
        if ($page == $i) {
            $page_array[$i] = '<li class="active"><a href="#">'.$i.'</a></li>';
        } else {
            $page_array[$i] = '<li><a href="'.$url->replace_url(array('page'=>$i)).$str.'">'.$i.'</a></li>';
        }
    }

    if (is_array($page_array) === TRUE && sizeof($page_array) > 0) {
        $page_html = implode('&nbsp;&nbsp;', $page_array).'&nbsp;&nbsp;';
    } else {
        $page_html = '&nbsp;&nbsp;1&nbsp;&nbsp;';
    }

    $_page_html = '<ul class="pagination">';
    $_page_html.= '<li><a href="'.$url->replace_url(array('page'=>1)).$str.'">처음</a></li>';
    $_page_html.= '<li><a href="'.$url->replace_url(array('page'=>$before_page)).$str.'">이전</a></li>';
    $_page_html.= $page_html;
    $_page_html.= '<li><a href="'.$url->replace_url(array('page'=>$next_page)).$str.'">다음</a></li>';
    $_page_html.= '<li><a href="'.$url->replace_url(array('page'=>$total_page)).$str.'">끝</a></li>';
    $_page_html .= '</ul>';

    return $_page_html;

}

function get_page_homepage($page, $total_rows, $list_max, $page_max = 10, $str = '') {

    @$url = load_class('/lib/url');

    if ($total_rows > 0) {
        //전체 페이지수를 구한다.
        $total_page = ceil($total_rows / $list_max);
    } else {
        $total_page = 0;
    }

    if ($total_page <= 0) {
        $total_page = 1;
    }

    if ($page <= 0) {
        $page = 1;
    }

    //시작 페이지 번호를 구한다.
    $start_page = (floor(($page-1) / $page_max) * $page_max ) + 1;

    //종료 페이지 번호를 구한다.
    $end_page = $start_page + $page_max - 1;
    if ($end_page > $total_page) {
        $end_page = $total_page;
    }

    //이전 페이지 번호를 만든다.
    $before_page = $page - 1;
    if ($before_page < 1) {
        $before_page = 1;
    }

    //이전 page_max 의 번호를 구한다.
    $before_before_page = $page - $page_max;
    $before_before_page = (floor(($before_before_page-1) / $page_max) * $page_max ) + 1;
    if ($before_before_page < 1) {
        $before_before_page = 1;
    }

    //다음 페이지 번호를 만든다.
    $next_page = $page + 1;
    if ($next_page > $total_page) {
        $next_page = $total_page;
    }

    //다음 page_max 의 번호를 구한다.
    $next_next_page = $page + $page_max;
    $next_next_page = (floor(($next_next_page-1) / $page_max) * $page_max ) + 1;

    if ($next_next_page > $total_page) {
        $next_next_page = $total_page;
    }

    $page_array = array();

    //페이지 html 생성
    for($i=$start_page;$i<=$end_page;$i=$i+1) {

        if ($page == $i) {
            $page_array[$i] = '<strong>'.$i.'</strong>';
        } else {
            $page_array[$i] = '<a href="'.$url->replace_url(array('page'=>$i)).$str.'">'.$i.'</a>';
        }
    }

    if (is_array($page_array) === TRUE && sizeof($page_array) > 0) {
        $page_html = implode('', $page_array).'';
    } else {
        $page_html = '1';
    }

    //$_page_html = '<div class="paginate_complex">';
    //$_page_html.= '<span class="first"><a href="'.$url->replace_url(array('page'=>1)).$str.'">&lt;&lt;</a></span>';
    $_page_html.= '<a  class="prev" href="'.$url->replace_url(array('page'=>$before_page)).$str.'"></a>';
    $_page_html.="<span class='page'>";
    $_page_html.= $page_html;
    $_page_html.= "</span>";
    $_page_html.= '<a class="next" href="'.$url->replace_url(array('page'=>$next_page)).$str.'"></a>';
    //$_page_html.= '<span class="end"><a href="'.$url->replace_url(array('page'=>$total_page)).$str.'">&gt;&gt;</a></span>';
    //$_page_html.= '</div>';

    return $_page_html;

}


//--------------------------------------------------------------------------------------------------

/**
 * 입력받은 경로에 있는 class 파일을 instance 해서 반환
 *
 * @param class_path
 * @return object
 */
function load_class($class_path, $variables = array()) {

    static $loaded_class = array();

    $path = dirname($class_path);
    $class = basename($class_path);
    $class_name = $class.'_class';

    $class_path = $_SERVER['DOCUMENT_ROOT'].'/'.$class_path;

    if (is_object($loaded_class[$class]) === FALSE) {

        if (is_file($class_path.'.class.php') === TRUE) {

            include_once $class_path.'.class.php';

            if (is_array($variables) === TRUE && sizeof($variables) > 0) {

                $loaded_class[$class] = new $class_name($variables);

            } else {

                $loaded_class[$class] = new $class_name();

            }

        } else {

            echo('Class Load Error');
            exit;

        }

    }

    return $loaded_class[$class];

}

//--------------------------------------------------------------------------------------------------
// Mail
//--------------------------------------------------------------------------------------------------

/**
 * 메일 발송
 *
 * @param string email							받는사람 email
 * @param string html							보낼 내용
 * @return bool									성공/실패
 */
function mail_send($title, $to_name, $to_email, $from_name, $from_email, $html) {

    //기본적으로 문자열을 UTF-8로 보냄
    $encode_title = "=?UTF-8?B?".base64_encode($title)."?=\n";
    $encode_to = "\"=?UTF-8?B?".base64_encode($to_name)."?=\" <".$to_email.">";
    $encode_from = "\"=?UTF-8?B?".base64_encode($from_name)."?=\" <".$from_email.">" ;
    $encode_header = "MIME-Version: 1.0\n"."Content-Type: text/html; charset=UTF-8; format=flowed\n"."To:".$encode_to."\n"."From:".$encode_from."\n"."Content-Transfer-Encoding: 8bit\n";

    $mail = mail('', $encode_title, $html, $encode_header);

    return $mail;

}

//--------------------------------------------------------------------------------------------------
// 문자열 관련 함수
//--------------------------------------------------------------------------------------------------

/**
 * 인코딩 함수
 *
 * @param string str							인코딩할 문자열
 * @return string								인코딩된 문자열
 */
function encode_string($str) {

    //$encode_str = urlencode(str_replace('+', '_', base64_encode($str)));
    $encode_str = urlencode($str);

    return $encode_str;
}

//--------------------------------------------------------------------------------------------------

/**
 * 디코딩 함수
 *
 * @param string str							디코딩할 문자열
 * @return string								디코딩된 문자열
 */
function decode_string($str) {

    //$decode_str = base64_decode(urldecode(str_replace('_', '+', $str)));
    $decode_str = urldecode($str);

    return $decode_str;
}

//--------------------------------------------------------------------------------------------------

/**
 * DB의 문자열 정리
 *
 * @param string str					정리할 문자열
 * @return string						정리된 문자열
 */
function strip_string($str) {
    return htmlspecialchars(strip_tags(stripslashes($str)));
}

//--------------------------------------------------------------------------------------------------

/**
 * 문자 자르기
 *
 * @param string string					자를 문자열
 * @param int length					길이
 * @param string tail					자른 후 붙일 꼬리
 * @return string
 */
function strcut($string, $length, $tail = '...') {

    //글자 길이와 꼬리 길이를 구한다.
    $string_length = strlen($string);
    $tail_length = strlen($tail);

    $new_string = '';						//잘린 글자가 저장될 변수

    if ($length >= $string_length) {		//글자길이가 자를 길이보다 작으면 그대로 반환함
        return $string;
    }

    $to_length = $length - $tail_length;

    for($i=0;$i<$to_length;$i=$i+1) {

        $char = substr($string, $i, 1);

        if (ord($char) > 127) {					//아스키 코드값이 넘어가는 경우 3byte 처리

            if ( ($i+2) >= $length ) break;		//제한길이보다 크게 잘리지 않도록 검사

            $char = substr($string, $i, 3);
            $i=$i+2;

        }

        $new_string .= $char;

    }

    return $new_string.$tail;
}

//--------------------------------------------------------------------------------------------------

/**
 * 랜덤 문자열 생성 함수
 *
 * @param int length					생성할 문자열 길이
 * @return string						생성된 랜덤 문자열
 */
function create_random_string($length = 20, $key = '') {

    if (empty($key) === TRUE) {
        $key = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789abcdefghijklmnopqrstuvwxyz';
    }

    $random_string = '';

    $key_length = strlen($key);

    for($i=0;$i<$length;$i=$i+1) {

        $rand_key = mt_rand(0, $key_length-1);

        $random_string .= substr($key, $rand_key, 1);
    }

    return $random_string;
}

//-------------------------------------------------------------------------------------------------

/**
 * Javascript 의 Escape 를 decoding
 *
 * @param string text
 * @return string
 */
function unescape($text) {

    return urldecode(preg_replace_callback('/%u([[:alnum:]]{4})/', create_function('$word', 'return iconv("UTF-16LE", "UHC", chr(hexdec(substr($word[1], 2, 2))).chr(hexdec(substr($word[1], 0, 2))));'),$text));

}

//--------------------------------------------------------------------------------------------------

//--------------------------------------------------------------------------------------------------

/**
 * 문자의 유니코드 반환
 *
 * @param string char											반환값 가져올 문자
 * @return int
 */
function utfCharToNumber($char) {
    $i = 0;
    $number = '';
    while (isset($char{$i})) {
        $number.= ord($char{$i});
        ++$i;
    }
    return $number;
}

//--------------------------------------------------------------------------------------------------

/**
 * array_replace
 * @param array array											기본이 되는 배열
 * @param array array2, ...										변경및 통합이 될 배열,
 * @return array												변경 및 통합이 된 배열
 */
if (function_exists('array_replace') === FALSE) {

    function array_replace() {

        $arrays = func_num_args();

        $temp_array = array();

        for($i=0;$i<$arrays;$i=$i+1) {

            foreach(func_get_arg($i) as $key => $val) {

                $temp_array[$key] = $val;

            }

        }

        return $temp_array;

    }
}

function strcut_utf8($str, $len, $checkmb=true, $tail = '..') {

    preg_match_all('/[\xEA-\xED][\x80-\xFF]{2}|./', $str, $match);
    $m = $match[0];
    $slen = strlen($str);
    $tlen = strlen($tail);
    $mlen = count($m);

    if ($slen <= $len) return $str;
    if (!$checkmb && $mlen <= $len) return $str;

    $ret = array();
    $count = 0;

    for($i=0;$i<$len;$i=$i+1) {

        $count += ($checkmb && strlen($m[$i]) > 1) ? 2:1;
        if ($count +$tlen > $len) break;
        $ret[] = $m[$i];

    }

    return join('', $ret).$tail;
}

//-------------------------------------------------------------------------------------------------

/**
 * Query 실행
 * @param string query											Prepare Statement Query
 * @param array bind_data										Query Bind Data
 * @param string error_msg										Error message
 * @return object												Query Result
 */
function pdo_query($db, $query, $bind_data = array(), $error_msg = '') {

    global $_CONFIG;

    try {

        $ps = $db->prepare($query);
        $ps->execute($bind_data);

    } catch (PDOException $e) {

        echo $error_msg.'<br/>';
        echo $e.'<br/>';
        exit;

    }

    return $ps;

}


function is_empty_array($array) {

    if (is_array($array) === TRUE && count($array) > 0) {
        return FALSE;
    }

    return TRUE;

}


if (!function_exists('file_check_fn')){
    function file_check_fn($files,$adminfilesize=0){
        $upload_max_filesize = ini_get('upload_max_filesize'); //php 파일 업로드 크기
        $ext_deny = array('php','phtm','htm','cgi','pl','exe','jsp','asp','inc','html','js','xml','css'); //차단 확장자 배열
        $ext_allow = array('jpg','jpeg','gif','png','zip','pdf','ppt','pptx','doc','docx','xls','xlsx','hwp','stp','7z','7Z');
        $upload = array(); //배열선언
        $num = -1;


        for ($i=0; $i<count($files['name']); $i++) {

            $chk_name = $files['name'][$i];
            $mime = mime_check($files);
            $chk_ext = pathinfo($files['name'][$i], PATHINFO_EXTENSION);

            if(strlen($chk_name)>0){
                $num++;
                $filename = '';
                $upload[$num]['name'] = '';
                $upload[$num]['ext'] = '';
                $upload[$num]['tmp_name'] = '';
                $upload[$num]['filesize'] = '';
                $upload[$num]['image'] = array();
                $upload[$num]['result']   = '';
                $upload[$num]['result_msg']   = '';
                $upload[$num]['error']   = '';
                if(empty($chk_ext)==FALSE){
                    $filename  = $files['name'][$i];
                    $filename  = preg_replace('/(<|>|=)/', '', $filename);
                    $upload[$num]['name'] = $filename;
                    $upload[$num]['ext'] = pathinfo($filename, PATHINFO_EXTENSION);
                    $upload[$num]['error'] = $files['error'][$i];
                    $upload[$num]['tmp_name'] = $files['tmp_name'][$i];
                    $upload[$num]['filesize'] = $files['size'][$i];
                }else{
                    $filename  = $files['name'];
                    $filename  = preg_replace('/(<|>|=)/', '', $filename);
                    $upload[$num]['name'] = $filename;
                    $upload[$num]['ext'] = pathinfo($filename, PATHINFO_EXTENSION);
                    $upload[$num]['error'] = $files['error'];
                    $upload[$num]['tmp_name'] = $files['tmp_name'];
                    $upload[$num]['filesize'] = $files['size'];
                }

                // 서버에 설정된 값보다 큰파일을 업로드 한다면 확인
                if ($filename) {
                    if ($upload[$num]['error'] == 1) {
                        $upload[$num]['result_msg'] = $filename.' 파일의 용량이 서버에 설정('.$upload_max_filesize.')된 값보다 큰 파일입니다.';
                        $upload[$num]['result'] = 'FALSE';
                        continue;
                    }
                    else if ($upload[$num]['error'] != 0) {
                        $upload[$num]['file_upload_msg'] = $filename.' 파일이 정상적으로 업로드 되지 않았습니다.';
                        $upload[$num]['result'] = 'FALSE';
                        continue;
                    }
                }

                // 관리자가 직접 지정한 파일 사이즈 확인
                if(empty($adminfilesize)===FALSE){
                    if ($upload[$num]['filesize'] > $adminfilesize) {
                        $upload[$num]['result_msg'] = $filename.' 파일의 용량('.number_format($upload[$num]['filesize']).' 바이트)이 설정('.number_format($adminfilesize).' 바이트)된 값보다 큰 파일입니다.';
                        $upload[$num]['result'] = 'FALSE';
                        continue;
                    }
                }

                // 이미지나 플래시 파일에 악성코드를 심어 업로드 하는 경우를 방지
                $timg = @getimagesize($upload[$num]['tmp_name']);
                // image type

                if ( preg_match("/\.(gif|jpg|jpeg|png|swf)$/i", $filename) ) {
                    if (($timg['2'] < 1 || $timg['2']) > 16 && !empty($timg['2'])) {
                        $upload[$num]['result_msg'] = $filename.' 파일이 악성코드가 의심되는 파일입니다.';
                        $upload[$num]['result'] = 'FALSE';
                        continue;
                    }

                }

                $upload[$num]['image'] = $timg;

                // 확장자 검사
                if (in_array(strtolower($upload[$num]['ext']), $ext_deny)){
                    $upload[$num]['result_msg'] = $filename.' 파일 확장자가 허용된 확장자 파일이 아닙니다.';
                    $upload[$num]['result'] = 'FALSE';
                    continue;
                }
                if (!in_array(strtolower($upload[$num]['ext']), $ext_allow)){
                    $upload[$num]['result_msg'] = $filename.' 파일 확장자가 허용된 확장자 파일이 아닙니다.';
                    $upload[$num]['result'] = 'FALSE';
                    continue;
                }

                /*
                if(!$mime){
                    $upload[$num]['file_upload_msg'] = $filename.' 잘못된 파일 형식입니다.';
                    $upload[$num]['result'] = 'FALSE';
                    continue;
                }
                */

                $upload[$num]['result_msg'] = $filename.' 파일 이상 없음';
                $upload[$num]['result'] = 'TRUE';

            }
        }
        return $upload;
    }
}
if (!function_exists('file_check_video_fn')){
    function file_check_video_fn($files,$adminfilesize=0){
        $upload_max_filesize = ini_get('upload_max_filesize'); //php 파일 업로드 크기
        $ext_deny = array('php','phtm','htm','cgi','pl','exe','jsp','asp','inc','html','js','xml','css'); //차단 확장자 배열
        $ext_allow = array('jpg','jpeg','mp4','avi','mov','wmv','gif','png','zip','pdf','ppt','pptx','doc','docx','xls','xlsx','hwp','stp','7z','7Z');
        $upload = array(); //배열선언
        $num = -1;


        for ($i=0; $i<count($files['name']); $i++) {

            $chk_name = $files['name'][$i];
            $mime = mime_check($files);
            $chk_ext = pathinfo($files['name'][$i], PATHINFO_EXTENSION);

            if(strlen($chk_name)>0){
                $num++;
                $filename = '';
                $upload[$num]['name'] = '';
                $upload[$num]['ext'] = '';
                $upload[$num]['tmp_name'] = '';
                $upload[$num]['filesize'] = '';
                $upload[$num]['image'] = array();
                $upload[$num]['result']   = '';
                $upload[$num]['result_msg']   = '';
                $upload[$num]['error']   = '';
                if(empty($chk_ext)==FALSE){
                    $filename  = $files['name'][$i];
                    $filename  = preg_replace('/(<|>|=)/', '', $filename);
                    $upload[$num]['name'] = $filename;
                    $upload[$num]['ext'] = pathinfo($filename, PATHINFO_EXTENSION);
                    $upload[$num]['error'] = $files['error'][$i];
                    $upload[$num]['tmp_name'] = $files['tmp_name'][$i];
                    $upload[$num]['filesize'] = $files['size'][$i];
                }else{
                    $filename  = $files['name'];
                    $filename  = preg_replace('/(<|>|=)/', '', $filename);
                    $upload[$num]['name'] = $filename;
                    $upload[$num]['ext'] = pathinfo($filename, PATHINFO_EXTENSION);
                    $upload[$num]['error'] = $files['error'];
                    $upload[$num]['tmp_name'] = $files['tmp_name'];
                    $upload[$num]['filesize'] = $files['size'];
                }

                // 서버에 설정된 값보다 큰파일을 업로드 한다면 확인
                if ($filename) {
                    if ($upload[$num]['error'] == 1) {
                        $upload[$num]['result_msg'] = $filename.' 파일의 용량이 서버에 설정('.$upload_max_filesize.')된 값보다 큰 파일입니다.';
                        $upload[$num]['result'] = 'FALSE';
                        continue;
                    }
                    else if ($upload[$num]['error'] != 0) {
                        $upload[$num]['file_upload_msg'] = $filename.' 파일이 정상적으로 업로드 되지 않았습니다.';
                        $upload[$num]['result'] = 'FALSE';
                        continue;
                    }
                }

                // 관리자가 직접 지정한 파일 사이즈 확인
                if(empty($adminfilesize)===FALSE){
                    if ($upload[$num]['filesize'] > $adminfilesize) {
                        $upload[$num]['result_msg'] = $filename.' 파일의 용량('.number_format($upload[$num]['filesize']).' 바이트)이 설정('.number_format($adminfilesize).' 바이트)된 값보다 큰 파일입니다.';
                        $upload[$num]['result'] = 'FALSE';
                        continue;
                    }
                }

                // 이미지나 플래시 파일에 악성코드를 심어 업로드 하는 경우를 방지
                $timg = @getimagesize($upload[$num]['tmp_name']);
                // image type

                if ( preg_match("/\.(gif|jpg|jpeg|png|swf)$/i", $filename) ) {
                    if (($timg['2'] < 1 || $timg['2']) > 16 && !empty($timg['2'])) {
                        $upload[$num]['result_msg'] = $filename.' 파일이 악성코드가 의심되는 파일입니다.';
                        $upload[$num]['result'] = 'FALSE';
                        continue;
                    }

                }

                $upload[$num]['image'] = $timg;

                // 확장자 검사
                if (in_array(strtolower($upload[$num]['ext']), $ext_deny)){
                    $upload[$num]['result_msg'] = $filename.' 파일 확장자가 허용된 확장자 파일이 아닙니다.';
                    $upload[$num]['result'] = 'FALSE';
                    continue;
                }
                if (!in_array(strtolower($upload[$num]['ext']), $ext_allow)){
                    $upload[$num]['result_msg'] = $filename.' 파일 확장자가 허용된 확장자 파일이 아닙니다.';
                    $upload[$num]['result'] = 'FALSE';
                    continue;
                }

                /*
                if(!$mime){
                    $upload[$num]['file_upload_msg'] = $filename.' 잘못된 파일 형식입니다.';
                    $upload[$num]['result'] = 'FALSE';
                    continue;
                }
                */

                $upload[$num]['result_msg'] = $filename.' 파일 이상 없음';
                $upload[$num]['result'] = 'TRUE';

            }
        }
        return $upload;
    }
}

if (!function_exists('mime_check')){
    function mime_check($file){
        $regexp = '/^([a-z\-]+\/[a-z0-9\-\.\+]+)(;\s.+)?$/';
        if(empty($file['tmp_name'])) {
            return true;
        }
        if (function_exists('finfo_file'))
        {
            $finfo = @finfo_open(FILEINFO_MIME);
            if (is_resource($finfo)){
                $mime = @finfo_file($finfo, $file['tmp_name']);
                finfo_close($finfo);
                $mime_type='';
                if (is_string($mime) && preg_match($regexp, $mime, $matches)){
                    $mime_type =  $matches[1];
                    $img_mimes = array('image/gif',	'image/jpeg', 'image/png','image/jpg', 'image/jpe', 'image/pjpeg', 'image/gif');
                    if(in_array($mime_type, $img_mimes, TRUE)){
                        return true;
                    }else{
                        return false;
                    }
                }
            }
        }
    }
}

//지난 시간계산
function Fn_GoneTime($bRegDate){
    $current = strtotime(date('Y-m-d H:i:s'));
    $timestamp = strtotime($bRegDate);
    if ($timestamp <= $current - 86400 * 365) {
        $str = (int)(($current - $timestamp) / (86400 * 365)) . "년";
    } else if ($timestamp <= $current - 86400 * 31) {
        $str = (int)(($current - $timestamp) / (86400 * 31)) . "개월";
    } else if ($timestamp <= $current - 86400 * 1) {
        $str = (int)(($current - $timestamp) / 86400) . "일";
    } else if ($timestamp <= $current - 3600 * 1) {
        $str = (int)(($current - $timestamp) / 3600) . "시간";
    } else if ($timestamp <= $current - 60 * 1) {
        $str = (int)(($current - $timestamp) / 60) . "분";
    } else {
        $str = (int)($current - $timestamp) . "초";
    }
    return $str;
}

function objectToArray($d)
{
    if (is_object($d)) {
        // Gets the properties of the given object
        // with get_object_vars function
        $d = get_object_vars($d);
    }

    if (is_array($d)) {
        /*
        * Return array converted to object
        * Using __FUNCTION__ (Magic constant)
        * for recursive call
        */
        return array_map(__FUNCTION__, $d);
    } else {
        // Return array
        return $d;
    }
}



if (function_exists('inDate') === FALSE) {
    function inDate($int=0){
        if(!is_numeric($int)){
            return "";
        }
        if($int<10){
            return "0".$int;
        }else{
            return $int;
        }
    }
}

//userseq, 스케줄seq, 총쿠폰갯수,총사용갯수, 총남은갯수 동작하기전 동작후 설명
function setlog($db,$useq,$scseq, $all,$use,$remain,$prev,$next,$content){
    $query = "insert into tbl_history
					 set useq = ?,
						 scseq = ?,
						 allcp = ?,
						 usecp = ?,
						 remain = ?,
						 prev = ?,
						 next = ?,
						 content = ?,
						 regdate = now()";
    $ps = pdo_query($db,$query,array($useq,$scseq,$all,$use,$remain,$prev,$next,$content));
}





/**
 * ### 마스킹 규칙 ###
 * 	이름을 마스킹 처리 ( 김 * 엽 )
 *	이름이 외자일 경우 ( 서 * )
 *	이름이 네글자 이상의 경우 첫글자와
 *	마지막글자를 제외 하고 마스킹 처리 ( 이 * * 나)
 *
 */
function masking_name($name,  $except = array(), $masking_char = '*') {
    $default_encoding = 'utf-8';
    $masked_name = '';

    # 예외 처리
    if($name == '' || $name == '익명'){
        return $name;
    }

    # 예외 처리 ARRAY
    if(is_array($except) == TRUE && count($except) > 0) {
        if( in_array($name, $except) ) {
            return $name;
        }
    }

    $length = mb_strlen( $name, $default_encoding );

    for($i = 0; $i < $length; $i++) {
        if($i == 0) {
            $masked_name .= mb_substr($name, 0, 1 , $default_encoding );
        }
        else if( $i < $length -1 && $length > 2) {
            $masked_name .= $masking_char;
        }
        else if( $i < $length  && $length == 2) {
            $masked_name .= $masking_char;
        }
        else{
            $masked_name .= mb_substr($name, $i, 1, $default_encoding );
        }
    }

    return $masked_name;
}

function dateTextFormat($dateText, $formatType){
    $date = new DateTime($dateText);
    switch($formatType)
    {
        case 0:
            return date_format($date, 'Y.m.d');
            break;
        case 1:
            return date_format($date, 'Y.m.d H:i');
            break;
        case 2:
            return date_format($date, 'YmdHi');
            break;
        case 3:
            return date_format($date, 'Y-m-d');
            break;
        default:
            return date_format($date, 'Y.m.d H:i');
    }
}

function upload_file_V2($file_List,$dir,$location,$pre_path,$count=1){
    $tmp_file_check = file_check_fn($file_List);
    for($i=0;$i<sizeof($tmp_file_check);$i++){
        if($tmp_file_check[$i]['result']=='FALSE'){
            $result['msg']='이미지 파일이 업로드 할 수 없는 형식의 파일입니다.';
            echo json_encode($result);
            exit;
        }
    }
    if(!empty($pre_path)){
        @unlink($_SERVER['DOCUMENT_ROOT'].$pre_path);
        if($count==2){
            @$thumbText = explode('.',$pre_path);
            @unlink($_SERVER['DOCUMENT_ROOT'].$thumbText[0]."_1200.jpeg");
            @unlink($_SERVER['DOCUMENT_ROOT'].$thumbText[0]."_1920.jpeg");
            @unlink($_SERVER['DOCUMENT_ROOT'].$thumbText[0]."_510.jpeg");
        }
    }
    list($_ori_filename, $ext) = explode('.', $file_List['name']);
    $ext = pathinfo( $file_List['name'], PATHINFO_EXTENSION);
    $filename =  @$count.'_'.date('YmdHis');
    $photo = $file_List['tmp_name'];

    move_uploaded_file($photo, $dir."/".$filename.".".$ext);
    $data['file_name'] = $filename;
    $data['file_ext'] = $ext;
    $data['file_dir'] = '/data/'.$dir."/";
    $data['location'] = $location."/".$filename.".".$ext;
    return $data;
}



function upload_file($filesname,$dir,$division=''){
    $file_check = $_FILES[$filesname]['name'];
    $save_path = $_SERVER['DOCUMENT_ROOT'].'/data/'.$dir;
    if(!empty($file_check)){
        $tmp_file_check = file_check_fn($_FILES[$filesname]);
        for($i=0;$i<sizeof($tmp_file_check);$i++){
            if($tmp_file_check[$i]['result']=='FALSE'){
                $result['msg']='이미지 파일이 업로드 할 수 없는 형식의 파일입니다.';
                echo json_encode($result);
                exit;
            }
        }
    }
    if(empty($file_check)==FALSE){
        list($_ori_filename, $ext) = explode('.', $_FILES[$filesname]['name']);
        $ext = pathinfo( $_FILES[$filesname]['name'], PATHINFO_EXTENSION);
        $filename =  'thumbnail_'.date('YmdHis').$division;
        $photo = $_FILES[$filesname]['tmp_name'];
        move_uploaded_file($photo, $save_path.'/'.$filename.".".$ext);
        $location = "/data/".$dir."/".$filename.".".$ext;
        $data['file_name'] = $filename;
        $data['org_file_name'] = $_FILES[$filesname]['name'];
        $data['file_ext'] = $ext;
        $data['file_dir'] = '/data/'.$dir."/";
        $data['location'] = $location;
        return  $data;
    }else{
        return '';
    }
}

function upload_file_video($filesname,$dir,$division=''){
    $file_check = $_FILES[$filesname]['name'];
    $save_path = $_SERVER['DOCUMENT_ROOT'].'/data/'.$dir;
    if(!empty($file_check)){
        $tmp_file_check = file_check_video_fn($_FILES[$filesname]);
        for($i=0;$i<sizeof($tmp_file_check);$i++){
            if($tmp_file_check[$i]['result']=='FALSE'){
                $result['msg']='파일이 업로드 할 수 없는 형식의 파일입니다.';
                echo json_encode($result);
                exit;
            }
        }
    }
    if(empty($file_check)==FALSE){
        list($_ori_filename, $ext) = explode('.', $_FILES[$filesname]['name']);
        $ext = pathinfo( $_FILES[$filesname]['name'], PATHINFO_EXTENSION);
        $filename =  'thumbnail_'.date('YmdHis').$division;
        $photo = $_FILES[$filesname]['tmp_name'];
        move_uploaded_file($photo, $save_path.'/'.$filename.".".$ext);
        $location = "/data/".$dir."/".$filename.".".$ext;
        $data['file_name'] = $filename;
        $data['org_file_name'] = $_FILES[$filesname]['name'];
        $data['file_ext'] = $ext;
        $data['file_dir'] = '/data/'.$dir."/";
        $data['location'] = $location;
        return  $data;
    }else{
        return '';
    }
}

function upload_file_multi($filesname,$dir,$key){
    $file_check = $_FILES[$filesname]['name'][$key];
    $save_path = $_SERVER['DOCUMENT_ROOT'].'/data/'.$dir;
    if(!empty($file_check)){
        $tmp_file_check = file_check_fn($_FILES[$filesname]);
        for($i=0;$i<sizeof($tmp_file_check);$i++){
            if($tmp_file_check[$i]['result']=='FALSE'){
                $result['msg'] = $tmp_file_check[$i]['result_msg'];
//				$result['msg']='이미지 파일이 업로드 할 수 없는 형식의 파일입니다.';
                echo json_encode($result);
                exit;
            }
        }
    }
    if(empty($file_check)==FALSE){
        list($_ori_filename, $ext) = explode('.', $_FILES[$filesname]['name'][$key]);
        $ext = pathinfo( $_FILES[$filesname]['name'][$key], PATHINFO_EXTENSION);
        $filename =  'thumbnail_'.date('YmdHis').$key;
        $photo = $_FILES[$filesname]['tmp_name'][$key];
        move_uploaded_file($photo, $save_path.'/'.$filename.".".$ext);
        $location = "/data/".$dir."/".$filename.".".$ext;
        $data['file_name'] = $filename;
        $data['file_ext'] = $ext;
        $data['file_dir'] = '/data/'.$dir."/";
        $data['location'] = $location;
        return  $data;
    }else{
        return '';
    }
}

function fn_active($array,$value){
    if(in_array($value,$array)===TRUE){
        echo 'active';
    }
}

function create_thumb_image($data, $path_web, $thumb_arr){
    if( !isset($data) || empty($data) || !isset($thumb_arr) || empty($thumb_arr) ) {
        return false;
    }
    if($data['file_ext'] =='.jpg' || $data['image_type'] =='jpg'){
        $data['file_ext'] = '.jpeg';
        $data['image_type']  = 'jpeg';
    }
    $img_arr = array();

    //썸네일 생성
    foreach( $thumb_arr as $key => $arr ){
        $img_arr[$key] = "";

        $thumb_w = $arr[0];     //가로 사이즈
        $thumb_h = $arr[1];     //세로 사이즈
        $crop_yn = $arr[2];     //자르기 여부(Y|N)

//		$thumb_img_path = $data['file_path'] . $data['raw_name'] . "_" . $key . $data['file_ext'];
        $thumb_img_path = $data['file_path'] . $data['raw_name'] ."_".$arr[0] . $data['file_ext'];
        //  //생성할 썸네일보다 크기가 작으면 continue
        //  if( $data['image_width'] <= $thumb_w && $data['image_height'] <= $thumb_h ){
        //      continue;
        //  }

        //비율을 구함
        $w_rule = ($thumb_w / $data['image_width']);
        $h_rule = ($thumb_h / $data['image_height']);

        //자르기
        if( $crop_yn == 'Y' ) {
            //큰쪽 비율 (자르기용)
            $rule = ($w_rule >= $h_rule) ? $w_rule : $h_rule;

            $dst_w = ceil($data['image_width'] * $rule);
            $dst_h = ceil($data['image_height'] * $rule);

            $pos_x = (int)(($dst_w - $thumb_w) / 2);
            $pos_y = (int)(($dst_h - $thumb_h) / 2);
        }
        else {
            //작은쪽 비율 (안자르기용)
            $rule = ($w_rule <= $h_rule) ? $w_rule : $h_rule;

            //가로기준
            if( $w_rule <= $h_rule ) {
                $dst_w = $thumb_w;
                $dst_h = $thumb_h = ceil($data['image_height'] * $rule);
            }
            //세로기준
            else {
                $dst_w = $thumb_w = ceil($data['image_width'] * $rule);
                $dst_h = $thumb_h;
            }//end of if()

            $pos_x = 0;
            $pos_y = 0;
        }//end of if()

        if( $data['image_type'] == 'jpeg' ) {
            $org_img = imagecreatefromjpeg($data['full_path']);
        }
        else if( $data['image_type'] == 'gif' ) {
            $org_img = imagecreatefromgif($data['full_path']);
        }
        else if( $data['image_type'] == 'png' ) {
            $org_img = imagecreatefrompng($data['full_path']);
        }
        else {
            continue;
        }

        $new_img = imagecreatetruecolor($thumb_w, $thumb_h);
        imagecopyresampled($new_img, $org_img, -$pos_x, -$pos_y, 0, 0, $dst_w, $dst_h, $data['image_width'], $data['image_height']);

        if( $data['image_type'] == 'jpeg' ) {
            imagejpeg($new_img, $thumb_img_path);
        }
        else if( $data['image_type'] == 'gif' ) {
            imagegif($new_img, $thumb_img_path);
        }
        else if( $data['image_type'] == 'png' ) {
            imagepng($new_img, $thumb_img_path);
        }

        $file = $path_web . "/" . $data['raw_name'] . "_" . $key . $data['file_ext'];
        $img_arr[$key] = $file;
//		@chmod(DOCROOT . $file, 0775);
    }//end of foreach()

    return $img_arr;
}//end of create_thumb_image()

function admin_auth_check($page_auth,$auth,$id){
    if($page_auth & $auth || $_SESSION['admin_info']['mm_master_yn']=='Y'){
        return true;
    }else{
        return false;
    }
}


function checkDate1($date){
    $dateArr = explode('-', $date);
    $year = $dateArr[0];
    $month = $dateArr[1];
    $days = $dateArr[2];
    return checkdate($month, $days, $year);
}


function getRealClientIp() {

    $ipaddress = '';

    if (getenv('HTTP_CLIENT_IP')) {

        $ipaddress = getenv('HTTP_CLIENT_IP');

    } else if(getenv('HTTP_X_FORWARDED_FOR')) {

        $ipaddress = getenv('HTTP_X_FORWARDED_FOR');

    } else if(getenv('HTTP_X_FORWARDED')) {

        $ipaddress = getenv('HTTP_X_FORWARDED');

    } else if(getenv('HTTP_FORWARDED_FOR')) {

        $ipaddress = getenv('HTTP_FORWARDED_FOR');

    } else if(getenv('HTTP_FORWARDED')) {

        $ipaddress = getenv('HTTP_FORWARDED');

    } else if(getenv('REMOTE_ADDR')) {

        $ipaddress = getenv('REMOTE_ADDR');

    } else {

        $ipaddress = '알수없음';

    }

    return $ipaddress;

}


function order_send_sms($phone , $msg , $data){
    if(empty($phone)){
        return false;
    }

    $msg = str_replace('{client}',$data['tm_name'],$msg);
    $msg = str_replace('{seller}',$data['tp_name'],$msg);
    $sms_url = "https://apis.aligo.in/send/"; // 전송요청 URL
    $sms['user_id'] = "studiojt";
    //$sms['key'] = "vhzk87yzud2yrgkomz4s3noiom1q360p";//인증키
    /****************** 인증정보 끝 ********************/

    /****************** 전송정보 설정시작 ****************/
    $_POST['msg'] = $msg; // 메세지 내용 : euc-kr로 치환이 가능한 문자열만 사용하실 수 있습니다. (이모지 사용불가능)
    $_POST['receiver'] = $phone; // 수신번호
//$_POST['destination'] = '';
    $_POST['sender'] ="07075254200"; // 발신번호
    $_POST['rdate'] = ''; // 예약일자 - 20161004 : 2016-10-04일기준
    $_POST['rtime'] = ''; // 예약시간 - 1930 : 오후 7시30분
    $_POST['testmode_yn'] = 'N'; // Y 인경우 실제문자 전송X , 자동취소(환불) 처리
    $_POST['subject'] = 'WE_DISPLAY'; //  LMS, MMS 제목 (미입력시 본문중 44Byte 또는 엔터 구분자 첫라인)
// $_POST['image'] = '/tmp/pic_57f358af08cf7_sms_.jpg'; // MMS 이미지 파일 위치 (저장된 경로)
    $_POST['msg_type'] = 'LMS'; //  SMS, LMS, MMS등 메세지 타입을 지정
// ※ msg_type 미지정시 글자수/그림유무가 판단되어 자동변환됩니다. 단, 개행문자/특수문자등이 2Byte로 처리되어 SMS 가 LMS로 처리될 가능성이 존재하므로 반드시 msg_type을 지정하여 사용하시기 바랍니다.
    /****************** 전송정보 설정끝 ***************/


    $sms['msg'] = stripslashes($_POST['msg']);
    $sms['receiver'] = $_POST['receiver'];
//$sms['destination'] = $_POST['destination'];
    $sms['sender'] = $_POST['sender'];
//$sms['rdate'] = $_POST['rdate'];
//$sms['rtime'] = $_POST['rtime'];
    $sms['testmode_yn'] = empty($_POST['testmode_yn']) ? '' : $_POST['testmode_yn'];
    $sms['title'] = $_POST['subject'];
    $sms['msg_type'] = $_POST['msg_type'];


// 만일 $_FILES 로 직접 Request POST된 파일을 사용하시는 경우 move_uploaded_file 로 저장 후 저장된 경로를 사용하셔야 합니다.
    if(!empty($_FILES['image']['tmp_name'])) {
        $tmp_filetype = mime_content_type($_FILES['image']['tmp_name']);
        if($tmp_filetype != 'image/png' && $tmp_filetype != 'image/jpg' && $tmp_filetype != 'image/jpeg') $_POST['image'] = '';
        else {
            $_savePath = "./".uniqid(); // PHP의 권한이 허용된 디렉토리를 지정
            if(move_uploaded_file($_FILES['file']['tmp_name'], $_savePath)) {
                $_POST['image'] = $_savePath;
            }
        }
    }
// 이미지 전송 설정
    if(!empty($_POST['image'])) {
        if(file_exists($_POST['image'])) {
            $tmpFile = explode('/',$_POST['image']);
            $str_filename = $tmpFile[sizeof($tmpFile)-1];
            $tmp_filetype = mime_content_type($_POST['image']);
            if ((version_compare(PHP_VERSION, '5.5') >= 0)) { // PHP 5.5버전 이상부터 적용
                $sms['image'] = new CURLFile($_POST['image'], $tmp_filetype, $str_filename);
                curl_setopt($oCurl, CURLOPT_SAFE_UPLOAD, true);
            } else {
                $sms['image'] = '@'.$_POST['image'].';filename='.$str_filename. ';type='.$tmp_filetype;
            }
        }
    }
    /*****/
    $host_info = explode("/", $sms_url);
    $port = $host_info[0] == 'https:' ? 443 : 80;

    $oCurl = curl_init();
    curl_setopt($oCurl, CURLOPT_PORT, $port);
    curl_setopt($oCurl, CURLOPT_URL, $sms_url);
    curl_setopt($oCurl, CURLOPT_POST, 1);
    curl_setopt($oCurl, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($oCurl, CURLOPT_POSTFIELDS, $sms);
    curl_setopt($oCurl, CURLOPT_SSL_VERIFYPEER, FALSE);
    $ret = curl_exec($oCurl);
    curl_close($oCurl);
}

function qna_send_sms($phone , $msg){
    if(empty($phone)){
        return false;
    }

    $sms_url = "https://apis.aligo.in/send/"; // 전송요청 URL
    $sms['user_id'] = "studiojt";
    //$sms['key'] = "vhzk87yzud2yrgkomz4s3noiom1q360p";//인증키
    /****************** 인증정보 끝 ********************/

    /****************** 전송정보 설정시작 ****************/
    $_POST['msg'] = $msg; // 메세지 내용 : euc-kr로 치환이 가능한 문자열만 사용하실 수 있습니다. (이모지 사용불가능)
    $_POST['receiver'] = $phone; // 수신번호
//$_POST['destination'] = '';
    $_POST['sender'] ="07075254200"; // 발신번호
    $_POST['rdate'] = ''; // 예약일자 - 20161004 : 2016-10-04일기준
    $_POST['rtime'] = ''; // 예약시간 - 1930 : 오후 7시30분
    $_POST['testmode_yn'] = 'N'; // Y 인경우 실제문자 전송X , 자동취소(환불) 처리
    $_POST['subject'] = 'WE_DISPLAY'; //  LMS, MMS 제목 (미입력시 본문중 44Byte 또는 엔터 구분자 첫라인)
// $_POST['image'] = '/tmp/pic_57f358af08cf7_sms_.jpg'; // MMS 이미지 파일 위치 (저장된 경로)
    $_POST['msg_type'] = 'SMS'; //  SMS, LMS, MMS등 메세지 타입을 지정
// ※ msg_type 미지정시 글자수/그림유무가 판단되어 자동변환됩니다. 단, 개행문자/특수문자등이 2Byte로 처리되어 SMS 가 LMS로 처리될 가능성이 존재하므로 반드시 msg_type을 지정하여 사용하시기 바랍니다.
    /****************** 전송정보 설정끝 ***************/


    $sms['msg'] = stripslashes($_POST['msg']);
    $sms['receiver'] = $_POST['receiver'];
//$sms['destination'] = $_POST['destination'];
    $sms['sender'] = $_POST['sender'];
//$sms['rdate'] = $_POST['rdate'];
//$sms['rtime'] = $_POST['rtime'];
    $sms['testmode_yn'] = empty($_POST['testmode_yn']) ? '' : $_POST['testmode_yn'];
    $sms['title'] = $_POST['subject'];
    $sms['msg_type'] = $_POST['msg_type'];


// 만일 $_FILES 로 직접 Request POST된 파일을 사용하시는 경우 move_uploaded_file 로 저장 후 저장된 경로를 사용하셔야 합니다.
    if(!empty($_FILES['image']['tmp_name'])) {
        $tmp_filetype = mime_content_type($_FILES['image']['tmp_name']);
        if($tmp_filetype != 'image/png' && $tmp_filetype != 'image/jpg' && $tmp_filetype != 'image/jpeg') $_POST['image'] = '';
        else {
            $_savePath = "./".uniqid(); // PHP의 권한이 허용된 디렉토리를 지정
            if(move_uploaded_file($_FILES['file']['tmp_name'], $_savePath)) {
                $_POST['image'] = $_savePath;
            }
        }
    }
// 이미지 전송 설정
    if(!empty($_POST['image'])) {
        if(file_exists($_POST['image'])) {
            $tmpFile = explode('/',$_POST['image']);
            $str_filename = $tmpFile[sizeof($tmpFile)-1];
            $tmp_filetype = mime_content_type($_POST['image']);
            if ((version_compare(PHP_VERSION, '5.5') >= 0)) { // PHP 5.5버전 이상부터 적용
                $sms['image'] = new CURLFile($_POST['image'], $tmp_filetype, $str_filename);
                curl_setopt($oCurl, CURLOPT_SAFE_UPLOAD, true);
            } else {
                $sms['image'] = '@'.$_POST['image'].';filename='.$str_filename. ';type='.$tmp_filetype;
            }
        }
    }
    /*****/
    $host_info = explode("/", $sms_url);
    $port = $host_info[0] == 'https:' ? 443 : 80;

    $oCurl = curl_init();
    curl_setopt($oCurl, CURLOPT_PORT, $port);
    curl_setopt($oCurl, CURLOPT_URL, $sms_url);
    curl_setopt($oCurl, CURLOPT_POST, 1);
    curl_setopt($oCurl, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($oCurl, CURLOPT_POSTFIELDS, $sms);
    curl_setopt($oCurl, CURLOPT_SSL_VERIFYPEER, FALSE);
    $ret = curl_exec($oCurl);
    curl_close($oCurl);
}
function xss_clean($data) {
    // Fix &entity\n;
    $data = str_replace(array('&amp;','&lt;','&gt;'), array('&amp;amp;','&amp;lt;','&amp;gt;'), $data);
    $data = preg_replace('/(&#*\w+)[\x00-\x20]+;/u', '$1;', $data);
    $data = preg_replace('/(&#x*[0-9A-F]+);*/iu', '$1;', $data);
    $data = html_entity_decode($data, ENT_COMPAT, 'UTF-8');

    // Remove any attribute starting with "on" or xmlns
    $data = preg_replace('#(<[^>]+?[\x00-\x20"\'])(?:on|xmlns)[^>]*+>#iu', '$1>', $data);

    // Remove javascript: and vbscript: protocols
    $data = preg_replace('#([a-z]*)[\x00-\x20]*=[\x00-\x20]*([`\'"]*)[\x00-\x20]*j[\x00-\x20]*a[\x00-\x20]*v[\x00-\x20]*a[\x00-\x20]*s[\x00-\x20]*c[\x00-\x20]*r[\x00-\x20]*i[\x00-\x20]*p[\x00-\x20]*t[\x00-\x20]*:#iu', '$1=$2nojavascript...', $data);
    $data = preg_replace('#([a-z]*)[\x00-\x20]*=([\'"]*)[\x00-\x20]*v[\x00-\x20]*b[\x00-\x20]*s[\x00-\x20]*c[\x00-\x20]*r[\x00-\x20]*i[\x00-\x20]*p[\x00-\x20]*t[\x00-\x20]*:#iu', '$1=$2novbscript...', $data);
    $data = preg_replace('#([a-z]*)[\x00-\x20]*=([\'"]*)[\x00-\x20]*-moz-binding[\x00-\x20]*:#u', '$1=$2nomozbinding...', $data);

    // Only works in IE: <span style="width: expression(alert('Ping!'));"></span>
    $data = preg_replace('#(<[^>]+?)style[\x00-\x20]*=[\x00-\x20]*[`\'"]*.*?expression[\x00-\x20]*\([^>]*+>#i', '$1>', $data);
    $data = preg_replace('#(<[^>]+?)style[\x00-\x20]*=[\x00-\x20]*[`\'"]*.*?behaviour[\x00-\x20]*\([^>]*+>#i', '$1>', $data);
    $data = preg_replace('#(<[^>]+?)style[\x00-\x20]*=[\x00-\x20]*[`\'"]*.*?s[\x00-\x20]*c[\x00-\x20]*r[\x00-\x20]*i[\x00-\x20]*p[\x00-\x20]*t[\x00-\x20]*:*[^>]*+>#iu', '$1>', $data);

    // Remove namespaced elements (we do not need them)
    $data = preg_replace('#</*\w+:\w[^>]*+>#i', '', $data);

    do
    {
        // Remove really unwanted tags
        $old_data = $data;
        $data = preg_replace('#</*(?:applet|b(?:ase|gsound|link)|embed|frame(?:set)?|i(?:frame|layer)|l(?:ayer|ink)|meta|object|s(?:cript|tyle)|title|xml)[^>]*+>#i', '', $data);
    }
    while ($old_data !== $data);

    // we are done...
    return $data;
}

function auth_code_create($type=null){
    //	--> 생성예. A1234-B1234-C1234
    $_code = "";
    for( $i=0;$i<3; $i++ ){
        if( $i <> 0 ) {
            $_code .= "-";
        }
        for( $j=0; $j<5 ; $j++ ){
            if( $j<>0 ) { // 숫자
                $_code .= rand(0,9);
            }
            else { // 영문
                $_code .= chr(rand(65,90));
            }
        }
    }

    ### 이미 존재하는 코드인지지확인한다.
    $r = _MQ("select count(*) as cnt from tbl_sns_info where tsi_code='".$_code."'");
    if($r[cnt] > 0)
        auth_code_create();

    return $_code ;
}

?>
