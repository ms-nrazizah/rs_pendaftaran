<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class pendaftaran extends CI_Controller {

    public function index()
    {
        $data['dokter'] = $this->db->get('dokter')->result();

        if($this->input->post())
        {
            $pasien = [
                'nama' => $this->input->post('nama'),
                'tanggal_lahir' => $this->input->post('tanggal_lahir'),
                'alamat' => $this->input->post('alamat'),
                'no_telepon' => $this->input->post('no_telepon'),
                'username' => $this->input->post('username'),
                'password' => $this->input->post('password')
            ];

            $this->db->insert('pasien',$pasien);

            $id_pasien = $this->db->insert_id();

            $pendaftaran = [
                'id_pasien' => $id_pasien,
                'id_dokter' => $this->input->post('id_dokter'),
                'keluhan' => $this->input->post('keluhan'),
                'tanggal_kunjungan' => $this->input->post('tanggal_kunjungan'),
                'jam_kunjungan' => $this->input->post('jam_kunjungan'),
                'status' => 'Menunggu'
            ];

            $this->db->insert('pendaftaran',$pendaftaran);

            echo "
            <script>
            alert('Pendaftaran Berhasil');
            window.location='".base_url('index.php/daftar')."';
            </script>
            ";

            return;
        }

        $this->load->view('pendaftaran/index',$data);
    }
}