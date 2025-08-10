<?php
class QuotationRepository extends BaseRepository
{
    protected $table = 'jt_quotation';
    protected $primaryKey = 'id';

    protected $quotation_partner_table = 'jt_quotation_partner';

    public function search($params, $paging)
    {
        if (!empty($params['search_category']) && !empty($params['search'])) {
            $this->db->where($params['search_category'], "%{$params['search']}%", 'LIKE');
        }

        if (!empty($params['search_status'])) {
            $this->db->where('status', $params['search_status']);
        }

        if (empty(Utils::get('secret', $params)) && Utils::get('search_status', $params) != 'S') {
            $this->db->where('status', 'S', '<>');
        }

        if (Utils::get('author', $params)) {
            $this->db->where('author', Utils::get('author', $params));
        }

        if (!empty(Utils::get('period_start', $params))) {
            $this->db->where('DATE(created)', Utils::get('period_start', $params), '>=');
        }

        if (!empty(Utils::get('period_end', $params))) {
            $this->db->where('DATE(created)', Utils::get('period_end', $params), '<=');
        }

        /*
        if (Utils::get('email', $params)) {
            $this->db->where('email', Utils::get('email', $params));
        }
        if (Utils::get('phone', $params)) {
            $this->db->where('phone', Utils::get('phone', $params));
        }
        */

        if (Utils::get('status', $params) == 'new') {
            $this->db->where('answer', null, 'IS');
        }

        $this->db->orderBy('id', 'DESC');
        $result = $this->db->withTotalCount()->get($this->table, $paging);
        $total_count = $this->db->totalCount;

        return array($result, $total_count);
    }

    public function update_status($params)
    {
        $this->db->where('id', $params['seq'])->update($this->table, array('status' => $params['status']));

        if ($this->db->getLastErrno() !== 0) {
            throw new Exception($this->db->getLastError());
        }

        return true;
    }

    public function get_statics_by_period($start, $end)
    {
        $this->db->where('created', null, 'IS NOT');
        $this->db->where('DATE(created)', $start, '>=');
        $this->db->where('DATE(created)', $end, '<=');

        $this->db->groupBy('hh');
        $this->db->orderBy('hh', 'DESC');

        return $this->db->get(
            $this->table,
            null,
            array(
                'DATE(created) AS `hh`',
                'COUNT(HOUR(created)) AS `cnt`',
            )
        );
    }

    public function partner_search($params, $paging)
    {
        $this->db->join("{$this->quotation_partner_table} AS `qp`", 'qn.id = qp.quotation', 'LEFT');

        $this->db->where('qp.partner', Utils::get('partner', $params));

        if (Utils::get('q', $params)) {
            $this->db->where('qp.id', Utils::get('q', $params));
        }
        
        $this->db->orderBy('qp.id', 'DESC');

        $result = $this->db->withTotalCount()->get("{$this->table} as `qn`", $paging, 'qn.*, qp.title as qp_title, qp.content as qp_content, qp.sended, qp.created');
        $total_count = $this->db->totalCount;

        return array($result, $total_count);
    }


    public function quotation_search($params, $paging)
    {
        $this->db->join("{$this->quotation_partner_table} AS `qp`", 'qn.id = qp.quotation', 'LEFT');

        //$this->db->where('qn.email', Utils::get('email', $params));
        //$this->db->where('qn.phone', Utils::get('phone', $params));

        $this->db->where('qn.author', Utils::get('author', $params));

        if (Utils::get('status', $params) == 'complete') {
            $this->db->where('qn.answer', null, 'IS NOT');
            $this->db->where('qp.id', null, 'IS');
        } elseif (Utils::get('status', $params) == 'consult') {
            $this->db->where('qp.id', null, 'IS NOT');
        }

        $column = 'qn.*';

        $this->db->groupBy('qn.id');
        $this->db->orderBy('qn.id', 'DESC');

        $result = $this->db->withTotalCount()->get("{$this->table} as `qn`", $paging, $column);
        $total_count = $this->db->totalCount;

        return array($result, $total_count);
    }

    public function get_partner_count($params)
    {
        $this->db->join("{$this->quotation_partner_table} AS `qp`", 'qn.id = qp.quotation', 'LEFT');

        //$this->db->where('qn.email', Utils::get('email', $params));
        //$this->db->where('qn.phone', Utils::get('phone', $params));

        $this->db->where('qn.author', Utils::get('author', $params));
        
        $result = $this->db->get("{$this->table} as `qn`", null, 'COUNT(DISTINCT qp.quotation) AS total');

        return $result[0];
    }

    public function get_complete_count($params)
    {
        $this->db->join("{$this->quotation_partner_table} AS `qp`", 'qn.id = qp.quotation', 'LEFT');

        //$this->db->where('qn.email', Utils::get('email', $params));
        //$this->db->where('qn.phone', Utils::get('phone', $params));

        $this->db->where('qn.author', Utils::get('author', $params));
        $this->db->where('qn.answer', null, 'IS NOT');
        $this->db->where('qp.id', null, 'IS');
        
        $result = $this->db->get("{$this->table} as `qn`", null, 'COUNT(DISTINCT qn.id) AS total');

        return $result[0];
    }
}
