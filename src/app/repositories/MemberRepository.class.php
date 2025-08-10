<?php
class MemberRepository extends BaseRepository
{
    protected $table = 'tbl_member';
    protected $primaryKey = 'tm_seq';

    public function search($params, $paging)
    {
        if (!empty($params['search_category']) && !empty($params['search'])) {
            $this->db->where($params['search_category'], "%{$params['search']}%", 'LIKE');
        }

        if (Utils::get('open_event', $params) == 'Y') {
            $this->db->where('tm_arrival', 'open_event');
        }

        if (Utils::get('secret', $params) != 'Y') {
            $this->db->where('tm_secret', 'FALSE');
        }

        if (!empty(Utils::get('period_start', $params))) {
            if (Utils::get('period_category', $params) == 'registration') {
                $this->db->where('DATE(regdate)', Utils::get('period_start', $params), '>=');
            } else {
                $this->db->where('DATE(tm_lastLogin)', Utils::get('period_start', $params), '>=');
            }
        }

        if (!empty(Utils::get('period_end', $params))) {   
            if (Utils::get('period_category', $params) == 'registration') {
                $this->db->where('DATE(regdate)', Utils::get('period_end', $params), '<=');
            } else {
                $this->db->where('DATE(tm_lastLogin)', Utils::get('period_end', $params), '<=');
            }
        }

        $this->db->where('tm_name', null, 'IS NOT');
        $this->db->where('tm_type', 'C');
        $this->db->orderBy('regdate', 'DESC');
        $list = $this->db->withTotalCount()->get($this->table, $paging);
        $total_count = $this->db->totalCount;

        return array($list, $total_count);
    }

    public function get_registered_count_by_period($start_date, $end_date)
    {
        if (!empty($start_date)) {
            $this->db->where('DATE(regdate)', $start_date, '>=');
        }

        if (!empty($end_date)) {
            $this->db->where('DATE(regdate)', $end_date, '<=');
        }

        $this->db->where('tm_type', 'C');

        $this->db->groupBy('hh');
        $this->db->orderBy('hh', 'DESC');

        return $this->db->get(
            $this->table,
            null,
            array(
                'DATE(regdate) AS `hh`',
                'COUNT(HOUR(regdate)) AS `cnt`',
            )
        );
    }

    public function get_by_email($email)
    {
        return $this->db->where('tm_email', $email)->where('tm_isDel', 'FALSE')->getOne($this->table);
    }

    public function get_by_name_phone($params) {
        $this->db->where('tm_name', Utils::get('name', $params));

        if (is_array(Utils::get('phone', $params))) {
            $tmp_where = [];
            $tmp_data = [];
            foreach (Utils::get('phone', $params) as $phone) {
                $tmp_where[] = 'tm_phone = ?';
                $tmp_data[] = $phone;
            }

            $this->db->where('(' . implode(' OR ', $tmp_where) . ')', $tmp_data);
        }
        return $this->db->getOne($this->table);
    }

    public function delete_by_partner($id)
    {
        $result = $this->db->where('tm_refPartner', $id)->update($this->table, array('tm_isDel' => 'TRUE')); // 파트너 계정 삭제 처리

        if ($this->db->getLastErrno() !== 0) {
            throw new Exception($this->db->getLastError());
        }

        return $result;
    }

    public function delete($id)
    {
        if (empty($this->table) || empty($this->primaryKey)) {
            throw new Exception('Define Primary Key And Table');
        }

        $result = ($this->db->where($this->primaryKey, $id)->update($this->table, array('tm_isDel' => 'TRUE')) ? $id : false);

        if ($this->db->getLastErrno() !== 0) {
            throw new Exception($this->db->getLastError());
        }

        return $result;
    }

    public function revoke($id)
    {
        if (empty($this->table) || empty($this->primaryKey)) {
            throw new Exception('Define Primary Key And Table');
        }

        $result = ($this->db->where($this->primaryKey, $id)->update($this->table, array('tm_isDel' => 'FALSE')) ? $id : false);

        if ($this->db->getLastErrno() !== 0) {
            throw new Exception($this->db->getLastError());
        }

        return $result;
    }

    public function get_member_count($params)
    {
        if (!empty($params['search_category']) && !empty($params['search'])) {
            $this->db->where($params['search_category'], "%{$params['search']}%", 'LIKE');
        }

        if (!empty(Utils::get('period_start', $params))) {
            if (Utils::get('period_category', $params) == 'registration') {
                $this->db->where('DATE(regdate)', Utils::get('period_start', $params), '>=');
            } else {
                $this->db->where('DATE(tm_lastLogin)', Utils::get('period_start', $params), '>=');
            }
        }

        if (!empty(Utils::get('period_end', $params))) {   
            if (Utils::get('period_category', $params) == 'registration') {
                $this->db->where('DATE(regdate)', Utils::get('period_end', $params), '<=');
            } else {
                $this->db->where('DATE(tm_lastLogin)', Utils::get('period_end', $params), '<=');
            }
        }

        $this->db->where('tm_isDel','FALSE');
        $this->db->where('tm_name', null, 'IS NOT');
        $this->db->where('tm_type', 'C');
        $this->db->withTotalCount()->get($this->table);
        $total_count = $this->db->totalCount;

        return $total_count;
    }
}
