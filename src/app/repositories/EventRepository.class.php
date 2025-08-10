<?php
class EventRepository extends BaseRepository
{
    protected $table = 'tbl_event';
    protected $primaryKey = 'te_seq';

    public function search($params, $paging)
    {
        $this->db->where('status', 'Y');

        if (Utils::get('search', $params)) {
            $this->db->where('te_title', "%" . str_replace(' ', '%', $params['search']) . "%", 'LIKE');
        }

        if (Utils::get('show', $params)) {
            $this->db->where('te_show', Utils::get('show', $params));
        }

        if (Utils::get('search', $params)) {
            $search = '%' . str_replace(' ', '%', Utils::get('search', $params)) . '%';
            $this->db->where('(te_title LIKE ? OR te_content LIKE ?)', array($search, $search));
        }

        $this->db->orderBy('regdate', 'DESC');
        $result = $this->db->withTotalCount()->get($this->table, $paging);
        $total_count = $this->db->totalCount;

        return array($result, $total_count);
    }

    public function next($id)
    {
        $this->db->join($this->get_rank_sub_query(), 't.te_seq = rank.id');
        $this->db->where('t.te_seq', $id);
        $idx = $this->db->getValue("{$this->table} AS `t`", 'rank.idx');

        if ($idx > 0) {
            $this->db->join($this->get_rank_sub_query(), 't.te_seq = rank.id');
            $this->db->where('rank.idx', $idx - 1);
            return $this->db->getOne("{$this->table} AS `t`");
        }

        return null;
    }

    public function prev($id)
    {
        $this->db->join($this->get_rank_sub_query(true), 't.te_seq = rank.id');
        $this->db->where('t.te_seq', $id);
        $idx = $this->db->getValue("{$this->table} AS `t`", 'rank.idx');

        if ($idx > 0) {
            $this->db->join($this->get_rank_sub_query(true), 't.te_seq = rank.id');
            $this->db->where('rank.idx', $idx - 1);
            return $this->db->getOne("{$this->table} AS `t`");
        }

        return null;
    }

    private function get_rank_sub_query($is_prev = false)
    {
        $sort = ($is_prev ? 'ASC' : 'DESC');

        $sub = $this->db->subQuery('rank');
        $sub->setTrace(true);
        $sub->where('status', 'Y');
        $sub->where('te_show', 'Y');
        $sub->orderBy('idx', 'ASC');
        $sub->get($this->table, null, "te_seq AS `id`, RANK() OVER (ORDER BY regdate {$sort}, te_seq {$sort}) as `idx`");

        return $sub;
    }
}
