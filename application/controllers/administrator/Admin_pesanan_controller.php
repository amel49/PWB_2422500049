<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_pesanan_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_admin_logged_in();
        $this->load->model('pesanan_model');
        $this->load->model('pesanan_produk_model');
        $this->load->model('pembayaran_model');
        $this->load->model('pengiriman_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $list_pesanan = $this->pesanan_model->get_all_psnpel();

        // Lampirkan item + status pembayaran untuk tiap pesanan
        foreach ($list_pesanan as &$pesanan) {
            $id_pesanan = $pesanan['id_pesanan'];
            $pesanan['items'] = $this->pesanan_produk_model->get_detailpesanan($id_pesanan);
            $pembayaran = $this->pembayaran_model->get_by_pesanan($id_pesanan);
            $pesanan['status_pembayaran'] = $pembayaran ? $pembayaran['status'] : 'Menunggu Pembayaran';
            $pesanan['bukti_bayar'] = $pembayaran ? $pembayaran['bukti_bayar'] : null;
            $pesanan['pengiriman'] = $this->pengiriman_model->get_by_pesanan($id_pesanan);
        }
        unset($pesanan);

        $data['list_pesanan'] = $list_pesanan;
        $this->load->view('administrator/templates/header');
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/pesanan/index', $data);
        $this->load->view('administrator/templates/footer');
    }

    public function cetak_struk($id_pesanan = null)
    {
        if (empty($id_pesanan) || !ctype_digit((string) $id_pesanan)) {
            show_404();
            return;
        }

        $pesanan = $this->pesanan_model->get_by_id($id_pesanan);
        if (!$pesanan) {
            show_404();
            return;
        }

        // Ambil data pelanggan via join agar ada nama
        $detail_pesanan = $this->db
            ->select('pesanan.*, pelanggan.nama_pelanggan, pelanggan.alamat, pelanggan.kota')
            ->from('pesanan')
            ->join('pelanggan', 'pelanggan.id_pelanggan=pesanan.pelanggan_id')
            ->where('pesanan.id_pesanan', $id_pesanan)
            ->get()->row_array();

        $data['pesanan'] = $detail_pesanan;
        $data['items'] = $this->pesanan_produk_model->get_detailpesanan($id_pesanan);
        $data['pembayaran'] = $this->pembayaran_model->get_by_pesanan($id_pesanan);

        $this->load->view('administrator/templates/header');
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/pesanan/cetak_struk', $data);
        $this->load->view('administrator/templates/footer');
    }

    /* ---------- Pengiriman (P14) ---------- */
    public function input_pengiriman($id_pesanan = null)
    {
        if (empty($id_pesanan) || !ctype_digit((string) $id_pesanan)) {
            show_404();
            return;
        }

        $pesanan = $this->pesanan_model->get_by_id($id_pesanan);
        if (!$pesanan) {
            show_404();
            return;
        }

        // Pengiriman baru boleh diinput setelah dibayar
        $pembayaran = $this->pembayaran_model->get_by_pesanan($id_pesanan);
        if (!$pembayaran || $pembayaran['status'] !== 'Bayar') {
            $this->session->set_flashdata('message', '<div class="alert alert-warning">Pesanan belum dibayar, pengiriman belum bisa diinput.</div>');
            redirect('admin/pesanan');
            return;
        }

        $this->form_validation->set_rules('tanggal_kirim', 'Tanggal Kirim', 'required');
        $this->form_validation->set_rules('ekspedisi', 'Ekspedisi', 'required');
        $this->form_validation->set_rules('no_resi', 'No Resi', 'required');

        if ($this->form_validation->run() === FALSE) {
            $data['pesanan'] = $pesanan;
            $data['pengiriman'] = $this->pengiriman_model->get_by_pesanan($id_pesanan);
            $this->load->view('administrator/templates/header');
            $this->load->view('administrator/templates/sidebar');
            $this->load->view('administrator/pesanan/input_pengiriman', $data);
            $this->load->view('administrator/templates/footer');
        } else {
            $this->_simpan_pengiriman($id_pesanan);
        }
    }

    private function _simpan_pengiriman($id_pesanan)
    {
        $data = [
            'pesanan_id'    => $id_pesanan,
            'tanggal_kirim' => $this->input->post('tanggal_kirim'),
            'ekspedisi'     => $this->input->post('ekspedisi'),
            'no_resi'       => $this->input->post('no_resi'),
        ];

        // insert-or-update (satu pesanan satu baris pengiriman)
        $lama = $this->pengiriman_model->get_by_pesanan($id_pesanan);
        if ($lama) {
            $simpan = $this->pengiriman_model->update($lama['id_pengiriman'], $data);
        } else {
            $simpan = $this->pengiriman_model->insert($data);
        }

        if ($simpan) {
            $this->session->set_flashdata('message', '<div class="alert alert-success">Data pengiriman berhasil disimpan.</div>');
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Gagal menyimpan data pengiriman.</div>');
        }
        redirect('admin/pesanan');
    }

    public function data_kirim($id_pesanan = null)
    {
        if (empty($id_pesanan) || !ctype_digit((string) $id_pesanan)) {
            show_404();
            return;
        }

        $detail_pesanan = $this->_detail_pesanan($id_pesanan);
        if (!$detail_pesanan) {
            show_404();
            return;
        }

        $data['pesanan'] = $detail_pesanan;
        $data['pengiriman'] = $this->pengiriman_model->get_by_pesanan($id_pesanan);

        $this->load->view('administrator/templates/header');
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/pesanan/data_kirim', $data);
        $this->load->view('administrator/templates/footer');
    }

    public function cetak_kirim($id_pesanan = null)
    {
        if (empty($id_pesanan) || !ctype_digit((string) $id_pesanan)) {
            show_404();
            return;
        }

        $detail_pesanan = $this->_detail_pesanan($id_pesanan);
        if (!$detail_pesanan) {
            show_404();
            return;
        }

        $data['pesanan'] = $detail_pesanan;
        $data['items'] = $this->pesanan_produk_model->get_detailpesanan($id_pesanan);
        $data['pengiriman'] = $this->pengiriman_model->get_by_pesanan($id_pesanan);

        $this->load->view('administrator/templates/header');
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/pesanan/cetak_kirim', $data);
        $this->load->view('administrator/templates/footer');
    }

    // Pesanan + nama, alamat, kota pelanggan (dipakai data kirim & surat jalan)
    private function _detail_pesanan($id_pesanan)
    {
        return $this->db
            ->select('pesanan.*, pelanggan.nama_pelanggan, pelanggan.alamat, pelanggan.kota')
            ->from('pesanan')
            ->join('pelanggan', 'pelanggan.id_pelanggan=pesanan.pelanggan_id')
            ->where('pesanan.id_pesanan', $id_pesanan)
            ->get()->row_array();
    }
}