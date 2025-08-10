<?php
class FaqRepository extends BaseRepository
{
    protected $table = 'jt_faq';
    protected $primaryKey = 'id';

    public function search($params, $paging)
    {
        $this->db->where('status', 'Y');

        if (Utils::get('show', $params)) {
            $this->db->where('is_show', Utils::get('show', $params) == 'N' ? 'N' : 'Y');
        }

        if (Utils::get('search', $params)) {
            if (Utils::get('search_type', $params)) {
                $this->db->where(Utils::get('search_type', $params, 'question'), '%' . str_replace(' ', '%', Utils::get('search', $params)) . '%', 'LIKE');
            } else {
                $this->db->where('(question LIKE ? OR answer LIKE ?)', array(
                    '%' . str_replace(' ', '%', Utils::get('search', $params)) . '%',
                    '%' . str_replace(' ', '%', Utils::get('search', $params)) . '%',
                ));
            }
        }

        if (Utils::get('type', $params)) {
            $this->db->where('type', Utils::get('type', $params));
        }

        $this->db->orderBy('regdate', 'DESC');
        $this->db->orderBy('id', 'DESC');

        $result = $this->db->withTotalCount()->get($this->table, $paging);
        $total_count = $this->db->totalCount;

        return array($result, $total_count);
    }

    public function update_show($params)
    {
        $this->db->where($this->primaryKey, $params['seq'], 'IN')->update($this->table, array('is_show' => $params['show']));

        if ($this->db->getLastErrno() !== 0) {
            throw new Exception($this->db->getLastError());
        }

        return true;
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

    public function search_main()
    {
        $this->db->where('status', 'Y');
        $this->db->where('main', 'Y');
        $this->db->orderBy('main_sort', 'ASC');

        return $this->db->get($this->table);
    }
}
