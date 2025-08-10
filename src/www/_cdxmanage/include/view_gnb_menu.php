<style type="text/css">
.nav-active{line-height:12px;}
ul.nav-main li i{font-size:1.4rem;}
ul.nav-main li span{font-size:1.2rem;}
</style>
<aside id="sidebar-left" class="sidebar-left">
				
    <div class="sidebar-header" >
        <div class="sidebar-title" style="color:#abb4be;">
        MENU
        </div>
        <div class="sidebar-toggle hidden-xs" data-toggle-class="sidebar-left-collapsed" data-target="html" data-fire-event="sidebar-left-toggle">
            <i class="fa fa-bars" aria-label="Toggle sidebar"></i>
        </div>
    </div>

    <div class="nano ">
        <div class="nano-content">
            <nav id="menu" class="nav-main" role="navigation">
				
                <ul class="nav nav-main">
					
					
					<li style="background:#000;color:#fff;">
						<p style="padding-left:10px;font-size:12px;">컨텐츠 </p>
					</li>
                    <li class="nav-active">
                        <a href="/cdxmanage/main.php">
                            📊️
                            <span>대시보드</span>
                        </a>
                    </li>
				    <?foreach ($config['site'] as $key => $val){?>
                        <?if(($val[0] & $_SESSION['admin_info']['mm_auth_num']) || $_SESSION['admin_info']['mm_auth_num']=='Y'){?>
                            <li class="nav-active">
                                <a href="<?=$val[2]?>">
                                    <?=$val[3]?>️
                                    <span><?=$val[1]?></span>
                                </a>
                            </li>
                        <?}?>
                    <?}?>
					<!--
					<li>
						 <a href="/cdxmanage/poll_response?page=1">🚫<span> 설문 응답 관리</span></a>
					</li>
					-->
					
        <script>
            // Maintain Scroll Position
            if (typeof localStorage !== 'undefined') {
                if (localStorage.getItem('sidebar-left-position') !== null) {
                    var initialPosition = localStorage.getItem('sidebar-left-position'),
                        sidebarLeft = document.querySelector('#sidebar-left .nano-content');
                    
                    sidebarLeft.scrollTop = initialPosition;
                }
            }

        </script>
        
        </div>
    </div>


</aside>

