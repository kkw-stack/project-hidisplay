<?php
include $_SERVER['DOCUMENT_ROOT'] . '/include/common.php';

$solutions = array();
$industries = array();

$portfolio_link = '/collab/portfolio/portfolio_custom_list';
$partner_link = '/collab/partner/partner_list';
$newscast_link = '/collab/newsletter/newsletter_list';

try {
    $solutions = Container::instance()->resolve(CategoryService::class)->search('S');
    $industries = Container::instance()->resolve(CategoryService::class)->search('I');
} catch (Exception $e) {
    if (Utils::is_jt()) {
        Utils::pre($e, 'ERROR');
        exit;
    }
}

$og_title = '사이트맵 | 하이디플';
$site_title = '사이트맵 | 하이디플';
$og_description = '하이디플의 사이트맵 입니다.';
$site_description = '하이디플의 사이트맵 입니다.';

include $_SERVER['DOCUMENT_ROOT'] . '/include/header.php';
?>

<div class="article">
    <div class="article__header">
        <div class="wrap-narrow">
            <h1 class="article__title jt-typo--01">사이트맵</h1>
        </div><!-- .wrap-narrow -->
    </div><!-- .article__header -->

    <div class="article__body">
        <div class="sitemap article-section">
            <div class="wrap-narrow">
                <div class="sitemap__content">
                    <?php if (!empty($industries) || !empty($solutions)): ?>
                        <div class="jt-sitemap__wrap">
                            <h2 class="jt-sitemap__title jt-typo--04">설치사례</h2>

                            <ul class="jt-sitemap__list">
                                <?php if (!empty($industries)): ?>
                                    <?php foreach ($industries as $industry): ?>
                                        <?php
                                        $link = $portfolio_link . Utils::get_querystring(
                                            '?',
                                            array(
                                                'industry' => Utils::get('id', $industry),
                                            )
                                        );

                                        $count = Container::instance()->resolve(PortfolioService::class)->search(
                                            array(
                                                'industry' => Utils::get('id', $industry),
                                                'show'     => 'Y',
                                            ), null
                                        );
                                        ?>

                                        <?php if($count[1] != 0): ?>
                                            <li class="jt-sitemap__item">
                                                <a href="<?php echo $link; ?>">
                                                    <span lang="en" class="jt-typo-en--07">
                                                        <?php Utils::the('name', $industry); ?> 디스플레이 설치사례
                                                    </span>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>

                                <?php if (!empty($solutions)): ?>
                                    <?php foreach ($solutions as $solution): ?>
                                        <?php
                                        $link = $portfolio_link . Utils::get_querystring(
                                            '?',
                                            array(
                                                'solution' => Utils::get('id', $solution),
                                            )
                                        );

                                        $count = Container::instance()->resolve(PortfolioService::class)->search(
                                            array(
                                                'solution' => Utils::get('id', $solution),
                                                'show'     => 'Y',
                                            ), null
                                        );
                                        ?>

                                        <?php if($count[1] != 0): ?>
                                            <li class="jt-sitemap__item">
                                                <a href="<?php echo $link; ?>">
                                                    <span lang="en" class="jt-typo-en--07">
                                                        <?php Utils::the('name', $solution); ?> 설치사례
                                                    </span>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>

                                <?php if (!empty($industries) && !empty($solutions)): ?>
                                    <?php foreach ($industries as $industry): ?>
                                        <?php foreach ($solutions as $solution): ?>
                                            <?php
                                            $link = $portfolio_link . Utils::get_querystring(
                                                '?',
                                                array(
                                                    'industry' => Utils::get('id', $industry),
                                                    'solution' => Utils::get('id', $solution),
                                                )
                                            );

                                            $count = Container::instance()->resolve(PortfolioService::class)->search(
                                                array(
                                                    'industry' => Utils::get('id', $industry),
                                                    'solution' => Utils::get('id', $solution),
                                                    'show'     => 'Y',
                                                ), null
                                            );
                                            ?>

                                            <?php if($count[1] != 0): ?>
                                                <li class="jt-sitemap__item">
                                                    <a href="<?php echo $link; ?>">
                                                        <span lang="en" class="jt-typo-en--07">
                                                            <?php Utils::the('name', $industry); ?>
                                                            <?php Utils::the('name', $solution); ?> 설치사례
                                                        </span>
                                                    </a>
                                                </li>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </ul>
                        </div><!-- .jt-sitemap__wrap -->
                    <?php endif; ?>

                    <?php if (!empty($solutions)): ?>
                        <div class="jt-sitemap__wrap">
                            <h2 class="jt-sitemap__title jt-typo--04">파트너스</h2>

                            <ul class="jt-sitemap__list">
                                <?php foreach ($solutions as $solution): ?>
                                    <?php
                                    $link = $partner_link . Utils::get_querystring(
                                        '?',
                                        array(
                                            'solution' => Utils::get('id', $solution),
                                        )
                                    );
                                    ?>
                                    <li class="jt-sitemap__item">
                                        <a href="<?php echo $link; ?>">
                                            <span lang="en" class="jt-typo-en--07">
                                                <?php Utils::the('name', $solution); ?> 파트너스
                                            </span>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div><!-- .jt-sitemap__wrap -->
                    <?php endif; ?>

                    <?php if (!empty($industries) || !empty($solutions)): ?>
                        <div class="jt-sitemap__wrap">
                            <h2 class="jt-sitemap__title jt-typo--04">D 이야기</h2>

                            <ul class="jt-sitemap__list">
                                <?php if (!empty($industries)): ?>
                                    <?php foreach ($industries as $industry): ?>
                                        <?php
                                        $link = $newscast_link . Utils::get_querystring(
                                            '?',
                                            array(
                                                'industry' => Utils::get('id', $industry),
                                            )
                                        );

                                        $count = Container::instance()->resolve(NewsService::class)->search(
                                            array(
                                                'industry' => Utils::get('id', $industry),
                                                'show'     => 'Y',
                                            ), null
                                        );
                                        ?>

                                        <?php if($count[1] != 0): ?>
                                            <li class="jt-sitemap__item">
                                                <a href="<?php echo $link; ?>">
                                                    <span lang="en" class="jt-typo-en--07">
                                                        <?php Utils::the('name', $industry); ?> 디스플레이 D 이야기
                                                    </span>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>

                                <?php if (!empty($solutions)): ?>
                                    <?php foreach ($solutions as $solution): ?>
                                        <?php
                                        $link = $newscast_link . Utils::get_querystring(
                                            '?',
                                            array(
                                                'solution' => Utils::get('id', $solution),
                                            )
                                        );

                                        $count = Container::instance()->resolve(NewsService::class)->search(
                                            array(
                                                'solution' => Utils::get('id', $solution),
                                                'show'     => 'Y',
                                            ), null
                                        );
                                        ?>

                                        <?php if($count[1] != 0): ?>
                                            <li class="jt-sitemap__item">
                                                <a href="<?php echo $link; ?>">
                                                    <span lang="en" class="jt-typo-en--07">
                                                        <?php Utils::the('name', $solution); ?> D 이야기
                                                    </span>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>

                                <?php if (!empty($industries) && !empty($solutions)): ?>
                                    <?php foreach ($industries as $industry): ?>
                                        <?php foreach ($solutions as $solution): ?>
                                            <?php
                                            $link = $newscast_link . Utils::get_querystring(
                                                '?',
                                                array(
                                                    'industry' => Utils::get('id', $industry),
                                                    'solution' => Utils::get('id', $solution),
                                                )
                                            );

                                            $count = Container::instance()->resolve(NewsService::class)->search(
                                                array(
                                                    'industry' => Utils::get('id', $industry),
                                                    'solution' => Utils::get('id', $solution),
                                                    'show'     => 'Y',
                                                ), null
                                            );
                                            ?>

                                            <?php if($count[1] != 0): ?>
                                                <li class="jt-sitemap__item">
                                                    <a href="<?php echo $link; ?>">
                                                        <span lang="en" class="jt-typo-en--07">
                                                            <?php Utils::the('name', $industry); ?>
                                                            <?php Utils::the('name', $solution); ?> D 이야기
                                                        </span>
                                                    </a>
                                                </li>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </ul>
                        </div><!-- .jt-sitemap__wrap -->
                    <?php endif; ?>
                </div><!-- .sitemap__content -->
            </div><!-- .wrap-narrow -->
        </div><!-- .article-section -->
    </div><!-- .article__body -->
</div><!-- .article -->

<?php include $_SERVER['DOCUMENT_ROOT'] . '/include/footer.php'; ?>

</body>

</html>
