<?php
class PartnerRepository extends BaseRepository
{
    protected $table = 'tbl_partner';
    protected $primaryKey = 'tp_seq';

    private $memberTable = 'tbl_member';
    private $portfolioTable = 'jt_portfolio';
    private $solutionTable = 'jt_solution';
    private $partnerMemberTable = 'jt_partner_member';
    private $partnerMailCountTable = 'jt_partner_mail_count';
    private $partnerDownloadCountTable = 'jt_partner_download_count';

    public function search_by_filter($params, $paging)
    {
        $query = "  SELECT SQL_CALC_FOUND_ROWS p.*, COUNT(DISTINCT pf.id) AS `portfolio_cnt`
                    FROM tbl_partner AS p
                        LEFT JOIN jt_portfolio AS pf ON pf.author = p.tp_seq AND pf.status = 'Y'
                    WHERE 1=1
                        AND p.status = 'Y'
                    GROUP BY p.tp_seq
                    ORDER BY portfolio_cnt DESC
        ";
    }

    public function search($params, $paging)
    {
        $this->db->where('tp.status', 'Y');

        if (Utils::get('show', $params)) {
            $this->db->where('tp.tp_show', Utils::get('show', $params));
        }

        if (Utils::get('search_name', $params)) {
            $this->db->where('tp.tp_name', '%' . str_replace(' ', '%', Utils::get('search_name', $params)) . '%', 'LIKE');
        }

        if (Utils::get('scale', $params)) {
            $this->db->where('pf.scale', Utils::get('scale', $params));
            $this->db->having('portfolio_cnt', 0, '>');
        }

        if (Utils::get('solution', $params)) {
            $this->db->where('pf.solution', Utils::get('solution', $params));
            $this->db->having('portfolio_cnt', 0, '>');
        }

        if (!empty(Utils::get('period_start', $params))) {
            $this->db->where('DATE(tp.regdate)', Utils::get('period_start', $params), '>=');
        }

        if (!empty(Utils::get('period_end', $params))) {
            $this->db->where('DATE(tp.regdate)', Utils::get('period_end', $params), '<=');
        }

        if (Utils::get('search', $params)) {
            $search = '%' . str_replace(' ', '%', Utils::get('search', $params)) . '%';

            $this->db->where(
                "(tp.tp_name LIKE ? OR tp.tp_content LIKE ? OR tp.tp_ceo LIKE ? OR (pf.solution > 0 AND cs.name) LIKE ? OR (pf.solution > 0 AND pf.solution_description LIKE ?))", array(
                $search,
                $search,
                $search,
                $search,
                $search
            ));
        }

        if (Utils::get('sort', $params) == 'recent') {
            $this->db->orderBy('tp.regdate', 'DESC');
        } else {
            $this->db->orderBy('portfolio_cnt', 'DESC');
        }
        $this->db->orderBy('tp.tp_seq', 'DESC');

        $this->db->join("{$this->memberTable} AS `tm`", "tp.tp_seq = tm.tm_refPartner AND tm.tm_isDel = 'FALSE'", 'INNER');
        $this->db->join("{$this->portfolioTable} AS `pf`", "pf.author = tp.tp_seq AND pf.status = 'Y' AND pf.is_show = 'Y'", 'LEFT');
        $this->db->join("{$this->solutionTable} AS `cs`", "cs.id = pf.solution", 'LEFT');

        $this->db->groupBy('tp.tp_seq');

        $result = $this->db->withTotalCount()->get("{$this->table} AS `tp`", $paging, 'tp.*, tm.*, COUNT(DISTINCT pf.id) AS `portfolio_cnt`');
        $total_count = $this->db->totalCount;

        return array($result, $total_count);
    }

    public function get($id)
    {
        $this->db->join("{$this->memberTable} AS `tm`", 'tm.tm_refPartner = tp.tp_seq');
        $this->db->join("{$this->portfolioTable} AS `pf`", "pf.author = tp.tp_seq AND pf.status = 'Y' AND pf.is_show = 'Y'", 'LEFT');

        $this->db->where('tp.tp_seq', $id);
        $this->db->groupBy('tp.tp_seq');

        return $this->db->getOne("{$this->table} AS `tp`", "tp.*, tm.*, COUNT(DISTINCT pf.id) AS `portfolio_cnt`");
    }

    public function get_click($params)
    {
        $this->db->where('partner', Utils::get('seq', $params));

        if (!empty(Utils::get('start', $params))) {
            $this->db->where('DATE(created)', Utils::get('start', $params), '>=');
        }

        if (!empty(Utils::get('end', $params))) {
            $this->db->where('DATE(created)', Utils::get('end', $params), '<=');
        }

        $this->db->withTotalCount()->get($this->partnerMailCountTable);
        $total_count = $this->db->totalCount;

        return $total_count;
    }

    public function get_download($params)
    {
        $this->db->where('partner', Utils::get('seq', $params));

        if (!empty( Utils::get('start', $params))) {
            $this->db->where('DATE(created)', Utils::get('start', $params), '>=');
        }

        if (!empty(Utils::get('end', $params))) {
            $this->db->where('DATE(created)', Utils::get('end', $params), '<=');
        }

        $this->db->withTotalCount()->get($this->partnerMailCountTable);
        $total_count = $this->db->totalCount;

        return $total_count;
    }

    /*
    public function get_partner_member($id)
    {
        $this->db->where('status', 'Y');

        if (!empty($id)) {
            $this->db->where('partner', $id);
        }
        
        $this->db->orderBy('id', 'ASC');
        $result = $this->db->withTotalCount()->get($this->partnerMemberTable);
        $total_count = $this->db->totalCount;

        return array($result, $total_count);
    }
    */

}
