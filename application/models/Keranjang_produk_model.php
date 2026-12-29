
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Keranjang_produk_model extends CI_Model
{
    private $table = 'keranjang_produk';

    public function __construct()
    {
        parent::__construct();
    }

    // Mengambil semua produk dalam keranjang
    public function get_by_keranjang($keranjang_id)
    {
        return $this->db
            ->where('keranjang_id', $keranjang_id)
            ->get($this->table)
            ->result_array();
    }

    // Mengambil detail produk dalam keranjang
    public function get_by_id($id_keranjang_produk)
    {
        return $this->db
            ->where('id_keranjang_produk', $id_keranjang_produk)
            ->get($this->table)
            ->row_array();
    }

    // Mengecek apakah produk sudah ada dalam keranjang
    public function get_by_produk($keranjang_id, $produk_id)
    {
        return $this->db
            ->where('keranjang_id', $keranjang_id)
            ->where('produk_id', $produk_id)
            ->get($this->table)
            ->row_array();
    }

    // Menambahkan produk ke keranjang
    public function tambah($data)
    {
        $this->db->insert($this->table, $data);

        return $this->db->insert_id();
    }

    // Memperbarui jumlah produk
    public function update($id_keranjang_produk, $data)
    {
        return $this->db
            ->where('id_keranjang_produk', $id_keranjang_produk)
            ->update($this->table, $data);
    }

    // Menghapus produk dari keranjang
    public function hapus($id_keranjang_produk)
    {
        return $this->db
            ->where('id_keranjang_produk', $id_keranjang_produk)
            ->delete($this->table);
    }

    // Menghapus seluruh produk dalam keranjang
    public function hapus_by_keranjang($keranjang_id)
    {
        return $this->db
            ->where('keranjang_id', $keranjang_id)
            ->delete($this->table);
    }
}