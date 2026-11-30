<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Keranjang_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('keranjang_model');
        $this->load->model('keranjang_produk_model');
        $this->load->model('produk_model');
        $this->load->model('produk_gambar_model');
        if (!$this->session->has_userdata('pelanggan_login')) {
            redirect('login');
            die;
        }
    }

    /* ---------- helper kecil ---------- */
    private function _alert($tipe, $pesan)
    {
        $this->session->set_flashdata('message', '
            <div class="alert alert-' . $tipe . ' alert-dismissible fade show" role="alert">
                ' . $pesan . '
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        ');
    }

    private function _hitung_total($keranjang_id)
    {
        $keranjang_produk = $this->keranjang_produk_model->get_by_keranjang($keranjang_id);
        $total = 0;
        foreach ($keranjang_produk as $item) {
            $produk_data = $this->produk_model->get_by_id($item['produk_id']);
            if ($produk_data) {
                $total += $produk_data['harga'] * $item['jumlah'];
            }
        }
        return $total;
    }

    /* ---------- tampil keranjang ---------- */
    public function index()
    {
        $pelanggan_id = $this->session->userdata('id');
        $keranjang = $this->keranjang_model->get_by_pelanggan($pelanggan_id);
        if ($keranjang) {
            // ambil data produk dari keranjang produk berdasarkan id_keranjang
            $keranjang_id = $keranjang[0]['id_keranjang'];
            $keranjang_produk = $this->keranjang_produk_model->get_by_keranjang($keranjang_id);
            // ambil data produk berdasarkan id_produk
            $produk = [];
            foreach ($keranjang_produk as $item) {
                $produk_data = $this->produk_model->get_by_id($item['produk_id']);
                if ($produk_data) {
                    $produk_data['id_keranjang_produk'] = $item['id_keranjang_produk'];
                    $produk_data['jumlah'] = $item['jumlah'];
                    $produk_data['gambar'] = $this->produk_gambar_model->get_by_produk_id($item['produk_id']);
                    $produk[] = $produk_data;
                }
            }
            // total harga produk
            $total = 0;
            foreach ($produk as $item) {
                $total += $item['harga'] * $item['jumlah'];
            }
            $data['total'] = $total;
            $data['keranjang_id'] = $keranjang_id;

            $data['produk'] = $produk;
            $this->load->view('ecom/template/header');
            $this->load->view('ecom/keranjang', $data);
            $this->load->view('ecom/template/footer');
        } else {
            $this->_alert('danger', 'Keranjang kosong!!');
            redirect(base_url());
        }
    }

    /* ---------- tambah produk ke keranjang ---------- */
    public function tambah()
    {
        $this->form_validation->set_rules('id_produk', 'ID produk', 'required');
        $this->form_validation->set_rules('jumlah', 'Jumlah', 'required|integer|greater_than[0]');
        if ($this->form_validation->run() !== FALSE) {
            $this->__tambah_produk_keranjang();
        } else {
            redirect(base_url());
        }
    }

    private function __tambah_produk_keranjang()
    {
        $id_produk = $this->input->post('id_produk');
        $jumlah = (int) $this->input->post('jumlah');
        $pelanggan_id = $this->session->userdata('id');

        $produk = $this->produk_model->get_by_id($id_produk);
        if (!$produk || $produk['stok'] < $jumlah) {
            $this->_alert('danger', 'Stok produk tidak cukup!');
            redirect(base_url());
            return;
        }

        $keranjang = $this->keranjang_model->get_by_pelanggan($pelanggan_id);

        if (!$keranjang) {
            $this->db->insert('keranjang', [
                'pelanggan_id' => $pelanggan_id,
                'total' => 0
            ]);
            $keranjang_id = $this->db->insert_id();
        } else {
            $keranjang_id = $keranjang[0]['id_keranjang'];
        }

        $produk_di_keranjang = $this->keranjang_produk_model->get_by_produk_keranjang($keranjang_id, $id_produk);

        if ($produk_di_keranjang) {
            $jumlah_baru = $produk_di_keranjang['jumlah'] + $jumlah;
            if ($jumlah_baru > $produk['stok']) {
                $this->_alert('danger', 'Stok produk tidak cukup!');
                redirect(base_url('keranjang'));
                return;
            }
            $this->keranjang_produk_model->ubah(['jumlah' => $jumlah_baru], $produk_di_keranjang['id_keranjang_produk']);
        } else {
            $this->keranjang_produk_model->tambah([
                'keranjang_id' => $keranjang_id,
                'produk_id' => $id_produk,
                'jumlah' => $jumlah
            ]);
        }

        $total = $this->_hitung_total($keranjang_id);
        $this->keranjang_model->ubah(['total' => $total], $keranjang_id);

        $this->_alert('success', 'Produk berhasil ditambahkan ke keranjang!');
        redirect(base_url("keranjang"));
    }

    /* ---------- ubah jumlah (+ / -) ---------- */
    public function ubah_keranjang()
    {
        $this->form_validation->set_rules('id_produk', 'ID produk', 'required');
        $this->form_validation->set_rules('jumlah', 'Jumlah', 'required|integer');
        $this->form_validation->set_rules('id_keranjang_produk', 'ID keranjang', 'required');
        if ($this->form_validation->run() !== FALSE) {
            $this->__ubah_produk_keranjang();
        } else {
            redirect(base_url('keranjang'));
        }
    }

    private function __ubah_produk_keranjang()
    {
        $jumlah = (int) $this->input->post('jumlah');
        $id_keranjang_produk = $this->input->post('id_keranjang_produk');
        $pelanggan_id = $this->session->userdata('id');

        // cek dulu apakah benar produk ini ada di keranjang milik pelanggan ini
        $keranjang_produk = $this->keranjang_produk_model->get_by_id($id_keranjang_produk);
        if (
            !$keranjang_produk ||
            !$this->keranjang_model->getKeranjangByIdAndPelanggan($keranjang_produk['keranjang_id'], $pelanggan_id)
        ) {
            $this->_alert('danger', 'Produk tidak ada di keranjang!');
            redirect(base_url('keranjang'));
            return;
        }

        // jumlah minimal 1
        if ($jumlah < 1) {
            redirect(base_url('keranjang'));
            return;
        }

        // cek stok produk
        $produk = $this->produk_model->get_by_id($keranjang_produk['produk_id']);
        if (!$produk || $produk['stok'] < $jumlah) {
            $this->_alert('danger', 'Stok produk tidak cukup!');
            redirect(base_url('keranjang'));
            return;
        }

        // ubah jumlah produk di keranjang
        $this->keranjang_produk_model->ubah(['jumlah' => $jumlah], $id_keranjang_produk);

        // hitung ulang & ubah total harga di keranjang
        $keranjang_id = $keranjang_produk['keranjang_id'];
        $total = $this->_hitung_total($keranjang_id);
        $this->keranjang_model->ubah(['total' => $total], $keranjang_id);

        $this->_alert('success', 'Produk berhasil diubah di keranjang!');
        redirect(base_url('keranjang'));
    }

    /* ---------- hapus produk dari keranjang ---------- */
    public function hapus_produk_keranjang()
    {
        $this->form_validation->set_rules('id_keranjang_produk', 'ID keranjang produk', 'required');
        if ($this->form_validation->run() !== FALSE) {
            $this->__hapus_produk_keranjang();
        } else {
            redirect(base_url('keranjang'));
        }
    }

    private function __hapus_produk_keranjang()
    {
        $id_keranjang_produk = $this->input->post('id_keranjang_produk');
        $pelanggan_id = $this->session->userdata('id');

        // cek dulu apakah benar produk ini ada di keranjang milik pelanggan ini
        $keranjang_produk = $this->keranjang_produk_model->get_by_id($id_keranjang_produk);
        if (
            !$keranjang_produk ||
            !$this->keranjang_model->getKeranjangByIdAndPelanggan($keranjang_produk['keranjang_id'], $pelanggan_id)
        ) {
            $this->_alert('danger', 'Produk tidak ada di keranjang!');
            redirect(base_url('keranjang'));
            return;
        }

        // hapus dari keranjang berdasarkan id keranjang produk
        $this->keranjang_produk_model->hapus($id_keranjang_produk);
        $keranjang_id = $keranjang_produk['keranjang_id'];

        // jika tidak ada produk di keranjang, hapus keranjang
        $sisa = $this->keranjang_produk_model->get_by_keranjang($keranjang_id);
        if (empty($sisa)) {
            $this->keranjang_model->hapus($keranjang_id);
            $this->_alert('success', 'Keranjang kosong!');
            redirect(base_url('keranjang'));
            return;
        }

        // ubah total harga di keranjang
        $total = $this->_hitung_total($keranjang_id);
        $this->keranjang_model->ubah(['total' => $total], $keranjang_id);
        $this->_alert('success', 'Produk berhasil dihapus dari keranjang!');
        redirect(base_url('keranjang'));
    }
}
