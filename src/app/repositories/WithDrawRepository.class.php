<?php

class WithDrawRepository extends BaseRepository
{
    protected $table = 'tbl_member_withdraw_collab';
    protected $primaryKey = 'tm_seq';

    public function __construct(DataBase $db)
    {
        $this->db = $db->getDB('withdraw');
    }

    public function search($params, $paging)
    {
        if (!empty($params['search_category']) && !empty($params['search'])) {
            $this->db->where($params['search_category'], "%{$params['search']}%", 'LIKE');
        }

        if (!empty(Utils::get('period_start', $params))) {
            if (Utils::get('period_category', $params) == 'registration') {
                $this->db->where('DATE(regdate)', Utils::get('period_start', $params), '>=');
            } else {
                $this->db->where('DATE(tm_lastLogin)', Utils::get('period_start', $params), '>=');
            }
        }

        if (!empty(Utils::get('period_end', $params))) {   
            if (Utils::get('period_category', $params) == 'registration') {
                $this->db->where('DATE(regdate)', Utils::get('period_end', $params), '<=');
            } else {
                $this->db->where('DATE(tm_lastLogin)', Utils::get('period_end', $params), '<=');
            }
        }

        $this->db->orderBy('regdate', 'DESC');
        $list = $this->db->withTotalCount()->get($this->table, $paging);
        $total_count = $this->db->totalCount;

        return array($list, $total_count);
    }
}
