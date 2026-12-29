<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembayaran_model extends CI_Model
{
    private $_table = 'pembayaran';

    public function get_by_pesanan($pesanan_id)
    {
        return $this->db
            ->where('pesanan_id', $pesanan_id)
            ->get($this->_table)
            ->row_array();
    }

    public function insert($data)
    {
        $this->db->insert($this->_table, $data);
        if ($this->db->affected_rows() == 1) {
            return $this->db->insert_id();
        }
        return false;
    }

    public function update($id_pembayaran, $data)
    {
        return $this->db
            ->where('id_pembayaran', $id_pembayaran)
            ->update($this->_table, $data);
    }
}