<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembayaran_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Pembayaran_model', 'pembayaran_model');
        $this->load->model('Pesanan_model', 'pesanan_model');
        $this->load->model('Pesanan_produk_model', 'pesanan_produk_model');
        $this->load->model('Produk_model', 'produk_model');
    }

    public function index($pesanan_id = null)
    {
        $pelanggan_id = $this->session->userdata('id');
        $is_admin     = $this->session->has_userdata('admin_login');

        if (!$pelanggan_id && !$is_admin) {
            redirect('login');
            return;
        }

        if (!$pesanan_id || !ctype_digit((string) $pesanan_id)) {
            show_404();
            return;
        }

        $pesanan = $this->pesanan_model->get_by_id($pesanan_id);

        if (!$pesanan) {
            show_404();
            return;
        }

        // Pelanggan pemilik pesanan -> mode biasa (bisa unggah bukti).
        // Selain itu, admin boleh melihat detail pembayaran (hanya lihat, tanpa unggah).
        $pemilik = $pelanggan_id && $pesanan['pelanggan_id'] == $pelanggan_id;
        if (!$pemilik && !$is_admin) {
            show_404();
            return;
        }
        $mode_admin = !$pemilik;

        // Ambil pembayaran yang sudah ada
        $pembayaran = $this->pembayaran_model->get_by_pesanan($pesanan_id);

        // Hitung total berdasarkan detail pesanan
        $detail = $this->pesanan_produk_model->get_by_id_pesanan($pesanan_id);
        $total = 0;

        foreach ($detail as $item) {
            $produk = $this->produk_model->get_by_id($item['produk_id']);

            if ($produk) {
                $total += (int) $produk['harga'] * (int) $item['jumlah'];
            }
        }

        $data = [];

        if ($this->input->method() === 'post' && !$mode_admin) {

            if ($pembayaran && $pembayaran['status'] === 'Bayar') {
                $this->session->set_flashdata(
                    'message',
                    '<div class="alert alert-info">
                        Pesanan ini sudah dibayar.
                    </div>'
                );

                redirect('pembayaran/' . $pesanan_id);
                return;
            }

            $config['upload_path']   = FCPATH . 'uploads/pembayaran/';
            $config['allowed_types'] = 'jpg|jpeg|png|pdf';
            $config['max_size']      = 2048;
            $config['file_name']     = "bayar-" . $pesanan_id;
            $config['encrypt_name']  = FALSE;
            $config['overwrite']     = TRUE;

            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0755, true);
            }

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('bukti_bayar')) {
                $data['error_upload'] = $this->upload->display_errors(
                    '<div class="alert alert-danger">',
                    '</div>'
                );
            } else {
                $upload = $this->upload->data();

                $data_pembayaran = [
                    'pesanan_id'  => $pesanan_id,
                    'total_bayar' => $total,
                    'bukti_bayar' => $upload['file_name'],
                    'status'      => 'Bayar'
                ];

                if ($pembayaran) {
                    // Ganti bukti jika pembayaran belum diverifikasi
                    $this->pembayaran_model->update($pembayaran['id_pembayaran'], $data_pembayaran);
                } else {
                    $this->pembayaran_model->insert($data_pembayaran);
                }

                $this->session->set_flashdata(
                    'message',
                    '<div class="alert alert-success">
                        Bukti pembayaran berhasil diunggah. Silakan menunggu verifikasi admin.
                    </div>'
                );

                redirect('pembayaran/' . $pesanan_id);
                return;
            }
        }

        $data['pesanan']    = $pesanan;
        $data['pembayaran'] = $pembayaran;
        $data['total']      = $total;
        $data['mode_admin'] = $mode_admin;

        $this->load->view('ecom/template/header');
        $this->load->view('ecom/pembayaran', $data);
        $this->load->view('ecom/template/footer');
    }
}
