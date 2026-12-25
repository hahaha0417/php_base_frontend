<?php

namespace App\Http\Controllers\Frontend\Coupon;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class HahaController extends Controller
{
    private function pageParameter(): object
    {
        $parameter = \hahaha\parameter::Instance();
        $parameter->page = new \StdClass;
        $parameter->page->title = '哈哈劵中心';
        $parameter->is_static = false;

        return $parameter;
    }

    public function index(Request $request)
    {
        return view('frontend.coupon.haha', [
            'parameter' => $this->pageParameter(),
            'claimed' => $request->session()->get('haha_coupon_claimed', false),
        ]);
    }

    public function claim(Request $request)
    {
        $request->session()->put('haha_coupon_claimed', true);

        return redirect()->route('member.coupon')->with('status', '示範劵已領取，可以在這裡查看。');
    }

    public function memberCoupons(Request $request)
    {
        $items = collect([
            ['name' => '金色時光劵', 'description' => '為日常增添一點驚喜', 'status' => '示範資料', 'link' => route('coupon.haha.show', 1)],
            ['name' => '星夜探索劵', 'description' => '探索不同的精彩內容', 'status' => '示範資料', 'link' => route('coupon.haha.show', 2)],
            ['name' => '清涼時光劵', 'description' => '享受一刻清涼', 'status' => '示範資料', 'link' => null],
            ['name' => '午後小憩劵', 'description' => '給忙碌日常一點留白', 'status' => '示範資料', 'link' => null],
            ['name' => '週末好心情劵', 'description' => '迎接輕鬆的週末', 'status' => '示範資料', 'link' => null],
            ['name' => '日常驚喜劵', 'description' => '發現生活中的小驚喜', 'status' => '示範資料', 'link' => null],
        ]);

        if ($request->session()->get('haha_coupon_claimed', false)) {
            $items->prepend(['name' => '哈哈劵體驗劵', 'description' => '已在本次工作階段領取', 'status' => '已領取', 'link' => route('coupon.haha.detail')]);
        }

        $perPage = 4;
        $page = max(1, min((int) $request->query('page', 1), (int) ceil($items->count() / $perPage)));
        $coupons = new LengthAwarePaginator($items->forPage($page, $perPage)->values(), $items->count(), $perPage, $page, ['path' => route('member.coupon')]);

        return view('frontend.coupon.member', ['parameter' => $this->pageParameter(), 'coupons' => $coupons]);
    }

    public function detail(Request $request)
    {
        abort_unless($request->session()->get('haha_coupon_claimed', false), 404);

        return view('frontend.coupon.detail', ['parameter' => $this->pageParameter()]);
    }

    public function show(string $id)
    {
        $coupons = [
            '1' => ['title' => '金色時光劵', 'label' => 'GOLDEN MOMENT', 'description' => '以溫暖金色點綴日常，為每個值得期待的時刻增添一點驚喜。', 'background' => '#4c3822', 'accent' => '#e5bf7a'],
            '2' => ['title' => '星夜探索劵', 'label' => 'NIGHT DISCOVERY', 'description' => '以深邃夜色開啟探索靈感，陪你發現不同的精彩內容。', 'background' => '#292d50', 'accent' => '#b8c2ff'],
        ];

        abort_unless(isset($coupons[$id]), 404);

        return view('frontend.coupon.show', ['parameter' => $this->pageParameter(), 'coupon' => $coupons[$id]]);
    }
}
