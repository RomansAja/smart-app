<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class GenericExport implements FromView
{
    protected $view, $data, $title;

    public function __construct($view, $data, $title)
    {
        $this->view = $view;
        $this->data = $data;
        $this->title = $title;
    }

    public function view(): View
    {
        return view($this->view, [
            'data' => $this->data,
            'title' => $this->title
        ]);
    }
}
