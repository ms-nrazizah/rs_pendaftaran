<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public function index()
    {
        $this->load->view('login');
    }

    public function proses()
    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $admin = $this->db->get_where('admin', [
            'username' => $username,
            'password' => $password
        ])->row();

        if($admin)
        {
            $this->session->set_userdata([
                'login' => TRUE,
                'username' => $admin->username
            ]);

            redirect('dashboard');
        }
        else
        {
            $this->session->set_flashdata(
                'error',
                'Username atau Password salah'
            );

            redirect('login');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('login');
    }
}