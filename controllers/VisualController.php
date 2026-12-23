<?php
declare(strict_types=1);

namespace App\Controllers;

class VisualController extends BaseController
{
    public function index(): void
    {
        $this->render('visual_studio', [
            'pageTitle' => 'LensaVisual Studio — Praktik Memilih & Membuat Grafik',
        ]);
    }
}
