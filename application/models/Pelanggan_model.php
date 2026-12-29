<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelanggan_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    // Menambahkan pelanggan baru
    public function tambah($data)
    {
        return $this->db->insert('pelanggan', $data);
    }

    // Mencari pelanggan berdasarkan email
    public function get_by_email($email)
    {
        return $this->db
            ->get_where('pelanggan', array('email' => $email))
            ->row_array();
    }

    // Memeriksa email dan password untuk login
    public function check_login($email, $password)
    {
        return $this->db
            ->get_where('pelanggan', array(
                'email' => $email,
                'password' => $password
            ))
            ->row_array();
    }

    // Mengambil data pelanggan berdasarkan ID
    public function get_by_id($id)
    {
        return $this->db
            ->get_where('pelanggan', array(
                'id_pelanggan' => $id
            ))
            ->row_array();
    }

    // Memperbarui data pelanggan
    public function update($id, $data)
    {
        $this->db->where('id_pelanggan', $id);
        return $this->db->update('pelanggan', $data);
    }
}