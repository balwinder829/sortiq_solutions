<?php
namespace App\View\Composers;
use App\Models\Notification;
use Illuminate\View\View;
class SalesNotificationComposer {
    public function compose(View $view): void {
        $staff = auth('sales_staff')->user();
        $count = $staff ? Notification::where('notifiable_id',$staff->id)->where('notifiable_type',get_class($staff))->whereNull('read_at')->count() : 0;
        $view->with('salesUnreadCount',$count);
    }
}
