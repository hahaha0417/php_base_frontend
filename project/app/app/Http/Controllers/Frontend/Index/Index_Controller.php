<?php

namespace App\Http\Controllers\Frontend\Index;

class Index_Controller extends \hahaha\base_ontroller
{
    private function actresses(): array
    {
        return ['明里紬', '冬月楓', '輝月あんり', '七沢みあ', '希咲那奈', '倉本蓳', '五十嵐清華', '白上咲花'];
    }

    private function actressPage(string $section)
    {
        $name = request()->query('name', '明里紬');
        abort_unless(is_string($name) && in_array($name, $this->actresses(), true), 404);
        $parameter = \hahaha\parameter::Instance();
        $parameter->page = new \StdClass;
        $parameter->page->title = 'hahaha | 女優'.($section === 'detail' ? '詳細介紹' : '輪播圖');
        $parameter->is_static = false;

        return view($section === 'gallery' ? 'frontend.index.av-girl-gallery' : 'frontend.index.av-girl-extra', ['parameter' => $parameter, 'actress' => $name, 'section' => $section, 'actresses' => $this->actresses()]);
    }

    public function AvGirlDetail()
    {
        return $this->actressPage('detail');
    }

    public function AvGirlGallery()
    {
        return $this->actressPage('gallery');
    }

    public function AvGirl()
    {
        $name = request()->query('name', '明里紬');
        abort_unless(is_string($name) && in_array($name, $this->actresses(), true), 404);
        $parameter = \hahaha\parameter::Instance();
        $parameter->page = new \StdClass;
        $parameter->page->title = 'hahaha | 女優介紹';
        $parameter->is_static = false;

        return view('frontend.index.av-girl', ['parameter' => $parameter, 'actress' => $name]);
    }

    public function Av()
    {
        $parameter = \hahaha\parameter::Instance();
        $parameter->page = new \StdClass;
        $parameter->page->title = 'hahaha | 女優區';
        $parameter->is_static = false;

        return view('frontend.index.av', ['parameter' => $parameter, 'actresses' => $this->actresses()]);
    }

    private function productDemo(string $section)
    {
        $parameter = \hahaha\parameter::Instance();
        $parameter->page = new \StdClass;
        $parameter->page->title = 'hahaha | 產品';
        $parameter->is_static = false;

        return view('frontend.index.product-demo', ['parameter' => $parameter, 'section' => $section]);
    }

    public function ProductClass1()
    {
        return $this->productDemo('class1');
    }

    public function ProductClass2()
    {
        return $this->productDemo('class2');
    }

    public function ProductDetail()
    {
        return $this->productDemo('product');
    }

    public function ProductMedia()
    {
        $parameter = \hahaha\parameter::Instance();
        $parameter->page = new \StdClass;
        $parameter->page->title = 'hahaha | 產品媒體區';
        $parameter->is_static = false;

        return view('frontend.index.product-media', ['parameter' => $parameter]);
    }

    public function Product()
    {
        $parameter = \hahaha\parameter::Instance();
        $parameter->page = new \StdClass;
        $parameter->page->title = 'hahaha | 產品';
        $parameter->is_static = false;

        return view('frontend.index.product', ['parameter' => $parameter]);
    }

    public function Home()
    {
        $parameter = \hahaha\parameter::Instance();
        $parameter->page = new \StdClass;
        $parameter->page->title = 'hahaha | 首頁';
        $parameter->is_static = false;

        return view('frontend.index.home', ['parameter' => $parameter]);
    }

    public function Ticket()
    {
        $parameter = \hahaha\parameter::Instance();
        $parameter->page = new \StdClass;
        $parameter->page->title = 'hahaha | 女優活動門票';
        $parameter->is_static = false;

        return response()
            ->view('frontend.index.ticket', ['parameter' => $parameter])
            ->header('Cache-Control', 'private, max-age=86400');
    }

    public function TicketShopcart()
    {
        $parameter = \hahaha\parameter::Instance();
        $parameter->page = new \StdClass;
        $parameter->page->title = 'hahaha | 門票購物車';
        $parameter->is_static = false;

        return response()
            ->view('frontend.index.ticket-shopcart', ['parameter' => $parameter])
            ->header('Cache-Control', 'private, max-age=86400');
    }

    public function Index()
    {
        $parameter = \hahaha\parameter::Instance();

        $parameter->page = new \StdClass;
        $parameter->page->title = "hahaha官網";

        $parameter->is_static = true;
        $file_name = public_path("../../../public/app/[前端]_首頁.html"); // 存到 public
        $view = view('frontend.index.index', [
            'parameter' => $parameter,
        ])->render(); 

        $this->hahaha($view, $file_name);

        $parameter->is_static = false;
        $file_name = public_path("../../../public/app/[前端]_首頁.html"); // 存到 public
        $view = view('frontend.index.index', [
            'parameter' => $parameter,
        ])->render(); 

        return $view;
    }

    public function Login()
    {
        $parameter = \hahaha\parameter::Instance();

        $parameter->page = new \StdClass;
        $parameter->page->title = "hahaha官網";

        $parameter->is_static = true;
        $file_name = public_path("../../../public/app/[前端]_登入.html"); // 存到 public
        $view = view('frontend.index.login', [
            'parameter' => $parameter,
        ])->render(); 

        $this->hahaha($view, $file_name);

        $parameter->is_static = false;
        $file_name = public_path("../../../public/app/[前端]_登入.html"); // 存到 public
        $view = view('frontend.index.login', [
            'parameter' => $parameter,
        ])->render(); 

        return $view;
    }

    public function About()
    {
        $parameter = \hahaha\parameter::Instance();

        $parameter->page = new \StdClass;
        $parameter->page->title = "hahaha官網";

        $parameter->is_static = true;
        $file_name = public_path("../../../public/app/[前端]_關於哈哥.html"); // 存到 public
        $view = view('frontend.index.about', [
            'parameter' => $parameter,
        ])->render(); 

        $this->hahaha($view, $file_name);

        $parameter->is_static = false;
        $file_name = public_path("../../../public/app/[前端]_關於哈哥.html"); // 存到 public
        $view = view('frontend.index.about', [
            'parameter' => $parameter,
        ])->render(); 

        return $view;
    }

    public function Contact()
    {
        $parameter = \hahaha\parameter::Instance();

        $parameter->page = new \StdClass;
        $parameter->page->title = "hahaha官網";

        $parameter->is_static = true;
        $file_name = public_path("../../../public/app/[前端]_聯絡.html"); // 存到 public
        $view = view('frontend.index.contact', [
            'parameter' => $parameter,
        ])->render(); 

        $this->hahaha($view, $file_name);

        $parameter->is_static = false;
        $file_name = public_path("../../../public/app/[前端]_聯絡.html"); // 存到 public
        $view = view('frontend.index.contact', [
            'parameter' => $parameter,
        ])->render(); 

        return $view;
    }
}
