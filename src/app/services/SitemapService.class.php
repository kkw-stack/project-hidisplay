<?php
class SitemapService
{
    private $portfolioService;
    private $partnerService;
    private $newsService;
    private $noticeService;
    private $eventService;
    private $categoryService;
    private $domain;

    public function __construct(
        PortfolioService $portfolioService,
        PartnerService $partnerService,
        NewsService $newsService,
        NoticeService $noticeService,
        EventService $eventService,
        CategoryService $categoryService,
        Config $config
    ) {
        $this->portfolioService = $portfolioService;
        $this->partnerService = $partnerService;
        $this->newsService = $newsService;
        $this->noticeService = $noticeService;
        $this->eventService = $eventService;
        $this->categoryService = $categoryService;

        $this->domain = $config->get('domain');
        $this->domain = 'https://wedisplay.solutions';
    }

    public function generate_all() {
        try {
            $this->generate_portfolio_list();
            $this->generate_portfolio();

            $this->generate_partner_list();
            $this->generate_partner();

            $this->generate_newscast_list();
            $this->generate_newscast();

            $this->generate_notice();
            $this->generate_event();
        } catch (Exception $e) {
            Utils::pre($e);
        }
    }

    public function generate_portfolio_list()
    {
        $industries = $this->categoryService->search('I');
        $solutions = $this->categoryService->search('S');

        $filtered_urls = [];

        foreach ($industries as $industry) {
            if ($this->portfolioService->search(['industry' => Utils::get('id', $industry), 'show' => 'Y'], 1)[1] > 0) {
                $filtered_urls[] = [
                    'url'      => $this->domain . '/collab/portfolio/portfolio_custom_list?industry=' . Utils::get('id', $industry),
                    'datetime' => Utils::get('created', $industry) ? Utils::get_date('created', $industry, 'c') : date('c'),
                ];
            }
        }

        foreach ($solutions as $solution) {
            if ($this->portfolioService->search(['solution' => Utils::get('id', $solution), 'show' => 'Y'], 1)[1] > 0) {
                $filtered_urls[] = [
                    'url'      => $this->domain . '/collab/portfolio/portfolio_custom_list?solution=' . Utils::get('id', $solution),
                    'datetime' => Utils::get('created', $solution) ? Utils::get_date('created', $solution, 'c') : date('c'),
                ];
            }
        }

        if (!empty($industries) && !empty($solutions)) {
            foreach ($industries as $industry) {
                foreach ($solutions as $solution) {
                    if ($this->portfolioService->search(['industry' => Utils::get('id', $industry), 'solution' => Utils::get('id', $solution), 'show' => 'Y'], null)[1] > 0) {
                        $filtered_urls[] = [
                            'url'      => $this->domain . '/collab/portfolio/portfolio_custom_list?industry=' . Utils::get('id', $industry) . '&solution=' . Utils::get('id', $solution),
                            'datetime' => Utils::get('created', $industry) > Utils::get('created', $solution) ? Utils::get_date('created', $industry, 'c') : Utils::get_date('created', $solution, 'c'),
                        ];
                    }
                }
            }
        }

        return $this->generate_xml_data('sitemap-portfolio-list.xml', $filtered_urls);
    }

    public function generate_portfolio()
    {
        $data = $this->portfolioService->search(['show' => 'Y',], null)[0];
        $result = array_map(function ($item) {
            return [
                'url'      => $this->domain . '/collab/portfolio/portfolio_view?seq=' . Utils::get('id', $item),
                'datetime' => Utils::get('created', $item) ? Utils::get_date('created', $item, 'c') : Utils::get_date('regdate', $item, 'c'),
            ];
        }, $data);

        return $this->generate_xml_data('sitemap-portfolio.xml', $result);
    }

    public function generate_partner_list()
    {
        $solutions = $this->categoryService->search('S');

        $filtered_urls = [];

        foreach ($solutions as $solution) {
            if ($this->partnerService->search(['solution' => Utils::get('id', $solution), 'show' => 'Y'], 1)[1] > 0) {
                $filtered_urls[] = [
                    'url'      => $this->domain . '/collab/partner/partner_list?solution=' . Utils::get('id', $solution),
                    'datetime' => Utils::get('created', $solution) ? Utils::get_date('created', $solution, 'c') : date('c'),
                ];
            }
        }

        return $this->generate_xml_data('sitemap-partner-list.xml', $filtered_urls);
    }

    public function generate_partner()
    {
        $data = $this->partnerService->search(['show' => 'Y'], null)[0];

        $result = array_map(function ($item) {
            return [
                'url'      => $this->domain . '/collab/partner/partner_view?seq=' . Utils::get('tp_seq', $item),
                'datetime' => Utils::get_date('regdate', $item, 'c'),
            ];
        }, $data);

        return $this->generate_xml_data('sitemap-partner.xml', $result);
    }

    public function generate_newscast_list()
    {
        $industries = $this->categoryService->search('I');
        $solutions = $this->categoryService->search('S');

        $filtered_urls = [];

        foreach ($industries as $industry) {
            if ($this->newsService->search(['industry' => Utils::get('id', $industry), 'show' => 'Y'], 1)[1] > 0) {
                $filtered_urls[] = [
                    'url'      => $this->domain . '/collab/newsletter/newsletter_list?industry=' . Utils::get('id', $industry),
                    'datetime' => Utils::get('created', $industry) ? Utils::get_date('created', $industry, 'c') : date('c'),
                ];
            }
        }

        foreach ($solutions as $solution) {
            if ($this->newsService->search(['solution' => Utils::get('id', $solution), 'show' => 'Y'], 1)[1] > 0) {
                $filtered_urls[] = [
                    'url'      => $this->domain . '/collab/newsletter/newsletter_list?solution=' . Utils::get('id', $solution),
                    'datetime' => Utils::get('created', $solution) ? Utils::get_date('created', $solution, 'c') : date('c'),
                ];
            }
        }

        if (!empty($industries) && !empty($solutions)) {
            foreach ($industries as $industry) {
                foreach ($solutions as $solution) {
                    if ($this->newsService->search(['industry' => Utils::get('id', $industry), 'solution' => Utils::get('id', $solution), 'show' => 'Y'], 1)[1] > 0) {
                        $filtered_urls[] = [
                            'url'      => $this->domain . '/collab/newsletter/newsletter_list?industry=' . Utils::get('id', $industry) . '&solution=' . Utils::get('id', $solution),
                            'datetime' => Utils::get('created', $industry) > Utils::get('created', $solution) ? Utils::get_date('created', $industry, 'c') : Utils::get_date('created', $solution, 'c'),
                        ];
                    }
                }
            }
        }

        return $this->generate_xml_data('sitemap-newscast-list.xml', $filtered_urls);
    }

    public function generate_newscast()
    {
        $data = $this->newsService->search(['show' => 'Y', 'type' => 'S'], null)[0];

        $result = array_map(function ($item) {
            return [
                'url'      => $this->domain . '/collab/newsletter/newsletter_view?seq=' . Utils::get('id', $item),
                'datetime' => Utils::get_date('created', $item, 'c'),
            ];
        }, $data);

        return $this->generate_xml_data('sitemap-newscast.xml', $result);
    }

    public function generate_notice()
    {
        $data = $this->noticeService->search(['show' => 'Y'], null)[0];

        $result = array_map(function ($item) {
            return [
                'url'      => $this->domain . '/collab/support/notice_view?seq=' . Utils::get('id', $item),
                'datetime' => Utils::get_date('created', $item, 'c'),
            ];
        }, $data);

        return $this->generate_xml_data('sitemap-notice.xml', $result);
    }

    public function generate_event()
    {
        $data = $this->eventService->search(['show' => 'Y'], null)[0];

        $result = array_map(function ($item) {
            return [
                'url'      => $this->domain . '/collab/event/event_view?seq=' . Utils::get('te_seq', $item),
                'datetime' => Utils::get_date('regdate', $item, 'c'),
            ];
        }, $data);

        return $this->generate_xml_data('sitemap-event.xml', $result);
    }

    public function generate_xml_data($filename, $data = [])
    {
        $sitemap = fopen($_SERVER['DOCUMENT_ROOT'] . '/' . $filename, 'w');
        fwrite($sitemap, '<?xml version="1.0" encoding="UTF-8"?>');
        fwrite($sitemap, '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">');
        if (!empty($data)) {
            foreach ($data as $item) {
                $item['url'] = htmlspecialchars($item['url']);
                fwrite($sitemap, "<url><loc>{$item['url']}</loc><lastmod>{$item['datetime']}</lastmod></url>");
            }
        }
        fwrite($sitemap, '</urlset>');
        fclose($sitemap);

        return true;
    }
}
