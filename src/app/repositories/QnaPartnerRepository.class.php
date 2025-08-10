<?php
class QnaPartnerRepository extends BaseRepository {
    protected $table = 'jt_qna_partner';
    protected $primaryKey = 'id';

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
        
        if (!empty(Utils::get('period_start', $params))) {
            $this->db->where('DATE(created)', Utils::get('period_start', $params), '>=');
        }

        if (!empty(Utils::get('period_end', $params))) {
            $this->db->where('DATE(created)', Utils::get('period_end', $params), '<=');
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
}