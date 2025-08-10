<?php
class PartDetailRepository extends BaseRepository
{
    protected $table = 'tbl_parts_image';
    protected $primaryKey = 'tpi_seq';

    public function search($params, $paging)
    {
        $this->db->where('status', 'Y');
        $this->db->where('tpi_show', 'Y');

        if (!empty($params['search'])) {
            $this->db->where('tpi_title', "%{$params['search']}%", 'LIKE');
        }
        $this->db->where('tpi_tpseq', $params['tp_seq']);
        $this->db->orderBy('regdate', 'DESC');

        return array(
            $this->db->withTotalCount()->get($this->table, $paging),
            $this->db->totalCount,
        );
    }
}
