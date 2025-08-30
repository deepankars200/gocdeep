<?php

namespace App\Http\Controllers\MedicalControllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MedicalController extends Controller
{
    public function index(){
        return view('medical.frontend.search_result');
    }
    public function medicalView(){
        return view('medical.frontend.medical_view');
    }
    public function selectPackage(){
        return view('medical.frontend.select_package');
    }
    public function bookAppointment(){
        return view('medical.frontend.book_appointment');
    }
    public function patientDetails(){
        return view('medical.frontend.patient_details');
    }
    public function consultation(){
        return view('medical.frontend.consultation');
    }
    public function payment(){
        return view('medical.frontend.payment');
    }
    public function success(){
        return view('medical.frontend.success');
    }
    public function checkout(){
        return view('medical.frontend.checkout');
    }
    public function error_page(){
        return view('errors.500');
    }
}
