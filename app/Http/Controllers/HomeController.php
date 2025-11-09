<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // sesuaikan dengan view home-mu
        return view('pages.app.home');
    }

    public function todoDetail($todo_id)
    {
        // sesuaikan dengan struktur view todo detail-mu
        return view('pages.app.todos.detail', compact('todo_id'));
    }

    // ➕ Halaman Catatan Keuangan
    public function finance()
    {
        return view('pages.app.finance.index');
    }
}
