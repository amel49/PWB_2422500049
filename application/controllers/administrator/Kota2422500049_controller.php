<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kota2422500049_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        is_admin_logged_in();

        $this->load->model('Kota2422500049_model');
        $this->load->helper('form');
        $this->load->library('form_validation');
        $this->load->library('session');
    }

    public function index()
    {
        $data['title'] = 'Data Kota';
        $data['list_kota'] = $this->Kota2422500049_model->get_all();

        $this->load->view('administrator/templates/header', $data);
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/Kota2422500049/index', $data);
        $this->load->view('administrator/templates/footer');
    }


    public function tambah_kota()
    {
        $this->_set_rules();

        if ($this->form_validation->run() === TRUE) {
            $data_kota = $this->_ambil_input();

            $berhasil = $this->Kota2422500049_model->tambah($data_kota);

            if ($berhasil) {
                $this->session->set_flashdata(
                    'message',
                    'Berhasil menambahkan kota!'
                );
                redirect('admin/kota');
                return;
            }

            $data['error'] = 'Gagal menambahkan kota. Periksa database.';
        }

        $data['title'] = 'Tambah Kota';

        $this->load->view('administrator/templates/header', $data);
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/Kota2422500049/tambah_kota', $data);
        $this->load->view('administrator/templates/footer');
    }


    public function ubah_kota($id)
    {
        $kota = $this->Kota2422500049_model->get_by_id($id);

        if (!$kota) {
            show_404();
            return;
        }

        $this->_set_rules();

        if ($this->form_validation->run() === TRUE) {
            $data_kota = $this->_ambil_input();

            $berhasil = $this->Kota2422500049_model->ubah($id, $data_kota);

            if ($berhasil) {
                $this->session->set_flashdata(
                    'message',
                    'Berhasil mengubah kota!'
                );
                redirect('admin/kota');
                return;
            }

            $data['error'] = 'Tidak ada perubahan atau gagal menyimpan kota.';
        }

        $data['title'] = 'Ubah Kota';
        $data['kota'] = $kota;

        $this->load->view('administrator/templates/header', $data);
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/Kota2422500049/ubah_kota', $data);
        $this->load->view('administrator/templates/footer');
    }


    public function hapus_kota($id)
    {
        $kota = $this->Kota2422500049_model->get_by_id($id);

        if (!$kota) {
            $this->session->set_flashdata(
                'message',
                'Kota tidak ditemukan.'
            );
            redirect('admin/kota');
            return;
        }

        $berhasil = $this->Kota2422500049_model->hapus($id);

        $this->session->set_flashdata(
            'message',
            $berhasil
                ? 'Berhasil menghapus kota!'
                : 'Gagal menghapus kota.'
        );

        redirect('admin/kota');
    }

  
    private function _set_rules()
    {
        $this->form_validation->set_rules('nama_kota049', 'Nama Kota', 'required|trim');
        $this->form_validation->set_rules('jenis_kota049', 'Jenis Kota', 'required|trim');
        $this->form_validation->set_rules('provinsi049', 'Provinsi', 'required|trim');
        $this->form_validation->set_rules('status049', 'Status', 'required|trim');
    }

   
    private function _ambil_input()
    {
        return array(
            'nama_kota049'  => ucwords(trim($this->input->post('nama_kota049', TRUE))),
            'jenis_kota049' => ucfirst(trim($this->input->post('jenis_kota049', TRUE))),
            'provinsi049'   => ucwords(trim($this->input->post('provinsi049', TRUE))),
            'status049'     => ucfirst(trim($this->input->post('status049', TRUE)))
        );
    }
}