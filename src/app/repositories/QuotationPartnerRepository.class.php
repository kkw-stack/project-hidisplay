<?php
class QuotationPartnerRepository extends BaseRepository
{
    protected $table = 'jt_quotation_partner';
    protected $primaryKey = 'id';

    public function search($id)
    {
        $this->db->where('status', 'Y');
        $this->db->where('quotation', $id);

        $this->db->orderBy('id', 'ASC');

        return $this->db->get($this->table);
    }
}
