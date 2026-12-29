<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pesanan_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        // Beri alias huruf kecil agar cocok dengan pemanggilan di bawah
        $this->load->model('Keranjang_model', 'keranjang_model');
        $this->load->model('Keranjang_produk_model', 'keranjang_produk_model');
        $this->load->model('Produk_model', 'produk_model');
        $this->load->model('Produk_gambar_model', 'produk_gambar_model');
        $this->load->model('Pesanan_model', 'pesanan_model');
        $this->load->model('Pesanan_produk_model', 'pesanan_produk_model');
        $this->load->model('Pembayaran_model', 'pembayaran_model');
        $this->load->model('Pengiriman_model', 'pengiriman_model');

        if (!$this->session->has_userdata('pelanggan_login')) {
            redirect('login');
            exit;
        }
    }

    public function index()
    {
        $pelanggan_id = $this->session->userdata('id');
        $pesanan = $this->pesanan_model->get_by_pelanggan($pelanggan_id);

        if (empty($pesanan)) {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-info">Anda belum memiliki pesanan.</div>'
            );
            redirect('keranjang');
            return;
        }

        $data['pesanan'] = [];

        foreach ($pesanan as $item) {
            $id_pesanan = $item['id_pesanan'];

            $pembayaran = $this->pembayaran_model->get_by_pesanan($id_pesanan);
            $item['status_pembayaran'] = $pembayaran
                ? $pembayaran['status']
                : null;

            $item['pengiriman'] = $this->pengiriman_model->get_by_pesanan($id_pesanan);

            $pesanan_produk = $this->pesanan_produk_model
                ->get_by_id_pesanan($id_pesanan);

            $produk_data = [];

            foreach ($pesanan_produk as $produk_item) {
                $produk = $this->produk_model->get_by_id($produk_item['produk_id']);

                if ($produk) {
                    $gambar_produk = $this->produk_gambar_model
                        ->get_by_produk_id($produk_item['produk_id']);

                    $produk_item['harga'] = $produk['harga'];
                    $produk_item['nama_produk'] = $produk['nama'];

                    $produk_item['gambar'] = !empty($gambar_produk)
                        ? base_url('uploads/produk/' . $gambar_produk[0]['nama_gambar'])
                        : null;

                    $produk_data[] = $produk_item;
                }
            }

            $item['produk'] = $produk_data;
            $data['pesanan'][] = $item;
        }

        $this->load->view('ecom/template/header');
        $this->load->view('ecom/pesanan', $data);
        $this->load->view('ecom/template/footer');
    }

    public function tambah_pesanan()
    {
        // Pastikan checkout dilakukan melalui POST
        if ($this->input->method(TRUE) !== 'POST') {
            redirect('keranjang');
            return;
        }

        $pelanggan_id = $this->session->userdata('id');
        $id_keranjang = $this->input->post('keranjang_id');

        if (empty($id_keranjang)) {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger">Keranjang tidak ditemukan.</div>'
            );
            redirect('keranjang');
            return;
        }

        // Pastikan keranjang milik pelanggan yang sedang login
        $keranjang = $this->keranjang_model
            ->getKeranjangByIdAndPelanggan($id_keranjang, $pelanggan_id);

        if (!$keranjang) {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger">Keranjang tidak ditemukan.</div>'
            );
            redirect('keranjang');
            return;
        }

        // Ambil produk dalam keranjang
        $keranjang_produk = $this->keranjang_produk_model
            ->get_by_keranjang($id_keranjang);

        if (empty($keranjang_produk)) {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-warning">Keranjang kamu masih kosong.</div>'
            );
            redirect('keranjang');
            return;
        }

        // Periksa semua produk dan stok sebelum membuat pesanan
        $total_pesanan = 0;
        $detail_produk = [];

        foreach ($keranjang_produk as $item) {
            $produk = $this->produk_model->get_by_id($item['produk_id']);
            $jumlah = (int) $item['jumlah'];

            if (!$produk || $jumlah <= 0) {
                $this->session->set_flashdata(
                    'message',
                    '<div class="alert alert-danger">Data produk tidak valid.</div>'
                );
                redirect('keranjang');
                return;
            }

            if ((int) $produk['stok'] < $jumlah) {
                $this->session->set_flashdata(
                    'message',
                    '<div class="alert alert-danger">Stok produk ' .
                    html_escape($produk['nama']) .
                    ' tidak mencukupi. Stok tersedia: ' .
                    (int) $produk['stok'] . '</div>'
                );
                redirect('keranjang');
                return;
            }

            $subtotal = (float) $produk['harga'] * $jumlah;
            $total_pesanan += $subtotal;

            $detail_produk[] = [
                'produk_id' => $item['produk_id'],
                'jumlah' => $jumlah,
                'stok_lama' => (int) $produk['stok']
            ];
        }

        // Mulai transaksi database
        $this->db->trans_begin();

        // Simpan data pesanan
        $data_pesanan = [
            'pelanggan_id' => $pelanggan_id,
            'tanggal_pesanan' => date('Y-m-d H:i:s'),
            'total_pesanan' => $total_pesanan
        ];

        $id_pesanan = $this->pesanan_model->tambah($data_pesanan);

        if (!$id_pesanan) {
            $this->db->trans_rollback();

            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger">Gagal membuat pesanan.</div>'
            );
            redirect('keranjang');
            return;
        }

        // Simpan detail pesanan dan kurangi stok
        foreach ($detail_produk as $item) {
            $data_produk = [
                'pesanan_id' => $id_pesanan,
                'produk_id' => $item['produk_id'],
                'jumlah' => $item['jumlah']
            ];

            $hasil = $this->pesanan_produk_model->tambah($data_produk);

            if (!$hasil) {
                $this->db->trans_rollback();

                $this->session->set_flashdata(
                    'message',
                    '<div class="alert alert-danger">Gagal menyimpan detail pesanan.</div>'
                );
                redirect('keranjang');
                return;
            }

            $stok_baru = $item['stok_lama'] - $item['jumlah'];

            $this->produk_model->ubah(
                ['stok' => $stok_baru],
                $item['produk_id']
            );
        }

        // Hapus isi keranjang dan keranjang setelah pesanan dibuat
        $this->keranjang_produk_model->hapus($id_keranjang);
        $this->keranjang_model->hapus($id_keranjang);

        // Periksa transaksi
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();

            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger">Checkout gagal. Silakan coba kembali.</div>'
            );
            redirect('keranjang');
            return;
        }

        $this->db->trans_commit();

        $this->session->set_flashdata(
            'message',
            '<div class="alert alert-success">
                Pesanan berhasil dibuat. Terima kasih sudah berbelanja di HiJuDiJe Garden!
            </div>'
        );

        redirect('pesanan');
    }
}