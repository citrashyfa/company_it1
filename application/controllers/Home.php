<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function index() {
        $data['title'] = "Techno Medic - One Stop Health Solution";
        $this->load->view('layout/header', $data);
        $this->load->view('v_home');
        $this->load->view('layout/footer');
    }

    public function lowongan() {
        $data['title'] = "Karir - Techno Medic";
        $this->load->view('layout/header', $data);
        $this->load->view('v_lowongan');
        $this->load->view('layout/footer');
    }

    public function tentang() {
        $data['title'] = "Tentang Kami - Techno Medic";
        $this->load->view('layout/header', $data);
        $this->load->view('v_tentang');
        $this->load->view('layout/footer');
    }

    public function artikel() {
        $data['title'] = "Artikel - Techno Medic";
        $this->load->view('layout/header', $data);
        $this->load->view('halaman_artikel'); // Pastikan file ini ada di views/halaman_artikel.php
        $this->load->view('layout/footer');
    }

    public function berita() {
        $data['title'] = "Berita Terbaru - Techno Medic";
        $this->load->view('layout/header', $data);
        $this->load->view('halaman_berita'); // Pastikan file ini ada di views/halaman_berita.php
        $this->load->view('layout/footer');
    }
}