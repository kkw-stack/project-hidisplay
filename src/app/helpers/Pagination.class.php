<?php
class Pagination
{
    public $totalCount;
    public $page;
    public $rpp;
    public $params;

    public function __construct($totalCount = 0, $page = 1, $rpp = 10, $params = array())
    {
        $this->totalCount = $totalCount;
        $this->page = $page;
        $this->rpp = $rpp;
        $this->params = array_merge($_GET ?: array(), $params);
    }


    public static function from_array($arr)
    {
        return new static (
            Utils::get('total_count', $arr, 0),
            Utils::get('page', $arr, 1),
            Utils::get('rpp', $arr, 10),
            Utils::get('params', $arr, array())
        );
    }


    public function get_num($idx)
    {
        try {
            $result = ($this->totalCount - ($this->page - 1) * $this->rpp - $idx);

            return ($result < 0 ? abs($result) + 1 : $result);
        } catch (Exception $e) {
            return $idx + 1;
        }
    }


    public function get_param($key, $defaults = null)
    {
        if (array_key_exists($key, $this->params) && !empty($this->params[$key])) {
            if (is_string($this->params[$key])) {
                return htmlspecialchars($this->params[$key]);
            }

            return $this->params[$key];
        }

        return $defaults;
    }

    public function the_param($key, $defaults = null) {
        $result = $this->get_param($key, $defaults);
        echo $result;

        // if (!empty($result) && is_string($result)) {
        //     echo htmlspecialchars($result);
        // } else {
        //     echo $result;
        // }
    }

    public function get_querystring($prefix = '?', $args = array())
    {
        $params = array_merge($this->params, $args);
        $result = http_build_query($params);

        return (!empty($result) ? "{$prefix}{$result}" : '');
    }

    public function search($settings = array()){
        array(
            'sort'               => array(
                'recent'    => '최신순',
                'page_view' => '조회순',
            ),
            'default_sort'       => 'recent',
            'use_field'          => true,
            'use_solution'       => true,
            'use_industry'       => true,
            'solution_keyword'   => true,
            'filter'             => array(
                'page'  => '',
                'key'   => 'business',
                'label' => '소규모 비즈니스',
                'value' => 'B',
            ),
            'search_placeholder' => '설치하려는 업종 또는 위치를 검색해 보세요.',
        );

        $current_sort_name = Utils::get($this->get_param('sort', Utils::get('default_sort', $settings, '')), Utils::get('sort', $settings, array()));
        $solutions = Container::instance()->resolve(CategoryService::class)->search('S');
        $industries = Container::instance()->resolve(CategoryService::class)->search('I');

        $current_solution = array();
        $current_industry = array();
        if (array_search($this->get_param('solution'), array_column($solutions, 'id')) !== false) {
            $current_solution = Utils::get(array_search($this->get_param('solution'), array_column($solutions, 'id')), $solutions, array());
        }

        if (array_search($this->get_param('industry'), array_column($industries, 'id')) !== false) {
            $current_industry = Utils::get(array_search($this->get_param('industry'), array_column($industries, 'id')), $industries, array());
        }
        ?>
        <form id="frm_search_mobile" autocomplete="off" action="<?php echo $_SERVER[ "PHP_SELF" ]; ?>">
            <div class="jt-filter__mobile">
                <div class="jt-filter__mobile-inner">
                    <ul class="jt-filter__mobile-list">
                        <li class="jt-filter__mobile-item jt-filter--active">
                            <button type="button">
                                <span class="jt-typo-en--09" lang="en"><?php echo $current_sort_name; ?></span>
                                <i class="jt-guide--icon">
                                    <svg width="10" height="8" viewBox="0 0 10 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1 1.5L5.05063 5.5L9 1.5" stroke="#bbb" stroke-width="2" stroke-miterlimit="10" />
                                    </svg>
                                </i>
                            </button>
                        </li>
                        <?php if (Utils::get('use_industry', $settings)): ?>
                            <li class="jt-filter__mobile-item <?php echo ($this->get_param('industry') ? 'jt-filter--active' : ''); ?>">
                                <button type="button">
                                    <span class="jt-typo-en--09" lang="en"><?php Utils::the('name', $current_industry, '업종'); ?></span>
                                    <i class="jt-guide--icon">
                                        <svg width="10" height="8" viewBox="0 0 10 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M1 1.5L5.05063 5.5L9 1.5" stroke="#bbb" stroke-width="2" stroke-miterlimit="10" />
                                        </svg>
                                    </i>
                                </button>
                            </li>
                        <?php endif; ?>

                        <?php if (Utils::get('use_solution', $settings)): ?>
                            <li class="jt-filter__mobile-item <?php echo ($this->get_param('solution') ? 'jt-filter--active' : ''); ?>">
                                <button type="button">
                                    <span class="jt-typo-en--09" lang="en"><?php Utils::the('name', $current_solution, '솔루션'); ?></span>
                                    <i class="jt-guide--icon">
                                        <svg width="10" height="8" viewBox="0 0 10 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M1 1.5L5.05063 5.5L9 1.5" stroke="#bbb" stroke-width="2" stroke-miterlimit="10" />
                                        </svg>
                                    </i>
                                </button>
                            </li>
                        <?php endif; ?>

                        <?php if (Utils::get('use_field', $settings)): ?>
                            <li class="jt-filter__mobile-item <?php echo ($this->get_param('type') ? 'jt-filter--active' : ''); ?>">
                                <button type="button">
                                    <span class="jt-typo-en--09" lang="en"><?php echo ($this->get_param('type')) ? StatusLabel::get('parts_type', $this->get_param('type')) : '분야'; ?></span>
                                    <i class="jt-guide--icon">
                                        <svg width="10" height="8" viewBox="0 0 10 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M1 1.5L5.05063 5.5L9 1.5" stroke="#bbb" stroke-width="2" stroke-miterlimit="10" />
                                        </svg>
                                    </i>
                                </button>
                            </li>
                        <?php endif; ?>

                        <?php if (Utils::get('filter', $settings)): $tmp_filter = Utils::get('filter', $settings); ?>
                            <?php if ('newsletter' === Utils::get('page', $tmp_filter)): ?>
                                <li class="jt-filter__mobile-item jt-filter--single <?php echo ($this->get_param(Utils::get('key', $tmp_filter)) == Utils::get('value', $tmp_filter) ? 'jt-filter--active' : ''); ?>">
                                    <button type="button">
                                        <span class="jt-typo-en--09" lang="en"><?php Utils::the('label', $tmp_filter); ?></span>
                                    </button>
                                </li>
                            <?php else: ?>
                                <li class="jt-filter__mobile-item <?php echo ($this->get_param('business') ? 'jt-filter--active' : ''); ?>">
                                    <button type="button">
                                        <span class="jt-typo-en--09" lang="en"><?php echo ($this->get_param('business')) ? StatusLabel::get('portfolio_business', $this->get_param('business')) : '규모'; ?></span>
                                        <i class="jt-guide--icon">
                                            <svg width="10" height="8" viewBox="0 0 10 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 1.5L5.05063 5.5L9 1.5" stroke="#bbb" stroke-width="2" stroke-miterlimit="10" />
                                            </svg>
                                        </i>
                                    </button>
                                </li>
                            <?php endif; ?>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="jt-search">
                    <div class="jt-search__bundle">
                        <div class="jt-search__field">
                            <input id="jt-search__input--mobile" class="jt-search__input jt-typo--07" name="search" type="text" value="<?php $this->the_param('search'); ?>" />
                            <label for="jt-search__input--mobile" class="jt-search__label jt-typo--07"><?php Utils::the('search_placeholder', $settings); ?></label>
                        </div><!-- .jt-search__field -->

                        <button type="submit" class="jt-search__submit">
                            <span class="sr-only">검색</span>
                            <i class="jt-guide--icon">
                                <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10.5 17.5C14.0899 17.5 17 14.5899 17 11C17 7.41015 14.0899 4.5 10.5 4.5C6.91015 4.5 4 7.41015 4 11C4 14.5899 6.91015 17.5 10.5 17.5Z" stroke="#aaa" stroke-width="2" stroke-miterlimit="10" />
                                    <path d="M15 15.0166L20.5 20" stroke="#aaa" stroke-width="2" stroke-miterlimit="10" />
                                </svg>
                            </i><!-- .jt-guide--icon -->
                        </button><!-- .jt-search__submit -->
                        <button type="button" class="jt-search__reset">
                            <span class="sr-only">검색 초기화</span>
                            <i class="jt-guide--icon">
                                <svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 24 24" xml:space="preserve">
                                    <path d="M12,3c-5,0-9,4-9,9s4,9,9,9s9-4,9-9S17,3,12,3z M16.3,14.9l-1.4,1.4L12,13.4l-2.8,2.8l-1.4-1.4l2.8-2.8L7.8,9.2l1.4-1.4
                                    l2.8,2.8l2.8-2.8l1.4,1.4L13.4,12L16.3,14.9z"/>
                                </svg>
                            </i><!-- .jt-guide--icon -->
                        </button><!-- .jt-search__reset -->
                        <?php if (Utils::get('solution_keyword', $settings)): ?>
                            <div class="jt-search__popup">
                                <a href="#jt-popup--solution" class="jt-search__popup-btn jt-popup__btn">
                                    <i class="jt-guide--icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="12" cy="12" r="8" stroke="#888" stroke-width="2"/>
                                            <path d="M12 11L12 16" stroke="#888" stroke-width="2"/>
                                            <mask id="path-3-inside-1" fill="white">
                                            <ellipse cx="12" cy="9" rx="1" ry="1"/>
                                            </mask>
                                            <ellipse cx="12" cy="9" rx="1" ry="1" fill="#888"/>
                                            <path d="M11 9C11 8.44772 11.4477 8 12 8L12 12C13.6569 12 15 10.6569 15 9L11 9ZM12 8C12.5523 8 13 8.44772 13 9L9 9C9 10.6569 10.3431 12 12 12L12 8ZM13 9C13 9.55229 12.5523 10 12 10L12 6C10.3431 6 9 7.34315 9 9L13 9ZM12 10C11.4477 10 11 9.55228 11 9L15 9C15 7.34315 13.6569 6 12 6L12 10Z" fill="#888" mask="url(#path-3-inside-1)"/>
                                        </svg>
                                    </i><!-- .jt-guide--icon -->
                                    <span class="jt-typo--09">솔루션 키워드 알아보기</span>
                                </a><!-- .jt-search__popup-btn -->
                            </div><!-- .jt-search__popup -->
                        <?php endif; ?>
                    </div><!-- .jt-search__bundle -->
                </div><!-- .jt-search -->

                <div class="jt-filter__mobile-overlay">
                    <div class="jt-filter__popup">
                        <div class="jt-filter__container">
                            <div class="jt-filter__container-inner">
                                <div class="jt-filter__bundle">
                                    <b class="jt-filter__bundle-title">정렬</b>
                                    <div class="jt-filter__bundle-list">
                                        <?php foreach (Utils::get('sort', $settings) as $value => $label): ?>
                                        <label class="jt-filter__bundle-item <?php echo ($this->get_param('sort', Utils::get('default_sort', $settings)) == $value) ? 'jt-filter--default' : '' ?>">
                                            <input type="radio" name="sort" value="<?php echo $value; ?>" <?php Utils::checked($this->get_param('sort', Utils::get('default_sort', $settings)) == $value, true); ?> />
                                            <span class="jt-typo-en--09" lang="en"><?php echo $label; ?></span>
                                        </label>
                                        <?php endforeach; ?>
                                    </div>
                                </div>

                                <?php if (Utils::get('use_industry', $settings)): ?>
                                    <div class="jt-filter__bundle">
                                        <b class="jt-filter__bundle-title">업종</b>
                                        <div class="jt-filter__bundle-list">
                                            <label class="jt-filter__bundle-item jt-filter--entire <?php echo (empty($this->get_param('industry'))) ? 'jt-filter--default' : '' ?>">
                                                <input type="radio" name="industry" value="" <?php Utils::checked(empty($this->get_param('industry')), true); ?> />
                                                <span class="jt-typo-en--09" lang="en">전체</span>
                                            </label>
                                            <?php foreach ($industries as $item): ?>
                                                <label class="jt-filter__bundle-item <?php echo ($this->get_param('industry') == Utils::get('id', $item)) ? 'jt-filter--default' : '' ?>">
                                                    <input type="radio" name="industry" value="<?php Utils::the('id', $item); ?>" <?php Utils::checked($this->get_param('industry'), Utils::get('id', $item)); ?> />
                                                    <span class="jt-typo-en--09" lang="en">
                                                        <?php Utils::the('name', $item); ?>
                                                    </span>
                                                </label>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if (Utils::get('use_solution', $settings)): ?>
                                    <div class="jt-filter__bundle">
                                        <b class="jt-filter__bundle-title">솔루션</b>
                                        <div class="jt-filter__bundle-list">
                                            <label class="jt-filter__bundle-item jt-filter--entire <?php echo (empty($this->get_param('solution'))) ? 'jt-filter--default' : '' ?>">
                                                <input type="radio" name="solution" value="" <?php Utils::checked(empty($this->get_param('solution')), true); ?> />
                                                <span class="jt-typo-en--09" lang="en">전체</span>
                                            </label>
                                            <?php foreach ($solutions as $item): ?>
                                                <label class="jt-filter__bundle-item <?php echo ($this->get_param('solution') == Utils::get('id', $item)) ? 'jt-filter--default' : '' ?>">
                                                    <input type="radio" name="solution" value="<?php Utils::the('id', $item); ?>" <?php Utils::checked($this->get_param('solution'), Utils::get('id', $item)); ?> />
                                                    <span class="jt-typo-en--09" lang="en">
                                                        <?php Utils::the('name', $item); ?>
                                                    </span>
                                                </label>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if (Utils::get('use_field', $settings)): ?>
                                    <div class="jt-filter__bundle">
                                        <b class="jt-filter__bundle-title">분야 전체</b>
                                        <div class="jt-filter__bundle-list">
                                        <label class="jt-filter__bundle-item jt-filter--entire <?php echo (empty($this->get_param('type'))) ? 'jt-filter--default' : '' ?>">
                                                <input type="radio" name="type" value="" <?php Utils::checked(empty($this->get_param('type')), true); ?> />
                                                <span class="jt-typo-en--09" lang="en">전체</span>
                                            </label>
                                            <?php foreach (StatusLabel::get('parts_type') as $key => $item): ?>
                                                <label class="jt-filter__bundle-item <?php echo ($this->get_param('type') == $key) ? 'jt-filter--default' : '' ?>">
                                                    <input type="radio" name="type" value="<?php echo $key; ?>" <?php Utils::checked($this->get_param('type'), $key); ?> />
                                                    <span class="jt-typo-en--09" lang="en">
                                                        <?php echo $item; ?>
                                                    </span>
                                                </label>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if (Utils::get('filter', $settings)): $tmp_filter = Utils::get('filter', $settings); ?>
                                    <?php if ('newsletter' === Utils::get('page', $tmp_filter)): ?>
                                        <div class="jt-filter__checkbox">
                                            <div class="jt-checkbox">
                                                <label class="<?php echo ($this->get_param(Utils::get('key', $tmp_filter)) == Utils::get('value', $tmp_filter)) ? 'jt-filter--default' : '' ?>">
                                                    <input type="checkbox" name="<?php Utils::the('key', $tmp_filter); ?>" value="<?php Utils::the('value', $tmp_filter); ?>" <?php Utils::checked($this->get_param(Utils::get('key', $tmp_filter)), Utils::get('value', $tmp_filter)); ?> />
                                                    <span class="jt-typo--07"><?php Utils::the('label', $tmp_filter); ?></span>
                                                </label>
                                            </div><!-- .jt-checkbox -->
                                        </div>
                                    <?php else: ?>
                                        <div class="jt-filter__bundle">
                                            <b class="jt-filter__bundle-title">규모 전체</b>
                                            <div class="jt-filter__bundle-list">
                                            <label class="jt-filter__bundle-item jt-filter--entire <?php echo (empty($this->get_param('business'))) ? 'jt-filter--default' : '' ?>">
                                                    <input type="radio" name="business" value="" <?php Utils::checked(empty($this->get_param('business')), true); ?> />
                                                    <span class="jt-typo-en--09" lang="en">전체</span>
                                                </label>
                                                <?php foreach (StatusLabel::get('portfolio_business') as $key => $item): ?>
                                                    <label class="jt-filter__bundle-item <?php echo ($this->get_param('business') == $key) ? 'jt-filter--default' : '' ?>">
                                                        <input type="radio" name="business" value="<?php echo $key; ?>" <?php Utils::checked($this->get_param('business'), $key); ?> />
                                                        <span class="jt-typo-en--09" lang="en">
                                                            <?php echo $item; ?>
                                                        </span>
                                                    </label>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>   
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="jt-filter__btn">
                            <button type="button" class="jt-filter--clear">
                                <span class="jt-typo--05">초기화</span>
                            </button>
                            <button type="submit" class="jt-filter--action">
                                <span class="jt-typo--05">적용하기</span>
                            </button>
                        </div>
                        <button type="button" class="jt-filter--close">
                            <i class="jt-guide--icon">
                                <svg width="34" height="34" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M32 2L2.30152 31.6985" stroke="#bbb" stroke-width="3"/>
                                    <path d="M2 2L31.6985 31.6985" stroke="#bbb" stroke-width="3"/>
                                </svg>
                            </i>
                        </button>
                    </div>
                </div>
            </div>
        </form>

        <form id="frm_search" autocomplete="off" action="<?php echo $_SERVER[ "PHP_SELF" ]; ?>">
            <input type="hidden" name="sort" value="<?php echo $this->get_param('sort', Utils::get('default_sort', $settings)); ?>" />

            <div class="jt-filter jt-filter__nav">
                <div class="jt-filter--basic">
                    <div class="jt-category">
                        <?php if (Utils::get('use_industry', $settings)): ?>
                            <div class="jt-selectric__wrap" data-select="업종 전체">
                                <select name="industry" class="jt-selectric">
                                    <option value="">업종 전체</option>
                                    <?php foreach ($industries as $item): ?>
                                        <option value="<?php Utils::the('id', $item); ?>" <?php Utils::selected($this->get_param('industry'), Utils::get('id', $item)); ?>>
                                            <?php Utils::the('name', $item); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select><!-- .jt-selectric -->
                            </div><!-- .jt-selectric__wrap -->
                        <?php endif; ?>

                        <?php if (Utils::get('use_solution', $settings)): ?>
                            <div class="jt-selectric__wrap" data-select="솔루션 전체">
                                <select name="solution" class="jt-selectric">
                                    <option value="">솔루션 전체</option>
                                    <?php foreach ($solutions as $item): ?>
                                        <option value="<?php Utils::the('id', $item); ?>" <?php Utils::selected($this->get_param('solution'), Utils::get('id', $item)); ?>>
                                            <?php Utils::the('name', $item); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select><!-- .jt-selectric -->
                            </div><!-- .jt-selectric__wrap -->
                        <?php endif; ?>

                        <?php if (Utils::get('use_field', $settings)): ?>
                            <div class="jt-selectric__wrap" data-select="솔루션 전체">
                                <select name="type" class="jt-selectric">
                                    <option value="">분야 전체</option>
                                    <?php foreach (StatusLabel::get('parts_type') as $key => $item): ?>
                                        <option value="<?php echo $key; ?>" <?php Utils::selected($this->get_param('type'), $key); ?>>
                                            <?php echo $item; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select><!-- .jt-selectric -->
                            </div><!-- .jt-selectric__wrap -->
                        <?php endif; ?>

                        <?php if (Utils::get('filter', $settings)): $tmp_filter = Utils::get('filter', $settings); ?>
                            <?php if ('newsletter' === Utils::get('page', $tmp_filter)): ?>
                                <div class="jt-checkbox__wrap">
                                    <div class="jt-checkbox">
                                        <label>
                                            <input type="checkbox" name="<?php Utils::the('key', $tmp_filter); ?>" value="<?php Utils::the('value', $tmp_filter); ?>" <?php Utils::checked($this->get_param(Utils::get('key', $tmp_filter)), Utils::get('value', $tmp_filter)); ?> />
                                            <span class="jt-typo--07"><?php Utils::the('label', $tmp_filter); ?></span>
                                        </label>
                                    </div><!-- .jt-checkbox -->
                                </div><!-- .jt-checkbox__wrap -->
                            <?php else: ?>
                                <div class="jt-selectric__wrap" data-select="규모 전체">
                                    <select name="business" class="jt-selectric">
                                        <option value="">규모 전체</option>
                                        <?php foreach (StatusLabel::get('portfolio_business')  as $key => $item): ?>
                                            <option value="<?php echo $key; ?>" <?php Utils::selected($this->get_param('business'), $key); ?>>
                                                <?php echo $item; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select><!-- .jt-selectric -->
                                </div><!-- .jt-selectric__wrap -->
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php if (Utils::get('sort', $settings)): ?>
                            <div class="jt-sort">
                                <?php foreach (Utils::get('sort', $settings, array()) as $value => $label): ?>
                                    <button class="jt-sort__btn jt-sort--newest <?php echo ($this->get_param('sort', Utils::get('default_sort', $settings)) == $value ? 'selected' : ''); ?>" data-value="<?php echo $value; ?>">
                                        <span class="jt-typo--07"><?php echo $label; ?></span>
                                        <?php if ($this->get_param('sort', Utils::get('default_sort', $settings)) == $value): ?>
                                            <i class="jt-guide--icon">
                                                <svg width="14" height="11" viewBox="0 0 14 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 4.92857L4.81096 9.5L13 1.5" stroke="#111" stroke-width="2" />
                                                </svg>
                                            </i><!-- .jt-guide--icon -->
                                        <?php endif; ?>
                                    </button><!-- .jt-sort__btn -->
                                <?php endforeach; ?>
                            </div><!-- .jt-sort -->
                        <?php endif; ?>
                    </div><!-- .jt-category -->

                    <div class="jt-search">
                        <div class="jt-search__bundle">
                            <div class="jt-search__field">
                                <input id="jt-search__input" class="jt-search__input jt-typo--07" name="search" type="text" value="<?php $this->the_param('search'); ?>" />
                                <label for="jt-search__input" class="jt-search__label jt-typo--07"><?php Utils::the('search_placeholder', $settings); ?></label>
                            </div><!-- .jt-search__field -->

                            <button type="submit" class="jt-search__submit">
                                <span class="sr-only">검색</span>
                                <i class="jt-guide--icon">
                                    <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M10.5 17.5C14.0899 17.5 17 14.5899 17 11C17 7.41015 14.0899 4.5 10.5 4.5C6.91015 4.5 4 7.41015 4 11C4 14.5899 6.91015 17.5 10.5 17.5Z" stroke="#aaa" stroke-width="2" stroke-miterlimit="10" />
                                        <path d="M15 15.0166L20.5 20" stroke="#aaa" stroke-width="2" stroke-miterlimit="10" />
                                    </svg>
                                </i><!-- .jt-guide--icon -->
                            </button><!-- .jt-search__submit -->
                            <button type="button" class="jt-search__reset">
                                <span class="sr-only">검색 초기화</span>
                                <i class="jt-guide--icon">
                                    <svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 24 24" xml:space="preserve">
                                        <path d="M12,3c-5,0-9,4-9,9s4,9,9,9s9-4,9-9S17,3,12,3z M16.3,14.9l-1.4,1.4L12,13.4l-2.8,2.8l-1.4-1.4l2.8-2.8L7.8,9.2l1.4-1.4
                                        l2.8,2.8l2.8-2.8l1.4,1.4L13.4,12L16.3,14.9z"/>
                                    </svg>
                                </i><!-- .jt-guide--icon -->
                            </button><!-- .jt-search__reset -->
                            <?php if (Utils::get('solution_keyword', $settings)): ?>
                                <div class="jt-search__popup">
                                    <a href="#jt-popup--solution" class="jt-search__popup-btn jt-popup__btn">
                                        <i class="jt-guide--icon">
                                            <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="12" cy="12.5" r="8" stroke="#888" stroke-width="2"/>
                                                <path d="M12 11.5L12 16.5" stroke="#888" stroke-width="2"/>
                                                <mask id="path-3-inside-2" fill="white">
                                                <ellipse cx="12" cy="9.5" rx="1" ry="1"/>
                                                </mask>
                                                <ellipse cx="12" cy="9.5" rx="1" ry="1" fill="#888"/>
                                                <path d="M11 9.5C11 8.94772 11.4477 8.5 12 8.5L12 12.5C13.6569 12.5 15 11.1569 15 9.5L11 9.5ZM12 8.5C12.5523 8.5 13 8.94772 13 9.5L9 9.5C9 11.1569 10.3431 12.5 12 12.5L12 8.5ZM13 9.5C13 10.0523 12.5523 10.5 12 10.5L12 6.5C10.3431 6.5 9 7.84315 9 9.5L13 9.5ZM12 10.5C11.4477 10.5 11 10.0523 11 9.5L15 9.5C15 7.84315 13.6569 6.5 12 6.5L12 10.5Z" fill="transparent" mask="url(#path-3-inside-2)"/>
                                            </svg>
                                        </i><!-- .jt-guide--icon -->
                                        <span class="jt-typo--09">솔루션 키워드 알아보기</span>
                                    </a><!-- .jt-search__popup-btn -->
                                </div><!-- .jt-search__popup -->
                            <?php endif; ?>
                        </div><!-- .jt-search__bundle -->
                    </div><!-- .jt-search -->
                </div>

                <div class="jt-filter--sticky">
                    <div class="jt-sticky__head">
                        <div class="wrap">
                            <div class="jt-sticky__category">
                                <div class="jt-sticky__category-btn">
                                    <a href="#">
                                        <?php if (Utils::get('use_industry', $settings)): ?>
                                            <span class="jt-typo--09"><?php Utils::the('name', $current_industry, '업종 전체'); ?></span>
                                        <?php endif; ?>

                                        <?php if (Utils::get('use_solution', $settings)): ?>
                                            <span class="jt-typo--09"><?php Utils::the('name', $current_solution, '솔루션 전체'); ?></span>
                                        <?php endif; ?>

                                        <?php if (Utils::get('use_field', $settings)): ?>
                                            <span class="jt-typo--09">
                                                <?php if (empty($this->get_param('type'))): ?>
                                                    분야 전체
                                                <?php else: ?>
                                                    <span class="jt-typo--09"><?php echo StatusLabel::get('parts_type', $this->get_param('type')); ?></span>

                                                <?php endif; ?>
                                            </span>
                                        <?php endif; ?>

                                        <?php if (Utils::get('filter', $settings)): $tmp_filter = Utils::get('filter', $settings); ?>
                                            <?php if ('newsletter' !== Utils::get('page', $tmp_filter)): ?>
                                                <span class="jt-typo--09">
                                                    <?php if (empty($this->get_param('business'))): ?>
                                                        규모 전체
                                                    <?php else: ?>
                                                        <span class="jt-typo--09"><?php echo StatusLabel::get('portfolio_business', $this->get_param('business')); ?></span>

                                                    <?php endif; ?>
                                                </span>    
                                            <?php endif; ?>
                                        <?php endif; ?>

                                        <i class="jt-guide--icon">
                                            <svg width="10" height="8" viewBox="0 0 10 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 1.5L5.05063 5.5L9 1.5" stroke="#fff" stroke-width="2" stroke-miterlimit="10" />
                                            </svg>
                                        </i>
                                    </a>
                                </div>
                                
                                <?php if (Utils::get('filter', $settings)): $tmp_filter = Utils::get('filter', $settings); ?>
                                    <?php if ('newsletter' === Utils::get('page', $tmp_filter)): ?>
                                        <div class="jt-sticky__checkbox jt-checkbox">
                                            <label>
                                                <input type="checkbox" name="<?php Utils::the('key', $tmp_filter); ?>" value="<?php Utils::the('value', $tmp_filter); ?>" <?php Utils::checked($this->get_param(Utils::get('key', $tmp_filter)), Utils::get('value', $tmp_filter)); ?> />
                                                <span class="jt-typo--09"><?php Utils::the('label', $tmp_filter); ?></span>
                                            </label>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>

                            <div class="jt-sticky__field">
                                <div class="jt-search__bundle">
                                    <div class="jt-search__field">
                                        <input id="jt-search__input--sticky" class="jt-search__input jt-typo--09" data-type="search" type="text" value="<?php $this->the_param('search'); ?>" />
                                        <label for="jt-search__input--sticky" class="jt-search__label jt-typo--09"><?php Utils::the('search_placeholder', $settings); ?></label>
                                    </div><!-- .jt-search__field -->

                                    <button type="submit" class="jt-search__submit">
                                        <span class="sr-only">검색</span>
                                        <i class="jt-guide--icon">
                                            <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M10.5 17.5C14.0899 17.5 17 14.5899 17 11C17 7.41015 14.0899 4.5 10.5 4.5C6.91015 4.5 4 7.41015 4 11C4 14.5899 6.91015 17.5 10.5 17.5Z" stroke="#aaa" stroke-width="2" stroke-miterlimit="10" />
                                                <path d="M15 15.0166L20.5 20" stroke="#aaa" stroke-width="2" stroke-miterlimit="10" />
                                            </svg>
                                        </i><!-- .jt-guide--icon -->
                                    </button><!-- .jt-search__submit -->
                                    <button type="button" class="jt-search__reset">
                                        <span class="sr-only">검색 초기화</span>
                                        <i class="jt-guide--icon">
                                            <svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 24 24" xml:space="preserve">
                                                <path d="M12,3c-5,0-9,4-9,9s4,9,9,9s9-4,9-9S17,3,12,3z M16.3,14.9l-1.4,1.4L12,13.4l-2.8,2.8l-1.4-1.4l2.8-2.8L7.8,9.2l1.4-1.4
                                                l2.8,2.8l2.8-2.8l1.4,1.4L13.4,12L16.3,14.9z"/>
                                            </svg>
                                        </i><!-- .jt-guide--icon -->
                                    </button><!-- .jt-search__reset -->
                                </div><!-- .jt-search__bundle -->
                            </div>
                        </div>
                    </div>
                    <div class="jt-sticky__accordion">
                        <div class="wrap">
                            <div class="jt-sticky__accordion-content">
                                <?php if (Utils::get('use_industry', $settings)): ?>
                                    <div class="jt-sticky__accordion-item">
                                        <b class="jt-sticky__category-title jt-typo--08">업종</b>
                                        <div class="jt-sticky__category-list">
                                            <a href="#" class="jt-sticky__category-item jt-typo-en--09 <?php echo (empty($this->get_param('industry')) ? 'jt-sticky__category--selected' : ''); ?>" lang="en" data-type="industry" data-id="">
                                                <span>전체</span>
                                            </a>
                                            <?php foreach ($industries as $item): ?>
                                                <a href="#" class="jt-sticky__category-item jt-typo-en--09 <?php echo ($this->get_param('industry') == Utils::get('id', $item) ? 'jt-sticky__category--selected' : ''); ?>" lang="en" data-type="industry" data-id="<?php Utils::the('id', $item); ?>">
                                                    <span><?php Utils::the('name', $item); ?></span>
                                                </a>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if (Utils::get('use_solution', $settings)): ?>
                                    <div class="jt-sticky__accordion-item">
                                        <b class="jt-sticky__category-title jt-typo--08">솔루션</b>
                                        <div class="jt-sticky__category-list">
                                            <a href="#" class="jt-sticky__category-item jt-typo-en--09 <?php echo (empty($this->get_param('solution')) ? 'jt-sticky__category--selected' : ''); ?>" lang="en" data-type="solution" data-id="">
                                                <span>전체</span>
                                            </a>
                                            <?php foreach ($solutions as $item): ?>
                                                <a href="#" class="jt-sticky__category-item jt-typo-en--09 <?php echo ($this->get_param('solution') == Utils::get('id', $item) ? 'jt-sticky__category--selected' : ''); ?>" data-type="solution" data-id="<?php Utils::the('id', $item); ?>" lang="en">
                                                    <span><?php Utils::the('name', $item); ?></span>
                                                </a>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if (Utils::get('use_field', $settings)): ?>
                                    <div class="jt-sticky__accordion-item">
                                        <b class="jt-sticky__category-title jt-typo--08">분야</b>
                                        <div class="jt-sticky__category-list">
                                            <a href="#" class="jt-sticky__category-item jt-typo-en--09 <?php echo (empty($this->get_param('type')) ? 'jt-sticky__category--selected' : ''); ?>" lang="en" data-type="type" data-id="">
                                                <span>전체</span>
                                            </a>
                                            <?php foreach (StatusLabel::get('parts_type') as $key => $item): ?>
                                                <a href="#" class="jt-sticky__category-item jt-typo-en--09 <?php echo ($this->get_param('type') == $key ? 'jt-sticky__category--selected' : ''); ?>" data-type="type" data-id="<?php echo $key; ?>" lang="en">
                                                    <span><?php echo $item; ?></span>
                                                </a>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if (Utils::get('filter', $settings)): $tmp_filter = Utils::get('filter', $settings); ?>
                                    <?php if ('newsletter' !== Utils::get('page', $tmp_filter)): ?>
                                        <div class="jt-sticky__accordion-item">
                                            <b class="jt-sticky__category-title jt-typo--08">규모</b>
                                            <div class="jt-sticky__category-list">
                                                <a href="#" class="jt-sticky__category-item jt-typo-en--09 <?php echo (empty($this->get_param('business')) ? 'jt-sticky__category--selected' : ''); ?>" lang="en" data-type="business" data-id="">
                                                    <span>전체</span>
                                                </a>
                                                <?php foreach (StatusLabel::get('portfolio_business') as $key => $item): ?>
                                                    <a href="#" class="jt-sticky__category-item jt-typo-en--09 <?php echo ($this->get_param('business') == $key ? 'jt-sticky__category--selected' : ''); ?>" data-type="business" data-id="<?php echo $key; ?>" lang="en">
                                                        <span><?php echo $item; ?></span>
                                                    </a>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <?php
    }


    public function pagination($show_pages = 0)
    {
        $current = max(1, intVal($this->page));
        $total_pages = 1;
        try {
            $total_pages = max(1, ceil(intVal($this->totalCount) / intVal($this->rpp)));
        } catch (Exception $e) {
            $total_pages = 1;
        }

        if ($show_pages == 0) {
            $show_pages = (Utils::is_mobile() ? 3 : 5);
        }

        $start = max(1, (floor(($current - 1) / $show_pages) * $show_pages) + 1); // 시작 페이지
        $end = min($total_pages, $start + $show_pages - 1); // 종료 페이지
        $before = max(1, $current - 1); // 이전 페이지
        $next = min($total_pages, $current + 1); // 다음 페이지

        ob_start();
        ?>
        <div class="jt-pagination" style="opacity: 1;">
            <?php if ($total_pages > 1): ?>
                <?php if ($total_pages > 1 && $current > 1): ?>
                    <a class="jt-pagination--first jt-pagination__numbers" href="<?php echo Utils::get_querystring('?', array_merge($this->params, array('page' => 1))); ?>">
                        <span class="sr-only">First</span>
                        <i class="jt-guide--icon">
                            <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M0 0H2V10H0V0Z" fill="#111111" />
                                <path d="M9 9L5 4.94937L9 1" stroke="#111111" stroke-width="2" stroke-miterlimit="10" />
                            </svg>
                        </i>
                    </a>
                    <a class="jt-pagination--prev jt-pagination__numbers" href="<?php echo Utils::get_querystring('?', array_merge($this->params, array('page' => $before))); ?>">
                        <span class="sr-only">Prev</span>
                        <i class="jt-guide--icon">
                            <svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6 9L2 4.94937L6 1" stroke="#111111" stroke-width="2" stroke-miterlimit="10" />
                            </svg>
                        </i>
                    </a>
                <?php endif; ?>

                <?php foreach (range($start, $end) as $i): ?>
                    <?php if ($i == $current): ?>
                        <span class="jt-pagination--current jt-pagination__numbers jt-typo-en--06" lang="en">
                            <?php echo $i; ?>
                        </span>
                    <?php else: ?>
                        <a class="jt-pagination__numbers jt-typo-en--06" lang="en" href="<?php echo Utils::get_querystring('?', array_merge($this->params, array('page' => $i))); ?>"><?php echo $i; ?></a>
                    <?php endif; ?>
                <?php endforeach; ?>

                <?php if ($total_pages > 1 && $current < $total_pages): ?>
                    <a class="jt-pagination--next jt-pagination__numbers" href="<?php echo Utils::get_querystring('?', array_merge($this->params, array('page' => $next))); ?>">
                        <span class="sr-only">Next</span>
                        <i class="jt-guide--icon">
                            <svg width="8" height="11" viewBox="0 0 8 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1.5 9.5L5.5 5.44937L1.5 1.5" stroke="#111" stroke-width="2" stroke-miterlimit="10" />
                            </svg>
                        </i>
                    </a>
                    <a class="jt-pagination--last jt-pagination__numbers" href="<?php echo Utils::get_querystring('?', array_merge($this->params, array('page' => $total_pages))); ?>">
                        <span class="sr-only">Last</span>
                        <i class="jt-guide--icon">
                            <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10 0H8V10H10V0Z" fill="#111" />
                                <path d="M1 9L5 4.94937L1 1" stroke="#111" stroke-width="2" stroke-miterlimit="10" />
                            </svg>
                        </i>
                    </a>
                <?php endif; ?>
            <?php else: ?>
                <span class="jt-pagination--current jt-pagination__numbers jt-typo-en--06" lang="en">1</span>
            <?php endif; ?>
        </div>
        <?php
        return ob_get_clean();
    }

    public function loadmore($page_name = 'page', $wrapper = '')
    {
        $current = max(1, intVal($this->page));
        $total_pages = 1;
        try {
            $total_pages = max(1, ceil(intVal($this->totalCount) / intVal($this->rpp)));
        } catch (Exception $e) {
            $total_pages = 1;
        }
        $next = min($total_pages, $current + 1); // 다음 페이지

        if ($total_pages > $current) {
            ob_start();
            ?>
            <div class="jt-loadmore" id="jt-loadmore">
                <a class="jt-loadmore__btn" href="<?php echo Utils::get_querystring('?', array_merge($this->params, array($page_name => $next))); ?>" data-loadmore-list="<?php echo $wrapper; ?>">
                    <figure class="jt-loadmore__icon">
                        <i class="jt-guide--icon">
                            <svg width="64" height="64" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect y="31" width="64" height="3" fill="#bbb" />
                                <rect x="34" width="64" height="3" transform="rotate(90 34 0)" fill="#bbb" />
                            </svg>
                        </i><!-- .jt-guide--icon -->
                    </figure><!-- .jt-loadmore__icon -->
                    <span class="jt-typo-en--06">더 보기 <b lang="en" class="jt-loadmore__count">(<?php echo min($current * $this->rpp, $this->totalCount); ?>/<?php echo $this->totalCount; ?>)</b></span>
                    <div class="jt-loadmore__spinner">
                        <div class="jt-loadmore__spinner_ball_01"></div>
                        <div class="jt-loadmore__spinner_ball_02"></div>
                        <div class="jt-loadmore__spinner_ball_03"></div>
                    </div><!-- .jt-loadmore__spinner -->
                </a><!-- .jt-loadmore__btn -->
            </div><!-- .jt-loadmore -->
            <?php
            return ob_get_clean();
        } else {
            return null;
        }
    }

    public function admin_pagination($show_pages = 10)
    {
        $current = max(1, intVal($this->page));
        $total_pages = 1;
        try {
            $total_pages = max(1, ceil(intVal($this->totalCount) / intVal($this->rpp)));
        } catch (Exception $e) {
            $total_pages = 1;
        }

        $start = max(1, (floor(($current - 1) / $show_pages) * $show_pages) + 1); // 시작 페이지
        $end = min($total_pages, $start + $show_pages - 1); // 종료 페이지
        $before = max(1, $current - 1); // 이전 페이지
        $next = min($total_pages, $current + 1); // 다음 페이지

        ob_start();
        ?>
        <ul class="pagination">
            <li>
                <a href="<?php echo Utils::get_querystring('?', array_merge($this->params, array('page' => 1))); ?>">처음</a>
            </li>
            <li>
                <a href="<?php echo Utils::get_querystring('?', array_merge($this->params, array('page' => $before))); ?>">이전</a>
            </li>
            <?php foreach (range($start, $end) as $i): ?>
                <li class="<?php echo ($i == $current ? 'active' : ''); ?>">
                    <a href="<?php echo Utils::get_querystring('?', array_merge($this->params, array('page' => $i))); ?>">
                        <?php echo $i; ?>
                    </a>
                </li>
            <?php endforeach; ?>
            <li>
                <a href="<?php echo Utils::get_querystring('?', array_merge($this->params, array('page' => $next))); ?>">다음</a>
            </li>
            <li>
                <a href="<?php echo Utils::get_querystring('?', array_merge($this->params, array('page' => $total_pages))); ?>">끝</a>
            </li>
        </ul>
        <?php
        return ob_get_clean();
    }

    public static function single_pagination($params, $echo = true)
    {
        ob_start();
        ?>
        <div class="single-pagination">
            <div class="single__pagination-item single-pagination--prev">
                <b lang="en" class="single__pagination-type jt-typo-en--06">
                    <span>PREV</span>
                </b>
                <div class="single-pagination__link">
                    <?php if (Utils::get('prev', $params)): ?>
                        <a href="<?php Utils::the('link', $params['prev']); ?>" lang="en" class="jt-typo-en--07"><?php Utils::the('title', $params['prev']); ?></a>
                    <?php else: ?>
                        <span lang="en" class="jt-typo-en--07">이전 글이 없습니다.</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="single__pagination-item single-pagination--next">
                <b lang="en" class="single__pagination-type jt-typo-en--06">
                    <span>NEXT</span>
                </b>
                <div class="single-pagination__link">
                    <?php if (Utils::get('next', $params)): ?>
                        <a href="<?php Utils::the('link', $params['next']); ?>" lang="en" class="jt-typo-en--07"><?php Utils::the('title', $params['next']); ?></a>
                    <?php else: ?>
                        <span lang="en" class="jt-typo-en--07">다음 글이 없습니다.</span>
                    <?php endif; ?>
                </div>
            </div>
        </div><!-- .single-pagination -->
        <?php
        $result = ob_get_clean();

        if ($echo === true) {
            echo $result;
        } else {
            return $result;
        }
    }
}
