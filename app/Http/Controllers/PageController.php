<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    // الصفحة الرئيسية
    public function home()
    {
        return view('pages.home');
    }

    // صفحة من نحن
    public function about()
    {
        return view('pages.about');
    }

    // صفحة تواصل معنا
    public function contact()
    {
        $email = 'info@techzone.example';
        $phone = '0599-000000';
        $address = 'غزة، فلسطين';

        return view('pages.contact', compact('email', 'phone', 'address'));
    }
}
