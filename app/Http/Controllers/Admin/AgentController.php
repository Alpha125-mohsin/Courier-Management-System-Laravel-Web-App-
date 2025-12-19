<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Agent;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;


class AgentController extends Controller
{
    public function index()
    {
        $agents = Agent::with(['user', 'branch'])
            ->latest()
            ->paginate(10);
        
        $branches = Branch::where('status', 'active')->get();
        
        return view('admin.agents.index', compact('agents', 'branches'));
    }

    public function create()
    {
        $branches = Branch::where('status', 'active')->get();
        return view('admin.agents.create', compact('branches'));
    }
    

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'password' => 'required|min:8|confirmed',
            'branch_id' => 'required|exists:branches,id',
            'designation' => 'required|string',
            'salary' => 'nullable|numeric',
            'joining_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Create User
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'role' => 'agent',
            'branch_id' => $request->branch_id,
        ]);

        // Create Agent
        $agent = Agent::create([
            'user_id' => $user->id,
            'agent_code' => $this->generateAgentCode(),
            'branch_id' => $request->branch_id,
            'designation' => $request->designation,
            'salary' => $request->salary,
            'joining_date' => $request->joining_date,
            'status' => 'active',
        ]);

        return redirect()->route('admin.agents.index')
            ->with('success', 'Agent created successfully.');
    }

    public function edit($id)
    {
        $agent = Agent::with('user')->findOrFail($id);
        $branches = Branch::where('status', 'active')->get();
        
        return view('admin.agents.edit', compact('agent', 'branches'));
    }

    public function update(Request $request, $id)
    {
        $agent = Agent::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $agent->user_id,
            'phone' => 'required|string|max:20',
            'branch_id' => 'required|exists:branches,id',
            'designation' => 'required|string',
            'salary' => 'nullable|numeric',
            'joining_date' => 'required|date',
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Update User
        $agent->user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'branch_id' => $request->branch_id,
        ]);

        // Update Agent
        $agent->update([
            'branch_id' => $request->branch_id,
            'designation' => $request->designation,
            'salary' => $request->salary,
            'joining_date' => $request->joining_date,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.agents.index')
            ->with('success', 'Agent updated successfully.');
    }

    public function destroy(Agent $agent)
{
    // Delete related user (optional but recommended)
    if ($agent->user) {
        $agent->user->delete();
    }

    $agent->delete();

    return redirect()
        ->route('admin.agents.index')
        ->with('success', 'Agent deleted successfully');
}


    private function generateAgentCode()
{
    $maxNumber = Agent::select(
        DB::raw("MAX(CAST(SUBSTRING(agent_code, 4) AS UNSIGNED)) as max_number")
    )->value('max_number');

    $nextNumber = $maxNumber ? $maxNumber + 1 : 1;

    return 'AGT' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
}
}