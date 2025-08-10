<?php
Utils::check_admin_permission('main_resource');

try {
    $container = Container::instance();
    $portfolioService = $container->resolve(PortfolioService::class);
    $newsService = $container->resolve(NewsService::class);
    $faqService = $container->resolve(FaqService::class);

    $tab = Utils::get('tab', $_GET, 'portfolio');

    $portfolio = Utils::get(0, $portfolioService->search(array('show' => 'Y'), null), array());
    //$s_news = Utils::get(0, $newsService->search(array('type' => 'S', 'show' => 'Y'), null), array());
    $n_news = Utils::get(0, $newsService->search(array('show' => 'Y'), null), array());
    $faq = Utils::get(0, $faqService->search(array('show' => 'Y'), null), array());

    //$data_float = $container->resolve(FloatBannerService::class)->get();
    //$data_event = $container->resolve(EventBannerService::class)->get();
    $data_portfolio = $portfolioService->search_main();
    $data_news = $newsService->search_main();
    $data_faq = $faqService->search_main();
} catch (Exception $e) {
    Utils::pre($e, 'ERROR');
    exit;
}
?>

<?php Template::load('layout/admin/header.php'); ?>

<style>
    li.nav-item {
        margin-right: 5px;
        width: 150px;
        text-align: center;
    }

    #view_form form {
        margin-top: 15px;
        padding: 5px;
    }
</style>

<header class="page-header">
    <h2>메인 관리 > 메인 리소스 관리</h2>
</header>

<div class="row">
    <section class="panel">
        <div id="view_form" class="panel-body">
            <ul class="nav nav-tabs">
                <?php /* ?>
                <li class="nav-item <?php echo ($tab == 'float' ? 'active' : ''); ?>">
                    <a class="nav-link" aria-current="page" href="?tab=float">이벤트 플로팅 버튼</a>
                </li>
                <li class="nav-item <?php echo ($tab == 'event' ? 'active' : ''); ?>">
                    <a class="nav-link" aria-current="page" href="?tab=event">이벤트 배너</a>
                </li>
                <?php */ ?>
                <li class="nav-item <?php echo ($tab == 'portfolio' ? 'active' : ''); ?>">
                    <a class="nav-link" aria-current="page" href="?tab=portfolio">설치사례</a>
                </li>
                <li class="nav-item <?php echo ($tab == 'newscast' ? 'active' : ''); ?>">
                    <a class="nav-link" aria-current="page" href="?tab=newscast">D 이야기</a>
                </li>
                <li class="nav-item <?php echo ($tab == 'faq' ? 'active' : ''); ?>">
                    <a class="nav-link" aria-current="page" href="?tab=faq">FAQ</a>
                </li>
            </ul>

            <?php if ($tab == 'float'): ?>
                <?php /* ?>
                <form id="main_float_form" data-process="/cdxmanage/main_resource/proc/float_save">
                    <table class="table table-bordered table-hover">
                        <tbody>
                            <tr>
                                <th class="col-sm-1 center">노출 여부</th>
                                <td>
                                    <span class="radio-box">
                                        <input type="radio" name="show" id="float_show_y" value="Y" <?php Utils::the_checked('is_show', $data_float, 'N', 'Y'); ?> />
                                        <label for="float_show_y"><em></em>노출</label>

                                        <input type="radio" name="show" id="float_show_n" value="N" <?php Utils::the_checked('is_show', $data_float, 'N', 'N'); ?> />
                                        <label for="float_show_n"><em></em>숨김</label>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th class="col-sm-1 center">플로팅 버튼 이미지<span class="required">*</span></th>
                                <td>
                                    <?php if (Utils::get('image', $data_float)): ?>
                                        <input type="hidden" name="image" value="<?php Utils::the('image', $data_float); ?>" />
                                        <img src="<?php Utils::the('image', $data_float); ?>" class="onHonverImg" alt="" style="width:100px; cursor:pointer" />
                                    <?php endif; ?>

                                    <input type="file" name="image" class="form-control" style="width:300px;" accept="image/*" />

                                    <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 고정 사이즈 124 x 124</p><br />

                                    <div class="input-group col-sm-12">
                                        <span class="input-group-addon" style="width: 10%; min-width: 100px;">alt 태그</span>
                                        <input type="text" name="alt_tag" class="form-control" value="<?php Utils::the('alt_tag', $data_float); ?>" />
                                    </div>
                                    <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 이미지가 정상적으로 로드되지 않을 경우 alt 태그의 내용이 노출됩니다.</p>
                                </td>
                            </tr>
                            <tr>
                                <th class="col-sm-1 center">플로팅 버튼 URL<span class="required">*</span></th>
                                <td>
                                    <input type="url" name="link" class="form-control" value="<?php Utils::the('link', $data_float); ?>" />
                                    <label>
                                        <input type="checkbox" name="target" value="Y" <?php Utils::the_checked('target', $data_float, 'N', 'Y'); ?> />
                                        새창 열기
                                    </label>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="col-sm-12 col-md-12">
                        <div class="center">
                            <button class="btn btn-primary"><i class="fas fa fa-save"></i> 저장하기</button>
                        </div>
                    </div>
                </form>
                <?php */ ?>
            <?php endif; ?>

            <?php if ($tab == 'event'): ?>
                <?php /* ?>
                <form id="main_event_form" data-process="/cdxmanage/main_resource/proc/event_save">
                    <table class="table table-bordered table-hover">
                        <tbody>
                            <tr>
                                <th class="col-sm-1 center">노출 여부</th>
                                <td>
                                    <span class="radio-box">
                                        <input type="radio" name="show" id="event_show_y" value="Y" <?php Utils::the_checked('is_show', $data_event, 'N', 'Y'); ?> />
                                        <label for="event_show_y"><em></em>노출</label>

                                        <input type="radio" name="show" id="event_show_n" value="N" <?php Utils::the_checked('is_show', $data_event, 'N', 'N'); ?> />
                                        <label for="event_show_n"><em></em>숨김</label>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th class="col-sm-1 center">PC 버전 이미지<span class="required">*</span></th>
                                <td>
                                    <?php if (Utils::get('image_pc', $data_event)): ?>
                                        <input type="hidden" name="image_pc" value="<?php Utils::the('image_pc', $data_event); ?>" />
                                        <img src="<?php Utils::the('image_pc', $data_event); ?>" class="onHonverImg" alt="" style="width:100px; cursor:pointer" />
                                    <?php endif; ?>
                                    <input type="file" name="image_pc" class="form-control" style="width:300px;" accept="image/*" />

                                    <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 고정 사이즈 1500 x 240</p>
                                    <br />
                                    <div class="input-group col-sm-12">
                                        <span class="input-group-addon" style="width: 10%; min-width: 100px;">alt 태그</span>
                                        <input type="text" name="alt_tag_pc" class="form-control" value="<?php Utils::the('alt_tag_pc', $data_event); ?>" />
                                    </div>
                                    <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 이미지가 정상적으로 로드되지 않을 경우 alt 태그의 내용이 노출됩니다.</p>
                                </td>
                            </tr>
                            <tr>
                                <th class="col-sm-1 center">PC 버전 배경 컬러값</th>
                                <td>
                                    <input type="color" name="color_pc" value="<?php Utils::the('color_pc', $data_event, '#ffffff'); ?>" />
                                </td>
                            </tr>
                            <tr>
                                <th class="col-sm-1 center">Mobile 버전 이미지<span class="required">*</span></th>
                                <td>
                                    <?php if (Utils::get('image_mobile', $data_event)): ?>
                                        <input type="hidden" name="image_mobile" value="<?php Utils::the('image_mobile', $data_event); ?>" />
                                        <img src="<?php Utils::the('image_mobile', $data_event); ?>" class="onHonverImg" alt="" style="width:100px; cursor:pointer" />
                                    <?php endif; ?>
                                    <input type="file" name="image_mobile" class="form-control" style="width:300px;" accept="image/*" />

                                    <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 고정 사이즈 780 x 220</p>
                                    <br />
                                    <div class="input-group col-sm-12">
                                        <span class="input-group-addon" style="width: 10%; min-width: 100px;">alt 태그</span>
                                        <input type="text" name="alt_tag_mobile" class="form-control" value="<?php Utils::the('alt_tag_mobile', $data_event); ?>" />
                                    </div>
                                    <p class="description"><i class="fa fa-warning fas" style="color:#ff3300;" aria-hidden="true"></i> 이미지가 정상적으로 로드되지 않을 경우 alt 태그의 내용이 노출됩니다.</p>
                                </td>
                            </tr>
                            <tr>
                                <th class="col-sm-1 center">이벤트 배너 URL<span class="required">*</span></th>
                                <td>
                                    <input type="url" name="link" class="form-control" value="<?php Utils::the('link', $data_event); ?>" />
                                    <label>
                                        <input type="checkbox" name="target" value="Y" <?php Utils::the_checked('target', $data_event, 'N', 'Y'); ?> />
                                        새창 열기
                                    </label>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="col-sm-12 col-md-12">
                        <div class="center">
                            <button class="btn btn-primary"><i class="fas fa fa-save"></i> 저장하기</button>
                        </div>
                    </div>
                </form>
                <?php */ ?>
            <?php endif; ?>

            <?php if ($tab == 'portfolio'): ?>
                <form id="main_portfolio_form" data-process="/cdxmanage/main_resource/proc/portfolio_save">
                    <div class="list-draggable">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th class="col-sm-1 center">순서</th>
                                    <th class="col-sm-11 center">메인 설치사례</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php for ($i = 0; $i < 16; $i++): ?>
                                    <tr>
                                        <th class="center list-draggable-handle"><i class="fa fa-solid fa-grip-lines"></i></th>
                                        <td>
                                            <select name="portfolio[]" class="form-control">
                                                <option value="">메인 설치사례 선택</option>
                                                <?php if (!empty($portfolio)): ?>
                                                    <?php foreach ($portfolio as $row): ?>
                                                        <option value="<?php Utils::the('id', $row); ?>" <?php Utils::the_selected('id', Utils::get($i, $data_portfolio, array()), 0, Utils::get('id', $row)); ?>>
                                                            <?php Utils::the('title', $row); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </select>
                                        </td>
                                    </tr>
                                <?php endfor; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-sm-12 col-md-12">
                        <div class="center">
                            <button class="btn btn-primary"><i class="fas fa fa-save"></i> 저장하기</button>
                        </div>
                    </div>
                </form>
            <?php endif; ?>

            <?php if ($tab == 'newscast'): ?>
                <form id="main_news_form" data-process="/cdxmanage/main_resource/proc/news_save">
                    <?php /* ?>
                    <h5>기획기사</h5>
                    <div class="select_wrapper list-draggable">
                        <table class="table table-bordered table-hover">
                            <tbody>
                                <tr>
                                    <th class="col-sm-1 center">고정</th>
                                    <td>
                                        <select name="special[]" class="form-control">
                                            <option value="">기획기사 선택</option>
                                            <?php if (!empty($s_news)): ?>
                                                <?php foreach ($s_news as $row): ?>
                                                    <?php if (!empty($data_news['special'][0])): ?>
                                                        <option value="<?php Utils::the('id', $row); ?>" <?php Utils::the_selected('id', $data_news['special'][0], 0, Utils::get('id', $row)); ?>>
                                                            <?php Utils::the('title', $row); ?>
                                                        </option>
                                                    <?php else: ?>
                                                        <option value="<?php Utils::the('id', $row); ?>"><?php Utils::the('title', $row); ?></option>
                                                    <?php endif; ?>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th class="col-sm-1 center">순서</th>
                                    <th class="center">메인 기획기사</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php for ($i = 0; $i < 3; $i++): ?>
                                    <tr>
                                        <th class="center list-draggable-handle"><i class="fa fa-solid fa-grip-lines"></i></th>
                                        <td>
                                            <select name="special[]" class="form-control">
                                                <option value="">메인 기획기사 선택</option>
                                                <?php if (!empty($s_news)): ?>
                                                    <?php foreach ($s_news as $row): ?>
                                                        <?php if (!empty($data_news['special'][$i + 1])): ?>
                                                            <option value="<?php Utils::the('id', $row); ?>" <?php Utils::the_selected('id', $data_news['special'][$i + 1], 0, Utils::get('id', $row)); ?>>
                                                                <?php Utils::the('title', $row); ?>
                                                            </option>
                                                        <?php else: ?>
                                                            <option value="<?php Utils::the('id', $row); ?>"><?php Utils::the('title', $row); ?></option>
                                                        <?php endif; ?>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </select>
                                        </td>
                                    </tr>
                                <?php endfor; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php */ ?>

                    <h5>뉴스 & 기획 기사</h5>
                    <div class="select_wrapper list-draggable">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th class="col-sm-1 center">순서</th>
                                    <th class="center">메인 뉴스기사</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php for ($i = 0; $i < 4; $i++): ?>
                                    <tr>
                                        <th class="center list-draggable-handle"><i class="fa fa-solid fa-grip-lines"></i></th>
                                        <td>
                                            <select name="news[]" class="form-control">
                                                <option value="">메인 뉴스 & 기획 기사 선택</option>
                                                <?php if (!empty($n_news)): ?>
                                                    <?php foreach ($n_news as $row): ?>
                                                        <?php if (!empty($data_news['news'][$i])): ?>
                                                            <option value="<?php Utils::the('id', $row); ?>" <?php Utils::the_selected('id', $data_news['news'][$i], 0, Utils::get('id', $row)); ?>>
                                                                <?php Utils::the('title', $row); ?>
                                                            </option>
                                                        <?php else: ?>
                                                            <option value="<?php Utils::the('id', $row); ?>"><?php Utils::the('title', $row); ?></option>
                                                        <?php endif; ?>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </select>
                                        </td>
                                    </tr>
                                <?php endfor; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-sm-12 col-md-12">
                        <div class="center">
                            <button class="btn btn-primary"><i class="fas fa fa-save"></i> 저장하기</button>
                        </div>
                    </div>
                </form>
            <?php endif; ?>

            <?php if ($tab == 'faq'): ?>
                <form id="main_faq_form" data-process="/cdxmanage/main_resource/proc/faq_save">
                    <div class="list-draggable">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th class="col-sm-1 center">순서</th>
                                    <th class="col-sm-11 center">메인 FAQ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php for ($i = 0; $i < 5; $i++): ?>
                                    <tr>
                                        <th class="center list-draggable-handle"><i class="fa fa-solid fa-grip-lines"></i></th>
                                        <td>
                                            <select name="faq[]" class="form-control">
                                                <option value="">메인 FAQ 선택</option>
                                                <?php if (!empty($faq)): ?>
                                                    <?php foreach ($faq as $row): ?>
                                                        <option value="<?php Utils::the('id', $row); ?>" <?php Utils::the_selected('id', Utils::get($i, $data_faq, array()), 0, Utils::get('id', $row)); ?>>
                                                            <?php Utils::the('question', $row); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </select>
                                        </td>
                                    </tr>
                                <?php endfor; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-sm-12 col-md-12">
                        <div class="center">
                            <button class="btn btn-primary"><i class="fas fa fa-save"></i> 저장하기</button>
                        </div>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </section>
</div>


<?php Template::load('layout/admin/scripts.php'); ?>

<script>
    var changed = false

    $(window).on('beforeunload', function () {
        if (changed !== false) {
            return false;
        }
    });


    // SELECT2 INIT
    $('select').select2();
    $('select').on('change', function () {
        var name = $(this).attr('name');
        var $selects = $(this).closest('form').find('select[name="' + name + '"]');

        if ($selects.length > 1) {
            var values = $selects.map(function () {
                return $(this).val().toString();
            }).get().filter(val => val);

            $selects.each(function () {
                var $this = $(this);
                $(this).find('option').each(function () {
                    if (this.value) {
                        if (!this.selected) {
                            $(this).prop('disabled', values.indexOf(this.value) >= 0);
                        }
                    }
                });
                setTimeout(function () {
                    $this.select2();
                });
            });
        }
    });

    // INIT SELECT DIABLED
    var names = [];
    $('select').each(function () {
        var name = $(this).attr('name');

        if (names.indexOf(name) < 0) {
            names.push(name);
            $(this).trigger('change');
        }
    });

    $(function () {
        $(function () {
            $('#view_form form').on('change', 'select, input, textarea', function (e) {
                changed = true;
            });
        });

        $('#view_form form').on('submit', function () {
            var $form = $(this);
            var data = new FormData(this);
            var url = $form.data('process');

            if (!url) {
                alert('잘못된 접근입니다.');
            }

            try {
                JT.sender.post(url, data, function (res) {
                    alert(res.msg);

                    if (res.code) {
                        changed = false;
                        location.reload();
                    }
                });
            } catch (e) {
                alert(e.message);
            }

            return false;
        });
    });
</script>


<?php Template::load('layout/admin/footer.php'); ?>
