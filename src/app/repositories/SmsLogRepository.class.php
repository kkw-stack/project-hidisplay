<?php
class SmsLogRepository extends BaseRepository {
    protected $table = 'jt_sms_send_list';
    protected $primaryKey = 'id';
    protected $managerTable = 'tbl_manager_member';

    public function search($params, $paging) {
        if (!empty(Utils::get('search_category', $params))) {
            $this->db->where('sms.category', Utils::get('search_category', $params));
        }

        if (!empty(Utils::get('period_start', $params))) {
            $this->db->where('DATE(sms.regdate)', Utils::get('period_start', $params), '>=');
        }

        if (!empty(Utils::get('period_end', $params))) {
            $this->db->where('DATE(sms.regdate)', Utils::get('period_end', $params), '<=');
        }

        if (!empty(Utils::get('search', $params))) {
            $this->db->where('sms.phone', "%{$params['search']}%", 'LIKE');
        }

        $this->db->orderBy('regdate', 'DESC');
        $this->db->join("{$this->managerTable} AS `tmm`", 'tmm.mm_seq = sms.author', 'LEFT');
        $list = $this->db->withTotalCount()->get("{$this->table} AS `sms`", $paging);
        $total_count = $this->db->totalCount;

        return array($list, $total_count);
    }

}
