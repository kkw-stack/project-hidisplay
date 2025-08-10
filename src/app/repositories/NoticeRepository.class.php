<?php
class NoticeRepository extends BaseRepository
{
    protected $table = 'jt_notice';
    protected $primaryKey = 'id';

    public function search($params, $paging)
    {
        $this->db->where('status', 'Y');

        if (!empty($params['search'])) {
            $search = '%' . str_replace(' ', '%', $params['search']) . '%';
            if (Utils::get('search_type', $params) == 'title') {
                $this->db->where('title', $search, 'LIKE');
            } else {
                $this->db->where('(title LIKE ? OR content LIKE ?)', array($search, $search));
            }
        }

        if (Utils::get('show', $params)) {
            $this->db->where('is_show', Utils::get('show', $params) != 'Y' ? 'N' : 'Y');
        }
        $this->db->orderBy('regdate', 'DESC');
        $this->db->orderBy('id', 'DESC');
        $result = $this->db->withTotalCount()->get($this->table, $paging);
        $total_count = $this->db->totalCount;

        return array($result, $total_count);
    }

    public function search_latest($count)
    {
        $this->db->where('status', 'Y');
        $this->db->where('is_show', 'Y');
        $this->db->orderBy('regdate', 'DESC');
        $this->db->orderBy('id', 'DESC');

        if ($count > 1) {
            return $this->db->get($this->table, $count);
        }

        return $this->db->getOne($this->table);
    }

    public function next($id)
    {
        $this->db->join($this->get_rank_sub_query(), 't.id = rank.id');
        $this->db->where('t.id', $id);
        $idx = $this->db->getValue("{$this->table} AS `t`", 'rank.idx');

        if ($idx > 0) {
            $this->db->join($this->get_rank_sub_query(), 't.id = rank.id');
            $this->db->where('rank.idx', $idx - 1);
            return $this->db->getOne("{$this->table} AS `t`");
        }

        return null;
    }

    public function prev($id)
    {
        $this->db->join($this->get_rank_sub_query(true), 't.id = rank.id');
        $this->db->where('t.id', $id);
        $idx = $this->db->getValue("{$this->table} AS `t`", 'rank.idx');

        if ($idx > 0) {
            $this->db->join($this->get_rank_sub_query(true), 't.id = rank.id');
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
        $sub->where('is_show', 'Y');
        $sub->orderBy('idx', 'ASC');
        $sub->get($this->table, null, "id AS `id`, RANK() OVER (ORDER BY regdate {$sort}, id {$sort}) as `idx`");

        return $sub;
    }
}
