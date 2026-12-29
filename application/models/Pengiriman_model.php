<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengiriman_model extends CI_Model
{
    private $_table = 'pengiriman';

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

    public function update($id_pengiriman, $data)
    {
        return $this->db
            ->where('id_pengiriman', $id_pengiriman)
            ->update($this->_table, $data);
    }
}