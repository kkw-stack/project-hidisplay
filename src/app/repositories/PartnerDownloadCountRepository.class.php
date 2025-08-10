<?php
class PartnerDownloadCountRepository extends BaseRepository {
    protected $table = 'jt_partner_download_count';
    protected $primaryKey = 'id';

    public function count($params)
    {
        $this->db->where('partner', Utils::get('seq', $params));

        if (!empty(Utils::get('start', $params))) {
            $this->db->where('DATE(created)', Utils::get('start', $params), '>=');
        }

        if (!empty(Utils::get('end', $params))) {
            $this->db->where('DATE(created)', Utils::get('end', $params), '<=');
        }

        $this->db->withTotalCount()->get($this->table);
        $total_count = $this->db->totalCount;

        return $total_count;
    }
}
