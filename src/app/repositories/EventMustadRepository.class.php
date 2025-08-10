<?php
class EventMustadRepository extends BaseRepository
{
    protected $table = 'tbl_event_mustad';
    protected $tableMember = 'tbl_member';
    protected $primaryKey = 'tem_seq';

    public function search($params, $paging)
    {
        if (!empty($params['bCategory']) && !empty($params['search'])) {
            $this->db->where("tem.{$params['bCategory']}", "%{$params['search']}%", 'LIKE');
        }

        $this->db->orderBy('tem.tem_regdate', 'DESC');
        $this->db->join("{$this->tableMember} AS `tm`", 'tem.tem_tmseq = tm.tm_seq', 'LEFT');

        $result = $this->db->withTotalCount()->get("{$this->table} AS `tem`", $paging);
        $total_count = $this->db->totalCount;

        return array($result, $total_count);
    }
}
