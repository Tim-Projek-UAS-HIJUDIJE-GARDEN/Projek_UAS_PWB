
<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Produk_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('produk_model');
        $this->load->model('produk_kategori_model');
        $this->load->model('produk_gambar_model');
    }

    public function index()
    {
        $keyword = trim((string) $this->input->get('cari', true));
        $kategori = $this->input->get('kategori', true);
        $sort = $this->input->get('sort', true);

        $sort_valid = array('terbaru', 'termurah', 'termahal', 'nama');

        if (!in_array($sort, $sort_valid, true)) {
            $sort = 'terbaru';
        }

        if ($kategori !== '' && $kategori !== null) {
            if (!ctype_digit((string) $kategori)) {
                $kategori = '';
            }
        }

        $limit = 12;
        $halaman = (int) $this->input->get('halaman');
        $halaman = max(1, $halaman);
        $offset = ($halaman - 1) * $limit;

        $total = $this->produk_model->count_katalog(
            $keyword,
            $kategori
        );

        $data['list_produk'] = $this->produk_model->get_katalog(
            $keyword,
            $kategori,
            $sort,
            $limit,
            $offset
        );

        $data['list_kategori'] = $this->produk_kategori_model->get_all();

        $data['gambar_produk'] = array();

        foreach ($data['list_produk'] as $produk) {
            $data['gambar_produk'][$produk['id_produk']] =
                $this->produk_gambar_model->get_by_produk_id(
                    $produk['id_produk']
                );
        }

        $data['keyword'] = $keyword;
        $data['kategori_aktif'] = $kategori;
        $data['sort'] = $sort;
        $data['total_produk'] = $total;
        $data['halaman'] = $halaman;
        $data['total_halaman'] = max(1, ceil($total / $limit));

        $this->load->view('ecom/template/header');
        $this->load->view('ecom/produk', $data);
        $this->load->view('ecom/template/footer');
    }

    public function detail($id = 0)
    {
        if ($id == 0) {
            redirect('produk');
            return;
        }

        $produk = $this->produk_model->get_by_id($id);

        if (!$produk) {
            redirect('produk');
            return;
        }

        $data['produk'] = $produk;
        $data['list_gambar'] =
            $this->produk_gambar_model->get_by_produk_id($id);

        $data['kategori'] =
            $this->produk_kategori_model->get_by_id(
                $produk['kategori_id']
            );

        $this->load->view('ecom/template/header');
        $this->load->view('ecom/produk_detail', $data);
        $this->load->view('ecom/template/footer');
    }
}