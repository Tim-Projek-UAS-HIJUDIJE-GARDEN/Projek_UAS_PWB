<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Keranjang_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('keranjang_model');
        $this->load->model('keranjang_produk_model');
        $this->load->model('produk_model');
        $this->load->model('produk_gambar_model');

        $this->load->library('form_validation');

        // Pastikan pelanggan sudah login
        if (!$this->session->has_userdata('pelanggan_login')) {
            redirect('login');
            exit;
        }
    }

    // ==========================================
    // MENAMPILKAN KERANJANG
    // ==========================================
    public function index()
    {
        $pelanggan_id = $this->session->userdata('id');

        $keranjang = $this->keranjang_model
            ->get_by_pelanggan($pelanggan_id);

        $produk = array();
        $keranjang_id = null;
        $total = 0;

        if (!empty($keranjang)) {
            $keranjang_id = $keranjang[0]['id_keranjang'];

            $daftar_produk = $this->keranjang_produk_model
                ->get_by_keranjang($keranjang_id);

            foreach ($daftar_produk as $item) {
                $produk_data = $this->produk_model
                    ->get_by_id($item['produk_id']);

                if ($produk_data) {
                    $produk_data['id_keranjang_produk'] =
                        $item['id_keranjang_produk'];

                    $produk_data['jumlah'] = $item['jumlah'];

                    $produk_data['gambar'] =
                        $this->produk_gambar_model
                            ->get_by_produk_id($item['produk_id']);

                    $produk[] = $produk_data;

                    $total +=
                        $produk_data['harga'] * $item['jumlah'];
                }
            }
        }

        $data['produk'] = $produk;
        $data['total'] = $total;
        $data['keranjang_id'] = $keranjang_id;

        $this->load->view('ecom/template/header');
        $this->load->view('ecom/keranjang', $data);
        $this->load->view('ecom/template/footer');
    }

    // ==========================================
    // TAMBAH PRODUK KE KERANJANG
    // ==========================================
    public function tambah()
    {
        $this->form_validation->set_rules(
            'id_produk',
            'Produk',
            'required|integer'
        );

        $this->form_validation->set_rules(
            'jumlah',
            'Jumlah',
            'required|integer|greater_than[0]'
        );

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger">
                    Data produk atau jumlah tidak valid.
                </div>'
            );

            redirect('produk');
            return;
        }

        $this->tambah_produk_ke_keranjang();
    }

    private function tambah_produk_ke_keranjang()
    {
        $id_produk = (int) $this->input->post('id_produk');
        $jumlah = (int) $this->input->post('jumlah');
        $pelanggan_id = $this->session->userdata('id');

        $produk = $this->produk_model->get_by_id($id_produk);

        if (!$produk) {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger">
                    Produk tidak ditemukan.
                </div>'
            );

            redirect('produk');
            return;
        }

        if ($jumlah < 1 || $produk['stok'] < $jumlah) {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger">
                    Jumlah produk melebihi stok yang tersedia.
                </div>'
            );

            redirect('keranjang');
            return;
        }

        $keranjang = $this->keranjang_model
            ->get_by_pelanggan($pelanggan_id);

        // Buat keranjang jika belum tersedia
        if (empty($keranjang)) {
            $keranjang_id = $this->keranjang_model->tambah(array(
                'pelanggan_id' => $pelanggan_id,
                'total' => 0
            ));
        } else {
            $keranjang_id = $keranjang[0]['id_keranjang'];
        }

        // Periksa apakah produk sudah ada
        $produk_di_keranjang = $this->keranjang_produk_model
            ->get_by_produk($keranjang_id, $id_produk);

        if ($produk_di_keranjang) {
            $jumlah_baru =
                (int) $produk_di_keranjang['jumlah'] + $jumlah;

            // Periksa stok setelah jumlah digabungkan
            if ($jumlah_baru > $produk['stok']) {
                $this->session->set_flashdata(
                    'message',
                    '<div class="alert alert-danger">
                        Jumlah produk dalam keranjang melebihi stok tersedia.
                    </div>'
                );

                redirect('keranjang');
                return;
            }

            $this->keranjang_produk_model->update(
                $produk_di_keranjang['id_keranjang_produk'],
                array('jumlah' => $jumlah_baru)
            );
        } else {
            $this->keranjang_produk_model->tambah(array(
                'keranjang_id' => $keranjang_id,
                'produk_id' => $id_produk,
                'jumlah' => $jumlah
            ));
        }

        $this->perbarui_total_keranjang($keranjang_id);

        $this->session->set_flashdata(
            'message',
            '<div class="alert alert-success">
                Produk berhasil ditambahkan ke keranjang!
            </div>'
        );

        redirect('keranjang');
    }

    // ==========================================
    // UBAH JUMLAH PRODUK
    // ==========================================
    public function ubah_keranjang()
    {
        $this->form_validation->set_rules(
            'id_keranjang_produk',
            'ID Produk Keranjang',
            'required|integer'
        );

        $this->form_validation->set_rules(
            'jumlah',
            'Jumlah',
            'required|integer|greater_than[0]'
        );

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger">
                    Jumlah produk tidak valid.
                </div>'
            );

            redirect('keranjang');
            return;
        }

        $id_keranjang_produk =
            (int) $this->input->post('id_keranjang_produk');

        $jumlah = (int) $this->input->post('jumlah');

        $pelanggan_id = $this->session->userdata('id');

        $item = $this->keranjang_produk_model
            ->get_by_id($id_keranjang_produk);

        if (!$item) {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger">
                    Produk tidak ditemukan dalam keranjang.
                </div>'
            );

            redirect('keranjang');
            return;
        }

        // Pastikan item merupakan milik pelanggan yang login
        $keranjang = $this->keranjang_model
            ->get_by_pelanggan($pelanggan_id);

        if (
            empty($keranjang) ||
            $item['keranjang_id'] != $keranjang[0]['id_keranjang']
        ) {
            show_error('Akses keranjang tidak diizinkan.', 403);
            return;
        }

        // Ambil produk berdasarkan ID dari database,
        // bukan berdasarkan ID produk dari input form.
        $produk = $this->produk_model
            ->get_by_id($item['produk_id']);

        if (!$produk || $jumlah > $produk['stok']) {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger">
                    Jumlah melebihi stok produk yang tersedia.
                </div>'
            );

            redirect('keranjang');
            return;
        }

        $this->keranjang_produk_model->update(
            $id_keranjang_produk,
            array('jumlah' => $jumlah)
        );

        $this->perbarui_total_keranjang($item['keranjang_id']);

        $this->session->set_flashdata(
            'message',
            '<div class="alert alert-success">
                Jumlah produk berhasil diperbarui.
            </div>'
        );

        redirect('keranjang');
    }

    // ==========================================
    // HAPUS PRODUK DARI KERANJANG
    // ==========================================
    public function hapus_produk_keranjang()
    {
        $this->form_validation->set_rules(
            'id_keranjang_produk',
            'ID Produk Keranjang',
            'required|integer'
        );

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger">
                    Data produk tidak valid.
                </div>'
            );

            redirect('keranjang');
            return;
        }

        $id_keranjang_produk =
            (int) $this->input->post('id_keranjang_produk');

        $pelanggan_id = $this->session->userdata('id');

        $item = $this->keranjang_produk_model
            ->get_by_id($id_keranjang_produk);

        if (!$item) {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger">
                    Produk tidak ditemukan.
                </div>'
            );

            redirect('keranjang');
            return;
        }

        // Periksa kepemilikan keranjang
        $keranjang = $this->keranjang_model
            ->get_by_pelanggan($pelanggan_id);

        if (
            empty($keranjang) ||
            $item['keranjang_id'] != $keranjang[0]['id_keranjang']
        ) {
            show_error('Akses keranjang tidak diizinkan.', 403);
            return;
        }

        $keranjang_id = $item['keranjang_id'];

        $this->keranjang_produk_model
            ->hapus($id_keranjang_produk);

        $sisa_produk = $this->keranjang_produk_model
            ->get_by_keranjang($keranjang_id);

        if (empty($sisa_produk)) {
            $this->keranjang_model->hapus($keranjang_id);

            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-success">
                    Produk berhasil dihapus. Keranjang sekarang kosong.
                </div>'
            );

            redirect('keranjang');
            return;
        }

        $this->perbarui_total_keranjang($keranjang_id);

        $this->session->set_flashdata(
            'message',
            '<div class="alert alert-success">
                Produk berhasil dihapus dari keranjang.
            </div>'
        );

        redirect('keranjang');
    }

    // ==========================================
    // MENGHITUNG ULANG TOTAL KERANJANG
    // ==========================================
    private function perbarui_total_keranjang($keranjang_id)
    {
        $daftar_produk = $this->keranjang_produk_model
            ->get_by_keranjang($keranjang_id);

        $total = 0;

        foreach ($daftar_produk as $item) {
            $produk = $this->produk_model
                ->get_by_id($item['produk_id']);

            if ($produk) {
                $total +=
                    $produk['harga'] * $item['jumlah'];
            }
        }

        $this->keranjang_model->update(
            $keranjang_id,
            array('total' => $total)
        );

        return $total;
    }
}