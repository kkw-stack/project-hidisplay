<?php
class PortfolioRepository extends BaseRepository
{
    protected $table = 'jt_portfolio';
    protected $primaryKey = 'id';

    private $industryTable = 'jt_industry';
    private $solutionTable = 'jt_solution';
    private $partnerTable = 'tbl_partner';

    public function get($id)
    {
        $this->db->where('p.id', $id);
        $this->db->where('p.status', 'Y');
        $this->db->where('tp.status', 'Y');

        $this->db->join("{$this->partnerTable} AS `tp`", 'p.author = tp.tp_seq');
        $this->db->join("{$this->industryTable} AS `ci`", 'p.industry = ci.id', 'LEFT');
        $this->db->join("{$this->solutionTable} AS `cs`", 'p.solution = cs.id', 'LEFT');

        return $this->db->getOne("{$this->table} AS `p`", 'p.*, tp.tp_name AS partner_name, tp.tp_thumbnail AS partner_logo, ci.name AS industry_name, cs.name AS solution_name, tp.tp_show as partner_show');
    }

    public function search($params, $paging)
    {
        $this->db->where('p.status', 'Y');
        $this->db->where('tp.status', 'Y');

        if (Utils::get('search', $params)) {
            $search = "%" . str_replace(' ', '%', $params['search']) . "%";

            $this->db->where("(
                p.client LIKE ?
                OR p.title LIKE ?
                OR ci.name LIKE ?
                OR cs.name LIKE ?
                OR p.content LIKE ?
                OR p.area LIKE ?
                OR p.solution_description LIKE ?
                OR tp.tp_name LIKE ?
            )",
                array(
                    $search,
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

        if (Utils::get('author', $params)) {
            $this->db->where('p.author', Utils::get('author', $params));
        }

        if (Utils::get('show', $params) == 'Y') {
            $this->db->where('p.is_show', 'Y');
        }

        if (Utils::get('scale', $params) == 'B') {
            $this->db->where('p.scale', 'B');
        } elseif (Utils::get('scale', $params) == 'E') {
            $this->db->where('p.scale', 'E');
        }

        if (Utils::get('recommend', $params) == 'Y') {
            $this->db->where('p.recommend', 'Y');
            $this->db->orderBy('p.recommend_sort', 'ASC');
        }

        if (Utils::get('industry', $params)) {
            $this->db->where('p.industry', Utils::get('industry', $params));
        }

        if (Utils::get('solution', $params)) {
            $this->db->where('p.solution', Utils::get('solution', $params));
        }

        if (Utils::get('exclude', $params)) {
            $this->db->where('p.id', (array) Utils::get('exclude', $params), 'NOT IN');
        }

        if (Utils::get('main', $params) == 'Y') {
            $this->db->where('p.main', 'Y');
            $this->db->orderBy('p.main_sort', 'ASC');
        }

        if (Utils::get('sort', $params) == 'page_view') {
            $this->db->orderBy('p.page_view', 'DESC');
        }

        if (!empty(Utils::get('period_start', $params))) {
            $this->db->where('DATE(p.regdate)', Utils::get('period_start', $params), '>=');
        }

        if (!empty(Utils::get('period_end', $params))) {
            $this->db->where('DATE(p.regdate)', Utils::get('period_end', $params), '<=');
        }

        $this->db->orderBy('p.regdate', 'DESC');
        $this->db->orderBy('p.id', 'DESC');

        $this->db->join("{$this->partnerTable} AS `tp`", 'p.author = tp.tp_seq');
        $this->db->join("{$this->industryTable} AS `ci`", 'p.industry = ci.id', 'LEFT');
        $this->db->join("{$this->solutionTable} AS `cs`", 'p.solution = cs.id', 'LEFT');

        $result = $this->db->withTotalCount()->get("{$this->table} AS `p`", $paging, 'p.*, tp.tp_name AS partner_name, tp.tp_thumbnail AS partner_logo, ci.name AS industry_name, cs.name AS solution_name');
        $total_count = $this->db->totalCount;

        return array($result, $total_count);
    }

    public function selected($params)
    {
        $this->db->where('id', Utils::get('solution', $params));

        return $this->db->getValue($this->solutionTable, 'description');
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

    public function delete_by_partner($id)
    {
        $result = $this->db->where('author', $id)->update($this->table, array('status' => 'N'));


        if ($this->db->getLastErrno() !== 0) {
            throw new Exception($this->db->getLastError());
        }

        return $result;
    }

    public function get_count_by_category($partner_id, $type)
    {
        $type_field = 'solution';
        $type_table = $this->solutionTable;
        if ($type == 'I') {
            $type_field = 'industry';
            $type_table = $this->industryTable;
        }
        $this->db->join("{$type_table} AS `c`", "c.id = p.{$type_field} AND c.status = 'Y'", 'INNER');
        $this->db->where('p.status', 'Y');
        $this->db->where('p.is_show', 'Y');

        $this->db->where('p.author', $partner_id);

        $this->db->groupBy('c.id');
        // $this->db->having('cnt', 2, '>');
        $this->db->orderBy('cnt', 'DESC')->orderBy('c.sorted', 'ASC');

        return $this->db->get("{$this->table} AS `p`", null, array('c.id', 'c.name', 'COUNT(DISTINCT p.id) AS `cnt`'));
    }

    public function get_count_by_scale($partner_id, $scale)
    {
        $this->db->where('status', 'Y');
        $this->db->where('is_show', 'Y');
        $this->db->where('author', $partner_id);
        $this->db->where('scale', $scale);

        return $this->db->getValue($this->table, 'COUNT(*)');
    }

    public function increment_view($id)
    {
        $this->db->where('id', $id)->update($this->table, array('page_view' => $this->db->inc()));
    }
}
