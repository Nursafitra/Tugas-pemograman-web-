<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = [
            [
                'img'   => 'tempe_goreng.png',
                'name'  => 'Tempe Goreng',
                'price' => 'Rp 5.000',
                'desc'  => 'Tempe pilihan yang digoreng garing, cocok sebagai lauk pendamping nasi.'
            ],
            [
                'img'   => 'ayam_geprek.png',
                'name'  => 'Ayam Geprek',
                'price' => 'Rp 12.000',
                'desc'  => 'Ayam goreng crispy yang digeprek dengan sambal pedas khas.'
            ],
            [
                'img'   => 'ayam_bakar.png',
                'name'  => 'Ayam Bakar',
                'price' => 'Rp 12.000',
                'desc'  => 'Ayam bakar dengan bumbu rempah tradisional yang meresap.'
            ],
            [
                'img'   => 'ayam_kecap.png',
                'name'  => 'Ayam Kecap',
                'price' => 'Rp 15.000',
                'desc'  => 'Ayam empuk dimasak dengan kecap manis dan bumbu gurih.'
            ],
            [
                'img'   => 'kopi.jpg',
                'name'  => 'Kopi Panas',
                'price' => 'Rp 10.000',
                'desc'  => 'Kopi hitam panas dengan aroma kuat dan rasa khas.'
            ],
            [
                'img'   => 'es-teh.jpg',
                'name'  => 'Es Teh',
                'price' => 'Rp 10.000',
                'desc'  => 'Teh manis dingin yang menyegarkan, cocok diminum kapan saja.'
            ],
            [
                'img'   => 'es-jeruk.png',
                'name'  => 'Es Jeruk',
                'price' => 'Rp 10.000',
                'desc'  => 'Perasan jeruk segar dengan es batu, manis dan menyegarkan.'
            ],
            [
                'img'   => 'tahu.png',
                'name'  => 'Tahu Goreng',
                'price' => 'Rp 5.000',
                'desc'  => 'Tahu goreng renyah di luar dan lembut di dalam.'
            ],
            [
                'img'   => 'aqua.png',
                'name'  => 'Aqua',
                'price' => 'Rp 5.000',
                'desc'  => 'Air mineral kemasan untuk menemani hidangan Anda.'
            ],
            [
                'img'   => 'ikan bakar.jpg',
                'name'  => 'Ikan Bakar',
                'price' => 'Rp 15.000',
                'desc'  => 'Ikan segar dibakar dengan bumbu khas yang menggugah selera.'
            ],
        ];


        return view('menu', compact('menus'));
    }
}


