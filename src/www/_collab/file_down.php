<?
//디비접속, 테이블로 부터 파일정보를 읽어온다.
$file_name = $_REQUEST['file_name'];

$file_arr = explode(".",$_REQUEST['file']);

if(empty($file_name)){
    $file_name = "첨부파일".".".end($file_arr);
}else if($file_name=="실사썸네일"){
    $file_name = "실사썸네일".".".end($file_arr);
}else if($file_name=="견적썸네일"){
    $file_name = "견적썸네일".".".end($file_arr);
}


$file_loc = $_SERVER['DOCUMENT_ROOT'].$_REQUEST['file']; // 파일의 위치
// echo('<pre>');print_r($file_name);echo('</pre>');exit;


if($file_name && file_exists($file_loc)){

    //브라우저 버전 별로 헤더를 다르게 줍니다.
//    if(eregi("(MSIE 5.0|MSIE 5.1|MSIE 5.5|MSIE 6.0)", $HTTP_USER_AGENT)){

        Header("Content-type: application/octet-stream");
        Header("Content-Length: ".(string)(filesize($file_loc))); //다운로드 게이지를 나타냅니다.
        Header("Content-Disposition: attachment; filename=$file_name"); //파일을 무조건 다운로드 합니다.
        Header("Content-Transfer-Encoding: binary");
        Header("Pragma: no-cache");
        Header("Cache-Control: cache, must-revalidate"); //다운로드 확인창에서 다운로드 하지 않고 바로 열 수 있습니다.
        Header("Expires: 0");

//    } else {
//
//        Header("Content-type: file/unknown");
//        Header("Content-Length: ".filesize($file_loc));
//        Header("Content-Disposition: attachment; filename=$file_name");
//        Header("Content-Description: PHP3 Generated Data");
//        Header("Pragma: no-cache");
//        Header("Cache-Control: cache, must-revalidate");
//        Header("Expires: 0");
//
//    }

    /*
    //기존 코드
    //제가 사용하던 서버에서 2메가 이상의 파일은 다운로드가 안됨.
    //정확히 2메가까지만 받다가 말아버림...
    $fp = fopen($filename, "rb");
    if (!fpassthru($fp)) {
        fclose($fp);
    }
    */


    $fp = fopen($file_loc, "rb");
    while(!feof($fp)) {
        echo fread($fp, filesize($file_loc));
        flush();
    }
    fclose ($fp);
    exit;

}
else {
    ?>

    <script language="JavaScript">
        <!--
        alert("파일을 찾을 수 없습니다.");
        history.back();
        //-->
    </script>

    <?
}
?>