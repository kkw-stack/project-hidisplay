<?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/header.php'; ?>
<?php
if (!admin_auth_check($config['site_auth']['main_resource'], $_SESSION['admin_info']['mm_auth_num'], $_SESSION['admin_info']['mm_id'])) {
    page_back('접근 권한이 없습니다.');
    exit;
}

$query = "select * from tbl_main_faq limit 1 ";
$main_faq = _MQ($query);

$query = "select * from tbl_faq where status = 'Y' and tf_show ='Y' order by regdate desc ";
$faq_list = _MQ_assoc($query);

$query = "select * from tbl_main_portfolio limit 1 ";
$main_portfolio = _MQ($query);

$query = "select * from tbl_main_event limit 1 ";
$main_event = _MQ($query);

$query = "select * from tbl_main_news limit 1 ";
$main_news = _MQ($query);


$query = "select tpf.* , tp.tp_name  from tbl_portfolio tpf 
join tbl_partner tp on tpf.tp_partner_seq = tp.tp_seq
join tbl_member as tm on tp.tp_seq=tm.tm_refPartner 
where tpf.status = 'Y' and tp.status = 'Y' and tm_isDel ='FALSE'
order by tp_name asc ";
$portfolio_list = _MQ_assoc($query);

$query = "INSERT INTO tbl_manage_log SET
				ml_mm_seq=?,
				ml_act_Type='메인 조회',
				ml_act_ip=?,
				ml_act_date=now()";
@$ps = pdo_query($db, $query, array($admin_idx, $my_ip));

$query ="select * from tbl_news
where tn_show = 'Y' 
and status = 'Y'  
order by regdate desc ";
$list_news = _MQ_assoc($query);




?>
<style>
    th {
        background: #eee;
    }

    .itext {
        font-size: 14px;
        line-height: 1.42857143;
        color: #555;
        background-color: #fff;
        background-image: none;
        border: 1px solid #ccc;
        height: 34px;
        padding: 6px 12px;
        font-size: 14px;
        line-height: 1.42857143;
        border-radius: 4px;
    }

    input {
        border: 1px solid #E5E7E9;
        border-radius: 6px;
        height: 40px;
        padding: 2px;
        outline: none;
    }

    input[type=radio] {
        vertical-align: middle;
    }

    label {
        vertical-align: sub;
    }

    .fa-warning {
        color: #ff9900;
    }

    .img-wrap {
        height: 150px;
        width: 150px;
        display: inline-block;
        margin: 30px 0;
        padding: 14px;
    }

    .img-wrap img {
        height: 100%;
        width: 100%;
    }

    .img-wrap button {
        margin-top: 10px;
    }
</style>
<!-- end: sidebar -->

<section class="body">

    <!-- start: header -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/view_header.php'; ?>
    <!-- end: header -->

    <div class="inner-wrapper">
        <!-- start: sidebar -->
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/view_gnb_menu.php'; ?>
        <!-- end: sidebar -->

        <section role="main" class="content-body">
            <header class="page-header">
                <h2>메인 관리 > 메인 리소스 관리</h2>
            </header>

            <div class="row ">
                <section class="panel col-sm-12">
                    <div class="panel-body">
                        <h1>메인 설치사례 노출</h1>
                        <form id="form_portfolio">
                            <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed ">
                                <input type="hidden" name="seq" value="<?= $main_portfolio['tmp_seq'] ?>">
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">NO. 1</th>
                                    <td class="col-sm-2" style="text-align: left !important;">
                                        <select name="tmp_tpseq1">
                                            <option value="0">설치사례 선택</option>
                                            <? foreach ($portfolio_list as $key => $val) { ?>
                                                <option
                                                    <? if ($main_portfolio['tmp_tpseq1'] == $val['tp_seq']){ ?>selected<? } ?>
                                                    value="<?= $val['tp_seq'] ?>">[<?= $val['tp_name'] ?>
                                                    ] <?= iconv_substr($val['tp_title'], 0, 40) ?></option>
                                            <? } ?>
                                        </select>
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">NO. 2</th>
                                    <td class="col-sm-2" style="text-align: left !important;">
                                        <select name="tmp_tpseq2">
                                            <option value="0">설치사례 선택</option>
                                            <? foreach ($portfolio_list as $key => $val) { ?>
                                                <option
                                                    <? if ($main_portfolio['tmp_tpseq2'] == $val['tp_seq']){ ?>selected<? } ?>
                                                    value="<?= $val['tp_seq'] ?>">[<?= $val['tp_name'] ?>
                                                    ] <?= iconv_substr($val['tp_title'], 0, 40) ?></option>
                                            <? } ?>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">NO. 3</th>
                                    <td class="col-sm-2" style="text-align: left !important;">
                                        <select name="tmp_tpseq3">
                                            <option value="0">설치사례 선택</option>
                                            <? foreach ($portfolio_list as $key => $val) { ?>
                                                <option
                                                    <? if ($main_portfolio['tmp_tpseq3'] == $val['tp_seq']){ ?>selected<? } ?>
                                                    value="<?= $val['tp_seq'] ?>">[<?= $val['tp_name'] ?>
                                                    ] <?= iconv_substr($val['tp_title'], 0, 40) ?></option>
                                            <? } ?>
                                        </select>
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">NO. 4</th>
                                    <td class="col-sm-2" style="text-align: left !important;">
                                        <select name="tmp_tpseq4">
                                            <option value="0">설치사례 선택</option>
                                            <? foreach ($portfolio_list as $key => $val) { ?>
                                                <option
                                                    <? if ($main_portfolio['tmp_tpseq4'] == $val['tp_seq']){ ?>selected<? } ?>
                                                    value="<?= $val['tp_seq'] ?>">[<?= $val['tp_name'] ?>
                                                    ] <?= iconv_substr($val['tp_title'], 0, 40) ?></option>
                                            <? } ?>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">NO. 5</th>
                                    <td class="col-sm-2" style="text-align: left !important;">
                                        <select name="tmp_tpseq5">
                                            <option value="0">설치사례 선택</option>
                                            <? foreach ($portfolio_list as $key => $val) { ?>
                                                <option
                                                    <? if ($main_portfolio['tmp_tpseq5'] == $val['tp_seq']){ ?>selected<? } ?>
                                                    value="<?= $val['tp_seq'] ?>">[<?= $val['tp_name'] ?>
                                                    ] <?= iconv_substr($val['tp_title'], 0, 40) ?></option>
                                            <? } ?>
                                        </select>
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">NO. 6</th>
                                    <td class="col-sm-2" style="text-align: left !important;">
                                        <select name="tmp_tpseq6">
                                            <option value="0">설치사례 선택</option>
                                            <? foreach ($portfolio_list as $key => $val) { ?>
                                                <option
                                                    <? if ($main_portfolio['tmp_tpseq6'] == $val['tp_seq']){ ?>selected<? } ?>
                                                    value="<?= $val['tp_seq'] ?>">[<?= $val['tp_name'] ?>
                                                    ] <?= iconv_substr($val['tp_title'], 0, 40) ?></option>
                                            <? } ?>
                                        </select>
                                    </td>
                                </tr>

                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">NO. 7</th>
                                    <td class="col-sm-2" style="text-align: left !important;">
                                        <select name="tmp_tpseq7">
                                            <option value="0">설치사례 선택</option>
                                            <? foreach ($portfolio_list as $key => $val) { ?>
                                                <option
                                                    <? if ($main_portfolio['tmp_tpseq7'] == $val['tp_seq']){ ?>selected<? } ?>
                                                    value="<?= $val['tp_seq'] ?>">[<?= $val['tp_name'] ?>
                                                    ] <?= iconv_substr($val['tp_title'], 0, 40) ?></option>
                                            <? } ?>
                                        </select>
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">NO. 8</th>
                                    <td class="col-sm-2" style="text-align: left !important;">
                                        <select name="tmp_tpseq8">
                                            <option value="0">설치사례 선택</option>
                                            <? foreach ($portfolio_list as $key => $val) { ?>
                                                <option
                                                    <? if ($main_portfolio['tmp_tpseq8'] == $val['tp_seq']){ ?>selected<? } ?>
                                                    value="<?= $val['tp_seq'] ?>">[<?= $val['tp_name'] ?>
                                                    ] <?= iconv_substr($val['tp_title'], 0, 40) ?></option>
                                            <? } ?>
                                        </select>
                                    </td>
                                </tr>

                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">NO. 9</th>
                                    <td class="col-sm-2" style="text-align: left !important;">
                                        <select name="tmp_tpseq9">
                                            <option value="0">설치사례 선택</option>
                                            <? foreach ($portfolio_list as $key => $val) { ?>
                                                <option
                                                    <? if ($main_portfolio['tmp_tpseq9'] == $val['tp_seq']){ ?>selected<? } ?>
                                                    value="<?= $val['tp_seq'] ?>">[<?= $val['tp_name'] ?>
                                                    ] <?= iconv_substr($val['tp_title'], 0, 40) ?></option>
                                            <? } ?>
                                        </select>
                                    </td>
                                </tr>
                            </table>
                        </form>
                        <div class="col-sm-12 col-md-12">
                            <div class="center" style="margin-top:20px;">
                                <button class="btn btn-primary" id="btn_save_portfolio"><i class="fas fa fa-save"></i>
                                    저장하기
                                </button>
                            </div>
                        </div>

                        <h1>메인 이벤트 노출</h1>
                        <form id="form_event">
                            <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed ">
                                <input type="hidden" name="seq" value="<?= $main_event['tme_seq'] ?>">
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">노출여부</th>
                                    <td class="col-sm-5" style="text-align: left !important;">
                                        <span class="radio-box">
                                            <input type="radio" name="tme_show" id="tme_show1" value="Y"
                                                   <? if ($main_event['tme_show'] == "Y" || $main_event['tme_show'] == ''){ ?>checked<? } ?>>
                                            <label for="tme_show1"><em></em>노출</label>
                                            <input type="radio" name="tme_show" id="tme_show2" value="N"
                                                   <? if ($main_event['tme_show'] == "N"){ ?>checked<? } ?>>
                                            <label for="tme_show2"><em></em>숨김</label>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">플로팅 이미지</th>
                                    <td class="col-sm-5"  style="text-align: left !important;">

                                        <?if(!empty($main_event['tme_circle_image'])){?>
                                            <p style="padding:10px;">
                                                <img src="<?=$main_event['tme_circle_image']?>" alt="" style="width:100px;cursor:pointer" class="onHonverImg">
                                            </p>
                                        <?}?>
                                        <p style="padding:10px;">
                                            <input type="file" name="tme_circle_image" id="tme_circle_image" class="form-control" style="width:300px;"> <br/>
                                            <i class="fa fas fa-warning"> 권장사이즈 80 x 80 이미지</i><br>
                                        </p>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">플로팅 이미지 URL</th>
                                    <td class="col-sm-5"  style="text-align: left !important;">
                                        <input type="text" id="tme_circle_url" name="tme_circle_url"  value='<?=$main_event['tme_circle_url']?>' class="form-control">
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">메인 썸네일이미지 (WEB)</th>
                                    <td class="col-sm-5"  style="text-align: left !important;">

                                        <?if(!empty($main_event['tme_pc_image'])){?>
                                            <p style="padding:10px;">
                                                <img src="<?=$main_event['tme_pc_image']?>" alt="" style="width:100px;cursor:pointer" class="onHonverImg">
                                            </p>
                                        <?}?>
                                        <p style="padding:10px;">
                                            <input type="file" name="tme_pc_image" id="tme_pc_image" class="form-control" style="width:300px;"> <br/>
                                            <i class="fa fas fa-warning"> 권장사이즈 1200 x 180 이미지</i><br>
                                        </p>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">메인 썸네일이미지 (MOBILE)</th>
                                    <td class="col-sm-5"  style="text-align: left !important;">
                                        <?if(!empty($main_event['tme_mo_image'])){?>
                                            <p style="padding:10px;">
                                                <img src="<?=$main_event['tme_mo_image']?>" alt="" style="width:100px;cursor:pointer" class="onHonverImg">
                                            </p>
                                        <?}?>
                                        <p style="padding:10px;">
                                            <input type="file" name="tme_mo_image" id="tme_mo_image" class="form-control" style="width:300px;"> <br/>
                                            <i class="fa fas fa-warning"> 권장사이즈 365 x 320 이미지</i><br>
                                        </p>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">메인 썸네일 이미지 URL</th>
                                    <td class="col-sm-5"  style="text-align: left !important;">
                                        <input type="text" id="tme_url" name="tme_url"  value='<?=$main_event['tme_url']?>' class="form-control">
                                    </td>
                                </tr>
                            </table>
                        </form>
                        <div class="col-sm-12 col-md-12" style="margin-bottom: 20px">
                            <div class="center" style="margin-top:20px;">
                                <button class="btn btn-primary" id="btn_save_event"><i class="fas fa fa-save"></i>
                                    저장하기
                                </button>
                            </div>
                        </div>
                        <style>
                            menu, ol, ul {
                                list-style: none;
                            }

                            /* section.newscast */
                            /*  .section.newscast .section-wrap{padding-top: 80px;} */
                             .section.newscast .data-grid{display: grid; }
                             .section.newscast .data-grid li{width: 100%;}
                             .section.newscast .item{overflow: hidden; position: relative; display: flex; align-items: flex-start ; box-sizing: border-box; background-color:transparent; box-shadow: none; width: 100%; height: 100%;}
                             .section.newscast .item::after{content: ""; position: absolute; top: 0; left: 0; right: 0; width: 100%; height: 100%; opacity: 0.6; background-image: linear-gradient(to bottom, rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0));}
                             .section.newscast .item.ratio-normal{padding-bottom: 100%;}
                             .section.newscast .item.ratio-width{padding-bottom: 47.32%;}
                             .section.newscast .item.ratio-height{padding-bottom: 211.29%;}
                             .section.newscast .item:hover .img-wrap,
                             .section.newscast .item.hover-effect .img-wrap{transform: scale(1.1);}
                             .section.newscast .img-wrap{
                                position: absolute; top: 0; left: 0; width: 100%; height: 100%;
                                -webkit-transition: -webkit-transform 0.3s ease; transition: -webkit-transform 0.3s ease;
                                -o-transition: transform 0.3s ease; transition: transform 0.3s ease;
                                transition: transform 0.3s ease, -webkit-transform 0.3s ease; padding: 0;
                            }
                             .section.newscast .img-wrap .img{width: 100%; height: 100%; -o-object-fit: cover; object-fit: cover; -o-object-position: center; object-position: center;}
                             .section.newscast .text-wrap{ position: absolute; bottom: 0; left: 0; z-index: 2;
                                display: -webkit-inline-box; display: -ms-inline-flexbox; display: inline-flex;
                                -webkit-box-align: start; -ms-flex-align: start; align-items: flex-start;
                                -webkit-box-direction: normal; -ms-flex-direction: column; flex-direction: column;
                                -webkit-box-pack: end;-ms-flex-pack: end;justify-content: flex-end;
                                width: 100%; height: 100%; box-sizing: border-box;
                            }
                             .section.newscast .text-wrap h4{ color: #fff;}
                             .section.newscast .text-wrap .data{color: rgba(255,255,255,0.6);}
                            @media all and (min-width:769px) {
                                 .section.newscast .data-grid{grid-template-columns: repeat(3, 1fr); grid-template-rows: repeat(3, 1fr) auto; gap: 2.188vw;}
                                 .section.newscast .data-grid li:nth-child(1){grid-area: 1 / 1 / 2 / 3;}
                                 .section.newscast .data-grid li:nth-child(2){grid-area: 1 / 3 / 3 / 4;}
                                 .section.newscast .data-grid li:nth-child(3){grid-area: 2 / 1 / 3 / 2;}
                                 .section.newscast .data-grid li:nth-child(4){grid-area: 2 / 2 / 3 / 3;}
                                 .section.newscast .data-grid li:nth-child(5){grid-area: 3 / 1 / 4 / 2;}
                                 .section.newscast .data-grid li:nth-child(6){grid-area: 3 / 2 / 4 / 4;}

                                 .section.newscast .text-wrap{padding: 2.188vw;}
                                 .section.newscast .text-wrap h4{font-size: 1.5rem; letter-spacing: -0.03rem; font-weight: 700;}
                                 .section.newscast .text-wrap .data{font-size: 1rem; letter-spacing: -0.02rem; font-weight: 400;}
                            }
                            @media all and (max-width:768px) {
                                 .section.newscast .section-primary + .content-wrap{padding-top: 48px;}
                                 .section.newscast .data-grid{grid-template-columns: repeat(2, 1fr);
                                    grid-template-rows: repeat(4, 1fr); gap: 0.688rem;}
                                 .section.newscast .data-grid li:nth-child(1){grid-area: 1 / 1 / 2 / 3;}
                                 .section.newscast .data-grid li:nth-child(2){grid-area: 2 / 2 / 4 / 3;}
                                 .section.newscast .data-grid li:nth-child(3){grid-area: 2 / 1 / 3 / 2;}
                                 .section.newscast .data-grid li:nth-child(4){grid-area: 3 / 1 / 4 / 2;}
                                 .section.newscast .data-grid li:nth-child(6){grid-area: 4 / 1 / 5 / 3;}
                                 .section.newscast .data-grid li:nth-child(5) .item.ratio-normal{padding-bottom: 48.37%;}
                                 .section.newscast .data-grid li:nth-child(5){display: none;}
                                 .section.newscast .item.ratio-width{padding-bottom: 48.37%;}
                                 .section.newscast .item.ratio-height{padding-bottom: 206.70%;}
                                 .section.newscast .text-wrap{padding: 1.25rem;}
                                 .section.newscast .text-wrap h4{font-size: 1.125rem; letter-spacing: -0.023rem; font-weight: 700;}
                                 .section.newscast .text-wrap .data{font-size: 0.875rem; letter-spacing: -0.018rem; font-weight: 400;}
                            }
                            /* // section.newscast */
							
							.section.newscast .data-grid li {position: relative;}
							.section.newscast .img-wrap {margin: 0;}
							.section.newscast .file-check-wrap {display: inline-flex; flex-direction: column; align-items: flex-start; position: absolute; top: 10px; left: 10px; right: 10px; margin-bottom: 10px; z-index: 1;}
							.section.newscast .form-control {display: inline-block; width: auto; background-color: #efefef; color: #000; cursor: default;}
							.section.newscast .form-control:hover {text-decoration: none;}
							.section.newscast .form-control + select {margin-top: 3px;}
							.section.newscast select {max-width: 100%; width: auto;}
                        </style>
                        <form id="form_news">
                            <input type="hidden" name="seq" value="<?= $main_news['tmn_seq'] ?>">
                        <section class="section newscast" style="width: 60%">
                            <h1>메인 뉴스캐스트 노출</h1>
                            <div class="section-wrap">
                                <ul class="data-grid">
                                    <?for($i= 1 ; $i <= 6 ; $i++){?>
                                        <li data-aos="fade-up" data-aos-anchor-placement="top-bottom" data-aos-easing="ease-out-cubic" data-aos-duration="500" data-aos-once="true">
											<div class="file-check-wrap">
												<a href="javascript:void(0);" data-id="<?=$i?>" class="file_click form-control">파일 선택</a>
												<select name="tmn_tnseq<?=$i?>" id="">
                                                    <?foreach($list_news as $key => $val){?>
													<option <?if($val['tn_seq']==$main_news['tmn_tnseq'.$i]){?>selected<?}?> value="<?=$val['tn_seq']?>"><?=$val['tn_title']?>/option>
                                                    <?}?>
												</select>
											</div>
                                            <div class="item ratio-width">
												<div class="img-wrap">
													<picture>
														<source id="preview_image1<?=$i?>" srcset="<?=$main_news['tmn_image'.$i]?>" media="(max-width:768px)">
														<source id="preview_image2<?=$i?>" srcset="<?=$main_news['tmn_image'.$i]?>" media="(min-width:769px)">
														<img id="preview_image3<?=$i?>" src="<?=$main_news['tmn_image'.$i]?>" alt="" class="img">
													</picture>
												</div>
											</div>
                                        </li>
                                    <?}?>
                                </ul>
                            </div>
                        </section>
                        <input type="file" id="news_file1" name="tmn_image1" style="display:none">
                        <input type="file" id="news_file2" name="tmn_image2" style="display:none">
                        <input type="file" id="news_file3" name="tmn_image3" style="display:none">
                        <input type="file" id="news_file4" name="tmn_image4" style="display:none">
                        <input type="file" id="news_file5" name="tmn_image5" style="display:none">
                        <input type="file" id="news_file6" name="tmn_image6" style="display:none">
                        </form>
                        <div class="col-sm-12 col-md-12">
                            <div class="center" style="margin-top:20px;">
                                <button class="btn btn-primary" id="btn_save_news"><i class="fas fa fa-save"></i> 저장하기
                                </button>
                            </div>
                        </div>


                        <h1>메인 FAQ 노출</h1>
                        <form id="form_faq">
                            <table class="table table-bordered   table-hover mb-none" style="table-layout:fixed ">
                                <input type="hidden" name="seq" value="<?= $main_faq['tmf_seq'] ?>">
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">NO. 1</th>
                                    <td class="col-sm-2" style="text-align: left !important;">
                                        <select name="tmf_tfseq1">
                                            <option value='0'>FAQ 선택</option>
                                            <? foreach ($faq_list as $key => $val) { ?>
                                                <option
                                                    <? if ($main_faq['tmf_tfseq1'] == $val['tf_seq']){ ?>selected<? } ?>
                                                    value="<?= $val['tf_seq'] ?>">
                                                    [<?= $config['data_faq'][$val['tf_type']] ?>
                                                    ] <?= iconv_substr($val['tf_question'], 0, 40) ?></option>
                                            <? } ?>
                                        </select>
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">NO. 2</th>
                                    <td class="col-sm-2" style="text-align: left !important;">
                                        <select name="tmf_tfseq2">
                                            <option value='0'>FAQ 선택</option>
                                            <? foreach ($faq_list as $key => $val) { ?>
                                                <option
                                                    <? if ($main_faq['tmf_tfseq2'] == $val['tf_seq']){ ?>selected<? } ?>
                                                    value="<?= $val['tf_seq'] ?>">
                                                    [<?= $config['data_faq'][$val['tf_type']] ?>
                                                    ]<?= iconv_substr($val['tf_question'], 0, 40) ?></option>
                                            <? } ?>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">NO. 3</th>
                                    <td class="col-sm-2" style="text-align: left !important;">
                                        <select name="tmf_tfseq3">
                                            <option value='0'>FAQ 선택</option>
                                            <? foreach ($faq_list as $key => $val) { ?>
                                                <option
                                                    <? if ($main_faq['tmf_tfseq3'] == $val['tf_seq']){ ?>selected<? } ?>
                                                    value="<?= $val['tf_seq'] ?>">
                                                    [<?= $config['data_faq'][$val['tf_type']] ?>
                                                    ]<?= iconv_substr($val['tf_question'], 0, 40) ?></option>
                                            <? } ?>
                                        </select>
                                    </td>
                                    <th class="col-sm-1" style="text-align: center !important;">NO. 4</th>
                                    <td class="col-sm-2" style="text-align: left !important;">
                                        <select name="tmf_tfseq4">
                                            <option value='0'>FAQ 선택</option>
                                            <? foreach ($faq_list as $key => $val) { ?>
                                                <option
                                                    <? if ($main_faq['tmf_tfseq4'] == $val['tf_seq']){ ?>selected<? } ?>
                                                    value="<?= $val['tf_seq'] ?>">
                                                    [<?= $config['data_faq'][$val['tf_type']] ?>
                                                    ]<?= iconv_substr($val['tf_question'], 0, 40) ?></option>
                                            <? } ?>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="col-sm-1" style="text-align: center !important;">NO. 5</th>
                                    <td class="col-sm-2" style="text-align: left !important;">
                                        <select name="tmf_tfseq5">
                                            <option value='0'>FAQ 선택</option>
                                            <? foreach ($faq_list as $key => $val) { ?>
                                                <option
                                                    <? if ($main_faq['tmf_tfseq5'] == $val['tf_seq']){ ?>selected<? } ?>
                                                    value="<?= $val['tf_seq'] ?>">
                                                    [<?= $config['data_faq'][$val['tf_type']] ?>
                                                    ]<?= iconv_substr($val['tf_question'], 0, 40) ?></option>
                                            <? } ?>
                                        </select>
                                    </td>
                                </tr>

                            </table>
                        </form>
                        <div class="col-sm-12 col-md-12">
                            <div class="center" style="margin-top:20px;">
                                <button class="btn btn-primary" id="btn_save_faq"><i class="fas fa fa-save"></i> 저장하기
                                </button>
                            </div>
                        </div>
                </section>
            </div>
            <?php include $_SERVER['DOCUMENT_ROOT'] . '/cdxmanage/include/footer.php'; ?>
            <script>


                var file1 = document.querySelector('#news_file1');
                file1.onchange = function () {
                    fileList = file1.files;
                    // 읽기
                    reader = new FileReader();
                    reader.readAsDataURL(fileList[0]);
                    reader.onload = function () {
                        document.querySelector('#preview_image11').srcset = reader.result;
                        document.querySelector('#preview_image21').srcset = reader.result;
                        document.querySelector('#preview_image31').src = reader.result;
                    };
                }

                var file2 = document.querySelector('#news_file2');
                file2.onchange = function () {
                    fileList = file2.files;
                    // 읽기
                    reader = new FileReader();
                    reader.readAsDataURL(fileList[0]);
                    reader.onload = function () {
                        document.querySelector('#preview_image12').srcset = reader.result;
                        document.querySelector('#preview_image22').srcset = reader.result;
                        document.querySelector('#preview_image32').src = reader.result;
                    };
                }

                var file3 = document.querySelector('#news_file3');
                file3.onchange = function () {
                    fileList = file3.files;
                    // 읽기
                    reader = new FileReader();
                    reader.readAsDataURL(fileList[0]);
                    reader.onload = function () {
                        document.querySelector('#preview_image13').srcset = reader.result;
                        document.querySelector('#preview_image23').srcset = reader.result;
                        document.querySelector('#preview_image33').src = reader.result;
                    };
                }

                var file4 = document.querySelector('#news_file4');
                file4.onchange = function () {
                    fileList = file4.files;
                    // 읽기
                    reader = new FileReader();
                    reader.readAsDataURL(fileList[0]);
                    reader.onload = function () {
                        document.querySelector('#preview_image14').srcset = reader.result;
                        document.querySelector('#preview_image24').srcset = reader.result;
                        document.querySelector('#preview_image34').src = reader.result;
                    };
                }

                var file5 = document.querySelector('#news_file5');
                file5.onchange = function () {
                    fileList = file5.files;
                    // 읽기
                    reader = new FileReader();
                    reader.readAsDataURL(fileList[0]);
                    reader.onload = function () {
                        document.querySelector('#preview_image15').srcset = reader.result;
                        document.querySelector('#preview_image25').srcset = reader.result;
                        document.querySelector('#preview_image35').src = reader.result;
                    };
                }

                var file6 = document.querySelector('#news_file6');
                file6.onchange = function () {
                    fileList = file6.files;
                    // 읽기
                    reader = new FileReader();
                    reader.readAsDataURL(fileList[0]);
                    reader.onload = function () {
                        document.querySelector('#preview_image16').srcset = reader.result;
                        document.querySelector('#preview_image26').srcset = reader.result;
                        document.querySelector('#preview_image36').src = reader.result;
                    };
                }
                $('.file_click').click(function(){
                    $('#news_file'+$(this).data('id')).trigger('click');
                })
                $(document).on('click', '#btn_save_faq', function () {
                    var form = $('#form_faq')[0];
                    var data = new FormData(form);
                    fn_ajax("proc/proc_main_faq", data);
                });

                $(document).on('click', '#btn_save_portfolio', function () {
                    var form = $('#form_portfolio')[0];
                    var data = new FormData(form);
                    fn_ajax("proc/proc_main_portfolio", data);
                });

                $(document).on('click', '#btn_save_event', function () {
                    var form = $('#form_event')[0];
                    var data = new FormData(form);
                    fn_ajax("proc/proc_main_event", data);
                });


                $(document).on('click', '#btn_save_news', function () {
                    var form = $('#form_news')[0];
                    var data = new FormData(form);
                    fn_ajax("proc/proc_main_news", data);
                });

                function fn_callBack(data) {
                    alert(data.msg);
                    if (data.code) {
                        location.reload();
                    }
                }

            </script>
