<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class AppController extends Controller
{
    public function dashboard(): View
    {
        return view('pages.app.dashboard', ['pageTitle' => 'Painel']);
    }

    public function pdv(): View
    {
        return view('pages.app.pdv', ['pageTitle' => 'Frente de Caixa']);
    }

    public function sales(): View
    {
        return view('pages.app.sales', ['pageTitle' => 'Vendas']);
    }

    public function products(): View
    {
        return view('pages.app.products', ['pageTitle' => 'Produtos & Estoque']);
    }

    public function suppliers(): View
    {
        return view('pages.app.suppliers', ['pageTitle' => 'Fornecedores']);
    }

    public function cash(): View
    {
        return view('pages.app.cash', ['pageTitle' => 'Caixa']);
    }

    public function reports(): View
    {
        return view('pages.app.reports', ['pageTitle' => 'Relatórios']);
    }

    public function settings(): View
    {
        return view('pages.app.settings', ['pageTitle' => 'Configurações']);
    }
}
