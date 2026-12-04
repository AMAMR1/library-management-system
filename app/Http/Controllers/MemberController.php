<?php

namespace App\Http\Controllers;
use App\Http\Requests\StoreMemberRequest;
use App\Http\Requests\UpdateMemberRequest;

use Illuminate\Http\Request;
use App\Models\Member;
use Illuminate\Support\Facades\Gate;

class MemberController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', Member::class);
        $listName = 'Library Members';
        $member = Member::all();
        $totalMembers = $member->count();
        return view('members.index', compact('listName', 'totalMembers', 'member'));
    }

    public function create()
    {
        Gate::authorize('create', Member::class);
        return view('members.create');
    }

    public function show($id)
    {
        // Fix #1: Return the view and pass $member using findOrFail or find
        $member = Member::findOrFail($id);
        Gate::authorize('view',$member);
        return view('members.show', compact('member'));
    }

    public function store(StoreMemberRequest $request)
    {       Gate::authorize('create',Member::class);
        // Fix #5: Added 'email' validation rule
        $validatedData = $request->validated();

        // Fix #4: Corrected variable name ($validatedData) & added return statement
        Member::create($validatedData);
        return redirect('/members')->with('success', 'Member created successfully');
    }
    // working ...................
    // edit functon 
    public function edit($id){
        $member = Member::findOrFail($id);

        Gate::authorize('update',$member);
        return view('members.edit', compact('member'));

    }
    public function update(UpdateMemberRequest $request, $id){
       
     $member =Member::findOrFail($id);
         Gate::authorize('update', $member);
         
    $validatedData = $request->validated();

       


        $member->update($validatedData);

        return redirect('/members')->with('success','Members Updated Sucessfully!');
    }

     public function destroy($id){
        

        $member =Member::findOrFail($id);
        Gate::authorize('delete',$member);

        if ($member->borrowings()->exists()) {
    return redirect()->back()->with(
        'error',
        'This member cannot be deleted because they have borrowing history.'
    );
}
        $member->delete();

        return redirect('/members')->with('success','Member Deleted Sucessfully!');
    }


}

