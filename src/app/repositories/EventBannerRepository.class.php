<?php
class EventBannerRepository extends BaseRepository {
    protected $table = 'jt_event_banner';
    protected $primaryKey = 'id';

    public function get_latest() {
        $this->db->setTrace(true);
        $this->db->where('status', 'Y');
        $this->db->orderBy('id', 'DESC');

        $result = $this->db->getOne($this->table);

        return $result;
    }
}
