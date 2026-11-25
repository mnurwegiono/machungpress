<?php
class Live extends Controller {
    public function index() {
        $data['title'] = 'Live Events & Bedah Buku - Ma Chung Press';
        
        $eventModel = $this->model('Event_model');
        $data['events'] = $eventModel->getAllEvents();
        
        $this->view('templates/header', $data);
        $this->view('live/index', $data);
        $this->view('templates/footer', $data);
    }

    public function watch($id) {
        $eventModel = $this->model('Event_model');
        $data['event'] = $eventModel->getEventById($id);
        
        if (!$data['event']) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Acara tidak ditemukan.'];
            header('Location: ' . BASEURL . '/live');
            exit;
        }

        $data['title'] = $data['event']['judul'] . ' - Ma Chung Press LIVE';
        
        $this->view('templates/header', $data);
        $this->view('live/watch', $data);
        $this->view('templates/footer', $data);
    }
}
