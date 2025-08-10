/*
 * File       : js/jt-strap.js
 * Author     : STUDIO-JT (KMS, NICO, JUN, SUMI)
 * Guideline  : JTstyle.2.1
 *
 * SUMMARY:
 * 1) JT Functions INIT
 * 2) ON LOAD
 * 3) ON RESIZE
 * 4) JT Functions
 */



(function($){


    
    /* **************************************** *
     * JT Functions INIT
     * **************************************** */
    // INPUT
    JT.ui.add( selectric_init, true );
    
    // LAZYLOAD
    JT.ui.add( lazyload_init, true );
    
    // SHARE
    JT.ui.add( share_clipboard, true );
    
    // VIDEO
    JT.ui.add( vimeo_play, true );
    
    // LOADMORE
    JT.ui.add( loadmore, true );
    
    // MODULES
    JT.ui.add( jt_modules_search, true );

    // ACCORDION
    JT.ui.add( jt_accordion, true );
    
    
    
    /* **************************************** *
     * ON LOAD
     * **************************************** */
    $(window).on('load',function() {
    
        // add
    
    });
    
    
    
    /* **************************************** *
     * ON RESIZE
     * **************************************** */
    // INITIALIZE RESIZE
    function handleResize(){
    
        // setTimeout to fix IOS animation on rotate issue
        setTimeout(function(){
    
        }, 100);
    
    }
    
    // Init resize on reisize
    if( $('html').hasClass('mobile') ) {
        $(window).on('orientationchange', handleResize);
    } else {
        $(window).on('resize', handleResize);
    }
    
    
    
    /* **************************************** *
     * JT Functions
     * **************************************** */
    /**
     * selectbox custom plugin init 함수
     * selectbox 커스텀 스타일을 설정합니다.
     *
     * @version 1.0.0
     * @author STUDIO-JT (KMS)
     * @see {@link http://selectric.js.org/|selectric API}
     * @requires jquery.selectric.js
     * @requires jt-strap.css
     * @requires jt-strap-rwd.css
     *
     * @example
     * markup sample
     * <div class="jt-selectric__wrap">
     *     <select class="jt-selectric">
     *         <option value="op1">OP1</option>
     *         <option value="op2">OP2</option>
     *         <option value="op3">OP3</option>
     *     </select>
     * </div>
     */
    function selectric_init( el ) {

        if( typeof el === 'undefined' ){
            el = '.jt-selectric';
        }
    
        // custom multiple select	
        $( el ).each(function(){

            var $this = $(this);

            if( !$('html').hasClass('mobile') ){
                selectric_settings($this);
            } else {
                if( $('html').hasClass('ios') && !!$this.closest('.footer__family').length ){
                    selectric_settings($this);
                }
            }
    
        });

        function selectric_settings( $el ){
            var $this = $el;
            var optHeight = 300;

            if( $el.closest('#jt-popup__otp') && $el.attr('name') == 'phone' ) { // 파트너스 로그인 - SMS 인증 팝업
                optHeight = 90;
            }

            $this.selectric({
                disableOnMobile: ($('html').hasClass('ios') ? false : true),
                nativeOnMobile: ($('html').hasClass('ios') ? false : true),
                maxHeight: optHeight,
                onInit: function(){
                    // Ipad keyboard show issue
                    $this.parent().siblings('.selectric-input').prop('readonly', true);
                },
                onOpen: function(element, event){ // 스크롤 상태일때 클래스 부여 (스크롤 상태에서 padding-right 설정을 위함)
                    var $scroll = $(element).parents().siblings('.selectric-items').find('.selectric-scroll'),
                        $container = $scroll.find('> ul');

                    var max = event.options.maxHeight,
                        height = $container.outerHeight();

                    if( max < height ){
                        $scroll.addClass('selectric-scroll--enabled');   
                    } else {
                        $scroll.removeClass('selectric-scroll--enabled');   
                    }

                }
            });
        }
    
    }
    
    
    
    /**
     * Ajax loadmore function
     *
     * @version 1.0.0
     * @author STUDIO-JT (NICO)
     */
    function loadmore(){
    
        let isLoading = false;
    
        $('#jt-loadmore > a').on('click', function(e){
    
            e.preventDefault();
    
            if( isLoading ) return;
    
            const $this = $(this);
            const $loadmore = $this.parent();
            const listSelector = $this.attr('data-loadmore-list');
            const $list = $(listSelector);
            const url = $this.attr('href');
            const $count = $this.find('.jt-loadmore__count');
    
            isLoading = true;
    
            $loadmore.addClass('jt-loadmore--loading');
    
            $.get( url, function(response) {
                const nextUrl = $(response).find('#jt-loadmore a').attr('href');
                const nextCount =  $(response).find('.jt-loadmore__count').html();

                let $moreItems = null;
    
                if( $(response).find('.jt-portfolio__list').length > 0 ) {

                    $moreItems = $(response).find('.jt-portfolio__item');

                } if( $(response).find('.jt-news__list').length > 0 ){

                    $moreItems = $(response).find('.jt-news__item');

                } else {
    
                    // Nothing
    
                }

                $moreItems.find('.jt-lazyload').each(function(){
                    const $this = $(this);
                    const $img = $this.find('img');
                    $this.addClass('jt-lazyload--loaded');
                    $img.attr('src', $img.attr('data-unveil')).addClass('jt-lazyload--loaded');
                });

                gsap.set( $moreItems, { autoAlpha: 0, scale: 0.9 } );
                $list.append( $moreItems );
                gsap.to( $moreItems, { autoAlpha: 1, scale: 1, duration: .3, stagger: .1 } );

                $count.html(nextCount);
    
                // Update URL
                // if ('history' in window && 'pushState' in history) {
                //     window.history.pushState(null, null, url);
                // }
                
    
                // Refresh scrolltrigger offset
                if( typeof ScrollTrigger != 'undefined' ) {
                    ScrollTrigger.refresh();            
                }
    
                // Remove loading class after some delay to avoid
                setTimeout(function(){
                    $loadmore.removeClass('jt-loadmore--loading');
                },300);
    
                if(nextUrl !== undefined){
                    // Update url
                    $this.attr('href', nextUrl);
    
                    // Update flag
                    isLoading = false;
                } else {
                    $this.remove();
                    return;
                }
    
            });
    
        });
    
    }
    
    
    
    /**
     * JT Modules Search
     *
     * @version 1.0.0
     * @author STUDIO-JT (KMS)
     */
    function jt_modules_search(){
    
        if( !$('.jt-search').length ) { return; }

        const $wrap  = $('.jt-search__bundle');
        const $input = $wrap.find('.jt-search__input');
        const $clear = $wrap.find('.jt-search__reset');
        const $checkbox = $('.jt-filter').find('.jt-checkbox input[type=\'checkbox\']');

        if( $input.val().length > 0 ) { $wrap.addClass('jt-search--active'); }

        // Input
        $input.on({
            keydown: function(){
                $wrap.addClass('jt-search--active');
            },
            keyup: function(){
                if( $(this).val() == '' ){
                    $wrap.removeClass('jt-search--active');
                } else {
                    $wrap.addClass('jt-search--active');
                }
            },
            focusout: function(){
                if( $(this).val() == '' ){
                    $wrap.removeClass('jt-search--active');
                } else {
                    $wrap.addClass('jt-search--active');
                }
            },
            change: function(){
                $input.not(this).val($(this).val());
            }
        });
        
        $checkbox.on('change', function(){
            $checkbox.prop('checked', $(this).is(':checked'));
        });

        // Clear input
        $clear.on('click', function(e){

            e.preventDefault();
            e.stopPropagation();

            const $tmp = $( '<input />', { type: 'text' } );

            $input.val('');        
            // $input.closest( 'div' ).append( $tmp.wrap( '<div style="display:none;"></div>' ) );
            // $tmp.focus();
            $input.focus();
            $tmp.remove();

            $wrap.removeClass('jt-search--active');
        });
    
    }
    
    
    
    /**
     * Image Lazyload
     *
     * @version 1.0.0
     * @author STUDIO-JT (KMS)
     *
     * @example
     * Markup sample
     * <figure class="jt-lazyload">
     * 	 <span class="jt-lazyload__color-preview"></span>
     * 	 <img width="120" height="120" data-unveil="some_img_url.jpg" src="blank.gif" alt="" />
     * 	 <noscript><img src="some_img_url.jpg" alt="" /></noscript>
     * </figure>
     *
     * @description masonry 타입일경우 jt-lazyload에 jt-lazyload--masonry class를 추가로 붙여주세요
     */
    function lazyload_init(){
    
        // lazyload
        $('[data-unveil]').unveil(300, function() {
            $(this).on('load',function() {
                if( $(this).closest('.jt-lazyload').length > 0 ) {
                    $(this).closest('.jt-lazyload').addClass('jt-lazyload--loaded');
                } else {
                    $(this).addClass('jt-lazyload--loaded');
                }
            });
        });
    
    }
    
        
    
    /**
     * URL 클립보드
     * 
     * @version 1.0.0
     * @author STUDIO-JT (KMS)
     */
    function share_clipboard(){
        
        if( navigator.clipboard ){

            $('.jt-share--url, .jt-copy').on('click', function(e){
                e.preventDefault();

                const $this = $(this);
                const title = $('meta[property="og:title"]').attr('content');
                const url = $this.attr('href');

                if ('share' in navigator && $('html').hasClass('mobile') && !$this.hasClass('jt-copy')) {

                    navigator.share({
                        title: title,
                        url: url,
                    });

                    return false;
                } else {
                    navigator.clipboard.writeText( url ).then(function(){
                        if ($('.jt-share__tooltip').length < 1) {
                            
                            if( $this.hasClass('jt-copy') ){
                                $('body').append('<div class="jt-share__tooltip"><p class="jt-typo--09">'+ $this.attr('data-tooltip') +'</p></div>');
                            } else {
                                $('.jt-share').append('<div class="jt-share__tooltip"><p class="jt-typo--09">'+ $this.attr('data-tooltip') +'</p></div>');
                            }

                        }

                        gsap.fromTo('.jt-share__tooltip', { autoAlpha: 0 }, { autoAlpha: 1, duration: .2, onComplete: function(){ gsap.fromTo('.jt-share__tooltip', { autoAlpha: 1 }, { autoAlpha: 0, duration: .2, delay: 3, onComplete: function () { $('.jt-share__tooltip').remove(); } }); } });
                    });
                }
            });

        }

    }
    
    
    
    /**
     * Vimeo custom play
     *
     * @version 1.0.0
     * @author STUDIO-JT (KMS,NICO)
     * @see {@link https://developer.vimeo.com/|API}
     * @requires https://player.vimeo.com/api/player.js
     */
    function vimeo_play(){
    
        if( $('.jt-embed-video--vimeo').length <= 0 ) return;
    
        // play if click on the poster
        $('.jt-embed-video--vimeo .jt-embed-video__poster').each(function(){
    
            const $poster = $(this);
            const $parent = $poster.closest('.jt-embed-video__inner');
            const $iframe = $parent.find('iframe');
            const jsIframe = $parent.find('iframe')[0];
    
            // Vimeo
            $poster.on('click', function(){
                JT.globals.jt_vimeo_ready(function(){
                    const video = new Vimeo.Player(jsIframe);
                    gsap.set($iframe, { autoAlpha: 1 });
                    gsap.to($poster, { autoAlpha: 0, duration: .6, onStart: function () { video.play(); } });
                });
            });
    
        });
    
    }



    /**
     * JT ACCORDION
     *
     * @version 1.1.0
     * @since 2020-02-10
     * @author STUDIO-JT (KMS, NICO)
     *
     * @example
     * Markup sample
     * <div class="jt-accordion">
     *     <div class="jt-accordion__title">
     * 			<div class="jt-accordion__state"><span lang="en">Q</span></div>
     * 			<div class="jt-accordion__questions"><p>TITLE</p></div>
     * 			<div class="jt-accordion__control"><i class="sr-only">펼치기/접기</i></div>
     *     </div>
     *     <div class="jt-accordion__content">
     * 			<div class="jt-accordion__content-inner">
     * 			    CONTENT
     * 			</div>
     *     </div>
     *     .....
     * </div>
     */
    function jt_accordion() {

        // Toggle the accordion
        // Delegate click event to keep alive after adding content via ajax
        $('.jt-accordion').on('click', '.jt-accordion__title:not(.jt-accordion--no-event)', function(){
            
            $(this).toggleClass('jt-accordion--active').next().toggleClass('jt-accordion--active').find('.jt-accordion__content-inner').slideToggle(300);
            
            return false;

        });

    }
    
    
    
})(jQuery);
    