<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DarkModeController extends Controller
{
    public function toggle(Request $request)
    {
        // حفظ تفضيل الوضع في الجلسة
        session(['dark_mode' => $request->dark_mode]);

        // إرجاع استجابة بصيغة JSON
        return response()->json(['status' => 'success']);
    }
}
