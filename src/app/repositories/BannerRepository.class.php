<?php
class BannerRepository extends BaseRepository
{
    protected $table = 'jt_banner';
    protected $primaryKey = 'id';

    public function search($params, $paging)
    {
        $this->db->where('status', 'Y');

        if (Utils::get('search_show', $params)) {
            $this->db->where('is_show', Utils::get('search_show', $params) != 'Y' ? 'N' : 'Y');
        }

        $this->db->orderBy('created', 'DESC');
        $result = $this->db->withTotalCount()->get($this->table, $paging);
        $total_count = $this->db->totalCount;

        return array($result, $total_count);
    }

    public function get($id)
    {
        if (empty($this->table) || empty($this->primaryKey)) {
            throw new Exception('Define Primary Key And Table');
        }

        $this->db->where('status', 'Y');
        $result = $this->db->where($this->primaryKey, $id)->getOne($this->table);

        if ($this->db->getLastErrno() !== 0) {
            throw new Exception($this->db->getLastError());
        }

        return $result;
    }
}
