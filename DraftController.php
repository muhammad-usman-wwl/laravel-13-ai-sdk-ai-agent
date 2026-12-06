<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Ai\Agents\SupportAgent;
use App\Models\Draft;

class DraftController extends Controller
{
    public function index()
    {
        return view('inbox', ['drafts' => Draft::latest()->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer' => ['required', 'string', 'max:80'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $response = (new SupportAgent)->prompt(
            "Customer {$data['customer']} wrote:\n\n{$data['message']}",
            timeout: 300,
        );

        Draft::create([
            'customer' => $data['customer'],
            'message' => $data['message'],
            'sentiment' => $response['sentiment'],
            'priority' => $response['priority'],
            'reply' => $response['reply'],
        ]);

        return redirect('/');
    }
}
