/**
 * 휴대폰번호 인증 모듈
 *
 * @version 1.0.0
 * @since 2023-03-27
 * @author STUDIO-JT (JSH)
 * @dependency jquery (ajax)
 * @example
 * new JtCertificator( element, {
        phoneFieldName  : 'phone',
        codeFieldName   : 'certify',
        sendClass       : 'jt-form__btn-code',
        confirmClass    : 'jt-form__btn-confirm',
        requireFields   : [
            $('.jt-form__field input[name=name]')[0],
            $('.jt-form__field input[name=email]')[0]
        ],
        ajaxUrl         : '/getAjax',
        completeText    : '인증 완료',
        useTimeout      : false,
        sendBeforeFn    : function(){},
        confirmBeforeFn : function(){},
        successCallback : function(){}
 * });
 */
class JtCertificator {

    /**
     * JtCertificator 생성
     *
     * @constructor
     * @param {HTMLElement} element - 모듈 element
     * @param {Object} [args] - 옵션
     * @param {String} [args.phoneFieldName='phone'] - 필수 필드 [휴대폰 번호] name
     * @param {String} [args.codeFieldName='certify'] - 필수 필드 [인증 코드] name
     * @param {String} [args.sendClass='jt-form__btn-code'] - 인증번호 발송 버튼 class
     * @param {String} [args.confirmClass='jt-form__btn-confirm'] - 인증 확인 버튼 class
     * @param {Array} [args.requireFields=[ HTMLElements ]] - 필수값 필드 리스트
     * @param {String} [args.ajaxUrl='/getAjax'] - 파일 업로드 버튼 커스텀 마크업
     * @param {String} [args.completeText='인증 완료'] - 인증 완료시 버튼 html
     * @param {Boolean} [args.useTimeout=false] - 타임아웃 사용여부
     * @param {Function} [args.sendBeforeFn=function(){}] - 인증번호 발송 직전에 실행
     * @param {Function} [args.confirmBeforeFn=function(){}] - 인증번호 확인 직전에 실행
     * @param {Function} [args.successCallback=function(){}] - 인증성공 후에 실행
     */
    constructor ( element, args ) {

        if( typeof element == 'undefined' ) return; // Required

        const _this = this;

        // wrap
        _this.wrap = element;

        if( !_this.wrap ) { return; }; // Required

        // options
        _this.options = {
            phoneFieldName  : 'phone',
            codeFieldName   : 'certify',
            sendClass       : 'jt-form__btn-code',
            confirmClass    : 'jt-form__btn-confirm',
            requireFields   : [],
            ajaxUrl         : null,
            completeText    : null,
            useTimeout      : false,
            sendBeforeFn    : function(){},
            confirmBeforeFn : function(){},
            successCallback : function(){}
        }

        // state
        _this.sended        = false;
        _this.complete      = false;
        _this.timeout       = false;

        // override options
        if( typeof args != 'undefined' ) {
            for( const [key, value] of Object.entries(args) ) {
                _this.options[key] = value;
            }
        }

        // field element
        _this.phone = _this.wrap.querySelector(`[name=${_this.options.phoneFieldName}]`);
        _this.code = _this.wrap.querySelector(`[name=${_this.options.codeFieldName}]`);

        // button element
        _this.send = _this.wrap.querySelector(`.${_this.options.sendClass}`);
        _this.confirm = _this.wrap.querySelector(`.${_this.options.confirmClass}`);

        // confirm button element origin html
        _this.completeOrgText = (_this.confirm ? _this.confirm.innerHTML.trim() : '');

        // data storage
        _this.datas = { };

        // event bind
        if( _this.send ) { _this.send.addEventListener('click', _this.onSend.bind(_this), false); }
        if( _this.confirm ) { _this.confirm.addEventListener('click', _this.onConfirm.bind(_this), false); }
        if( _this.phone ) {
            if( _this.phone.nodeName === 'INPUT' ){
                _this.phone.addEventListener('keypress', function( e ){
                    if (e.which == 13){
                        e.preventDefault();
                        if( _this.send ) { _this.send.click(); }
                    } else {
                        _this.onConvertTel( _this.phone.value, e );
                    }
                }, false);
            }
        }
        if( _this.code ) {
            _this.code.addEventListener('keypress', function( e ){
                if (e.which == 13){
                    e.preventDefault();
                    if( _this.confirm ) { _this.confirm.click(); }
                }
            }, false);
        }
    }



    /**
     * 휴대폰 번호 변환
     * @param {string} text
     * @param {event} event
     * @return {string}
     */
    onConvertTel( text, event ){
        let field = event.currentTarget;
        let key = event.charCode || event.keyCode || 0;

        field.value = text.replace(/[^0-9-]/g, '');

        if ((key !== 8) && (key !== 9)) {
            if (field.value.length === 3) {
                field.value = (field.value + '-');
            }
            if (field.value.length === 8) {
                field.value = (field.value + '-');
            }
        }
        return (key == 8 || key == 9 || key == 46 || (key >= 48 && key <= 57) || (key >= 96 && key <= 105));
    }



    /**
     * Ajax helper
     * Guideline : jt-helper.js
     */
    onAjaxHelper = (function(){
        function _send(type, url, data, success, error) {
            const options = {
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
    })();



    /**
     * 인증번호 발송
     */
    onSend(){

        const _this = this;

        if(_this.sended){
            alert('인증번호를 이미 받으셨습니다.');
            return false;
        }

        _this.options.requireFields.forEach(function( field, idx ){
            _this.datas[field.name] = field.value
        });

        _this.datas[_this.options.phoneFieldName] = _this.phone.value;
        _this.datas['action'] = 'send_certification';

        for( let field of _this.options.requireFields ){

            _this.datas[field.name] = field.value;

            if (!field.value) {
                let message = (typeof field.dataset.requireMessage === 'undefined') ? field.placeholder : field.dataset.requireMessage;
                alert(message || '인증정보가 누락되엇습니다.');
                return false;
            }
        }

        if (!_this.phone.value) {
            let message = (typeof _this.phone.dataset.requireMessage === 'undefined') ? _this.phone.placeholder : _this.phone.dataset.requireMessage;
            alert(message || '인증정보가 누락되엇습니다.');
            return false;
        }

        if(typeof _this.options.sendBeforeFn === 'function'){
            const callback = _this.options.sendBeforeFn.call();
            if (callback === false){
                return callback;
            }
        }

        if( _this.options.ajaxUrl ){

            _this.sended = true;

            _this.onAjaxHelper.post(
                _this.options.ajaxUrl,
                _this.datas,
                function (res) {
                    alert(res?.msg || 'sms 문자서비스에 오류가 발생하였습니다. 관리자에게 문의해 주세요.');

                    if(res.code){
                        for( let field of _this.options.requireFields ){
                            field.readOnly = true;
                        }
                        _this.phone.readOnly = true;
                        _this.send.disabled= true;
                    } else {
                        _this.sended = false;
                    }
                }
            );
        }
    }



    /**
     * 인증번호 확인
     */
    onConfirm(){
        
        const _this = this;

        for( let field of _this.options.requireFields ){
            if(!field.value) {
                alert('인증정보가 누락되엇습니다. 인증번호 발송을 다시 진행해 주세요.');
                _this.onReset();
                return false;
            }
            if(_this.datas[field.name] !== field.value) {
                alert('인증정보가 변경되었습니다. 인증번호 발송을 다시 진행해 주세요.');
                _this.onReset();
                return false;
            }
        }

        if ( !_this.phone.value ) {
            alert('인증정보가 누락되엇습니다. 인증번호 발송을 다시 진행해 주세요.');
            _this.onReset();
            return false;
        }

        if ( _this.datas[_this.options.phoneFieldName] !== _this.phone.value ) {
            alert('인증정보가 변경되었습니다. 인증번호 발송을 다시 진행해 주세요.');
            _this.onReset();
            return false;
        }

        if( !_this.code.value ){
            let message = (typeof _this.code.dataset.requireMessage === 'undefined') ? _this.code.placeholder : _this.code.dataset.requireMessage;
            alert(message || '인증정보가 누락되엇습니다.');
            return false;
        }

        _this.datas[_this.options.codeFieldName] = _this.code.value;
        _this.datas['action'] = 'certification';

        if(typeof _this.options.confirmBeforeFn === 'function'){
            const callback = _this.options.confirmBeforeFn.call();
            if (callback === false){
                return callback;
            }
        }

        if( _this.options.ajaxUrl ){
            _this.onAjaxHelper.post(
                _this.options.ajaxUrl,
                _this.datas,
                function (res) {
                    alert(res?.msg || 'sms 문자서비스에 오류가 발생하였습니다. 관리자에게 문의해 주세요.');

                    if(res.code){
                        _this.complete = true;
                        _this.code.readOnly = true;
                        _this.confirm.disabled= true;
                        if( _this.options.completeText ){
                            _this.confirm.innerHTML = _this.options.completeText;
                        }
                        if(typeof _this.options.successCallback === 'function'){
                            _this.options.successCallback.call();
                        }
                    }
                }
            );
        }
    }



    /**
     * 상태값 리셋
     */
    onReset(){
        const _this = this;

        for( let field of _this.options.requireFields ){
            field.readOnly = false;
        }
        _this.phone.readOnly = false;
        _this.code.readOnly = false;
        _this.send.disabled = false;
        _this.confirm.disabled = false;
        _this.confirm.innerHTML = _this.completeOrgText;
        _this.sended = false;
        _this.complete = false;
    }
}