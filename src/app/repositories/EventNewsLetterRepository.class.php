<?php
class EventNewsLetterRepository extends BaseRepository
{
    protected $table = 'tbl_event_newsletter';
    protected $primaryKey = 'ten_seq';

    public function search($params, $paging)
    {
        if (!empty($params['bCategory']) && !empty($params['search'])) {
            $this->db->where($params['bCategory'], "%{$params['search']}%", 'LIKE');
        }

        $this->db->orderBy('ten_regdate', 'DESC');
        $result = $this->db->withTotalCount()->get($this->table, $paging);
        $total_count = $this->db->totalCount;

        return array($result, $total_count);
    }
}
