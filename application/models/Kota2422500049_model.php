<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kota2422500049_model extends CI_Model
{
    private $_table = 'Kota049';

    
    public function get_all()
    {
        return $this->db->get($this->_table)->result_array();
    }

    
    public function get_by_id($id)
    {
        return $this->db
                    ->get_where($this->_table, array('id_kota049' => $id))
                    ->row_array();
    }

    
    public function tambah($data)
    {
        return $this->db->insert($this->_table, $data);
    }

    
    public function ubah($id, $data)
    {
        $this->db->where('id_kota049', $id);
        return $this->db->update($this->_table, $data);
    }

    
    public function hapus($id)
    {
        return $this->db->delete(
            $this->_table,
            array('id_kota049' => $id)
        );
    }
}