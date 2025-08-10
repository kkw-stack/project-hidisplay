<?php

class QnaRepository extends BaseRepository
{
    protected $table = 'jt_qna';
    protected $primaryKey = 'id';

    public function search($params, $paging)
    {
        $this->db->where('status', 'Y');

        if (!empty(Utils::get('search_type', $params))) {
            $this->db->where('type', Utils::get('search_type', $params));
        }

        if (!empty(Utils::get('search_handling', $params))) {
            $this->db->where('handling', Utils::get('search_handling', $params));
        }

        if (empty(Utils::get('secret', $params)) && Utils::get('search_handling', $params) != 'S') {
            $this->db->where('handling', 'S', '<>');
        }

        if (!empty(Utils::get('search_category', $params)) && !empty(Utils::get('search', $params))) {
            $this->db->where(Utils::get('search_category', $params), "%{$params['search']}%", 'LIKE');
        }

        if (Utils::get('author', $params)) {
            $this->db->where('author', Utils::get('author', $params));
        }

        if (!empty(Utils::get('period_start', $params))) {
            $this->db->where('DATE(created)', Utils::get('period_start', $params), '>=');
        }

        if (!empty(Utils::get('period_end', $params))) {
            $this->db->where('DATE(created)', Utils::get('period_end', $params), '<=');
        }

        if (Utils::get('status', $params) == 'new') {
            $this->db->where('answer', null, 'IS');
        } elseif (Utils::get('status', $params) == 'complete') {
            $this->db->where('answer', null, 'IS NOT');
        }

        $this->db->orderBy('created', 'DESC');
        $this->db->orderBy('id', 'DESC');
        $result = $this->db->withTotalCount()->get($this->table, $paging);
        $total_count = $this->db->totalCount;

        return [$result, $total_count];
    }

    public function update_handling($params)
    {
        $this->db->where('id', $params['seq'])->update($this->table, ['handling' => $params['handling']]);

        if ($this->db->getLastErrno() !== 0) {
            throw new Exception($this->db->getLastError());
        }

        return true;
    }

    public function get_statics_by_period($start, $end)
    {
        $this->db->where('created', null, 'IS NOT');
        $this->db->where('DATE(created)', $start, '>=');
        $this->db->where('DATE(created)', $end, '<=');

        $this->db->groupBy('hh');
        $this->db->orderBy('hh', 'DESC');

        return $this->db->get(
            $this->table,
            null,
            [
                'DATE(created) AS `hh`',
                'COUNT(HOUR(created)) AS `cnt`',
            ]
        );
    }
}
