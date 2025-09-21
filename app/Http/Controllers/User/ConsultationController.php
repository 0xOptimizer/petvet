<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function index() {
        $data = [
            'title' => 'Book now! — Online Vet Consultation'
        ];

        return view('consultation', $data);
    }
}
