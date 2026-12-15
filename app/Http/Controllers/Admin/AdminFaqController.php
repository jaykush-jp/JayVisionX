<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\Service;
use Illuminate\Http\Request;

class AdminFaqController extends Controller
{
    public function index() { return view('admin.faqs.index', ['faqs' => Faq::with('service')->orderBy('sort_order')->paginate(15)]); }
    public function create() { return view('admin.faqs.create', ['services' => $this->services()]); }
    public function store(Request $request)
    {
        $request->validate(['question' => 'required', 'answer' => 'required']);
        Faq::create($this->payload($request));
        return redirect()->route('admin.faqs.index')->with('success', 'FAQ added.');
    }
    public function edit(Faq $faq) { return view('admin.faqs.edit', ['faq' => $faq, 'services' => $this->services()]); }
    public function update(Request $request, Faq $faq)
    {
        $faq->update($this->payload($request));
        return redirect()->route('admin.faqs.index')->with('success', 'FAQ updated.');
    }

    private function services() { return Service::orderBy('title')->get(['id', 'title']); }

    private function payload(Request $request): array
    {
        return [
            'service_id' => $request->filled('service_id') ? (int) $request->service_id : null,
            'category'   => $request->input('category'),
            'question'   => $request->input('question'),
            'answer'     => $request->input('answer'),
            'sort_order' => (int) $request->input('sort_order', 0),
            'is_active'  => $request->boolean('is_active'),
        ];
    }
    public function destroy(Faq $faq)
    {
        $faq->delete();
        return redirect()->route('admin.faqs.index')->with('success', 'FAQ deleted.');
    }
    public function show(Faq $faq) { return view('admin.faqs.show', compact('faq')); }
}
