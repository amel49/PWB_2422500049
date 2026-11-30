<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Buku_model extends CI_Model
{
    private $table = 'buku';

    public function tampil_data()
    {
        return $this->db->get($this->table)->result();
    }

    public function tambah_data($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function ambil_data($id)
    {
        return $this->db->get_where(
            $this->table,
            array('id_buku' => $id)
        )->row();
    }

    public function ubah_data($id, $data)
    {
        $this->db->where('id_buku', $id);
        return $this->db->update($this->table, $data);
    }

    public function hapus_data($id)
    {
        $this->db->where('id_buku', $id);
        return $this->db->delete($this->table);
    }
}