<?php
class NewsRepository extends BaseRepository
{
    protected $table = 'jt_newscast';
    protected $primaryKey = 'id';

    protected $newsCategoryTable = 'jt_newscast_category';
    private $industryTable = 'jt_industry';
    private $solutionTable = 'jt_solution';
    protected $memberTable = 'tbl_manager_member';

    public function search($params, $paging)
    {
        $this->db->where('n.status', 'Y');

        if (Utils::get('type', $params)) {
            $this->db->where('n.type', Utils::get('type', $params));
        }

        if (Utils::get('show', $params)) {
            $this->db->where('n.is_show', Utils::get('show', $params));
        }

        if (Utils::get('search', $params)) {
            $search = "%" . str_replace(' ', '%', $params['search']) . "%";

            if (Utils::get('serach_type', $params) == 'title') {
                $this->db->where('n.title', $search, 'LIKE');
            } elseif (Utils::get('search_type', $params) == 'content') {
                $this->db->where('n.content', $search, 'LIKE');
            } else {
                $this->db->where("(
                    n.title LIKE ?
                    OR n.content LIKE ?
                    OR n.source LIKE ?
                    OR ci.name LIKE ?
                    OR cs.name LIKE ?
                    OR c.name LIKE ?
                    OR n.solution_description LIKE ?
                )",
                    array(
                        $search,
                        $search,
                        $search,
                        $search,
                        $search,
                        $search,
                        $search,
                    )
                );
            }
        }

        if (Utils::get('exclude', $params)) {
            $this->db->where('n.id', (array) Utils::get('exclude', $params), 'NOT IN');
        }

        if (Utils::get('solution', $params)) {
            $this->db->where('n.solution', Utils::get('solution', $params));
        }

        if (Utils::get('industry', $params)) {
            $this->db->where('n.industry', Utils::get('industry', $params));
        }

        if (Utils::get('sort', $params) == 'page_view') {
            $this->db->orderBy('n.page_view', 'DESC');
        }

        if (!empty(Utils::get('period_start', $params))) {
            $this->db->where('DATE(n.regdate)', Utils::get('period_start', $params), '>=');
        }

        if (!empty(Utils::get('period_end', $params))) {
            $this->db->where('DATE(n.regdate)', Utils::get('period_end', $params), '<=');
        }

        $this->db->orderBy('n.regdate', 'DESC');
        $this->db->orderBy('n.id', 'DESC');

        $this->db->join("{$this->memberTable} AS `m`", 'n.author = m.mm_seq', 'LEFT');
        $this->db->join("{$this->newsCategoryTable} AS `c`", 'n.category = c.id', 'LEFT');
        $this->db->join("{$this->industryTable} AS `ci`", "n.industry = ci.id", 'LEFT');
        $this->db->join("{$this->solutionTable} AS `cs`", "n.solution = cs.id", 'LEFT');

        $this->db->groupBy('n.id');

        $result = $this->db->withTotalCount()->get("{$this->table} AS `n`", $paging, 'n.*, m.mm_id, c.name AS `category_name`, ci.name AS `industry_name`, cs.name AS `solution_name`');
        $total_count = $this->db->totalCount;

        return array($result, $total_count);
    }

    public function selected($params)
    {
        $this->db->where('id', Utils::get('solution', $params));

        return $this->db->getValue($this->solutionTable, 'description');
    }

    public function get($id)
    {
        $this->db->where('n.id', $id);
        $this->db->join("{$this->memberTable} AS `m`", 'n.author = m.mm_seq', 'LEFT');
        $this->db->join("{$this->industryTable} AS `ci`", "n.industry = ci.id", 'LEFT');
        $this->db->join("{$this->solutionTable} AS `cs`", "n.solution = cs.id", 'LEFT');

        return $this->db->getOne("{$this->table} AS `n`", 'n.*, m.mm_id, ci.name AS `industry_name`, cs.name AS `solution_name`');
    }

    public function search_recommend()
    {
        $this->db->where('n.status', 'Y');
        $this->db->where('n.is_show', 'Y');
        $this->db->where('n.status', 'Y');
        $this->db->where('n.recommend', 'Y');
        $this->db->orderBy('n.recommend_sort', 'ASC');


        $this->db->join("{$this->memberTable} AS `m`", 'n.author = m.mm_seq', 'LEFT');
        $this->db->join("{$this->industryTable} AS `ci`", "n.industry = ci.id", 'LEFT');
        $this->db->join("{$this->solutionTable} AS `cs`", "n.solution = cs.id", 'LEFT');
        $this->db->join("{$this->newsCategoryTable} AS `c`", 'n.category = c.id', 'LEFT');

        return $this->db->get("{$this->table} AS `n`", null, 'n.*, m.mm_id, ci.name AS `industry_name`, cs.name AS `solution_name`, c.name AS `category_name`');
    }

    public function search_main($type)
    {
        $this->db->where('n.status', 'Y');
        $this->db->where('n.is_show', 'Y');
        //$this->db->where('n.type', $type);
        $this->db->where('n.main', 'Y');
        $this->db->orderBy('n.main_sort', 'ASC');

        $this->db->join("{$this->industryTable} AS `ci`", "n.industry = ci.id", 'LEFT');
        $this->db->join("{$this->solutionTable} AS `cs`", "n.solution = cs.id", 'LEFT');

        return $this->db->get("{$this->table} AS `n`", null, 'n.*, ci.name AS `industry_name`, cs.name AS `solution_name`');
    }

    public function clear_recommend()
    {
        $result = $this->db->update(
            $this->table,
            array(
                'recommend'      => 'N',
                'recommend_sort' => null,
            )
        );

        if ($this->db->getLastErrno() !== 0) {
            throw new Exception($this->db->getLastError());
        }

        return (bool) $result;
    }

    public function clear_main()
    {
        $result = $this->db->update(
            $this->table,
            array(
                'main'      => 'N',
                'main_sort' => null,
            )
        );

        if ($this->db->getLastErrno() !== 0) {
            throw new Exception($this->db->getLastError());
        }

        return (bool) $result;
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
        $sub->where('type', 'S');
        $sub->orderBy('idx', 'ASC');
        $sub->get($this->table, null, "id AS `id`, RANK() OVER (ORDER BY regdate {$sort}, id {$sort}) as `idx`");

        return $sub;
    }

    public function increment_view($id)
    {
        $this->db->where('id', $id)->update($this->table, array('page_view' => $this->db->inc()));
    }
}
