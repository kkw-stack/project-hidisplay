<?php
class AdminLoggerRepository extends BaseRepository
{
    protected $table = 'tbl_manage_log';
    protected $primaryKey = 'mlseq';
    private $memberTable = 'tbl_manager_member';

    public function search($params, $paging)
    {
        if (!empty($params['s_date'])) {
            $this->db->where('DATE(ml_act_date)', $params['s_date'], '>=');
        }

        if (!empty($params['e_date'])) {
            $this->db->where('DATE(ml_act_date)', $params['e_date'], '<=');
        }

        $this->db->join("{$this->memberTable} AS `tmm`", 'tmm.mm_seq = tml.ml_mm_seq', 'LEFT');
        $this->db->orderBy('ml_act_date', 'DESC');
        $this->db->orderBy($this->primaryKey, 'DESC');
        $list = $this->db->withTotalCount()->get("{$this->table} AS `tml`", $paging);
        $total_count = $this->db->totalCount;

        return array($list, $total_count);
    }
}
