window.JT = (function () {
    return {
        validator: (function () {
            return {
                password: function (input, input_chk) {
                    var pattern1 = /[0-9]/;
                    var pattern2 = /[a-zA-Z]/;
                    var pattern3 = /[~!@\#$%<>^&*]/; // 원하는 특수문자 추가 제거
                    var pattern4 = /(\w)\1\1/;

                    if (input !== input_chk) {
                        throw Error("비밀번호가 일치하지 않습니다.");
                    }

                    if (pattern4.test(input)) {
                        throw Error("비밀번호는 3회이상의 연속된 문자를 사용할 수 없습니다.");
                    }

                    if (!pattern1.test(input) || !pattern2.test(input) || !pattern3.test(input) || input.length < 8 || input.length > 50) {
                        throw Error("영문+숫자+특수기호 8자리 이상으로 구성하여야 합니다.");
                    }
                },
                email: function (input) {
                    var emailReg = /^[0-9a-zA-Z]([-_\.]?[0-9a-zA-Z])*@[0-9a-zA-Z]([-_\.]?[0-9a-zA-Z])*\.[a-zA-Z]{2,3}$/i;
                    if (!input || !emailReg.test(input)) {
                        throw Error("이메일을 다시 확인해주세요.");
                    }
                },
            };
        })(),
        sender: (function () {
            function _send(type, url, data, success, error) {
                var options = {
                    url: url,
                    data: data,
                    type: type,
                    dataType: "json",
                    success: function (res) {
                        if (typeof success === "function") {
                            success(res);
                        } else {
                            alert(res.msg);

                            if (res.code) {
                                location.reload();
                            }
                        }
                    },
                    error: function (xhr, name, e) {
                        if (typeof error === "function") {
                            error(e.message);
                        } else {
                            alert("에러입니다.\n" + e.message);
                        }
                    },
                };

                if (data instanceof FormData) {
                    options.contentType = false;
                    options.processData = false;
                }

                $.ajax(options);
            }

            return {
                post: function (url, data, success = null, error = null) {
                    _send("post", url, data, success, error);
                },
                get: function (url, data = null, success = null, error = null) {
                    _send("get", url, data, success, error);
                },
            };
        })(),
    };
})();
