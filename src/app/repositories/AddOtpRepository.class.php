<?php
class AddOtpRepository extends BaseRepository
{
    protected $table = 'tbl_otp';
    protected $primaryKey = 'to_seq';
    private $memberTable = 'tbl_member';

    public function get_partner_member($id)
    {
        $this->db->where('status', 'Y');

        if (!empty($id)) {
            $this->db->where('to_pseq', $id);
        }
        
        $this->db->orderBy('to_seq', 'ASC');
        $result = $this->db->withTotalCount()->get($this->table);
        $total_count = $this->db->totalCount;

        return array($result, $total_count);
    }

    public function get_phone_duplication($id, $phone)
    {
        $this->db->where('to_pseq', $id);
        $this->db->where('to_phone', $phone);
        $this->db->where('status', 'Y');
        
        return $this->db->getOne($this->table);
    }

    public function otp_type_update($member, $partner)
    {
        $this->db->where('to_pseq', $partner);
        $this->db->where('status', 'Y');

        $this->db->withTotalCount()->get($this->table);
        $total_count = $this->db->totalCount;

        if ($total_count == 0) {
            $this->db->where('tm_seq', $member)->update($this->memberTable, array('tm_otp_type' => 1));
        } else {
            $this->db->where('tm_seq', $member)->update($this->memberTable, array('tm_otp_type' => 2)); 
        }
    }
}