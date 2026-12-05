<?php
require_once __DIR__ . '/../models/DashboardData.php';

class DashboardController extends Controller {
    public function index() {
        $data = new DashboardData();
        $this->view('dashboard/index', [
            'title' => 'Dashboard',
            'summary' => $data->summary(),
            'recentEvents' => $data->recentEvents(),
            'unauthorizedEvents' => $data->recentDeniedEvents(),
        ]);
    }
}