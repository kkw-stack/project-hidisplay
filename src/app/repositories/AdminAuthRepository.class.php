<?php
class AdminAuthRepository extends BaseRepository {
    protected $table = 'tbl_manager_member';
    protected $primaryKey = 'mm_seq';

    public function get_by_id($id) {
        return $this->db->where('mm_id', $id)->getOne($this->table);
    }

    public function get_by_email($email)
    {
        return $this->db->where('mm_email', $email)->getOne($this->table);
    }
    
    public function search($params, $paging)
    {
        $this->db->where('status', 'Y');
        // $this->db->where('mm_master_yn', 'N');
        $this->db->orderBy('mm_regdate', 'DESC');

        if (!empty($params['search'])) {
            $this->db->where('mm_name', "%{$params['search']}%", 'LIKE');
        }

        $result = $this->db->withTotalCount()->get($this->table, $paging);
        $total_count = $this->db->totalCount;

        return array($result, $total_count);
    }
}
