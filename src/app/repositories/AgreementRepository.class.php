<?php
class AgreementRepository extends BaseRepository
{
    protected $table = 'jt_agreement';
    protected $primaryKey = 'id';
    private $memberTable = 'tbl_manager_member';

    public function search($params, $paging)
    {
        $this->db->join("{$this->memberTable} AS `tm`", 'tp.author = tm.mm_seq');
        $this->db->where('tp.status', 'Y');

        if (!empty($params['type'])) {
            $this->db->where('tp.type', $params['type']);
        }

        if (Utils::get('show', $params) == 'Y') {
            $this->db->where('tp.is_show', 'Y');
        }

        $this->db->orderBy('tp.created', 'DESC');
        $result = $this->db->withTotalCount()->get("{$this->table} AS `tp`", $paging);
        $total_count = $this->db->totalCount;

        return array($result, $total_count);
    }
}
