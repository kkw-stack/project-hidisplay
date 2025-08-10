<?php
class NewsCategoryRepository extends BaseRepository
{
    protected $table = 'jt_newscast_category';
    protected $portfolioTable = 'jt_portfolio';
    protected $newsTable = 'jt_newscast';
    protected $primaryKey = 'id';

    public function search()
    {
        $column = 'c.*';
        $this->db->join("{$this->newsTable} AS `n`", 'c.id = n.category AND n.status="Y"', 'LEFT');

        $column = 'c.*, COUNT(DISTINCT n.id) AS n_count';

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

    public function get_max_sort($type)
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
            $result['n_count'] = $this->db->where('status', 'Y');
            $result['n_count'] = $this->db->where('category', $result['id'])->getValue($this->newsTable, 'COUNT(*)');
        }

        if ($this->db->getLastErrno() !== 0) {
            throw new Exception($this->db->getLastError());
        }

        return $result;
    }
}
