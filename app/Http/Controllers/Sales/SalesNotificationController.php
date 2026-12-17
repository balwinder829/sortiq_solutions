<?php
namespace App\Http\Controllers\Sales;
use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
class SalesNotificationController extends Controller {
    private function owned() {
        $staff = auth('sales_staff')->user();
        return Notification::where('notifiable_id',$staff->id)->where('notifiable_type',get_class($staff));
    }
    public function index(Request $request) {
        $query = $this->owned();
        if ($request->filled('type')) $query->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(data, '$.template_key')) = ?",[$request->input('type')]);
        return view('sales.notifications.index',['items'=>$query->latest()->paginate(20)->withQueryString()]);
    }
    public function read($id) {
        $item = $this->owned()->where('id',$id)->firstOrFail();
        $item->update(['read_at'=>now()]);
        return back();
    }
    public function readAll() {
        $this->owned()->whereNull('read_at')->update(['read_at'=>now()]);
        return back();
    }
}
