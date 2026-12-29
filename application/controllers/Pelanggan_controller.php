
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelanggan_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Pelanggan_model', 'pelanggan_model');
        $this->load->library('form_validation');
        $this->load->library('session');
        $this->load->helper(array('url', 'form'));
    }

    // =========================
    // LOGIN PELANGGAN
    // =========================
    public function login()
{
    if ($this->session->has_userdata('pelanggan_login')) {
        redirect(base_url());
        return;
    }

    $this->form_validation->set_rules(
        'email',
        'Email',
        'required|trim|valid_email'
    );

    $this->form_validation->set_rules(
        'password',
        'Password',
        'required'
    );

    if ($this->form_validation->run() !== FALSE) {
        $this->_login();
        return;
    }

    // Tampilkan login tanpa navbar dan footer toko
    $this->load->view('ecom/pelanggan_login');
}

    private function _login()
    {
        $email = strtolower(trim($this->input->post('email')));
        $password = md5($this->input->post('password'));

        $check = $this->pelanggan_model->check_login(
            $email,
            $password
        );

        if ($check) {

            $session_data = array(
                'id' => $check['id_pelanggan'],
                'email' => $check['email'],
                'nama' => $check['nama_pelanggan'],
                'pelanggan_login' => TRUE
            );

            $this->session->set_userdata($session_data);

            redirect(base_url());
            return;
        }

        $this->session->set_flashdata(
            'message',
            '<div class="alert alert-danger">
                Email atau password salah!
            </div>'
        );

        redirect('login');
    }

    // =========================
    // REGISTER PELANGGAN
    // =========================
    public function register()
    {
        if ($this->session->has_userdata('pelanggan_login')) {
            redirect(base_url());
            return;
        }

        $this->form_validation->set_rules(
            'nama_pelanggan',
            'Nama Lengkap',
            'required|trim|max_length[100]'
        );

        $this->form_validation->set_rules(
            'telp_pelanggan',
            'Nomor Telepon',
            'required|trim|max_length[100]'
        );

        $this->form_validation->set_rules(
            'alamat',
            'Alamat',
            'required|trim|max_length[100]'
        );

        $this->form_validation->set_rules(
            'email',
            'Email',
            'required|trim|valid_email|max_length[50]'
        );

        $this->form_validation->set_rules(
            'password',
            'Password',
            'required|min_length[6]'
        );

        if ($this->form_validation->run() === TRUE) {
            $this->_register();
            return;
        }

        $this->load->view('ecom/template/header');
        $this->load->view('ecom/pelanggan_register');
        $this->load->view('ecom/template/footer');
    }

    private function _register()
    {
        $email = strtolower(trim($this->input->post('email')));

        // Periksa email yang sudah terdaftar
        $existing = $this->pelanggan_model->get_by_email($email);

        if ($existing) {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger">
                    Email sudah terdaftar. Silakan gunakan email lain.
                </div>'
            );

            redirect('register');
            return;
        }

        // Data disesuaikan dengan tabel pelanggan
        $data = array(
            'email' => $email,
            'password' => md5($this->input->post('password')),
            'nama_pelanggan' => trim(
                $this->input->post('nama_pelanggan')
            ),
            'telp_pelanggan' => trim(
                $this->input->post('telp_pelanggan')
            ),
            'alamat' => trim(
                $this->input->post('alamat')
            )
        );

        $simpan = $this->pelanggan_model->tambah($data);

        if ($simpan) {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-success">
                    Registrasi berhasil! Silakan login menggunakan akun Anda.
                </div>'
            );
        } else {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger">
                    Registrasi gagal. Silakan coba kembali.
                </div>'
            );
        }

        redirect('register');
    }

    // =========================
    // LOGOUT PELANGGAN
    // =========================
    public function logout()
    {
        $this->session->unset_userdata(array(
            'id',
            'email',
            'nama',
            'pelanggan_login'
        ));

        redirect('login');
    }

    // =========================
    // PROFIL PELANGGAN
    // =========================
    public function profil()
    {
        if (!$this->session->has_userdata('pelanggan_login')) {
            redirect('login');
            return;
        }

        $id_pelanggan = $this->session->userdata('id');

        $data['pelanggan'] = $this->pelanggan_model
            ->get_by_id($id_pelanggan);

        if (!$data['pelanggan']) {
            show_404();
            return;
        }

        $this->load->view('ecom/template/header');
        $this->load->view('ecom/pelanggan_profil', $data);
        $this->load->view('ecom/template/footer');
    }
}