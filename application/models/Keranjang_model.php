<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Keranjang_model extends CI_Model
{
    private $table = 'keranjang';

    public function __construct()
    {
        parent::__construct();
    }

    // Mengambil keranjang berdasarkan pelanggan
    public function get_by_pelanggan($pelanggan_id)
    {
        return $this->db
            ->where('pelanggan_id', $pelanggan_id)
            ->get($this->table)
            ->result_array();
    }

    // Mengambil keranjang berdasarkan ID
    public function get_by_id($id_keranjang)
    {
        return $this->db
            ->where('id_keranjang', $id_keranjang)
            ->get($this->table)
            ->row_array();
    }

    // Mengambil keranjang berdasarkan ID keranjang dan ID pelanggan
    public function getKeranjangByIdAndPelanggan($id_keranjang, $pelanggan_id)
    {
        return $this->db
            ->where('id_keranjang', $id_keranjang)
            ->where('pelanggan_id', $pelanggan_id)
            ->get($this->table)
            ->row_array();
    }

    // Menambahkan keranjang baru
    public function tambah($data)
    {
        $this->db->insert($this->table, $data);

        return $this->db->insert_id();
    }

    // Memperbarui keranjang
    public function update($id_keranjang, $data)
    {
        return $this->db
            ->where('id_keranjang', $id_keranjang)
            ->update($this->table, $data);
    }

    // Menghapus keranjang
    public function hapus($id_keranjang)
    {
        return $this->db
            ->where('id_keranjang', $id_keranjang)
            ->delete($this->table);
    }
}