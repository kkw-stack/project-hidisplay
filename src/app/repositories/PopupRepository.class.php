<?php
class PopupRepository extends BaseRepository
{
    protected $table = 'tbl_popup';
    protected $primaryKey = 'tp_seq';

    public function search_by_current($current_date) {
        $this->db->where('status', 'Y');
        $this->db->where('tp_show', 'Y');
        $this->db->where('tp_sdate', $current_date, '<=');
        $this->db->where('tp_edate', $current_date, '>');

        return $this->db->getOne($this->table);
    }

    public function search($params, $paging)
    {
        $this->db->where('status', 'Y');
        if (!empty($params['search_type']) && !empty($params['search'])) {
            $this->db->where($params['search_type'], "%{$params['search']}%", 'LIKE');
        }

        if (Utils::get('show', $params) == 'Y') {
            $this->db->where('tp_show', 'Y');
        }

        if (Utils::get('current', $params)) {
            $this->db->where('tp_sdate', Utils::get_date('current', $params, 'Y-m-d H:i:s'), '<=');
            $this->db->where('tp_edate', Utils::get_date('current', $params, 'Y-m-d H:i:s'), '>');
        }

        $this->db->orderBy('regdate', 'DESC');
        $list = $this->db->withTotalCount()->get($this->table, $paging);
        $total_count = $this->db->totalCount;

        return array($list, $total_count);
    }

    public function update_status($status, $ids)
    {
        $this->db->where($this->primaryKey, $ids, 'IN')->update('tbl_popup', array('tp_show' => $status));

        if ($this->db->getLastErrno() !== 0) {
            throw new Exception($this->db->getLastError());
        }

        return true;
    }
}
