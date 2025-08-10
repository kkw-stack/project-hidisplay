<?php
abstract class BaseRepository
{
    protected $db;
    protected $table;
    protected $primaryKey;

    public function __construct(DataBase $db)
    {
        $this->db = $db->getDB('main');
    }

    public function get($id)
    {
        if (empty($this->table) || empty($this->primaryKey)) {
            throw new Exception('Define Primary Key And Table');
        }

        $this->db->where($this->primaryKey, $id);

        $result = $this->db->getOne($this->table);

        if ($this->db->getLastErrno() !== 0) {
            throw new Exception($this->db->getLastError());
        }

        return $result;
    }

    public function has($id)
    {
        if (empty($this->table) || empty($this->primaryKey)) {
            throw new Exception('Define Primary Key And Table');
        }

        $this->db->where($this->primaryKey, $id);

        $result = $this->db->has($this->table);

        if ($this->db->getLastErrno() !== 0) {
            throw new Exception($this->db->getLastError());
        }

        return $result;
    }

    public function insert($data)
    {
        if (empty($this->table)) {
            throw new Exception('Define Primary Key And Table');
        }

        $result = $this->db->insert($this->table, $data);

        if ($this->db->getLastErrno() !== 0) {
            throw new Exception($this->db->getLastError());
        }

        return $result;
    }

    public function update($data, $id)
    {
        if (empty($this->table) || empty($this->primaryKey)) {
            throw new Exception('Define Primary Key And Table');
        }

        if ($id !== null) {
            $this->db->where($this->primaryKey, $id);
        }

        $result = ($this->db->update($this->table, $data) ? ($id === null ? true : $id) : false);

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

        $result = ($this->db->where($this->primaryKey, $id)->update($this->table, array('status' => 'N')) ? $id : false);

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

        $result = ($this->db->where($this->primaryKey, $id)->update($this->table, array('status' => 'Y')) ? $id : false);

        if ($this->db->getLastErrno() !== 0) {
            throw new Exception($this->db->getLastError());
        }

        return $result;
    }

    public function delete_forced($id)
    {
        if (empty($this->table) || empty($this->primaryKey)) {
            throw new Exception('Define Primary Key And Table');
        }

        $result = $this->db->where($this->primaryKey, $id)->delete($this->table);

        if ($this->db->getLastErrno() !== 0) {
            throw new Exception($this->db->getLastError());
        }

        return $result;
    }

    public function getLastError()
    {
        if ($this->db->getLastErrno() === 0) {
            return null;
        } else {
            return $this->db->getLastError();
        }
    }

    public function getLastQuery()
    {
        return $this->db->getLastQuery();
    }

    public function getDB()
    {
        return $this->db;
    }

    public function call($method)
    {
        return $this->db->{$method}();
    }

    public function now()
    {
        return $this->db->now();
    }
}
