<?php
namespace App\Http\Controllers;
use App\Models\AuditLog;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
class SubjectController extends Controller
{
    public function index(Request $request): View
    {
        $subjects = Subject::query()->when($request->filled('q'), fn ($q) => $q->where(fn ($query) => $query->where('name', 'like', '%'.$request->q.'%')->orWhere('code', 'like', '%'.$request->q.'%')))->orderBy('code')->paginate(15)->withQueryString();
        return view('subjects.index', compact('subjects'));
    }
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['code' => 'required|string|max:20|unique:subjects,code', 'name' => 'required|string|max:120', 'description' => 'nullable|string']);
        DB::transaction(function () use ($data, $request): void { $subject = Subject::create($data); AuditLog::create(['user_id' => $request->user()->id, 'action' => 'subject.created', 'record_type' => 'Subject', 'record_id' => $subject->id, 'details' => ['code' => $subject->code, 'name' => $subject->name]]); });
        return back()->with('success', 'Subject created.');
    }
    public function update(Request $request, Subject $subject): RedirectResponse
    {
        $data = $request->validate(['code' => 'required|string|max:20|unique:subjects,code,'.$subject->id, 'name' => 'required|string|max:120', 'description' => 'nullable|string']);
        DB::transaction(function () use ($data, $request, $subject): void { $subject->update($data); AuditLog::create(['user_id' => $request->user()->id, 'action' => 'subject.updated', 'record_type' => 'Subject', 'record_id' => $subject->id, 'details' => ['code' => $subject->code, 'name' => $subject->name]]); });
        return back()->with('success', 'Subject updated.');
    }
    public function destroy(Request $request, Subject $subject): RedirectResponse
    {
        abort_if($subject->teachingAssignments()->exists(), 409, 'Remove its teaching assignments before deleting this subject.');
        DB::transaction(function () use ($request, $subject): void { $id = $subject->id; $subject->delete(); AuditLog::create(['user_id' => $request->user()->id, 'action' => 'subject.deleted', 'record_type' => 'Subject', 'record_id' => $id]); });
        return back()->with('success', 'Subject removed.');
    }
}
