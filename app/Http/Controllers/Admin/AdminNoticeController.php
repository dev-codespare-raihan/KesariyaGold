<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notice;
use Illuminate\Http\Request;

class AdminNoticeController extends Controller
{
    public function AdminAllNotices()
    {
        $notices = Notice::latest()->paginate(15);
        return view('Admin.AdminDashboard.AdminNotices', compact('notices'));
    }

    public function AdminNewNoticeCreateForm()
    {
        return view('Admin.AdminDashboard.AdminNoticeCreate');
    }

    // 3. Store the Notice
    public function AdminNoticeStore(Request $request)
    {
        $request->validate([
            'title'      => 'required|string|max:255',
            'content'    => 'required|string',
            'status'     => 'required|in:active,inactive',
            'expires_at' => 'nullable|date|after:now'
        ]);

        Notice::create($request->all());

        return redirect()->route('Admin.AdminAllNotices')->with('notify', [
            'type' => 'success', 
            'message' => 'Notice published successfully!'
        ]);
    }

    /**
     * Handle CKEditor Image Uploads
     */
    public function EditorImageUpload(Request $request)
    {
        if ($request->hasFile('upload')) {
            $file = $request->file('upload');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('notices/images', $filename, 'public');
            return response()->json([
                'url' => asset('storage/' . $path)
            ]);
        }
        return response()->json(['error' => ['message' => 'Image upload failed.']]);
    }

    // Show the Edit Form
    public function AdminNoticeEditForm(Notice $notice)
    {
        return view('Admin.AdminDashboard.AdminNoticeUpdate', compact('notice'));
    }

    public function nothing () {
        return true;
    }
}
