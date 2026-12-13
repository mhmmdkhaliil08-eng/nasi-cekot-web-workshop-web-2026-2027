<?php

namespace App\Http\Controllers;

//import model product
use App\Models\DetailPesanan;

//import return type View
use Illuminate\View\View;

class Detail_PesananController extends Controller
{
    /**
     * index
     *
     * @return View
     */
    public function index() : View
    {
        //get all products
        $detail_pesanans = DetailPesanan::latest()->paginate(15);

        //render view with products
        return view('DetailPesanan.index', compact('DetailPesanans'));
    }
}
