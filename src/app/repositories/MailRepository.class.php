<?php
class MailRepository extends BaseRepository {
    protected $table = 'tbl_mail_send_list';
    protected $primaryKey = 'tms_seq';
    protected $managerTable = 'tbl_manager_member';

    public function search($params, $paging) {
        if (!empty(Utils::get('search_category', $params))) {
            $this->db->where('tml.tms_type', Utils::get('search_category', $params));
        }

        if (!empty(Utils::get('period_start', $params))) {
            $this->db->where('DATE(tml.tms_regdate)', Utils::get('period_start', $params), '>=');
        }

        if (!empty(Utils::get('period_end', $params))) {
            $this->db->where('DATE(tml.tms_regdate)', Utils::get('period_end', $params), '<=');
        }

        if (Utils::get('search_type', $params) == 'recipient') {
            if (!empty(Utils::get('search', $params))) {
                $this->db->where('tml.tms_email', "%{$params['search']}%", 'LIKE');
            }
        } elseif (Utils::get('search_type', $params) == 'sender') {
            if (!empty(Utils::get('search', $params))) {
                $this->db->where('tmm.mm_id', "%{$params['search']}%", 'LIKE');
            }
        }

        $this->db->orderBy('tms_regdate', 'DESC');
        $this->db->join("{$this->managerTable} AS `tmm`", 'tmm.mm_seq = tml.tms_mmseq', 'LEFT');
        $list = $this->db->withTotalCount()->get("{$this->table} AS `tml`", $paging);
        $total_count = $this->db->totalCount;

        return array($list, $total_count);
    }
}
