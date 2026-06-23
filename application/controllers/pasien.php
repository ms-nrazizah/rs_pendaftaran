<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pasien extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if(!$this->session->userdata('login'))
        {
            redirect('login');
        }

        $this->load->model('Pasien_model');
    }

    public function index()
    {
        $data['pasien'] = $this->Pasien_model->getAll();

        $this->load->view('pasien/index', $data);
    }

    public function tambah()
    {
        if($this->input->post())
        {
            $data = [
                'nama' => $this->input->post('nama'),
                'tanggal_lahir' => $this->input->post('tanggal_lahir'),
                'alamat' => $this->input->post('alamat'),
                'no_telp' => $this->input->post('no_telepon'),
                'username' => $this->input->post('username'),
                'password' => $this->input->post('password')
            ];

            $this->Pasien_model->tambah($data);

            redirect('pasien');
        }

        $this->load->view('pasien/tambah');
    }

    public function edit($id)
    {
        if($this->input->post())
        {
            $data = [
                'nama' => $this->input->post('nama'),
                'tanggal_lahir' => $this->input->post('tanggal_lahir'),
                'alamat' => $this->input->post('alamat'),
                'no_telp' => $this->input->post('no_telepon'),
                'username' => $this->input->post('username'),
                'password' => $this->input->post('password')
            ];

            $this->Pasien_model->update($id,$data);

            redirect('pasien');
        }

        $data['pasien'] = $this->Pasien_model->getById($id);

        $this->load->view('pasien/edit',$data);
    }

    public function hapus($id)
    {
        $this->Pasien_model->hapus($id);

        redirect('pasien');
    }
}