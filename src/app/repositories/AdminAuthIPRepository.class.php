<?php
class AdminAuthIPRepository extends BaseRepository
{
    protected $table = 'tbl_manager_member_ip';
    protected $primaryKey = 'mmi_seq';

    public function get_by_user($id)
    {
        return $this->db->where('mmi_mm_seq', $id)->get($this->table);
    }

    public function delete_by_user($id)
    {
        $result = $this->db->where('mmi_mm_seq', $id)->delete($this->table);

        if ($this->db->getLastErrno() !== 0) {
            throw new Exception($this->db->getLastError());
        }

        return $result;
    }
}
