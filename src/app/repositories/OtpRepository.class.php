<?php
class OtpRepository extends BaseRepository
{
    protected $table = 'tbl_phone_certification';
    protected $primaryKey = 'tpc_seq';

    public function get_by_code($phone)
    {
        return $this->db->where('tpc_phone', $phone)->orderBy('tpc_regdate', 'DESC')->getValue($this->table, 'tpc_number');
    }

    public function get_statics_by_period($start, $end)
    {
        $this->db->where('tpc_regdate', null, 'IS NOT');
        $this->db->where('DATE(tpc_regdate)', $start, '>=');
        $this->db->where('DATE(tpc_regdate)', $end, '<=');

        $this->db->groupBy('hh');
        $this->db->orderBy('hh', 'DESC');

        return $this->db->get(
            $this->table,
            null,
            array(
                'DATE(tpc_regdate) AS `hh`',
                'COUNT(HOUR(tpc_regdate)) AS `cnt`',
            )
        );
    }
}
