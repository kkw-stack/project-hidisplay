/*
 * File       : main.js
 * Author     : STUDIO-JT
 * Guideline  : JTstyle.2.1
 *
 * SUMMARY:
 * 1) Global
 * 2) JT Default Functions INIT
 * 3) Other Functions INIT
 * 4) ON LOAD
 * 5) ON RESIZE
 * 6) JT Default Functions
 * 7) Other Functions
 */


(function($){



/* **************************************** *
 * Global
 * **************************************** */
// Vimeo script on demand
JT.globals.jt_vimeo_ready = function( callback ){

	if(typeof callback != 'function') return;

	if(typeof Vimeo == 'undefined'){
		$.getScript('https://player.vimeo.com/api/player.js',function(){
			return callback();
		});
	}else{
		return callback();
	}

}

// global functions
JT.globals.popup = jt_popup;
JT.globals.selectric = JT.ui.get('selectric_init');

// Marquee options
var marqueeSpeed = ( JT.is_screen(860) ) ? 35 : 50;
var marqueeTimeline = [];

// Scroll top save
var scrollStorage = $(window).scrollTop();



/* **************************************** *
 * JT Default Functions INIT
 * **************************************** */
gsap_config();
minimize_header();
jt_fullvid();
scroll_top();
focus_on_tab_only();
screen_nav_a11y();
small_screen_nav();
jt_popup();
menu_pointer_support();



/* **************************************** *
 * Other Functions INIT
 * **************************************** */
// jt_intro(); // 인트로 활성화시 주석해제
visual_slider(); // 인트로 활성화시 주석처리
member_dropdown();
review_slider();
family_select_change();
portfolio_mobile_more();
recommend_slider();
carousel_slider();
search_filter_sticky();
partner_category_marquee();
subscript_sticky();
jt_agreement_accordion();
jt_file_upload();
dynamic_vh_setting();
footer_sitemap_accordion();
main_popup();
additional_radio();
mobile_search_popup();
mobile_solution_tab();
handle_search();
main_scroll_display();
service_intro_video();
service_intro_scroll();
service_process_motion();
member_tab();
partner_attachment_download();
consult_funnel_remove();
recommend_toggle();
partner_inquiry_motion();
single_partenr_copy();



/* **************************************** *
 * ON LOAD
 * **************************************** */
// LOAD
function init_onload(){

    jt_marquee();
    jt_vimeo_inview();
    company_search_popup();
    jt_datepicker();
    jt_login_init();

}

if( $('html').hasClass('mobile') ) {

    setTimeout(function(){
        init_onload();
    }, 1000);

} else {

    $(window).on('load', init_onload);

}



/* **************************************** *
 * ON RESIZE
 * **************************************** */
// INITIALIZE RESIZE
function init_resize(){

    jt_marquee_resize();

}

// Init resize on reisize
if( $('html').hasClass('mobile') ) {
    $(window).on('orientationchange', init_resize);
} else {
    $(window).on('resize', init_resize);
}


/* **************************************** *
 * JT Default Functions
 * **************************************** */
/**
 * CUSTOM GSAP CONFIG ( Remove gsap warning from console )
 *
 * @version 1.0.0
 * @author STUDIO-JT (Nico)
 * @requires gsap.min.js
 */
function gsap_config(){

    gsap.config({
        nullTargetWarn: false,
        trialWarn: false
    });

}



/**
 * FIX HEADER ANIMATION
 *
 * @version 1.0.0
 * @author STUDIO-JT (KMS, Nico)
 * @requires gsap.min.js
 */
function minimize_header() {

    var $window      = $(window),
        $header      = $('#header'),
        $body        = $('body');

    var currentScroll  = 0,
        lastScroll     = 0,
        moveScroll     = 10,
        didScroll      = null;

    set_minimize();

	$window.on('scroll', function() {
        didScroll = true;

		set_minimize();
	});

    setInterval(function() {

        if( didScroll && !$('body').hasClass('open-menu') ) {
            has_scrolled();
            didScroll = false;
        }

    }, 50);

    function set_minimize(){
        if ($window.scrollTop() > $header.height()) {
            $body.addClass('jt-minimize-layout');
			$header.addClass('minimize');
		} else {
            if( !$body.hasClass('scroll-fixed') ){
                $body.removeClass('jt-minimize-layout');
                $header.removeClass('minimize');
            }
		}
    }

    function has_scrolled(){

        currentScroll = $(this).scrollTop();

        // Make sure they scroll more than move scroll
        if(Math.abs(lastScroll - currentScroll) <= moveScroll) return;

        if(currentScroll > lastScroll){ // ScrollDown
            if(currentScroll > $(window).height()){
                gsap.to( $header, {duration: .4, y: -$header.outerHeight(), ease: 'power3.out'});
                sticky_by_minimize();
            }
        }
        else { // ScrollUp
            gsap.to( $header, {duration: .4, y: 0, ease: 'power3.out'});
            sticky_by_minimize(false);
        }

        lastScroll = currentScroll;

    }

}



/**
 * small screen navigation
 *
 * @version 1.0.0
 * @author STUDIO-JT (KMS)
 * @requires gsap.min.js
 */
function small_screen_nav(){

    var $body          = $('body'),
	    $menuBtn       = $('#small-menu-btn'),
	    $menuBtnLine01 = $('.small-menu-btn__line--01'),
        $menuBtnLine02 = $('.small-menu-btn__line--02'),
        $menuBtnLine03 = $('.small-menu-btn__line--03'),
	    $menuContainer = $('#small-menu-container'),
        $menuScroll    = $('.small-menu-container__inner'),
	    $menu          = $('.small-menu-nav'),
        $menuOverlay   = $('.small-menu-overlay');

    // Menu button
    $menuBtn.on('click', function(e){

        e.preventDefault();

        if( !$body.hasClass('open-menu') ){
            open_menu();
        } else {
			close_menu();
		}

    });

    // toggle 2depth menu
	$menu.on('click', 'li.small-menu--has-child > a', function(e){

		e.preventDefault();
		e.stopPropagation()

		var $this = $(this);
		var $li = $this.closest('li');
		var $child = $li.find('> ul');

		if( !$child.is(':visible') ) {

            $('.small-menu-nav > ul > li').removeClass('menu-item--open');
            $li.addClass('menu-item--open');

			$('.small-menu-nav > ul > li > ul').stop().slideUp();
			$child.stop().slideDown();

		} else {
            $li.removeClass('menu-item--open');
			$child.stop().slideUp();
		}

	});

    // overlay click menu close
    $menuOverlay.on('click', function(){
        if( $body.hasClass('open-menu') ){
			close_menu();
		}
    });

    // Open action
    function open_menu(){

        $body.addClass('open-menu open-menu--motion');

		fixed_with_modal();

        // Active menu check
		var $active = null;

		$menu.find('li').each(function(){
			if( $(this).hasClass('menu-current') ){
				$active = $(this);

				return;
			}
		});

        // Show
		gsap.fromTo($menuContainer, {
		    autoAlpha: 0,
            x: 320
		}, {
            duration: .3,
		    autoAlpha: 1,
            x: 0,
		    ease: 'power3.out',
		    onStart: function () {
		        $menuContainer.css('display', 'block');
                $menuContainer.find('li.small-menu--has-child.menu-current').addClass('menu-item--open');
				$menuContainer.find('li.small-menu--has-child.menu-current > ul').css('display','block');

                if( $active ) {
                    gsap.set($menuScroll, { scrollTo: $active.offset().top - $menuScroll.offset().top });
                } else {
		            gsap.set($menuScroll, { scrollTo: 0 });
                }

                gsap.fromTo( $menuOverlay, { autoAlpha: 0 }, { duration: .3, autoAlpha: 1, ease: 'power3.out' } );
		    }
		});

        var positionY = ( JT.is_screen(540) ) ? $menuBtn.outerWidth()/4.8 : $menuBtn.outerWidth()/3.8; // Rem fix

		gsap.to($menuBtnLine01, { y: positionY, rotation: 45, duration: .3, ease: 'pwoer4.inOut' });
		gsap.to($menuBtnLine02, { autoAlpha: 0, duration: .3, ease: 'pwoer2.inOut' });
		gsap.to($menuBtnLine03, { y: -positionY, rotation: -45, duration: .3, ease: 'pwoer4.inOut' });

    }

    // Close action
    function close_menu(){

		gsap.to($menuContainer, {
			autoAlpha:0,
            x: 320,
            duration: .3,
			ease: 'power3.out',
			onStart: function(){

                fixed_with_modal( false );

                $body.removeClass('open-menu--motion');

                gsap.fromTo( $menuOverlay, { autoAlpha: 1 }, { duration: .3, autoAlpha: 0, ease: 'power3.out' } );
			},
            onComplete: function() {
                gsap.set($menuScroll, { scrollTo: 0 });

                $menuContainer.css('display','none');
                $menuContainer.find('li.small-menu--has-child').removeClass('menu-item--open');
				$menuContainer.find('li.small-menu--has-child > ul').css('display','none');

				$body.removeClass('open-menu');
            }
        });
		gsap.to($menuBtnLine01, { y: 0, rotation: 0, duration: .3, ease: 'pwoer4.inOut' });
		gsap.to($menuBtnLine02, { autoAlpha: 1, duration: .3, ease: 'pwoer2.inOut' });
		gsap.to($menuBtnLine03, { y: 0, rotation: 0, duration: .3, ease: 'pwoer4.inOut' });

    }

    // Device rotation fix
    function small_screen_nav_resize(){

        if( $('body').hasClass('open-menu') ){
            $menuContainer.hide();
            close_menu();
        }

    }

    // Device rotation fix
    if( $('html').hasClass('mobile') ){ 
        window.addEventListener('orientationchange', small_screen_nav_resize);
    } else {
        window.addEventListener('resize', small_screen_nav_resize);
    }

}



/**
 * JT embed fullvid
 *
 * @version 1.0.0
 * @author STUDIO-JT (Nico)
 */
function jt_fullvid(){

    var $video = $('iframe.jt-fullvid');

    // rwd main video debug
    if( $video.closest('.main-visual__item').length && JT.is_screen(540) ) { 
        if( !$('html').hasClass('mobile') ){
            $video.attr('style', '');
            return
        } else {
            visual_fullvid();
        };
    };

	// resize function
	JT.globals.fullvid_resize = function(){

        if( $video.closest('.main-visual__item').length && JT.is_screen(540) ) { return }; // rwd main video debug

		setTimeout(function(){

			$video.each(function(){
				var $iframe = $(this);
				var $container = $iframe.closest('.jt-fullvid-container');
				var ratio = $iframe.attr('data-ratio');

				var containerWidth = $container.width() + 10;
				var containerHeight = $container.height() + 10;

				var newIframeWidth = containerWidth;
				var newIframeHeight = containerWidth * ratio;

				if(newIframeHeight < containerHeight){
					newIframeHeight = containerHeight;
					newIframeWidth = containerHeight / ratio;
				}

				$iframe.css({width:newIframeWidth, height:newIframeHeight});
			});

		}, 100);

	}
	$(window).on('resize', JT.globals.fullvid_resize);

	$video.each(function(idx,item){
		var $iframe = $(this);
		var iframe_width = $iframe.width() + 10;
		var iframe_height = $iframe.height() + 10;
		var ratio = iframe_height / iframe_width;

		$iframe.attr('data-ratio' , ratio);

		var $container = $iframe.closest('.jt-fullvid-container');
		var containerWidth = $container.width() + 10;
	    var containerHeight = $container.height() + 10;

	    var newIframeWidth = containerWidth;
	    var newIframeHeight = containerWidth * ratio;

	    if(newIframeHeight < containerHeight){
	        newIframeHeight = containerHeight;
	        newIframeWidth = containerHeight / ratio;
	    }

	    $iframe.css({display: 'block',width: newIframeWidth,height: newIframeHeight,position: 'absolute',top: '50%',left: '50%',transform: 'translate(-50%,-50%)'});

	});

}



/**
 * fixed scroll top button, animate scroll top
 *
 * @version 1.0.0
 * @author STUDIO-JT (KMS)
 */
function scroll_top(){

    var $window    = $(window),
        $document  = $(document),
        $html = $('html'),
        $footer    = $('#footer'),
        $scrollBtn = $('.float-ui__top a'),
        $float     = $('.float-ui')
        scrollY = $window.scrollTop();

    if ($window.scrollTop() < window.innerHeight) {
        $float.addClass('float-ui--hide');
    } else {
        $float.removeClass('float-ui--hide');
    }

    $scrollBtn.on('click',function(e){
        e.preventDefault();
        gsap.to($window, { duration: .4, scrollTo: 0, ease: 'power3.out' });
    });

    $window.on('scroll', function(e) {
        if ($window.scrollTop() < ($document.height() - window.innerHeight - $footer.outerHeight() + 20)) {
            $float.addClass('float-ui--fix');
        } else {
            $float.removeClass('float-ui--fix');
        }

        if ($window.scrollTop() < (window.innerHeight * 0.5)) {
            $float.addClass('float-ui--hide');
        } else {
            if( $html.hasClass('mobile') ){

                if( scrollY < $window.scrollTop() ){
                    $float.addClass('float-ui--hide');
                } else {
                    $float.removeClass('float-ui--hide');
                }

                scrollY =  $window.scrollTop();
            } else {
                $float.removeClass('float-ui--hide');
            }
        }
    });

}



/**
 * 접근성 & UX 개선 (키보드 사용할때만 포커스 나오게)
 *
 * @version 1.0.0
 * @author STUDIO-JT (Nico)
 */
function focus_on_tab_only(){

    var $body = $('body');

    $body.on('mousedown', function(){

        $body.addClass('use-mouse');

    }).on('keydown', function() {

        $body.removeClass('use-mouse');

    });

}



/**
 * GNB menu ally setting
 *
 * @version 1.0.0
 * @author STUDIO-JT (sumi)
 */
function screen_nav_a11y() {

    $('.menu-container li').on('focusin', function(){
		$(this).addClass('focusin');
	}).on('focusout', function(){
		$(this).removeClass('focusin');
	});

}



/**
* JT POPUP action
*
* @version 1.0.0
* @since 2019-12-02
* @author STUDIO-JT (JDY)
* @param id : 팝업 id
* @param close : 닫기 여부, true 닫기
*/
function jt_popup( id, close = false ) {

    var openDispatch  = new Event('jt-popup-open');
    var closeDispatch = new Event('jt-popup-close');

    if( id ){
        if( close ){
            handle_close( id );
        } else {
            handle_open( id );
        }
        return;
    }

    init_close();

    $( '.jt-popup__btn' ).on( 'click', function(e){
        e.preventDefault();

        var id = $(this).attr('href');

        // 기존 button 타입 팝업 대응
        if( typeof id == 'undefined' && this.nodeName.toLowerCase() == 'button' ) {
            id = $(this).attr('data-pop-target');
        }

        if( id.indexOf('#') === 0 ){
            id = id.split('#').pop();
        }
            
        handle_open( id );
    });

    function handle_open( id ){

        var $target = $(`#${ id }`);

        if( !$target.length ) { return; }

        $target[0].dispatchEvent( openDispatch );

        gsap.set($target, {autoAlpha:0});
        gsap.to($target, {duration:.4, autoAlpha:1, ease: 'power3.out'});

        if( id === 'jt-popup--solution' ){
            if( JT.is_screen(860) ){
                var heights = [];
                var $container = $target.find('.jt-popup--mobile .jt-popup__container'),
                    $tab = $target.find('.jt-popup__solution'),
                    $contents = $target.find('.jt-popup__tab-content');

                $contents.each(function(){
                    var $content = $(this);

                    heights.push($content.height());
                });

                heights.sort(function(curr, next){
                    return (next - curr);
                });

                $contents.height(heights[0]);
                $contents.css('margin-top', $tab.height());

                gsap.fromTo($container, { autoAlpha:0, y:'100%' }, {duration:.3, autoAlpha:1, y:0 ,ease: 'power3.out', onStart: function(){
                    fixed_with_modal();
                }});
            } else {
                gsap.fromTo($container, { autoAlpha:0 }, {duration:.4, autoAlpha:1 ,ease: 'power3.out', onStart: function(){
                    fixed_with_modal();
                }});
            }
        } else {
            var $container = $target.find('.jt-popup__container');
            gsap.fromTo($container, { autoAlpha:0 }, {duration:.4, autoAlpha:1 ,ease: 'power3.out', onStart: function(){
                fixed_with_modal();
            }});
        }

    }

    function handle_close( id ){
        var $popup = $( `#${ id }` );

        if( id === 'jt-popup--solution' ){
            if( JT.is_screen(860) ){
                gsap.to( $popup, {duration:.4, autoAlpha:0, ease:'power3.out'});
                gsap.to( $popup.find('.jt-popup__container'), {duration:.4, autoAlpha:0, y:'100%', ease:'power3.out', onComplete: function(){
                    fixed_with_modal( false );
                    $popup.find('.jt-popup__tab-content').removeAttr('style');
                    $popup[0].dispatchEvent( closeDispatch );
                }});
            } else {
                gsap.to( $popup, {duration:.4, autoAlpha:0, ease:'power3.out', onComplete: function(){
                    fixed_with_modal( false );
                    $popup[0].dispatchEvent( closeDispatch );
                }});
            }
        } else {
            gsap.to( $popup, {duration:.4, autoAlpha:0, ease:'power3.out', onComplete: function(){
                fixed_with_modal( false );
                $popup[0].dispatchEvent( closeDispatch );
            }});
        }
    }

    function init_close(){
        // popup close action
        $(document).on('click', '.jt-popup__overlay', function(e){

            var id = $(this).attr('id');

            if( !$(e.target).closest('.jt-popup__container').length || !!$(e.target).closest('.jt-popup__close').length || !!$(e.target).closest('.jt-popup__action--close').length ){
                e.preventDefault();
                handle_close(id);
            }
        });
        
    }
}



// 2댑스 GNB touch event 지원
function menu_pointer_support(){

    const menus = document.querySelectorAll('.menu-container > ul > li > a');

    [].forEach.call( menus, function( item ){
        item.onclick = ( e ) => {
            e.preventDefault();
            e.stopPropagation();
        }
        item.onpointerdown = ( e ) => {

            const link   = ( e.target.tagName.toLowerCase() === 'a' ) ? e.target : e.target.parentElement;
            const url    = link.getAttribute('href');

            if( e.pointerType == 'mouse' ) {

                window.location.href = url;

            } else {
                if( !link.nextElementSibling ) {
                    window.location.href = url;
                }
            }

        };
    });

}



/* **************************************** *
 * Other Functions
 * **************************************** */

// body fixed with modal
function fixed_with_modal( open = true ){

    var $body = $('body');

    if( open ){

        scrollStorage = $(window).scrollTop();
        $body.addClass('scroll-fixed').attr('data-scrolltop' , scrollStorage);

        if( $('html').hasClass('mobile') && JT.is_screen(540) ) {
            $body.css({
                'position' : 'fixed',
                'top' : `-${scrollStorage}px`
            });
        }

    } else {
        if( $('html').hasClass('mobile') && JT.is_screen(540) ) {
            $body.removeAttr('style');
        }
        $body.removeClass('scroll-fixed');
        window.scrollTo(0 , $body.attr('data-scrolltop'));
    }
}

// vimeo video play/pause by scroll or focus
function vimeo_state_change( $slider, flag = false ){

    if( !$slider.length ) { return; }

    var swiper = $slider[0].swiper;

    if(typeof swiper !== 'undefined'){
        var $curr = $(swiper.slides[swiper.activeIndex]);
    } else {
        var $curr = $slider.find('.swiper-slide');
    }

    var $iframes = $curr.find('iframe');
    var $state = $slider.find('.swiper-state');

    if( flag ) { // flag : true 시작, false 정지
        if( !!$iframes.length ){

            JT.globals.jt_vimeo_ready(function(){
                var video = new Vimeo.Player($iframes[0]);
                video.getPaused().then(function(paused) {
                    if( paused ) {
                        if( $slider.hasClass('jt-vimeo--played') ){
                            $slider.removeClass('jt-vimeo--played');
                            video.play();
                        }
                    }
                });
            });
        }

        if( !!$state.length ){
            if( $state.hasClass('swiper-state--played') ){ // 이 클래시는 기존에 오토플레이 상태였는지를 확인한다.
                if( $state.hasClass('swiper-state--charging') ){ swiper.slideNext(); }
                $state.removeClass('swiper-state--pause').removeClass('swiper-state--played').addClass('swiper-state--play');
            }
        }
    } else {
        if( !!$iframes.length ){
            JT.globals.jt_vimeo_ready(function(){
                var video = new Vimeo.Player($iframes[0]);
                video.getPaused().then(function(paused) {
                    if( !paused ) {
                        $slider.addClass('jt-vimeo--played');
                        video.pause();
                    }
                });
            });
        }

        if( $state.hasClass('swiper-state--play') ){
            $state.removeClass('swiper-state--play').addClass('swiper-state--pause').addClass('swiper-state--played');
        }
    }
}

// INTRO
function jt_intro(){

    var loaded = sessionStorage.getItem('intro_loaded');

    var $body = $('body'),
        $intro = $('.jt-intro'),
        $title = $intro.find('.jt-intro__title-group > span'),
        $track = $intro.find('.jt-intro__logo'),
        $logo  = $intro.find('.jt-intro__logo-color');


    if( !$body.hasClass('home') ) {
        sessionStorage.setItem('intro_loaded', 'Y');
        return;
    }

    if( loaded !== 'Y' ){

        gsap.set( $track, { opacity: 1 } );

        gsap.fromTo(
            $title,
            { opacity: 0, y: 20 },
            { delay: .7, duration:.5, opacity: 1, y: 0, ease:'back.out(2)', stagger: { amount: 1 }}
        );

        gsap.fromTo(
            $logo,
            { width: '0%' },
            { delay: .5, duration: 2, width: '100%', ease: 'power3.out', onComplete: function(){
                gsap.to( $intro, { delay: 2, duration: .5, autoAlpha: 0, onComplete: function(){

                    visual_slider();

                    $body.addClass('jt-intro--loaded');
                    sessionStorage.setItem('intro_loaded', 'Y');
                }});
            }}
        );
    } else {
        $body.addClass('jt-intro--loaded');
        gsap.to( $intro, { duration: 0, autoAlpha: 0, onComplete: function(){
            visual_slider();
        }});

    }
}

// VISUAL SLIDER SETTING
function visual_slider(){

    var $visual = $('.main-visual');
    var $slider = $('.main-visual__slider');
    var $state = $visual.find('.swiper-state');

    if( !$slider.length ){ return; }

    // If only child
    if( $slider.find('.swiper-slide').length <= 1 ) {
        $slider.find('.swiper-lazy').each(function () { $(this).css('background-image', 'url(' + $(this).attr('data-background') + ')'); });
        $visual.addClass('main-visual--uninit');

        visual_transition(true);

        // Video
        if( $('.main-visual__bg--media').length == 1 ){

            visual_fullvid();

            // Video popup init
            $slider.magnificPopup({
                delegate: '.main-visual__content-btn--media',
                type: 'iframe',
                mainClass: 'mfp-fade',
                removalDelay: 160,
                preloader: false,
                fixedContentPos: false,
            });

            // 스크롤 내려가면 동영상 재생 정지 및 슬라이드 오토플레이 중지
            ScrollTrigger.create({
                trigger: $visual,
                once: false,
                onEnter: function(){
                    vimeo_state_change( $slider, true );
                },
                onEnterBack: function(){
                    vimeo_state_change( $slider, true );
                },
                onLeave: function(){
                    vimeo_state_change( $slider, false );
                },
                onLeaveBack: function(){
                    vimeo_state_change( $slider, false );
                }
            });

        }
        

        return;
    }

    var main_visual;

    function init_slider(effect) {
        if (main_visual && typeof main_visual.destroy === 'function') {
            main_visual.destroy(true, true);
        }
        
        main_visual = new Swiper($slider[0], {
            loop: true,
            slidesPerView: 'auto',
            centeredSlides: true,
            speed: 1000,
            spaceBetween: 0,
            preventInteractionOnTransition: true,
            followFinger: false,
            effect: effect,
            fadeEffect: {
                crossFade: true
            },
            navigation: {
                nextEl: '.main-visual__slider .swiper-button-next',
                prevEl: '.main-visual__slider .swiper-button-prev'
            },
            pagination: {
                el: '.main-visual__slider .swiper-pagination',
                type: "fraction",
            },
            breakpoints: {
                1500: {
                    spaceBetween: 36
                },
                1200: {
                    spaceBetween: 24
                }
            },
            on: {
                init: function () {
                    visual_transition(true);
                    visual_fullvid();
                    jt_fullvid();
                },
                slideChangeTransitionEnd : function(){
                    visual_transition(false);
                    visual_fullvid();
                    jt_fullvid();
                },
                beforeTransitionStart: function(){
                    var currentSlide = this.slides[this.activeIndex];
                    var allSlides = this.slides;
    
                    allSlides.forEach(function (slide) {
                        if (slide !== currentSlide) {
                            gsap.set(slide.querySelector('.main-visual__content-title span'), { y: 0, autoAlpha: 0 });
                            gsap.set(slide.querySelector('.main-visual__content-desc span'), { y: 0, autoAlpha: 0 });
                            gsap.set(slide.querySelector('.main-visual__content-btn'), { y: 0, autoAlpha: 0 });
                        }
                    });
                }
            }
        })
    }

    let efferctType = JT.is_screen(1200) ? 'fade' : 'slide';

    $(window).on('resize', function(){
        if ( window.innerWidth <= 1200 && efferctType !== 'slide' ) { //slide
            init_slider(efferctType);
            efferctType = 'slide';
        } else if ( window.innerWidth > 1200 && efferctType !== 'fade' ) { //fade
            init_slider(efferctType);
            efferctType = 'fade';
        }
    });

    init_slider(efferctType);

    // Toggle autoplay
    $state.on('click', function(){
        if($state.hasClass('swiper-state--play')){
            main_visual.autoplay.stop();
            $state.removeClass('swiper-state--play').addClass('swiper-state--pause');
        } else {
            main_visual.autoplay.start();
            $state.removeClass('swiper-state--pause').addClass('swiper-state--play');
        }
    });

    // Video popup init
    $slider.magnificPopup({
        delegate: '.main-visual__content-btn--media',
        type: 'iframe',
        mainClass: 'mfp-fade',
        removalDelay: 160,
        preloader: false,
        fixedContentPos: false,
    });

}

$(window).on('resize', jt_fullvid );

function visual_transition( isInit ){

    var slider = $('.main-visual__slider')[0].swiper;
    var $prev = null,
        $curr = null,
        isSingle = false;

    if( typeof slider == 'undefined' ) { // If only child
		$curr = $('.main-visual .swiper-slide');
		isSingle = true;
	} else {
		$prev = $(slider.slides[slider.previousIndex]);
	    $curr = $(slider.slides[slider.activeIndex]);
    }

    // Reset autoplay progress
    if( JT.globals.mainVisualProgress != null ) { JT.globals.mainVisualProgress.kill(); }

    // Previous item
    if( !isInit ) {

        if( !!$prev.find('iframe').length ){
            JT.globals.jt_vimeo_ready(function(){
                var $iframes = $('.main-visual').find('iframe');

                $iframes.each(function( idx, iframe ){ // 전체 비디오 정지
                    var video = new Vimeo.Player(iframe);
                    video.pause();
                });
            });
        };
	};

    // text motion
    var $currTitle = $curr.find('.main-visual__content-title span');
    var $currDesc = $curr.find('.main-visual__content-desc span');
    var $currBtn = $curr.find('.main-visual__content-btn');

    gsap.fromTo($currTitle, { y: 80, autoAlpha: 0, ease: 'power3.out', delay: 0 }, { y: 0, autoAlpha: 1, duration: 0.8, delay: 0 });
    gsap.fromTo($currDesc, { y: 80, autoAlpha: 0, ease: 'power3.out', delay: 0 }, { y: 0, autoAlpha: 1, duration: 0.8, delay: 0.3 });
    gsap.fromTo($currBtn,{ y: 50, autoAlpha: 0, ease: 'power3.out', delay: 0 }, { y: 0, autoAlpha: 1, duration: 0.8, delay: 0.6});

    // video type
	if( !!$curr.find('iframe').length ){

        JT.globals.jt_vimeo_ready(async function(){

            var $currIframe = $curr.find('iframe');
            var currVideo = new Vimeo.Player($currIframe[0]);
			var $currPoster = $currIframe.closest('.jt-fullvid-container').find('.jt-fullvid__poster-bg');

            currVideo.getDuration().then(function(duration){

                currVideo.setCurrentTime(0);
                currVideo.play();

				currVideo.on('timeupdate', function(data) {
					// Remove poster
					if(data.seconds > 0) {
						currVideo.off('timeupdate');
						if( $currPoster.is(':visible') ){
                            gsap.to($currPoster,{ duration: .3, autoAlpha: 0, onComplete: function(){ $currPoster.hide(); } });
                        }
					}
				});

				// video not working
                currVideo.on('error', function(data){
					var $bg = $currIframe.closest('.main-visual__bg');
					if( !!$$bg.length ) {
						gsap.to($bg.find('.jt-fullvid__poster-bg'), .3, {autoAlpha: 0, delay: .3, onComplete: function(){$bg.find('.jt-fullvid__poster-bg').hide();}});
					}
				});

				if( !isSingle ) { visual_progress(duration*1000); }

			});

        });

    } else {

		if( !isSingle ) { visual_progress(5000); }

	}

}


function visual_fullvid(){

    if ( !$('html').hasClass('mobile') ) { return; }

    var $video = $('iframe.jt-fullvid');
    var is_mobile = $('html').hasClass('mobile');

    // mo
    $video.each(function(){
        
        var $iframe = $(this);
        var ratio = is_mobile ? 1.77 : 0.49;

        $iframe.attr('data-ratio' , ratio);

        var $container = $iframe.closest('.jt-fullvid-container');
        var containerWidth = $container[0].getBoundingClientRect().width;
        var containerHeight = $container[0].getBoundingClientRect().height;

	    var newIframeWidth = containerWidth;
	    var newIframeHeight = containerWidth * ratio;

        if ( $('html').hasClass('mobile') ) {
            // mo
            var newIframeWidth = containerWidth;
            var newIframeHeight = containerHeight * ratio;
        }

        $iframe.css({display: 'block',width: newIframeWidth, height: newIframeHeight, position: 'absolute',top: '50%',left: '50%',transform: 'translate(-50%,-50%)'});

    });
}

function visual_progress( speed ){

    var $slider = $('.main-visual__slider'),
        $progress = $slider.find('.swiper-progress'),
        $state = $slider.find('.swiper-state');

    if( JT.globals.mainVisualProgress != null ) { JT.globals.mainVisualProgress.kill(); }

    JT.globals.mainVisualProgress = gsap.fromTo($progress, {
		width: '0%'
	}, {
		width: '100%',
		duration: parseInt(speed/1000),
		ease: 'none',
		onStart: function(){
			$state.removeClass('swiper-state--charging');
		},
		onComplete: function(){
			$state.addClass('swiper-state--charging');
            if( $state.hasClass('swiper-state--play') ){
                $slider[0].swiper.slideNext();
            }
		}
	});

}

// MAIN REVIEW SLIDER
function review_slider(){

    var $review = $('.main-quotation__review'),
        $slider = $('.main-quotation__review-list');

    if( !$slider.length ){ return; }

    var reviewSlider = new Swiper($slider[0], {
		loop: true,
		speed: 500,
		preventInteractionOnTransition: true,
		effect: 'slide',
		fadeEffect: {
			crossFade: true
		},
        spaceBetween: 68,
        navigation: {
			nextEl: $review.find('.swiper-button-next')[0],
			prevEl: $review.find('.swiper-button-prev')[0]
		},
		pagination: {
            el: $review.find('.swiper-pagination')[0],
            clickable: true,
            renderBullet: function (index, className) {
                return '<span class="' + className + '"><i class="sr-only">' + (index + 1) + '</i></span>';
            }
        }
    });

}

// Member dropdown
function member_dropdown(){

    var $button = $('.footer__member-button, .small-menu__member-btn');

    $button.on('click', function(){
        var $member = $(this).parents('[class*=__member]'),
            $bundle = $(this).siblings('[class*=__member-bundle]');

        if(!$member.hasClass('open')){
            $bundle.fadeIn(200);
            $member.addClass('open');
        }else{
            $bundle.fadeOut(200);
            $member.removeClass('open');
        }
    });

    $(document).on('click', function( event ){

        var $member = $('.footer__member, .small-menu__member'),
            $bundle = $member.find('[class*=__member-bundle]');

        var isTrue = (!$(event.target).closest($button).length && !$(event.target).closest($bundle).length);

        if( isTrue ){
            $bundle.fadeOut(200);
            $member.removeClass('open');
        }
    })

}

// Marquee setting
function jt_marquee(){

    if( !$('body').hasClass('home') ) { return; }

    var selector = '.main-partner__group',
        item = '.main-partner__item';

    // Init
    $(selector).each(function(idx){

        var $element = $(this);

        $element.addClass('jt-marquee');
        $element.find(item).wrapAll('<div class="jt-marquee__items">');

        var $elementItem = $element.find('.jt-marquee__items');
        var containerWidth = $element.width();
        var itemWidth = $elementItem.width();
		var itemLength = Math.ceil(containerWidth/itemWidth) + 1;
        var loopDuration = itemWidth/marqueeSpeed - (idx*2);

        // Lazyload support
        $elementItem.find('.jt-lazyload').each(function(){
            var $this = $(this);
            var $img = $this.find('img');
            $img.attr('src', $img.attr('data-unveil')).addClass('jt-lazyload--loaded');
            $this.addClass('jt-lazyload--loaded');
        });

        // Clone item
        for( var i=0 ; i<itemLength ; i++ ) {
            $elementItem.clone().appendTo($element);
        }

        $element.find('.jt-marquee__items').wrapAll('<div class="jt-marquee__inner">');

        var $marquee = $element.find('.jt-marquee__inner');;
        var marqueeEndpoint = null;

        if( ( idx % 2 == 0 ) ) {
            gsap.set( $marquee , {x: -itemWidth} );
            marqueeEndpoint = -itemWidth * 2;
        } else {
            gsap.set( $marquee , {x: -(itemWidth*2)} );
            marqueeEndpoint = 0;
        }

        marqueeTimeline[idx] = gsap.timeline({ repeat: -1, paused: true });
        marqueeTimeline[idx].to( $marquee, { duration: 0, x: -itemWidth, ease: 'none' });
        marqueeTimeline[idx].to( $marquee, { duration: loopDuration, x: marqueeEndpoint, ease: 'none' });

        // Hover
        if( $('html').hasClass('desktop') ) {
            $element.on({
                mouseenter: function(){
                    gsap.fromTo(marqueeTimeline[idx], { timeScale: 1 }, { duration: .3, timeScale: 0.3, ease: 'power1.out' });
                },
                mouseleave: function(){
                    gsap.fromTo(marqueeTimeline[idx], { timeScale: 0.3 }, { duration: .3, timeScale: 1, ease: 'power1.out' });
                }
            });
        }

        // Inview
        ScrollTrigger.create({
            trigger: $element,
            // markers: true,
            once: false,
            onEnter: function(){
                $element.addClass('jt-marquee--play').removeClass('jt-marquee--pause');
                marqueeTimeline[idx].play();
            },
            onEnterBack: function(){
                $element.addClass('jt-marquee--play').removeClass('jt-marquee--pause');
                marqueeTimeline[idx].play();
            },
            onLeave: function(){
                $element.addClass('jt-marquee--pause').removeClass('jt-marquee--play');
                marqueeTimeline[idx].pause();
            },
            onLeaveBack: function(){
                $element.addClass('jt-marquee--pause').removeClass('jt-marquee--play');
                marqueeTimeline[idx].pause();
            }
        });

    });

}

function jt_marquee_resize(){

    if( !$('body').hasClass('home') ) { return; }

    var selector = '.main-partner__group';

    $(selector).each(function(idx){

        var $element = $(this);
        var $elementItem = $element.find('.jt-marquee__items');
        var $marquee = $element.find('.jt-marquee__inner');
        var itemWidth = $elementItem.width();
        var loopDuration = itemWidth/marqueeSpeed - (idx*2);
        var marqueeEndpoint = null;

        // Kill animation
        if( marqueeTimeline[idx] ) marqueeTimeline[idx].kill();

        // Set loop
        if( ( idx % 2 == 0 ) ) {
            gsap.set( $marquee , {x: -itemWidth} );
            marqueeEndpoint = -itemWidth * 2;
        } else {
            gsap.set( $marquee , {x: -(itemWidth*2)} );
            marqueeEndpoint = 0;
        }

        marqueeTimeline[idx] = gsap.timeline({ repeat: -1, paused: true });
        marqueeTimeline[idx].to( $marquee, { duration: 0, x: -itemWidth, ease: 'none' });
        marqueeTimeline[idx].to( $marquee, { duration: loopDuration, x: marqueeEndpoint, ease: 'none' });

        if( $element.hasClass('jt-marquee--play') ) { marqueeTimeline[idx].play(); }

        // Hover
        $element.off().on({
            mouseenter: function(){
                gsap.fromTo(marqueeTimeline[idx], { timeScale: 1 }, { duration: .3, timeScale: 0.3, ease: 'power1.out' });
            },
            mouseleave: function(){
                gsap.fromTo(marqueeTimeline[idx], { timeScale: 0.3 }, { duration: .3, timeScale: 1, ease: 'power1.out' });
            }
        });

    });

}

// footer family site selectric handler
function family_select_change(){

	$('.footer__family select').on('change', function(){
        var url = $(this).val();

        if(url != '#'){
            if($('html').hasClass('desktop') || $('html').hasClass('ios')){
			    var open_new_window = window.open("about:blank");
                open_new_window.location.href = url;
                $('.footer__family select').prop('selectedIndex', 0).selectric('refresh');
			}else{

                if(typeof (window.open) != 'function'){
                    window.location.href = url;
                } else {
                    window.open(url);
                }

                $('.footer__family select').prop('selectedIndex', 0);
			}
        }
    });
}


// main portfolio mobile more
function portfolio_mobile_more(){
    var $more = $('.main-portfolio__more > button');

    $more.on('click', function(){
        var $section = $(this).closest('.main-portfolio'),
            $list = $section.find('.jt-portfolio__list'),
            $seven = $($list.find('.jt-portfolio__item')[6]);

        if(!$seven.length) { return; }

        $section.addClass('main-portfolio--show');

        var $img = $seven.find('.jt-lazyload').addClass('jt-lazyload--loaded').find('img');
        $img.attr('src', $img.attr('data-unveil'));

        // 파트너스 marquee 초기화
       ScrollTrigger.refresh();
    });
}


// portfolio recommend slider
function recommend_slider(){

    var $slider = $('.jt-recommend__list'),
        minLength = 3,
        paginationType = undefined,
        recommendSlider = undefined;


    if( !$slider.length ){ return; }

    var settings = {
        init: false,
        loop: true,
		speed: 1000,
		preventInteractionOnTransition: true,
		lazy: {
			loadPrevNext: true,
			loadOnTransitionStart: true
		},
		effect: 'slide',
        navigation: {
			nextEl: $slider.parent().find('.swiper-button-next').toArray(),
			prevEl: $slider.parent().find('.swiper-button-prev').toArray()
		},
        slidesPerView: 3,
        slidesPerGroup: 3,
        centerInsufficientSlides: true,
        pagination: {
            el: $slider.find('.swiper-pagination')[0],
            type: 'fraction',
            formatFractionCurrent: function (number) {
				return ('0' + number).slice(-2);
			},
			formatFractionTotal: function (number) {
				return ('0' + number).slice(-2);
			},
            renderFraction: function (currentClass, totalClass) {
                return '<span lang="en" class="' + currentClass + '"></span>' +
                '<span class="swiper-pagination--slug"></span>' +
                '<span lang="en" class="' + totalClass + '"></span>';
            }
        },
        breakpoints: {
            0: {
                slidesPerView: 1,
                slidesPerGroup: 1,
            },
            541: {
                slidesPerView: 2,
                slidesPerGroup: 2,
            },
            1024: {
                slidesPerView: 3,
                slidesPerGroup: 3,
                // centeredSlides: true, // swiper issues 2942
                pagination : {
                    el: $slider.find('.swiper-pagination')[0],
                    type: 'bullets',
                    clickable: true,
                    renderBullet: function (index, className) {
                        return '<span class="' + className + '"><i class="sr-only">' + (index + 1) + '</i></span>';
                    }
                },
            }
        },
        on: {
            init: function( swiper ){

                // 슬라이드 한번에 로딩
                var $slides = $(swiper.slides);

                $slides.find('.jt-lazyload').each(function(){
                    var $this = $(this),
                        $img = $this.find('img');

                    $img.attr('src', $img.attr('data-unveil'));
                    $this.addClass('jt-lazyload--loaded');
                });
            }
        }
    }

    var recommendResize = function(){

        if( JT.is_screen(540) ){
            minLength = 1;
        } else if( JT.is_screen(860) ){
            minLength = 2;
        }

        // If only child
        if( $slider.find('.swiper-slide').length <= minLength ) {

            $slider.addClass('jt-recommend--uninit');
            $slider.find('.swiper-lazy').each(function () { $(this).css('background-image', 'url(' + $(this).attr('data-background') + ')'); });

            var $img = $slider.find('.jt-lazyload').addClass('jt-lazyload--loaded').find('img');
            $img.attr('src', $img.attr('data-unveil'));

            return;
        }

		if( JT.is_screen(1023) ) {
			if( paginationType != 'bullets') {
				if( recommendSlider != undefined ) { recommendSlider.destroy(); }
				recommendSlider = new Swiper($slider[0], settings);
				recommendSlider.init();
				paginationType = 'bullets';
			}
		} else {
			if( paginationType != 'fraction') {
				if( recommendSlider != undefined ) { recommendSlider.destroy(); }
				recommendSlider = new Swiper($slider[0], settings);
				recommendSlider.init();
				paginationType = 'fraction';
			}
		}
	}

    recommendResize();
    $(window).on('resize', recommendResize);

}

// search filter sticky setting
function search_filter_sticky(){

	var $container = $('.jt-portfolio__list, .jt-partner__list, .jt-news__list, .jt-parts__list'),
        $nav = $('.jt-filter__nav'),
        $sticky = $('.jt-filter--sticky'),
        $btn = $('.jt-sticky__category-btn > a'),
        $accordion = $('.jt-sticky__accordion');

    var classname = 'jt-filter--fixed';


    if( !$container.length ) { return; }

	// sticky
	ScrollTrigger.matchMedia({
		"(min-width: 541px)": function(){
			ScrollTrigger.create({
				trigger: $container,
				// markers: true,
				start: "top 0%",
				end: "bottom 0%",
				onEnter: function(){
					$nav.addClass(classname);
                    gsap.to( $sticky, {duration: .4, autoAlpha: 1, ease: 'power3.out' } );
				},
				onEnterBack: function(){
					$nav.addClass(classname);
                    gsap.to( $sticky, {duration: .4, autoAlpha: 1, ease: 'power3.out' } );
				},
				onLeave: function(){
					$nav.removeClass(classname);
                    gsap.to( $sticky, {duration: .4, autoAlpha: 0, ease: 'power3.out' } );
				},
				onLeaveBack: function(){
					$nav.removeClass(classname);
                    gsap.to( $sticky, {duration: .4, autoAlpha: 0, ease: 'power3.out' } );
				}
			});

		}
	});

    $btn.on('click', function(e){
        e.preventDefault();
        e.stopPropagation();

        if( !$sticky.hasClass('jt-sticky--open') ){
            $sticky.addClass('jt-sticky--open');
            $accordion.stop().slideDown(300);
        } else {
            $sticky.removeClass('jt-sticky--open');
            $accordion.stop().slideUp(300);
        }
    })


	$(window).on("orientationchange", function(){
		setTimeout(function(){
			ScrollTrigger.refresh();
		},100)
	} );
}

// search filter sticky by header minimize
function sticky_by_minimize( flag = true ){

    var $header = $('#header'),
        $nav = $('.jt-filter__nav');

    if( flag ){
        gsap.to( $nav, {duration: .4, y: 0, ease: 'power3.out' });
    } else {
        gsap.to( $nav, {duration: .4, y: $header.outerHeight(), ease: 'power3.out' });
    }
}

// partner category hover marquee motion
function partner_category_marquee(){
    var $items = $('.jt-partner__item');

    if( $('html').hasClass('mobile') ){ return; }

    $items.each(function(idx, item){

        var $item = $(item),
            $category = $item.find('.jt-partner__item-category'),
            $list = $item.find('.jt-partner__item-category-list');

        var x = $list.width()-$category.width();

        if( x > 0 ){
            $category.addClass('jt-partner__item-category--over');
        }

        $item.on('mouseenter', function(){
            if( x > 0 ){
                gsap.killTweensOf($list);
                gsap.fromTo( $list, { x: 0 }, { duration: x*0.025, x: -x, ease: 'none', onComplete: function(){
                    $category.addClass('jt-partner__item-category--end');
                } } );

                $category.addClass('jt-partner__item-category--run');
            }
        });

        $item.on('mouseleave', function(){
            if( x > 0 ){
                gsap.killTweensOf($list);
                gsap.to( $list, { duration: 0, x: 0, ease: 'none', onComplete: function(){
                    $category.removeClass('jt-partner__item-category--run');
                    $category.removeClass('jt-partner__item-category--end');
                } } );
            }
        });

    });
}

// carousel slider - portfolio view page
function carousel_slider(){

    var $slider = $('.jt-carousel__slider'),
        imgHeights = [],
        paginationType = undefined,
        carouselSlider = undefined;

    if( !$slider.length ){ return; }

    $slider.find('.swiper-slide img').each(function( idx ){
        imgHeights.push(this.naturalHeight);
    });

    imgHeights.sort(function( prev, next ){
        return (prev - next);
    });

    if( imgHeights[0] < 699 ){
        $slider.find('.jt-carousel__slider-item').addClass('jt-carousel--low');
    }

    // If only child
	if( $slider.find('.swiper-slide').length <= 1 ) {
        $slider.addClass('jt-carousel--uninit');

        vimeo_embed_popup();

        return;
	}

    var settings = {
        init: false,
		loop: true,
		speed: 1000,
		effect: 'slide',
        slidesPerView: 'auto',
        centeredSlides: true,
        navigation: {
			nextEl: $slider.find('.swiper-button-next').toArray(),
			prevEl: $slider.find('.swiper-button-prev').toArray()
		},
        pagination: {
            el: $slider.find('.swiper-pagination')[0],
            type: 'fraction',
            formatFractionCurrent: function (number) {
				return ('0' + number).slice(-2);
			},
			formatFractionTotal: function (number) {
				return ('0' + number).slice(-2);
			},
            renderFraction: function (currentClass, totalClass) {
                return '<span lang="en" class="' + currentClass + '"></span>' +
                '<span class="swiper-pagination--slug"></span>' +
                '<span lang="en" class="' + totalClass + '"></span>';
            }
        },
        breakpoints: {
            1024: {
                pagination: {
                    el: $slider.find('.swiper-pagination')[0],
                    clickable: true,
                    type: 'bullets',
                    renderBullet: function (index, className) {
                        return '<span class="' + className + '"><i class="sr-only">' + (index + 1) + '</i></span>';
                    }
                }
            }
        },
        on: {
            init: function(){
                vimeo_embed_popup();
            }
        }
    }

    var carouselResize = function(){
		if( JT.is_screen(1023) ) {
			if( paginationType != 'bullets') {
				if( carouselSlider != undefined ) { carouselSlider.destroy(); }
				carouselSlider = new Swiper($slider[0], settings);
				carouselSlider.init();
				paginationType = 'bullets';
			}
		} else {
			if( paginationType != 'fraction') {
				if( carouselSlider != undefined ) { carouselSlider.destroy(); }
				carouselSlider = new Swiper($slider[0], settings);
				carouselSlider.init();
				paginationType = 'fraction';
			}
		}
	}

    $(window).on('load', carouselResize);
    $(window).on('resize', carouselResize);
}


function subscript_sticky(){
    var $banner = $('.jt-subscript'),
        $sticky = $('.jt-subscript__sticky'),
        $float = $('.float-ui');

    if( !!$banner.langth ){
        return;
    }

    if( !$sticky.hasClass('jt-subscript--hide') ){
        var stickyHeight = $sticky.height();
        gsap.to( $float, { duration: .3, y: -stickyHeight } );
    }

    ScrollTrigger.create({
        trigger: $banner,
        // markers: true,
        start: "top bottom",
        end: "bottom 0%",
        onEnter: function(){
            gsap.to($sticky, { duration: .3, y: $sticky.outerHeight(), ease: 'power3.easeOut', onStart: function(){
                $sticky.addClass('jt-subscript--hide');
                gsap.to( $float, { duration: .3, y: 0, ease: 'power3.easeOut' } );
            }});
        },
        onLeaveBack: function(){
            $sticky.removeClass('jt-subscript--hide');
            gsap.to($sticky, { duration: .3, y: 0, ease: 'power3.easeOut', onStart: function(){
                var stickyHeight = $sticky.height();
                gsap.to( $float, { duration: .3, y: -stickyHeight, ease: 'power3.easeOut' } );
            }});

        }
    })
}


function jt_agreement_accordion(){
    var $control = $('.jt-agreement__control');

    $control.on('click', function(e){
        e.preventDefault();

        var $accordion = $(this).parents('.jt-agreement__title').next('.jt-agreement__content');

        if( $(this).hasClass('jt-agreement--active') ){
            $(this).removeClass('jt-agreement--active');
            $accordion.slideUp();
        } else {
            $(this).addClass('jt-agreement--active');
            $accordion.slideDown();
        }
    })
}


// file upload ui
function jt_file_upload(){


    var $files = $('.jt-form__field--file');

    var CustomFile = function( file ){

        var $file  = $( file ),
            $input = $file.find('.jt-file-upload__hidden'),
            $list  = $file.find('.jt-file-upload__list'),
            $item  = $file.find('.jt-file-upload__item');

        var uploaded = true;

        if( !$input.length ) { return; }

        var store = new DataTransfer();

        $input.on('change', function(){

            if( !uploaded ) { return }; // ipad에서 change 두번 발생 이슈

            uploaded = false;

            var files = $input[0].files,
                extensions = [ 'jpg', 'jpeg', 'gif', 'png', 'svg', 'zip', 'pdf', 'ppt', 'pptx', 'doc', 'docx', 'xls', 'xlsx', 'hwp', 'hwpx', 'stp', '7z', '7Z', 'heif' ,'heic' ];

            // max files length check
            if( ($list.children().length + files.length) > 10 ){
                alert('첨부파일은 최대 10개 까지 등록이 가능합니다. 개수를 확인해 주세요.');
                $input[0].files = store.files;
                uploaded = true;
                return;
            }

            // 하나라도 통과하지 못하면 중지
            var Break = new Error('Break');
            try {
                Array.from( files ).forEach(function( file ){

                    var filesize = ( file.size / 1024 / 1024 ),
                        fileext = file.name.split('.').pop();

                    if( filesize > 10 ){
                        alert('최대 10MB까지 첨부가능합니다.');
                        $input[0].files = store.files;
                        uploaded = true;
                        throw Break;
                    }

                    if( !extensions.includes( fileext.toLowerCase() ) ){
                        alert('지원하지 않는 확장자입니다. 아래 첨부가능한 확장자로 업로드해 주시기 바랍니다.');
                        $input[0].files = store.files;
                        uploaded = true;
                        throw Break;
                    }

                });

                if( !uploaded ){
                    create_file_items( files );
                }
            } catch (e) {
                if( e != Break ){
                    throw Break;
                }
            }

        });

        $item.on('click', function(){
            delete_file_items(this);
        });

        function create_file_items( files ){

            Array.from( files ).forEach(function( file, idx ){
                var filename = file.name,
                    arrName = filename.split('.'),
                    ext = arrName.pop(),
                    realName = arrName.join('.');
    
                var button = `<button type="button" class="jt-file-upload__item">
                                <span lang="en">${ (realName.length > 12) ? (realName.substring(0, 12)+'....'+ext) : filename }</span>
                                <i class="jt-guide--icon">
                                    <svg width="12" height="11" viewBox="0 0 12 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M9.57129 2L2.50022 9.07107" stroke="#aaa" stroke-width="2"/>
                                        <path d="M2.5 2L9.57107 9.07107" stroke="#aaa" stroke-width="2"/>
                                    </svg>
                                </i>
                            </button>`;
    
                var $button = $(button);
    
                $button.data('file', file);
                
                $list.append( $button );
    
                store.items.add( file );
    
                if(!!$list.children().length){
                    $list.removeClass('jt-file--empty');
                }
    
                $button.on('click', function(){
                    delete_file_items(this);
                });
            });
    
            $input[0].files = store.files;
    
            uploaded = true;
        }
    
        function delete_file_items( item ){
            if ($(item).data('file') instanceof File) {
                var target = ($(item).data('file')),
                    dt = new DataTransfer();
    
                Array.from( store.files ).filter(function( file ){
                    return file != target;
                }).forEach(function( file ){
                    dt.items.add( file );
                });
                store.items.clear();
                Array.from( dt.files ).forEach(function( file ){
                    store.items.add( file );
                });
    
                $input[0].files = store.files;
    
            } else if ($(item).data('file')) {
                $(item).closest('form').append('<input type="hidden" name="del_file[]" value="' + $(item).data('file') + '" />');
            }
    
            $(item).remove();
    
            if(!$list.children().length){
                $list.addClass('jt-file--empty');
            }
        }
    };

    $files.each(function( idx, file ){
        return CustomFile( file );
    });
}

// vh setting
function dynamic_vh_setting(){
    var vh = (window.innerHeight * 0.01);
    var orgWidth = window.innerWidth;

    document.documentElement.style.setProperty('--vh', `${vh}px`);

    $(window).on('resize', function(){
        var resizeWidth = window.innerWidth;

        if( orgWidth !== resizeWidth ){
            vh = (window.innerHeight * 0.01);
            document.documentElement.style.setProperty('--vh', `${vh}px`);
        }

    })
}

// mobile footer sitemap
function footer_sitemap_accordion(){
    var $dropdown = $('.footer__sitemap-list > li > button');

    if( JT.is_screen(540) ){
        $dropdown.on('click', function(e){
            e.preventDefault();

            var $this = $(this),
                $list = $this.siblings('.footer__sitemap-sublist').find('> ul');

            if( !!$list.length ){
                if( $this.hasClass('footer__sitemap--active') ){
                    $this.removeClass('footer__sitemap--active');
                    $list.stop().slideUp();
                } else {
                    $this.addClass('footer__sitemap--active');
                    $list.stop().slideDown();
                }
            }
        })
    }
}

// main popup control
function main_popup(){
    var $overlay = $('.jt-main-popup__overlay');

    if( !$overlay.length ){ return; }

    if( $('body').hasClass('home') && $.cookie('jt_today_close') !== 'Y' ){
        gsap.set( $overlay, { autoAlpha: 1, onComplete: function(){
            fixed_with_modal();
        }});
    }

    $('.jt-main-popup__btn, .jt-main-popup__overlay').on('click', function( event ){
        var $this = $(this),
            isClose = ($(event.target).hasClass('jt-main-popup__overlay') || !!$(event.target).closest('.jt-main-popup__btn').length);

        if( isClose ) {
            gsap.to( $overlay, { duration: .3, autoAlpha: 0, ease: 'power0.inOut', onComplete: function(){
                fixed_with_modal( false );

                if($this.hasClass('jt-main-popup--today')){
                    $.cookie('jt_today_close', 'Y', { expires:1, path: '/' });
                }
            }});
        }


    });
}

// radio check lock/unlock
function additional_radio(){
    var $label = $('.consult-additional__answer-item label');

    $label.on('click', function( event ){
        event.preventDefault();

        var $radio = !!$(this).find('input[type=radio]').length ? $(this).find('input[type=radio]') : $(this).siblings('input[type=radio]');

        if( !!$radio.length ){

            var isChecked = $radio[0].checked,
                isEtc = $radio[0].value === '기타';

            var $etc = $radio.parents('.consult-additional__answer-list').siblings('.consult-additional__answer-etc'),
                $etcRequired = $etc.find('.jt-form--full'),
                $etcField = $etc.find('.jt-form__field-wrap');

            if( isChecked ){
                $radio.prop('checked', false);
            } else {
                $radio.prop('checked', true);
            }

            if( isEtc ){
                if( isChecked ){
                    $etc.stop().slideUp();
                    gsap.to($etcField, { duration: .3, autoAlpha: 0, onComplete: function(){ $etcRequired.removeClass('jt-form--required'); } });
                } else {
                    $etc.slideDown();
                    gsap.fromTo($etcField, { autoAlpha: 0 }, { delay: 0, duration: .3, autoAlpha: 1, onStart: function(){ $etcRequired.addClass('jt-form--required'); } });
                }
            } else {
                $etc.stop().slideUp();
                gsap.to($etcField, { duration: .3, autoAlpha: 0, onComplete: function(){ $etcRequired.removeClass('jt-form--required'); } });
            }

        }

    });
}

// mobile search popup
function mobile_search_popup(){
    var $body = $('body'),
        $item = $('.jt-filter__mobile-item'),
        $overlay = $('.jt-filter__mobile-overlay'),
        $popup = $overlay.find('.jt-filter__popup'),
        $close = $popup.find('.jt-filter--close'),
        $clear = $popup.find('.jt-filter--clear'),
        $labels = $popup.find('.jt-filter__bundle-item');

    $item.on('click', function(e){
        e.preventDefault();

        if( !$body.hasClass('mobile-seach--open') ){
            $body.addClass('mobile-seach--open');
            $overlay.show();
            gsap.fromTo($overlay, { autoAlpha: 0 }, { duration: .4, autoAlpha: 1, ease: 'power3.out' });
            gsap.fromTo($popup, { autoAlpha: 0, y: '100%' }, { duration: .4, autoAlpha: 1, y: 0, ease: 'power3.out', onComplete: function(){
                fixed_with_modal();
            } });
        }
    });

    $overlay.on('click', function(e){
        mobile_search_close(e.target);
    });

    $close.on('click', function(e){
        e.preventDefault();
        mobile_search_close(e.target);
    });

    $clear.on('click', function(e){
        e.preventDefault();
        clear_filter();
    });

    $labels.on('click', function( e ){
        var $entire = $(this).siblings('.jt-filter--entire').find('input[type=radio]');
        var $radio = $(this).find('input[type=radio]');
        var isChecked = $radio[0].checked;

        if( !!$entire.length ){
            e.preventDefault();
        
            if( isChecked ){
                $entire.prop('checked', true);
            } else {
                $radio.prop('checked', true);
            }
        }

    });

    function mobile_search_close( element ){

        if(!!$(element).closest('.jt-filter__popup').length && !$(element).closest('.jt-filter--close').length) { return; }

        if( $body.hasClass('mobile-seach--open') ){
            $body.removeClass('mobile-seach--open');
            gsap.to($overlay, { duration: .4, autoAlpha: 0, ease: 'power3.out' });
            gsap.to($popup, { duration: .4, autoAlpha: 0, y: '100%', ease: 'power3.out', onComplete: function(){
                $overlay.hide();
                fixed_with_modal( false );

                $popup.find('.jt-filter--default > input[type=radio]').prop('checked', true);

                if( !$popup.find('input[type=checkbox]').parent('label').hasClass('jt-filter--default') ){
                    $popup.find('.jt-filter__checkbox input[type=checkbox]').prop('checked', false);
                }
            }});
        }
    }

    function clear_filter(){
        $popup.find('.jt-filter__bundle').each(function(){
            $(this).find('.jt-filter__bundle-item').first().find('input').prop('checked', true);
        });
        $popup.find('.jt-filter__checkbox input[type=checkbox]').prop('checked', false);
    }
}

// mobile solution tab in popup
function mobile_solution_tab(){

    var $tabList = $('.jt-popup__tab-list'),
        $tabs = $('.jt-popup__tab-item button');

    $tabs.on('click', function(e){
        e.preventDefault();

        var $this = $(this);

        var index = $(this).parent().data('index'),
            tabWidth = $tabList.width(),
            tabOffset = $this.offset(),
            moveX = ((tabOffset.left+($this.width()/2)) - (tabWidth/2));

        var $contents = $('.jt-popup__tab-content'),
            $active = $('.jt-popup__tab-content[data-index='+index+']');

        $tabList.animate({ scrollLeft : ($tabList.scrollLeft() + moveX) }, 200);

        $tabs.parent().removeClass('jt-popup__tab--active');
        $this.parent().addClass('jt-popup__tab--active');

        $contents.removeClass('jt-popup__tab--active');
        $active.addClass('jt-popup__tab--active');

    })
}

// free width vimeo iframe popup
function vimeo_embed_popup(){

    if( !$('.jt-embed-video--popup').length ){ return; }

    $('.jt-embed-video--popup > a').on('click', function(e){
        e.preventDefault();

        var $this = $(this),
            $popup = $('.jt-embed-video__popup--overlay'),
            $container = $popup.find('.jt-embed-video__popup-container'),
            $iframe = $('<iframe src="" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen title=""></iframe>'),
            jsIframe = $iframe[0];

        var embed_url =  $this.attr('href');

        $iframe.attr('src', embed_url);
        $('.jt-embed-video__popup-iframe').append($iframe);

        $('.jt-embed-video__overlay').addClass('jt-embed-video--loading');

        jsIframe.onload = function(){
            if($iframe.attr('src') !== ''){
                JT.globals.jt_vimeo_ready(function(){
                    var video = new Vimeo.Player(jsIframe),
                        video_width = 0,
                        video_height = 0,
                        video_ratio = 1;

                    Promise.all([
                        video.getVideoWidth().then(function( width ){
                            return width;
                        }),
                        video.getVideoHeight().then(function( height ){
                            return height;
                        })
                    ]).then(function( res ){
                        video_width = res[0];
                        video_height = res[1];
                        video_ratio = (video_height / video_width);

                        if( video_height > video_width ) {
                            $container.addClass('jt-embed-video--vertical');
                        }

                        $iframe.parent().css('padding-top', (video_ratio * 100)+'%');
                        $iframe.attr('data-ratio', video_ratio);

                        if( $iframe.height() > (window.innerHeight  - 140) ){
                            $container.css('width', ((window.innerHeight - 140) / video_ratio) );
                        }

                        gsap.fromTo($popup, { autoAlpha: 0 }, { duration: .4, autoAlpha: 1, ease: 'power3.out', onComplete: function(){
                            fixed_with_modal();

                            $('.jt-embed-video__overlay').removeClass('jt-embed-video--loading');

                            video.getPaused().then(function(paused) {
                                if( paused ) {
                                    video.play();
                                }
                            });
                        }});
                    });
                });
            }
        }

        $('.jt-embed-video__popup--overlay, .jt-embed-video__popup-close').on('click', function( e ){

            if( !$(e.target).siblings('.jt-embed-video__popup-container').length ){

                gsap.to($popup, { duration: .4, autoAlpha: 0, ease: 'power3.out', onComplete: function(){

                    JT.globals.jt_vimeo_ready(function(){
                        var video = new Vimeo.Player(jsIframe);

                        video.getPaused().then(function(paused) {
                            if( !paused ) {
                                video.pause();
                            }
                        }).then(function(){
                            $container.removeClass('.jt-embed-video--vertical').removeAttr('style');
                            $('.jt-embed-video__popup-iframe').removeAttr('style').empty();

                            fixed_with_modal( false );
                        });
                    });
                }});

            }
        });
    });

    $(window).on('resize', function(){
        var $popup = $('.jt-embed-video__popup--overlay'),
            $container = $popup.find('.jt-embed-video__popup-container'),
            $iframe = $container.find('iframe')
            video_ratio = $iframe.attr('data-ratio');

        $container.removeAttr('style');

        if( $iframe.height() > (window.innerHeight  - 140) ){
            $container.css('width', ((window.innerHeight - 140) / video_ratio) );
        }

    });
}

// DISPLAY가 필요한 순간, 스크롤 오토플레이
function main_scroll_display(){
    var $display = $('.main-media__content'),
        isAuto = true;

    if( !$display.length ) { return; }

    ScrollTrigger.create({
        trigger: $display,
        // markers: true,
        once: false,
        onEnter: function(){
            display_state_change( true );
        },
        onEnterBack: function(){
            display_state_change( true );
        },
        onLeave: function(){
            display_state_change( false );
        },
        onLeaveBack: function(){
            display_state_change( false );
        }
    });

    function display_state_change( flag = false ){

        var $iframe = $display.find('iframe'),
            $poster = $display.find('.jt-embed-video__poster');

        JT.globals.jt_vimeo_ready(function(){

            var video = new Vimeo.Player($iframe[0]);

            video.getPaused().then(function( paused ) {
                if( !flag ){ // 스크롤 아웃시
                    if( paused ){ // 정지 상태라면 수동으로 정지했다는 의미
                        isAuto = false;
                    } else { // 재생중이라면 수동으로 정지하지 않았으므로 자동정지
                        isAuto = true;
                        video.pause();
                    }
                } else { // 스크롤 진입시
                    if( paused && isAuto ){ // 정지상태이고 자동정지된 상태
                        gsap.set($iframe, { autoAlpha: 1 });
                        gsap.to($poster, { autoAlpha: 0, duration: .6, onStart: function(){
                            video.play(); // 다시 재생
                        }});
                    } else {
                        // 아니라면 아무것도 하지않아도됨
                    }
                }
            });
        });
    }

}

// 검색 카테고리 변경, 검색어 제거 등
function handle_search(){
    $('#search_category').change(function(e) {
        $('#inp-category').val($("#search_category").val());
        $('#search_form').submit();
    });

    $('.btn_seacrh').click(function(e) {
        $('#inp-searchInput').val($("#searchInput").val());
        $('#search_form').submit();
    });

    $('#searchInput').keypress(function(e) {
        if (e.which == 13) {
            $('#inp-searchInput').val($(this).val());
            $('#search_form').submit();
        }
    });

    $('.btn_remove,.remove').click(function(e) {
        e.preventDefault();
        var value = $(this).data('target');
        $('#' + value).prop('checked', false);
        $('#search_form').submit();
    });

    // [201] 검색 이벤트 처리
    $('#frm_search').on('change', 'input:checkbox[name], select[name]', function () {
        $(this).closest('form').trigger('submit');
    });

    $('#frm_search').on('click', '.jt-sort__btn', function () {
        $(this).closest('form').find('[name="sort"]').val($(this).data('value'));
        $(this).closest('form').trigger('submit');
    });

    $('#frm_search').on('click', 'a[data-type][data-id]', function (e) {
        e.preventDefault();

        $(this).closest('form').find('[name="' + $(this).data('type') + '"]').val($(this).data('id'));
        $(this).closest('form').trigger('submit');

        return false;
    });

    $('#frm_search').on('input change', 'input:text[data-type="search"]', function () {
        $(this).closest('form').find('[name="search"]').val($(this).val());
    });
}



function service_intro_scroll(){

    var $bg = $('.service-intro__bg');
    var $content = $('.service-intro__content');

    // bg fixed
    if( !!$bg.length ){
        ScrollTrigger.create({
            trigger: '.service-intro',
            start: "top top",
            end: "bottom bottom",
            onEnter: function(){
                $bg.addClass('service-intro__bg--fixed');
            },
            onEnterBack: function(){
                $bg.removeClass('service-intro__bg--fixed-end');
                $bg.addClass('service-intro__bg--fixed');
            },
            onLeave: function(){
                $bg.removeClass('service-intro__bg--fixed');
                $bg.addClass('service-intro__bg--fixed-end');
            },
            onLeaveBack: function(){
                $bg.removeClass('service-intro__bg--fixed');
            }
        })
    }
    
    // content fixed and apear motion
    if( !!$content.length ){
        ScrollTrigger.create({
            trigger: '.service-intro',
            pin: $content,
            start: "top top",
            end: "bottom bottom",
        })

        // text apear
        gsap.fromTo('.service-intro__typo',{
            autoAlpha: 0,
            y: '25rem',
            rotation: 0.1,
        },{
            duration: .7,
            autoAlpha: 1,
            y: 0,
            rotation: 0,
            stagger: .7,
            force3d: true,
            scrollTrigger: {
                trigger: '.service-intro',
                start: "top top",
                end: "bottom bottom",
                scrub: true,
            }

        })
    }

}



function service_intro_video(){

    var $visual_bg = $('.service-intro__bg');

    /*
	var $video = $visual_bg.find('iframe');

    if( !!$video.length ){
        JT.globals.jt_vimeo_ready(function(){
            var video = new Vimeo.Player($video[0]);
            var $poster = $video.closest('.jt-fullvid-container').find('.jt-fullvid__poster-bg');
            
            video.getDuration().then(function(duration){
                
                video.setCurrentTime(0);
                video.play();
                
                video.on('timeupdate', function(data) {
					
                    if(data.seconds > 0) {
                        video.off('timeupdate');

                        if( $poster.is(':visible') ){
                            gsap.to($poster, .2, {autoAlpha: 0,onComplete: function() {$poster.hide();}});
                        }
                    }

                });

            });
        });
	}
    */

    var $video = $visual_bg.find('.service-intro__media');
    var video = $video.find('video')[0];
    var $poster = $video.find('.service-intro__poster');

    if( video ){

        if( $('html').hasClass('chrome') ){

            var promise = video.play();

            if( promise !== undefined ) {
                promise.then(function() {
                    if(video.readyState !== 4){
                        video.addEventListener('canplaythrough', service_intro_video_canplay, false);
                        video.addEventListener('load', service_intro_video_canplay, false);
                    } else {
                        gsap.to($poster, { duration: .2, autoAlpha: 0, onComplete: function () { $poster.hide(); } });
                    }
                }).catch(function(error) {
                    console.warn( error );
                });
            }

        } else {

            video.play();

            if(video.readyState !== 4){
                video.addEventListener('canplaythrough', service_intro_video_canplay, false);
                video.addEventListener('load', service_intro_video_canplay, false);
            } else {
                gsap.to($poster, { duration: .2, autoAlpha: 0, onComplete: function () { $poster.hide(); } });
            }

        }

        function service_intro_video_canplay(){
            video.removeEventListener('canplaythrough', service_intro_video_canplay, false);
            video.removeEventListener('load', service_intro_video_canplay, false);

            gsap.to($poster, { duration: .2, autoAlpha: 0, onComplete: function () { $poster.hide(); } });
            video.play();
        }

    }

}



// Vimeo Inview Setting
function jt_vimeo_inview(){

	$('.jt-autoplay-inview').each(function(){

		var $video = $(this).find('iframe');
		var vid = new Vimeo.Player($video[0]);
		var $poster = $video.next().find('.jt-fullvid__poster-bg');
		var $trigger_target = $video;

		if(vid){
			// timeupdate
			vid.on('timeupdate', function(data) {
				if(data.seconds > 0) {
					// off timeupdate
					vid.off('timeupdate');

					// pause
					if( !$video.closest('.jt-autoplay-inview').hasClass('jt-autoplay-inview--play') ) {

					    vid.pause();
                        
					} else {

                        if( $poster.is(':visible') ) {

                            vid.pause();
                            vid.setCurrentTime(0);

                            gsap.to($poster, {
                                duration: .2,
                                autoAlpha: 0,
                                delay: .05,
                                onStart: function(){
                                    setTimeout(function(){
                                        vid.play();
                                    }, 50);
                                },
                                onComplete: function () {
                                    $poster.hide();
                                }
                            });

                        }

                    }
				}
			});

			// check trigger target
			if( $video.closest('.jt-autoplay-inview').attr('data-inview-target') != undefined ) {
				$trigger_target = $( $video.closest('.jt-autoplay-inview').attr('data-inview-target') );
			}

			// create scroll trigger
			ScrollTrigger.create({
				trigger: $trigger_target,
				once: false,
				onEnter: function(){
					$video.closest('.jt-autoplay-inview').removeClass('jt-autoplay-inview--paused').addClass('jt-autoplay-inview--play');
					vid.play();
				},
				onEnterBack: function(){
					$video.closest('.jt-autoplay-inview').removeClass('jt-autoplay-inview--paused').addClass('jt-autoplay-inview--play');
					vid.play();
				},
				onLeave: function(){
					$video.closest('.jt-autoplay-inview').removeClass('jt-autoplay-inview--play').addClass('jt-autoplay-inview--paused');
					vid.getPaused().then(function(paused) {
						if( !paused ) { vid.pause(); }
					});
				},
				onLeaveBack: function(){
					$video.closest('.jt-autoplay-inview').removeClass('jt-autoplay-inview--play').addClass('jt-autoplay-inview--paused');
					vid.getPaused().then(function(paused) {
						if( !paused ) { vid.pause(); }
					});
				}
			});
		}
	});

}



function service_process_motion(){

	var $list = $('.service-process__step-list');
	var $items = $('.service-process__step-list-item');

	if(!!$list.length) {

        var startOffset = ( JT.is_screen(1023) ) ? "top 90%" : "top 70%";

		ScrollTrigger.create({
			trigger: $list,
			start: startOffset,
			onEnter: function(){
				$items.addClass('animate');
			}
		});
	}
}



function member_tab(){

    var $tabList = $('.jt-member-tab')
    var $tabs = $('.jt-member-tab ul > li a');

    if (!$tabList.length) return;

    $tabs.on('click', function(e){

        e.preventDefault();

        var $this = $(this);
        var target = $this.attr('href');

        $this.parent('li').addClass('jt-member-tab--active')
        $this.parent('li').siblings('li').removeClass('jt-member-tab--active');

        $(target).addClass('jt-member-tab__content--active')
        $(target).siblings('.jt-member-tab__content').removeClass('jt-member-tab__content--active');
    });
}



// 파트너 회사소개서 다운로드 조회수 카운트
function partner_attachment_download(){
    if( !$('html').hasClass('safari') ){
        var $download = $('.partner-content__attachment a[data-download]');
    
        $download.on('click', function( e ){
            e.preventDefault();
    
            var $this = $(this);
            var href = $this.attr('href'),
                seq = $(this).data('seq'),
                data = {
                seq : seq,
            };
    
            JT_HELPER.sender.post(
                '/collab/partner/proc/proc_download',
                data,
                function ( res ) {
                    alert( res.msg );
                    
                    if( res.code == true ){
                        // Success
                        var a = document.createElement('a');

                        a.href = href;
                        a.target = '_blank';
                        a.download = $this.data('download') || '';
        
                        document.body.appendChild(a);
                        a.click();
                        document.body.removeChild(a);
                    }
                },
                function ( err ) {
                    // Error
                    alert( err.msg );
                }
            );
    
            return false;
        });
    }
}



// 견적문의 유입경로 제거 이벤트
function consult_funnel_remove(){
    $('#clear_portfolio, #clear_partner').on('click', function () {
        var $this = $(this);
        var $form = $('.jt-form');
        var funnel = ( $this.attr('id') === 'clear_partner' ? 'partner' : 'portfolio' );

        if( !!$form.length ){
            $this.closest('div.wrapper').remove();
            $form.find('[name="'+ funnel +'"]').remove();
    
            var searchParams = new URLSearchParams(location.search);
            if (searchParams.has( funnel )) {
                searchParams.delete( funnel );
            }
    
            history.pushState(null, null, '/collab/consult/consult_form' + (searchParams.toString() ? '?' + searchParams.toString() : ''));
        }

        return false;
    });
}



// 설치사례/D 이야기 추천영역 토글
function recommend_toggle(){
    var $recommend = $('.jt-recommend'),
        $toggle = $('.jt-recommend__toggle')
        $frame = $('.jt-recommend__frame');

    if( !!$recommend.length && !!$toggle.length && !!$frame.length ){

        if( !$recommend.hasClass('jt-recommend--open') ){
            gsap.set( $frame, { autoAlpha: 0 } );
        }

        $toggle.on('click', function( e ){
            e.preventDefault();

            if( $recommend.hasClass('jt-recommend--open') ){
                gsap.to( $frame, { duration: .7, height: 0, autoAlpha: 0, ease: 'power3.out', onStart: function(){
                    $recommend.removeClass('jt-recommend--open');
                } } );
            } else {
                gsap.to( $frame, { duration: .7, height: 'auto', autoAlpha: 1, ease: 'power3.out', onStart: function(){
                    $recommend.addClass('jt-recommend--open');
                } } );
            }

        });
    }
}



// 기업 검색 팝업
function company_search_popup(){
    var $button = $('.jt-company__open'),
        $popup   = $('#jt-popup__company');

    $button.on('click', function(){
        JT.globals.popup('jt-popup__company');

        // reset
        $popup.find('[type=text]').val('');
        $popup.find('[type=search]').val('');
        $popup.find('[type=checkbox]').prop('checked', false);
        $popup.find('[name=jt-company--type][value=1]').prop('checked', true);
        $popup.find('.jt-company__body').empty();
        $popup.find('.jt-company__self input[type=checkbox]').prop('checked', false);
        $popup.find('.jt-company__self-data').hide();
        $popup.find('.jt-nicescroll__content').scrollTop(0);
        $popup.find('.jt-form__explain').hide();
    });

    $( document ).on('change', '#jt-popup__company [name=jt-company--type]', function(){
        if($(this).val() == 1){
            $popup.find('[for=jt-company--kwd]').text('상호/법인명');
            $popup.find('#jt-company--kwd').attr('placeholder', '상호/법인명을 입력해 주세요.');
        }else{
            $popup.find('[for=jt-company--kwd]').text('사업자주소');
            $popup.find('#jt-company--kwd').attr('placeholder', '사업자주소를 입력해 주세요.');
        }
    });

    $( document ).on('keyup', '#jt-popup__company [name=jt-company--kwd]', function( event ){
        if( event.keyCode === 13 ) {
            search_get_list();
        }
    });

    $( document ).on('click', '#jt-popup__company .jt-company__search', function(){
        search_get_list();
    });

    $( document ).on('change', '#jt-popup__company .jt-company__self input[type=checkbox]', function( event ){
        handle_change( event.currentTarget );
    });

    $( document ).on('click', '#jt-popup__company .jt-popup__action', function () {
        var $name          = $popup.find('#jt-company--korentrnm'),
            $companyNumber = $popup.find('#jt-company--bizno'),
            $ceo           = $popup.find('#jt-company--korreprnm'),
            $industry      = $popup.find('#jt-company--korIdscdnm'),
            $foundation    = $popup.find('#jt-company--foundation'),
            $tel           = $popup.find('#jt-company--tel');

        if( $('.jt-company__self [type=checkbox]').prop('checked') ){
            var fields   = [ $name, $companyNumber, $ceo, $industry, $foundation, $tel ],
                hasError = false;

            for( var $field of fields ){

                if( !!$field.length && !!$field.closest('.jt-form--required').length ){

                    var $explain = $field.siblings('.jt-form__explain');

                    if( $field.val() === '' ){

                        if( $field.is('#jt-company--bizno') ){
                            $explain.text( $field.attr('placeholder') );
                        }

                        $explain.show();

                        if( !hasError ){

                            var scrollY = ( $popup.find('.jt-nicescroll__content').scrollTop() + $field.closest('.jt-form__data').position().top );
                            $popup.find('.jt-nicescroll__content').animate({ scrollTop : scrollY }, 300);

                            $field[0].focus();
                        }

                        hasError = true;

                    } else if( $field.is('#jt-company--bizno') ){
                        
                        if( !corp_number_validation( $field.val() ) ){

                            $explain.text('유효한 사업자등록번호가 아닙니다.');
                            $explain.show();

                            if( !hasError ){

                                var scrollY = ( $popup.find('.jt-nicescroll__content').scrollTop() + $field.closest('.jt-form__data').position().top );
                                $popup.find('.jt-nicescroll__content').animate({ scrollTop : scrollY }, 300);

                                $field[0].focus();

                            }

                            hasError = true;
                        } else {
                            $explain.hide();
                        }

                    } else {

                        $explain.hide();

                    }
                }
            }

            if( hasError ){ return false; }

            append_field('#field__company', $name.val());
            append_field('#field__number', $companyNumber.val());
            append_field('#field__ceo', $ceo.val());
            append_field('#field__industry', $industry.val());
            append_field('#field__foundation', $foundation.val());
            append_field('#field__company-tel', $tel.val());
        }

        JT.globals.popup('jt-popup__company', true);
    });

    $( document ).on('click', '#jt-popup__company [data-kiscode]', function(){
        var kiscode = this.dataset.kiscode;

        $.ajax({
            url: '/nice_biz/get_biz_all',
            data: {
                kiscode: kiscode
            },
            dataType: 'json',
            type: 'post',
            success: function (data) {
                var partnerCondition = false;

                if( $('#jt-popup__company').hasClass('jt-popup__company--partner') ){
                    partnerCondition = ( data.tel == '' || data.etbDate =='' );
                }

                if( data.korentrnm == '' || data.bizno == '' || data.korreprnm == '' || data.korIdscdnm == '' || partnerCondition ){
                    if(confirm('검색하신 기업 정보중 하나 이상의 데이터가 없습니다.\n직접입력으로 추가 정보를 입력하시겠습니까?')){
                        $popup.find('#jt-company--korentrnm').val( data.korentrnm );
                        $popup.find('#jt-company--bizno').val( data.bizno );
                        $popup.find('#jt-company--korreprnm').val( data.korreprnm );
                        $popup.find('#jt-company--korIdscdnm').val( data.korIdscdnm );
                        $popup.find('#jt-company--foundation').val( data.etbDate );
                        $popup.find('#jt-company--tel').val( data.tel );
                        $popup.find('.jt-company__self input[type=checkbox]').prop('checked', true);

                        handle_change( $popup.find('.jt-company__self input[type=checkbox]')[0] );
                    }
                } else {

                    append_field('#field__company', data.korentrnm);
                    append_field('#field__number', data.bizno);
                    append_field('#field__ceo', data.korreprnm);
                    append_field('#field__industry', data.korIdscdnm);
                    append_field('#field__foundation', data.etbDate);
                    append_field('#field__company-tel', data.tel);
                    append_field('#field__address', data.koraddr); // 파트너 입점문의 주소
                    append_field('.jt-company__number', data.bizno); // 파트너 입점문의 사업자등록번호

                    JT.globals.popup('jt-popup__company', true);
                }

            },
            error: function( err ){
                console.log(err);
            }
        });
    });

    function append_field( id, value ){
        var $field = $( id );

        if( !$field.length ) { return; }

        if ( $field.prop('tagName') === 'INPUT' ){
            $field.val( value );
        } else {
            $field.text( value );
        }
    }

    function search_get_list(){
        var kwd  = $popup.find('[name=jt-company--kwd]').val(),
            type = parseInt( $popup.find('[name=jt-company--type]:checked').val() );

        if( type === 2 ){
            if(!corp_number_validation( kwd )){
                alert('유효한 사업자등록번호가 아닙니다.');
                return false;
            } else {
                kwd = kwd.replace(/-/gi, '');
            }
        }

        $.ajax({
            url : '/nice_biz/get_biz',
            data : {
                kwd: kwd,
                type: type
            },
            dataType : 'json',
            type : 'post',
            success: function ( data ) {
                var html = '';

                if( ( data.length < 1 ) || ( data[0] == null ) ){
                    html = '<li class="jt-company--nothing"><span class="jt-typo--09">검색된 상호/법인명이 없습니다.<br>아래 ‘직접 입력하기’를 사용하여 정보를 입력해 주세요.</span></li>';
                } else {
                    $.each(data, function (index, item) {
                        if ( type == 1 ) {
                            html += '<li data-kiscode="' + item.kiscode + '">\n' +
                                '<span class="jt-typo-en--09">' + item.name + '</span>\n' +
                                '<span class="jt-typo-en--09">' + item.owner + '</span>\n' +
                                '<span class="jt-typo-en--09">' + item.business + '</span>\n' +
                                '<span class="jt-typo-en--09">' + item.address + '</span>\n' +
                                '</li>';
                        } else {
                            html += '<li data-kiscode="'+item.kiscode+'">\n' +
                                '<span class="jt-typo-en--09">' + item.korentrnm + '</span>\n' +
                                '<span class="jt-typo-en--09">' + item.korreprnm + '</span>\n' +
                                '<span class="jt-typo-en--09">' + item.bizno + '</span>\n' +
                                '<span class="jt-typo-en--09">' + item.koraddr + '</span>\n' +
                                '</li>';
                        }
                    });
                }
                $('.jt-company__body').html( html );
                
                var scrollY = ( $popup.find('.jt-nicescroll__content').scrollTop() + $popup.find('.jt-company--scroll').position().top );

                $popup.find('.jt-nicescroll__content').animate({ scrollTop : scrollY }, 300);
            }
        });
    }

    function handle_change( input ){
        if( $( input ).is(':checked') ) {
            $popup.find('.jt-company__self-data').show();
            setTimeout(function(){
                var scrollY = ( $popup.find('.jt-nicescroll__content').scrollTop() + $popup.find('.jt-company__self-data').position().top );
                $popup.find('.jt-nicescroll__content').animate({ scrollTop : scrollY }, 300);
                $popup.find('.jt-company__self-data').find('input').get(0).focus();
            }, 10);
        } else {
            $popup.find('.jt-company__self-data').slideUp( 300 );
        }
    }

    // 사업자등록번호 유효성 : collab.js
    function corp_number_validation( number ){
        var numberMap = number.replace(/-/gi, '').split('').map(function (d){
            return parseInt(d, 10);
        });
    
        if( numberMap.length === 10 ){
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
}



function partner_inquiry_motion(){

	var $wrap  = $('.partner-inquiry__service'),
        $title = $('.partner-inquiry__service > h2'),
        $item  = $('.partner-inquiry__service-item'),
        $btn   = $('.partner-inquiry__btns');

    ScrollTrigger.create({
        trigger: $wrap,
        start: 'top 90%',
        once: true,
        onEnter: function(){
            gsap.fromTo( $title, { autoAlpha: 0, y: 20 }, { autoAlpha: 1, y: 1, duration: .7, ease: 'power3.easeOut' } );
            gsap.fromTo( $item, { autoAlpha: 0, y: 20 }, { delay: .4, autoAlpha: 1, y: 0, duration: .7, stagger: .3, ease: 'power3.easeOut' } );
            gsap.fromTo( $btn, { autoAlpha: 0, y: 20 }, { delay: 1.4, autoAlpha: 1, y: 0, duration: .7, stagger: .3, ease: 'power3.easeOut' } );
        }
    });
}



function jt_datepicker(){

    if($('html').hasClass('mobile')) return;

    $('.jt-datepicker').each(function(){
        var $this = $(this);

        $this.datepicker();
    });

    // trigger custom callback
    $(function() {
        $.datepicker._updateDatepicker_original = $.datepicker._updateDatepicker;

        $.datepicker._updateDatepicker = function(inst) {
            $.datepicker._updateDatepicker_original(inst);

            var afterShow = this._get(inst, 'afterShow');

            if ( afterShow ){
                afterShow.apply((inst.input ? inst.input[0] : null));
            }
        }
    });

    // jQuery DatePicker Default Setting ( KOR )
    jQuery.datepicker.setDefaults( {
        dateFormat          : 'yy-mm-dd',
        prevText            : '이전 달',
        nextText            : '다음 달',
        monthNames          : [ '1월', '2월', '3월', '4월', '5월', '6월', '7월', '8월', '9월', '10월', '11월', '12월' ],
        monthNamesShort     : [ '1월', '2월', '3월', '4월', '5월', '6월', '7월', '8월', '9월', '10월', '11월', '12월' ],
        dayNames            : [ '일', '월', '화', '수', '목', '금', '토' ],
        dayNamesShort       : [ '일', '월', '화', '수', '목', '금', '토' ],
        dayNamesMin         : [ '일', '월', '화', '수', '목', '금', '토' ],
        showMonthAfterYear  : true,
        yearSuffix          : '년',
        yearRange           : '1920:2050',
        changeYear          : true,
        beforeShow          : function( input ){
            var $input = $( input );

            $input.parent().append( $('#ui-datepicker-div') );
        },
        afterShow           : function (){
            JT.globals.selectric( 'select.ui-datepicker-year' );
        }
    } );

    if(!$('html').hasClass('mobile')){
        $('.jt-datepicker').prop( 'readonly', true ).attr('type', 'text');
    }

}



// 파트너스 연락처, 이메일 팝업 및 클릭 카운트
function single_partenr_copy(){
    var $button  = $('.partner-content__corp-tel, .partner-content__corp-email');
    var $popup   = $('#jt-popup__partner-copy');
    var isSubmit = false; 

    $button.on('click', function(e){
        if( !$('html').hasClass('mobile') ){
            e.preventDefault();
        }

        var $this   = $(this);
        var copy    = $this.data('copy');
        var tooltip = $this.data('tooltip');

        $popup.find('.jt-copy__data').text(copy);
        $popup.find('.jt-copy').attr('href', copy).attr('data-tooltip', tooltip);

        if( !$this.hasClass('partner-content__corp-email') ){

            if( !$('html').hasClass('mobile') ){
                JT.globals.popup('jt-popup__partner-copy');
            }

        } else {
            if( !isSubmit ){
                isSubmit = true;
    
                var data = {
                    member:  $(this).data('member'),
                    partner: $(this).data('partner')
                };
    
                JT_HELPER.sender.post(
                    '/collab/partner/proc/proc_mail_count',
                    data,
                    function ( res ) {
                        // Success
                        if( res.code === true ){
                            if( !$('html').hasClass('mobile') ){
                                JT.globals.popup('jt-popup__partner-copy');
                            }
                            isSubmit = false;
                        }
                    },
                    function ( err ) {
                        // Error
                        alert( err.msg );
                        isSubmit = false;
                    }
                );
            }
        }
    });
}



// OTP 로그인
function jt_login_init(){

    var submit     = false;
    var sended     = false;
    var otpPhone   = '';
    var otpEmail   = '';
    var partnerSeq = '';
    var sendUrl    = '';
    var sendText   = '';
    var sendData   = {};
    var loginCount = 0;

    var otpTimePlay;
    var otpTimeout;

    var $form    = $('.article.login #jt-account-form');
    var $captcha = $('#grecaptcha');
    var $popup   = $('#jt-popup__otp');

    if( ( $.cookie('email') !== '' ) && ( $.cookie('email') !== undefined ) ){
        $('[name=save-email]', $form).prop('checked', true);
        $('[name=email]', $form).val( $.cookie('email') );
    }

    if( Number( $.cookie('login_cnt') || 0 ) >= 5 ) {
        $captcha.show();
    }

    $popup.on('jt-popup-close', function(){
        $popup.empty();
        submit = false;
    });

    $popup.on('change', '.jt-otp__selector input', function(){
        var $this = $(this);

        if( sended ) return;
        sended = true;

        otpPhone = $this.closest('.jt-form__data').find('[name=otp-phone]').val();
        otpEmail = $this.closest('.jt-form__data').find('[name=otp-email]').val();
        sendText = '휴대폰으로';
        sendUrl  = '/sms/curl_send';
        sendData.phone = otpPhone;

        if( $this.hasClass('jt-otp__type--email') ){
            sendText = '이메일로';
            sendUrl  = '/collab/member/proc/proc_otp_email';
            sendData.email = otpEmail;
        } else {
            delete sendData.email;
        }

        send_otp();
    });

    $popup.on('input', '.jt-otp__code input', function( e ){
        var $this = $(this);
        $this.val( e.target.value );

        var values = Array.from( $('.jt-otp__code input', $popup) ).map(function( input ){ return input.value || '#'; });
        var number = values.join('');

        $('[name=certify]', $popup).val( number );

        if( $this.val() && !!$this.closest('label').next().length ){
            $this.closest('label').next().find('input').focus();
        }

    });

    $popup.on('click', '.jt-otp__code--request', function(){

        if( sended ) return;
        sended = true;
        
        send_otp( true );
    });

    $form.on('submit', function(){
        if( submit ) { return false; }
        submit = true;

        var email = this.email.value;
        var pass  = this.password.value;
        var token = '';

        if( Number( $.cookie('login_cnt') || 0 ) >= 5 ) {
            token = $('#token', $form).val();

            if( ( token === '' ) || ( token === null ) ){
                alert('로봇인증을 해주세요.');
                submit = false;
                return false;
            }
        }

        loginCount = ( Number( $.cookie('login_cnt') || 0 ) + 1 );

        $.cookie('login_cnt', loginCount, { expires: 1 });
        
        JT_HELPER.sender.post(
            '/collab/member/proc/proc_login',
            { email: email, pass: pass, token: token },
            function ( result ) {
                if( result.code ){
                    $.removeCookie('login_cnt');
                    
                    if( result.otp ){
                        partnerSeq = result.pseq;
                        get_otp( result.pseq, result.otp_type );
                    } else {
                        login_action();
                    }
                } else {
                    grecaptcha.reset( $captcha );

                    $('#token', $form).val('');

                    if( Number( $.cookie('login_cnt') || 0 ) >= 5 ) {
                        $captcha.show();
                    }

                    alert( result.msg );
                    submit = false;

                    return false;
                }
            },
            function () {
                submit = false;
            }
        );

        return false;
    });

    $('.jt-form--action button[type="submit"]', $form).prop('disabled', false);

    function login_action(){

        if( $('[name=save-email]', $form).is(':checked') ){
            var $email = $('[name=email]', $form).val();
            
            setCookie('email', $email, ( 30 * 60 * 1000 ));
        } else {
            setCookie('email', '', ( 30 * 60 * 1000 ));
        }

        var consultParams = new URL( location.href ).searchParams;
        var consultUrl    = consultParams.get('q');

        if( consultUrl ) {
            location.href = `/collab/member/connect_consult_view?q=${ consultUrl }`;
        } else {
            location.href = '/';
        }
    }

    function otp_timer(){
        clearInterval( otpTimePlay );
        clearTimeout( otpTimeout );

        var $timer = $('.jt-otp__timer', $popup);
        var time   = 180000;
        var min    = 3;
        var sec    = 60;

        $timer.text(`${ String( min ).padStart(2, 0) }:00`);

        otpTimePlay = setInterval(function(){
            time = ( time - 1000 );
            min  = ( time / ( 60 * 1000 ) );

            if( sec > 0 ){
                sec = ( sec - 1 );
                $timer.text(`${ String( Math.floor( min ) ).padStart(2, 0) }:${ String( sec ).padStart(2, 0) }`);
            }

            if( sec === 0 ){
                sec = 60;
                $timer.text(`${ String( Math.floor( min ) ).padStart(2, 0) }:00`);
            }
        }, 1000);

        otpTimeout = setTimeout(function(){
            clearInterval( otpTimePlay );
            JT.globals.popup('jt-popup__otp', true);
            submit = false;
        }, 180000);
    }

    function send_otp( request ){
        $('.jt-otp__loading', $popup).addClass('jt-otp--active');
        $('.jt-otp__code input', $popup).prop('readonly', true);

        JT_HELPER.sender.post(
            sendUrl,
            sendData,
            function ( data ) {
                if( data.code ){
                    if( request ){
                        alert('OTP 인증 코드를 재발송하였습니다.');
                    } else {
                        $('.jt-otp__type--output', $popup).text( sendText );
                        $('.jt-otp__selector', $popup).removeClass('jt-otp--active');
                        $('.jt-otp__field', $popup).addClass('jt-otp--active');
                    }
                    $('.jt-otp__loading', $popup).removeClass('jt-otp--active');
                    $('.jt-otp__code input', $popup).prop('readonly', false).eq(0).focus();
                    sended = false;

                    otp_timer();
                } else {
                    alert( data.msg || 'sms 문자서비스에 오류가 발생하였습니다. 관리자에게 문의해 주세요.' );
                    $('.jt-otp__loading', $popup).removeClass('jt-otp--active');
                    $('.jt-otp__selector', $popup).addClass('jt-otp--active');
                    $('.jt-otp__code input', $popup).prop('readonly', false);
                    sended = false;
                }
            },
            function ( err ) {
                // Error
                alert( err.msg || 'sms 문자서비스에 오류가 발생하였습니다. 관리자에게 문의해 주세요.' );
                $('.jt-otp__loading', $popup).removeClass('jt-otp--active');
                $('.jt-otp__selector', $popup).addClass('jt-otp--active');
                $('.jt-otp__code input', $popup).prop('readonly', false);
                sended = false;
            }
        );
    }

    function get_otp( seq, type ){
        $.ajax({
            url: '/collab/member/proc/get_otp_pop',
            dataType: 'html',
            type: 'post',
            async : false,
            data: {
                pseq: seq,
                otp_type: type,
            },
            success: function ( result ) {
                $('#jt-popup__otp').html( result );

                $popup = $('#jt-popup__otp');

                var observer = new MutationObserver(function( mutations ){
                    mutations.forEach(function( mutation ){
                        var value = mutation.target.value;
                        var numbers = value.substring(0, 4).split('');

                        Array.from( $('.jt-otp__code input', $popup) ).map(function( input, idx ){
                            if( numbers[idx] !== '#' && numbers[idx] !== undefined ){
                                input.value = numbers[idx];
                            }
                        });

                        if( !numbers.includes('#') && numbers.length === 4 ){
                            JT_HELPER.sender.post(
                                '/collab/quotation_request/proc/phone_check',
                                { phone: otpPhone, number: numbers.join('') },
                                function( result ){
                                    if( result.code ) {
                                        otp_login( numbers.join('') );
                                    } else {
                                        alert( result.msg );
                                        $('[name=certify]', $popup).val('');
                                        $('.jt-otp__code input', $popup).val('').eq(0).focus();
                                    }
                                }
                            );
                        }
                    });
                });

                observer.observe( $('[name=certify]', $popup)[0], { attributeOldValue: true } );

                JT.globals.popup('jt-popup__otp');

                if( $('.jt-otp--active', $popup).hasClass('jt-otp__field') ){

                    otpPhone = $('[name=otp-phone]', $popup).val();
                    otpEmail = $('[name=otp-email]', $popup).val();
                    sendText = '휴대폰으로';
                    sendUrl  = '/sms/curl_send';
                    sendData.phone = otpPhone;
            
                    if( $('[name="otp"]', $popup).hasClass('jt-otp__type--email') ){
                        sendText = '이메일로';
                        sendUrl  = '/collab/member/proc/proc_otp_email';
                        sendData.email = otpEmail;
                    } else {
                        delete sendData.email;
                    }

                    send_otp();
                } else {
                    document.activeElement.blur();
                }
            },
            error: function ( err ) {
                console.log( err );
                submit = false;
            }
        });
    }

    function otp_login( certifyCode ){
        JT_HELPER.sender.post(
            '/collab/member/proc/proc_login_otp',
            { p_num: partnerSeq, phone: otpPhone, phone_check_num: certifyCode },
            function ( result ) {
                if( result.code ){
                    login_action();
                } else {
                    alert( result.msg );
                    $('[name=certify]', $popup).val('');
                    $('.jt-otp__code input', $popup).val('').eq(0).focus();
                }
            }
        );
    }
}



})(jQuery);
