<?php
class PartRepository extends BaseRepository
{
    protected $table = 'tbl_parts';
    protected $primaryKey = 'tp_seq';

    protected $parts_detail_table = 'tbl_parts_image';

    public function search($params, $paging)
    {
        $this->db->where('pa.status', 'Y');

        if (!empty($params['search'])) {
            $this->db->where('pa.tp_name', "%{$params['search']}%", 'LIKE');
        }

        if (!empty($params['type'])) {
            $this->db->where('pa.tp_type', $params['type']);
        }

        if (Utils::get('sort', $params) == 'recent') {
            $this->db->orderBy('pa.regdate', 'DESC');
        } elseif (Utils::get('view', $params) == 'front') {
            $this->db->orderBy('parts_detail_cnt', 'DESC');
        }
        
        $this->db->orderBy('pa.regdate', 'DESC');

        $this->db->join("{$this->parts_detail_table} AS `pd`", "pa.tp_seq = pd.tpi_tpseq AND pd.status = 'Y' AND pd.tpi_show = 'Y'", 'LEFT');

        $this->db->groupBy('pa.tp_seq');

        $result = $this->db->withTotalCount()->get("{$this->table} AS `pa`", $paging, 'pa.*, COUNT(DISTINCT pd.tpi_seq) AS `parts_detail_cnt`');
        $total_count = $this->db->totalCount;

        return array($result, $total_count);
    }
}
