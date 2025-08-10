function fn_ajax(url, data) {
  var calback_id = url.split("/").reverse()[0].replace(".php", "");

  $.ajax({
    url: url,
    type: "post",
    data: data,
    dataType: "json",
    contentType: false,
    processData: false,
    async: false,
    success: function (data) {
      fn_callBack(data);
    },
    error: function (xhr, errorName, error) {
      alert("에러입니다." + xhr.statusText);
    },
  });
  //, contentType: "application/x-www-form-urlencoded; charset=UTF-8"
}

function fn_ajax_V2(url, data) {
  var calback_id = url.split("/").reverse()[0].replace(".php", "");

  $.ajax({
    url: url,
    type: "post",
    data: data,
    dataType: "json",
    contentType: false,
    processData: false,
    async: false,
    success: function (data) {
      fn_callBack_V2(data);
    },
    error: function (xhr, errorName, error) {
      alert("에러입니다." + xhr.statusText);
    },
  });
  //, contentType: "application/x-www-form-urlencoded; charset=UTF-8"
}

function fn_inputCheck() {
  $(".input-text").each(function (i, e) {
    let $thisTitle = $(e).attr("title");
    if ($(e).hasClass("notvali")) {
      return false;
    }
    if ($(e).val() == "") {
      $(e).focus();
      alert($thisTitle + " 입력해주세요.");
      validation = false;
      return false;
    } else {
      validation = true;
    }
  });
}

function fn_input_check() {
  var check = true;
  var type = $('[name="tq_request_type"]:checked').val();
  $(".input_check").each(function (i, e) {
    if(type==2 && ($(this).attr('name') == 'tq_ptn_cname'
        || $(this).attr('name') == 'tq_ptn_type1'
        || $(this).attr('name') == 'tq_ptn_type2'
        || $(this).attr('name') == 'tq_ptn_business_number'
        || $(this).attr('name') == 'tq_ptn_name')){

    }else{
      var title = $(e).attr("title");
      if ($(e).val() == "") {
        $(e).focus();
        alert(title + " 입력해주세요.");
        check = false;
        return false;
      }
    }
  });
  return check;
}

function email_check(email) {
  var reg = /^[0-9a-zA-Z]([-_\.]?[0-9a-zA-Z])*@[0-9a-zA-Z]([-_\.]?[0-9a-zA-Z])*\.[a-zA-Z]{2,3}$/i;
  return reg.test(email);
}

function fn_logout(seq) {
  if (confirm("정말 로그아웃 하시겠습니까?")) {
    $.ajax({
      url: "/collab/member/proc/proc_logout",
      dataType: "json",
      data: {
        tm_seq: seq,
      },
      success: function (result) {
        if (result.code) {
          alert("로그아웃 되었습니다.");
          localStorage.clear();
          location.href = "/";
        }
      },
    });
  }
}

function generateRandomCode(n) {
  let str = "";
  for (let i = 0; i < n; i++) {
    str += Math.floor(Math.random() * 10);
  }
  return str;
}

function Mobile() {
  return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
}

//쿠키설정
function setCookie(name, value, expiredays) {
  var todayDate = new Date();
  todayDate.setDate(todayDate.getDate() + expiredays);
  document.cookie = name + "=" + escape(value) + "; path=/; expires=" + todayDate.toGMTString() + ";";
}

//쿠키 불러오기
function getCookie(name) {
  var obj = name + "=";
  var x = 0;
  while (x <= document.cookie.length) {
    var y = x + obj.length;
    if (document.cookie.substring(x, y) == obj) {
      if ((endOfCookie = document.cookie.indexOf(";", y)) == -1) endOfCookie = document.cookie.length;
      return unescape(document.cookie.substring(y, endOfCookie));
    }
    x = document.cookie.indexOf(" ", x) + 1;

    if (x == 0) break;
  }
  return "";
}

function go_login(url){
  alert('로그인을 해주세요.')
  location.href = "/collab/member/login?link="+url;
}

function datePicker_limit(){
  $('input.date').datepicker({
    changeMonth: true,
    minDate: 0 ,
    changeYear: true,
    autoSize: true,
    size: "18px",
    dateFormat: 'yy-mm-dd',
    prevText: '이전 달',
    nextText: '다음 달',
    monthNames: ['1월', '2월', '3월', '4월', '5월', '6월', '7월', '8월', '9월', '10월', '11월', '12월'],
    monthNamesShort: ['1월', '2월', '3월', '4월', '5월', '6월', '7월', '8월', '9월', '10월', '11월', '12월'],
    dayNames: ['일', '월', '화', '수', '목', '금', '토'],
    dayNamesShort: ['일', '월', '화', '수', '목', '금', '토'],
    dayNamesMin: ['일', '월', '화', '수', '목', '금', '토'],
    yearSuffix: "년" ,
    showMonthAfterYear: true,
  });
}

// 휴대전화 체크
function fn_mbtlnumChk(mbtlnum){
  var regExp = /^(010)|(\d[0-9]{4})|(\d[0-9]{4})$/;
  if(!regExp.test(mbtlnum)){
      alert("휴대폰번호가 올바르지 않습니다.");
      return false;
  }
  return true;
}

// 이메일 체크 정규식
function fn_emailChk(email){
  var regExp = /\w+([-+.]\w+)*@\w+([-.]\w+)*\.[a-zA-Z]{2,4}$/;
  if(!regExp.test(email)){
      alert("이메일 형식이 아닙니다.");
      return false
  }
  return true;
}