<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\User;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        $controller = class_basename($request->route()->getController());
        $method = $request->route()->getActionMethod();
        $blockedControllersForUser = ['UsersController', 'EmployeesController','StudentsCoursesController'];

        switch ($user->role) {
            case 'admin':
                // الأدمن له كل الصلاحيات
                return $next($request);

            case 'subadmin':
                // الصب أدمن ممنوع من الحذف بس
                if ($method === 'destroy') {
                    abort(403, 'غير مسموح لك بالحذف');
                }
                if ($controller === 'UsersController' && in_array($method, ['edit','update'])) {
                    $targetUserId = $request->route('user'); // ده بيكون id
                    $targetUser = User::find($targetUserId); // نجيبه من قاعدة البيانات
                
                    if ($targetUser && in_array($targetUser->role, ['admin','subadmin'])) {
                        abort(403, 'غير مسموح لك بالتعديل على أدمن أو صب أدمن');
                    }
                }
                return $next($request);

            case 'user':

                 if (in_array($controller, $blockedControllersForUser)) {
                    abort(403, 'غير مسموح لك بالدخول على هذه الصفحة');
                }
               // اليوزر مسموح له بالعرض فقط
                if (in_array($method, ['index', 'show'])) {
                    return $next($request);
                }
                abort(403, 'غير مسموح لك');

            default:
                // أي رول مش معروف
                abort(403, 'غير مسموح لك');
        }
    }
}
