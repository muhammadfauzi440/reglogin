<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Transaksi;
use App\Models\Category;
use App\Models\Feedback;


class AdminController extends Controller
{
    public function dashboard()
    {
        $transaksiWait = Transaksi::where('status', 'waiting')->count();
        $transaksiProgress = Transaksi::where('status', 'in_progress')->count();
        $transaksiDone = Transaksi::where('status', 'done')->count();
        $transaksiReject = Transaksi::where('status', 'rejected')->count();

        return view('admin.dashboard', compact(['transaksiWait', 'transaksiProgress', 'transaksiDone', 'transaksiReject']));
    }

    public function index(Request $request)
    {
        $categories = Category::all();

        $transaksis = Transaksi::with(['category', 'user', 'feedback'])
        ->when($request->filled('search'), function($query) use ($request) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('transaction', 'like', "%{$search}%")
                ->orWhere('desc', 'like', "%{$search}%")
                ->orWhereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('category', function ($catQuery) use ($search) {
                    $catQuery->where('nama', 'like', "%{$search}%");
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

        return view('admin.transaksi.index', compact('transaksis', 'categories'));
    }

    public function show($id)
    {
        $transaksi = Transaksi::with(['category', 'user', 'feedback'])->findOrFail($id);

        return view('admin.transaksi.show', compact('transaksi'));
    }

    public function edit($id)
    {
        $transaksi = Transaksi::with(['category', 'user', 'feedback'])->findOrFail($id);

        return view('admin.transaksi.edit', compact('transaksi'));
    }

    public function update(Request $request, $id)
    {
        $transaksi = Transaksi::findOrFail($id);

        $validate = $request->validate([
            'status' => 'required|in:waiting,in_progress,done,rejected',
            'response' => 'nullable|string'
        ]);

        $transaksi->status = $validate['status'];
        $transaksi->save();

        if($request->filled('response') || $transaksi->feedback) {
            Feedback::updateOrCreate(
                ['transaksi_id' => $transaksi->id],
                [
                    'user_id' => $transaksi->user_id,
                    'response' => $validate['response']
                ]
            );
        }

        return redirect()->route('admin.transaksi.index')->with('success', 'Status laporan berhasil diubah');
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        if($transaksi->photo && Storage::disk('public')->exists($transaksi->photo)) {
            Storage::disk('public')->delete($transaksi->photo);
        }

        $transaksi->feedback()?->delete();
        $transaksi->delete();
        return redirect()->route('admin.transaksi.index')->with('success', 'Data laporan berhasil dihapus');
    }

    public function categoryIndex()
    {
        $categories = Category::withCount('transaksis')->latest()->get();
        return view('admin.category.index', compact('categories'));
    }

    public function categoryStore(Request $request) {
        $request->validate([
            'nama' => 'required|string|max:255|unique:categories,nama',
            'desc' => 'nullable|string'
        ]);

        Category::create([
            'nama' => $request->nama,
            'desc' => $request->desc
        ]);

        return redirect()->route('admin.category.index')->with('success', 'Kategori berhasil ditambahkan');
    }

    public function categoryUpdate(Request $request, $id) {
        $category = Category::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255|unique:categories,nama,' . $category->id,
            'desc' => 'nullable|string'
        ]);

        $category->update([
            'nama' => $request->nama,
            'desc' => $request->desc,
        ]);

        return redirect()->route('admin.category.index')->with('success', 'Kategori berhasil diperbarui');
    }

    public function categoryDestroy($id) {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('admin.category.index')->with('success', 'Kategori berhasil dihapus');
    }

    public function feedbackIndex()
    {
        $feedbacks = Feedback::with('transaksi.category', 'transaksi.user', 'user')->latest()->get();

        return view('admin.feedback.index', compact('feedbacks'));
    }
}
