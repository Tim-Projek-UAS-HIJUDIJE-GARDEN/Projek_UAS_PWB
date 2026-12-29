<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Produk_model extends CI_Model
{
    private $_table = "produk";

    public function get_all()
    {
        $this->db->select('
            produk.id_produk,
            produk.nama as pd_nama,
            produk.deskripsi,
            produk.kategori_id,
            produk.stok,
            produk.harga,
            kategori.nama as kt_nama
        ');
        $this->db->from($this->_table);
        $this->db->join(
            'kategori',
            'kategori.id_kategori = produk.kategori_id',
            'left'
        );

        return $this->db->get()->result_array();
    }

    public function get_katalog($keyword = '', $kategori = '', $sort = 'terbaru', $limit = 12, $offset = 0)
    {
        $this->db->select('produk.*, kategori.nama as kt_nama');
        $this->db->from($this->_table);
        $this->db->join(
            'kategori',
            'kategori.id_kategori = produk.kategori_id',
            'left'
        );

        if ($keyword != '') {
            $this->db->group_start();
            $this->db->like('produk.nama', $keyword);
            $this->db->or_like('produk.deskripsi', $keyword);
            $this->db->group_end();
        }

        if ($kategori != '') {
            $this->db->where('produk.kategori_id', $kategori);
        }

        switch ($sort) {
            case 'termurah':
                $this->db->order_by('produk.harga', 'ASC');
                break;

            case 'termahal':
                $this->db->order_by('produk.harga', 'DESC');
                break;

            case 'nama':
                $this->db->order_by('produk.nama', 'ASC');
                break;

            default:
                $this->db->order_by('produk.id_produk', 'DESC');
                break;
        }

        $this->db->limit($limit, $offset);

        return $this->db->get()->result_array();
    }

    public function count_katalog($keyword = '', $kategori = '')
    {
        $this->db->from($this->_table);

        if ($keyword != '') {
            $this->db->group_start();
            $this->db->like('nama', $keyword);
            $this->db->or_like('deskripsi', $keyword);
            $this->db->group_end();
        }

        if ($kategori != '') {
            $this->db->where('kategori_id', $kategori);
        }

        return $this->db->count_all_results();
    }

    public function tambah($data)
    {
        $this->db->insert($this->_table, $data);
        return $this->db->insert_id();
    }

    public function get_by_id($id)
    {
        $this->db->where('id_produk', $id);
        $query = $this->db->get($this->_table);
        return $query->row_array();
    }

    public function ubah($data, $id)
    {
        $this->db->where('id_produk', $id);
        $this->db->update($this->_table, $data);
        return ($this->db->affected_rows() >= 0);
    }

    public function hapus($id)
    {
        $this->db->delete($this->_table, array('id_produk' => $id));
    }
}