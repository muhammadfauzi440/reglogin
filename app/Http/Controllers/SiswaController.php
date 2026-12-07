<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Category;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SiswaController extends Controller
{
    public function dashboard()
    {
        return view('siswa.dashboard');
    }

    public function index(Request $request)
    {
        $categories = Category::all();

        $transaksis = Transaksi::with(['category', 'feedback'])->where('user_id', Auth::id())
        ->when($request->filled('search'), function ($query) use ($request) {
            $search = $request->search;

            $query->where(function($que) use ($search) {
                $que->where('transaction', 'like', "%{$search}%")
                ->orWhere('desc',  'like', "%{$search}%")
                ->orWhereHas('category', function($catQue) use ($search) {
                    $catQue->where('nama',  'like', "%{$search}%");
                });
            });
        })
        ->when($request->filled('status'), function ($query) use ($request) {
            $query->where('status', $request->status);
        })
        ->when($request->filled('category_id'), function ($query) use ($request) {
            $query->where('category_id', $request->category_id);
        })
        ->latest()->get();

        return view('siswa.transaksi.index', compact('transaksis', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('siswa.transaksi.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validateData = $request->validate([
            'transaction' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'desc' => 'required|string',
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if($request->hasFile('photo')) {
            $photo = $request->file('photo')->store('bukti_laporan', 'public');
        } else {
            return back()->with('error', 'Foto bukti harus diunggah');
        }

        Transaksi::create([
            'user_id' => Auth::id(),
            'category_id' => $validateData['category_id'],
            'transaction' => $validateData['transaction'],
            'desc' => $validateData['desc'],
            'photo' => $photo,
            'status' => 'waiting',
        ]);

        return redirect()->route('siswa.transaksi.index')->with('success', 'Laporan berhasil dibuat');
    }

    public function edit($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        if($transaksi->user_id !== Auth::id() || $transaksi->status !=='waiting') {
            return redirect()->route('siswa.transaksi.index')->with('error', 'Laporan tidak bisa diedit karena sedang diproses');
        }

        $categories = Category::all();

        return view('siswa.transaksi.edit', compact('transaksi', 'categories'));
    }

    public function update(Request $request, $id) {
        $transaksi = Transaksi::findOrFail($id);
        
        if($transaksi->user_id !== Auth::id() || $transaksi->status !== 'waiting') {
            return redirect()->route('siswa.transaksi.index')->with('error', 'Laporan tidak dapat diubah');
        }

        $validate = $request->validate([
            'transaction' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'desc' => 'required|string',
            'photo' => 'nullable|image|mimes:png,jpg,jpeg|max:2048'
        ]);

        if($request->hasFile('photo')) {
            if(Storage::disk('public')->exists($transaksi->photo)) {
                Storage::disk('public')->delete($transaksi->photo);
            }

            $photo = $request->file('photo')->store('bukti_laporan', 'public');
            $transaksi->photo = $photo;
        }
        
        $transaksi->transaction = $validate['transaction'];
        $transaksi->category_id = $validate['category_id'];
        $transaksi->desc = $validate['desc'];
        $transaksi->save();

        return redirect()->route('siswa.transaksi.index')->with('success', 'Laporan berhasil diperbarui');
    }

    public function show($id)
    {
        $transaksi = Transaksi::with(['category', 'feedback'])->findOrFail($id);

        if($transaksi->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak');
        }

        return view('siswa.transaksi.show', compact('transaksi'));
    }

    public function destroy($id) {
        $transaksi = Transaksi::findOrFail($id);

        if($transaksi->user_id !== Auth::id() || $transaksi->status !== 'waiting') {
            return redirect()->route('siswa.transaksi.index')->with('error', 'Laporan tidak dapat dihapus');
        }

        if($transaksi->photo && Storage::disk('public')->exists($transaksi->photo)) {
            Storage::disk('public')->delete($transaksi->photo);
        }

        $transaksi->feedback()?->delete();
        $transaksi->delete();

        return redirect()->route('siswa.transaksi.index')->with('success', 'Laporan berhasil dihapus');
    }

    public function feedbackIndex()
    {
            $feedbacks = Feedback::with(['transaksi.category'])->where('user_id', Auth::id())->latest()->get();

        return view('siswa.feedback.index', compact('feedbacks'));
    }

    public function feedbackUpdate(Request $request, $id) {
        $feedback = Feedback::with('transaksi')->findOrFail($id);
        
        if($feedback->user_id !== Auth::id() && $feedback->transaksi?->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak');
        }

        $request->validate(['comment' => 'required|string']);

        $feedback->update([
            'user_id' => Auth::id(),
            'comment' => $request->comment]);

        return redirect()->route('siswa.feedback.index')->with('success', 'Feedback berhasil dikirim');
    }
}
