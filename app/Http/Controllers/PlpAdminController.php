<?php
namespace App\Http\Controllers;
use App\Models\PlpAdmin;

class PlpAdminController extends Controller
{
    public function index()
    {
        $plps   = PlpAdmin::where('kategori', 'plp')->orderBy('urutan')->orderBy('id')->get();
        $admins = PlpAdmin::where('kategori', 'admin')->orderBy('urutan')->orderBy('id')->get();
        return view('plp_admin', compact('plps', 'admins'));
    }
}
