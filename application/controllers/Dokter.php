<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dokter extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if(!$this->session->userdata('login'))
        {
            redirect('login');
        }

        $this->load->model('Dokter_model');
    }

    public function index()
    {
        $data['dokter'] = $this->Dokter_model->getAll();

        $this->load->view('dokter/index', $data);
    }

    public function tambah()
    {
        if($this->input->post())
        {
            $data = [
                'nama_dokter' => $this->input->post('nama_dokter'),
                'spesialis'   => $this->input->post('spesialis')
            ];

            $this->Dokter_model->tambah($data);

            redirect('dokter');
        }

        $this->load->view('dokter/tambah');
    }

    public function edit($id)
    {
        if($this->input->post())
        {
            $data = [
                'nama_dokter' => $this->input->post('nama_dokter'),
                'spesialis'   => $this->input->post('spesialis')
            ];

            $this->Dokter_model->update($id, $data);

            redirect('dokter');
        }

        $data['dokter'] = $this->Dokter_model->getById($id);

        $this->load->view('dokter/edit', $data);
    }

    public function hapus($id)
    {
        $this->Dokter_model->hapus($id);

        redirect('dokter');
    }
}