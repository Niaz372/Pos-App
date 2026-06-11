<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SalesReturnController extends Controller
{
    public function index()
{
    // এখানে আপনার রিটার্ন ডাটাবেস থেকে আনতে হবে, আপাতত ভিউ দেখাচ্ছি
    return view('backend.sales.return_list');
}
}
