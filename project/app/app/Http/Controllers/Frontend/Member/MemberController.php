<?php

namespace App\Http\Controllers\Frontend\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        return $this->page($request, 'index');
    }

    public function base(Request $request)
    {
        return $this->page($request, 'base');
    }

    public function modifyPassword(Request $request)
    {
        return $this->page($request, 'password');
    }

    private function page(Request $request, string $section)
    {
        $parameter = \hahaha\parameter::Instance();
        $parameter->page = new \StdClass;
        $parameter->page->title = '會員中心';
        $parameter->is_static = false;

        return view('frontend.member.index', [
            'parameter' => $parameter,
            'profile' => $request->session()->get('demo_member_profile', ['name' => '', 'email' => '']),
            'hasPassword' => $request->session()->has('demo_member_password'),
            'section' => $section,
        ]);
    }

    public function profile(Request $request)
    {
        $profile = $request->validateWithBag('profile', [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
        ]);
        $request->session()->put('demo_member_profile', $profile);

        return redirect()->route('member.base')->with('status', '示範基本資料已儲存於目前工作階段。');
    }

    public function password(Request $request)
    {
        $existing = $request->session()->get('demo_member_password');
        $data = $request->validateWithBag('password', [
            'current_password' => [$existing ? 'required' : 'nullable', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
        if ($existing && ! Hash::check($data['current_password'], $existing)) {
            throw ValidationException::withMessages(['current_password' => '目前的示範密碼不正確。'])->errorBag('password');
        }
        $request->session()->put('demo_member_password', Hash::make($data['password']));

        return redirect()->route('member.password.modify')->with('status', '示範密碼已更新，僅保存在目前工作階段，無法用於登入。');
    }
}
