

$(function() {

    //일반문의
    accordion();
    //TAB
    tabLink();
    // select-group input 클릭 이벤트
    selectInputFn();


    $(".overlay .btn-close, .overlay .cancel").on("click", function(e) {
        e.preventDefault();
        var target = $(this).closest(".overlay");
        modalClose(target);
    });

    $(".open-pop").on("click", function(e) {
        var pTag = $(this).prop("tagName");
        if (pTag == "A") {
            var target = $(this).attr("href");
        } else if (pTag == "BUTTON") {
            var target = $(this).attr("pop-target");
        }
        modalOpen(target);
    });

    // 필터 삭제
    $(".tag .btn.remove").on("click", function() {
        $(this).parent(".tag").remove();
    });

    // 필터 체크박스
    $(".check-wrap .checkbox").change(function() {
        if ($(this).is(":checked")) {
            // Do something...
            //alert('You can rock now...');
            $(this).parents("dd").children(".tooltip-wrap").hide();
            $(this).parent("label").addClass("active");
        } else {
            $(this).parents("dd").children(".tooltip-wrap").show();
            $(this).parent("label").removeClass("active");
        }
    });
    $(".check-wrap .checkbox.all").click(function() {
        $(this)
            .parent("label")
            .parent("dd")
            .siblings()
            .children("label")
            .children("input[type=checkbox]")
            .prop("checked", $(this).prop("checked"));
        if ($(this).prop("checked")) {
            $(this)
                .parent("label")
                .parent("dd")
                .siblings()
                .children(".check-wrap .tooltip-wrap")
                .hide();
            $(this).closest("dd").siblings("dd").find("label").addClass("active");
        } else {
            $(this)
                .parent("label")
                .parent("dd")
                .siblings()
                .children(".check-wrap .tooltip-wrap")
                .show();
            $(this).closest("dd").siblings("dd").find("label").removeClass("active");
        }
    });

    // 체크박스 전체 선택
    $(".all-check-area .checkbox").click(function() {
        $(this)
            .parent(".all-check-area")
            .siblings(".check-area")
            .children(".asset")
            .children("input[type=checkbox]")
            .prop("checked", $(this).prop("checked"));
    });

    // 필터 체크박스 220704
    $(".write-down .checkbox").change(function() {
        if ($(this).is(":checked")) {
            $(this).parents(".write-down").siblings(".form-more").slideDown(500);
        } else {
            $(this).parents(".write-down").siblings(".form-more").slideUp(500);
        }
    });

    // tab
    $(".table-list-wrap .title-list").each(function() {
        var divide = $(this).find("li").length;
        $(this)
            .find("li")
            .each(function() {
                $(this).css("width", parseFloat(100 / divide) + "%");
            });
    });

    $(".table-list-wrap .data-list li").each(function() {
        var divide = $(this).find("span").length;
        $(this)
            .find("span")
            .each(function() {
                $(this).css("width", parseFloat(100 / divide) + "%");
            });
    });

    // 마케팅 동의 220622
    $(".checkbox.receive").change(function() {
        if ($(this).is(":checked")) {
            $(this)
                .parents()
                .siblings(".agree-list")
                .find(".yes")
                .show()
                .siblings()
                .hide();
        } else {
            $(this)
                .parents()
                .siblings(".agree-list")
                .find(".yes")
                .hide()
                .siblings()
                .show();
        }
    });
});

// select-group input 클릭 이벤트
function selectInputFn() {
    $(".select-group input").each(function() {
        var $this = $(this);
        // 초기화
        if ($this.hasClass("etc") && $this.is(":checked")) {
            $this.parents().siblings(".input-text.etc").addClass("active");
        }
        // input click 시 발생 이벤트
        $this.change(function() {
            // 기타 버튼 있을 경우
            if ($this.hasClass("etc")) {
                $this.is(":checked") ?
                    $this.parent().siblings(".input-text.etc").addClass("active") :
                    $this.parent().siblings(".input-text.etc").removeClass("active");
            } else if (!$this.siblings("input.etc").is(":checked")) {
                $this.parent().siblings(".input-text.etc").removeClass("active");
            }
            // 모두선택 버튼 있을 경우
            if (
                $this.parent(".select-group").children('input[type="checkbox"].all')
            ) {
                if ($this.hasClass("all")) {
                    $this
                        .siblings('input[type="checkbox"]')
                        .prop("checked", $this.prop("checked"));
                } else {
                    var check =
                        $this
                        .siblings('input[type="checkbox"]:not(.all)')
                        .addBack()
                        .filter(":checked").length ==
                        $this.siblings('input[type="checkbox"]:not(.all)').addBack().length;
                    $this.siblings('input[type="checkbox"].all').prop("checked", check);
                }
            }
        });
    });
}

// input number maxlength
function maxLengthCheck(object) {
    if (object.value.length > object.maxLength) {
        object.value = object.value.slice(0, object.maxLength);
    }
}

//tabLink
function tabLink() {
    $(".tabs > li a").each(function() {
        var tabTarget = $(this).attr("href");
        $(this).click(function(e) {
            e.preventDefault();
            $(this).parent("li").addClass("current");
            $(this).parent("li").siblings("li").removeClass("current");
            $(tabTarget)
                .addClass("active")
                .siblings(".tab-content")
                .removeClass("active");
        });
    });
}

// modalOpen
function modalOpen(popId) {
    $(popId).addClass("active");
    $("body").addClass("modal-opened");
}
// modalClose
function modalClose(popId) {
    $(popId).removeClass("active");
    $("body").removeClass("modal-opened");
}

function checkCorporateRegiNumber(number){
    var numberMap = number.replace(/-/gi, '').split('').map(function (d){
        return parseInt(d, 10);
    });

    if(numberMap.length == 10){
        var keyArr = [1, 3, 7, 1, 3, 7, 1, 3, 5];
        var chk = 0;

        keyArr.forEach(function(d, i){
            chk += d * numberMap[i];
        });

        chk += parseInt((keyArr[8] * numberMap[8])/ 10, 10);
        return Math.floor(numberMap[9]) === ( (10 - (chk % 10) ) % 10);
    }

    return false;
}


//accordion
function accordion(targetN) {
    $(".js-accordion-switche").click(function (e) {
      if ($("html").hasClass("is-mobile") || !$(this).hasClass("depth01")) {
        e.preventDefault();
        var container = $(this).parent();
        var slideContent = $(container).children(".js-accordion-content");
  
        //모바일 견적의뢰하기 분기
        if ($(this).text() == "견적 의뢰하기" && $("html").hasClass("is-mobile") && $(container).hasClass("active")) {
          return (location.href = "/collab/quotation_request/quotation_request_main");
        }
        if ($(container).hasClass("active")) {
          accordionClose();
        } else {
          if (targetN == 1) {
            siblingsClose();
          }
          accordionOpen();
        }
  
        function accordionOpen() {
          $(container).addClass("active");
          $(slideContent).slideDown(300);
        }
  
        function accordionClose() {
          $(container).removeClass("active");
          $(slideContent).slideUp(300);
        }
  
        function siblingsClose() {
          $(container).siblings().removeClass("active");
          $(container).siblings().children(".js-accordion-content").slideUp(300);
        }
      }
    });
  }