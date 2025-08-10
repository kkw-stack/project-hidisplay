<?php
class SolutionRepository extends BaseRepository
{
    protected $table = 'jt_solution';
    protected $portfolioTable = 'jt_portfolio';
    protected $newsTable = 'jt_newscast';
    protected $primaryKey = 'id';

    public function search()
    {
        $column = 'c.*';
        $this->db->join("{$this->portfolioTable} AS `tp`", 'c.id = tp.solution AND tp.status="Y"', 'LEFT');
        $this->db->join("{$this->newsTable} AS `n`", 'c.id = n.solution AND n.status="Y"', 'LEFT');

        $column = 'c.*, COUNT(DISTINCT tp.id) AS p_count, COUNT(DISTINCT n.id) AS n_count';

        $this->db->groupBy('c.id');

        $this->db->where('c.status', 'Y');
        $this->db->orderBy('c.sorted', 'DESC');

        $result = $this->db->get("{$this->table} as `c`", null, $column);

        return $result;
    }

    public function has_name($name, $id = 0)
    {
        $this->db->where('status', 'Y');
        $this->db->where('name', $name);

        if ($id > 0) {
            $this->db->where('id', $id, '<>');
        }

        return $this->db->has($this->table);
    }

    public function count($params)
    {
        $this->db->where('status', 'Y');
        return $this->db->getValue($this->table, 'COUNT(*)');
    }

    public function get_max_sort()
    {
        return $this->db->getValue($this->table, 'MAX(sorted) + 1');
    }

    public function get($id)
    {
        if (empty($this->table) || empty($this->primaryKey)) {
            throw new Exception('Define Primary Key And Table');
        }

        $this->db->where('status', 'Y');
        $this->db->where($this->primaryKey, $id);
        $result = $this->db->getOne($this->table);

        if (!empty($result)) {
            $result['p_count'] = $this->db->where('status', 'Y');
            $result['p_count'] = $this->db->where('solution', $result['id'])->getValue($this->portfolioTable, 'COUNT(*)');
            $result['n_count'] = $this->db->where('status', 'Y');
            $result['n_count'] = $this->db->where('solution', $result['id'])->getValue($this->newsTable, 'COUNT(*)');
        }

        if ($this->db->getLastErrno() !== 0) {
            throw new Exception($this->db->getLastError());
        }

        return $result;
    }

    public function get_description_datas()
    {
        $result = $this->db->rawQuery(
            /*
            '   SELECT t.id, s.name, group_concat(t.description) AS `description`
                FROM (
                    SELECT id, description FROM jt_solution
                    UNION ALL
                    SELECT solution AS `id`, solution_description AS `description` FROM jt_newscast WHERE status = "Y" AND solution_description IS NOT NULL
                    UNION ALL
                    SELECT solution AS `id`, solution_description AS `description` FROM jt_portfolio WHERE status = "Y" AND solution_description IS NOT NULL
                ) AS t
                INNER JOIN jt_solution AS `s` ON s.id = t.id
                WHERE s.status = "Y"
                GROUP BY t.id
            '
            */
            '   SELECT t.id, s.name, group_concat(t.description) AS `description`
            FROM (
                SELECT solution AS `id`, solution_description AS `description` FROM jt_newscast WHERE status = "Y"
                UNION ALL
                SELECT solution AS `id`, solution_description AS `description` FROM jt_portfolio WHERE status = "Y"
            ) AS t
            INNER JOIN jt_solution AS `s` ON s.id = t.id
            WHERE s.status = "Y"
            GROUP BY t.id
            '
        );

        return array_map(function ($item) {
            $item['description'] = array_filter(array_unique(array_map('trim', explode(',', $item['description']))));
            sort($item['description']);
            return $item;
        }, $result);
    }
}
