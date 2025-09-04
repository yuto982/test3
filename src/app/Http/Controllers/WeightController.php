<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use App\Http\Requests\WeightRequest;
use Illuminate\Http\Request;
use App\Models\WeightLog;
use App\Models\WeightTarget;

class WeightController extends Controller
{
    public function showStep1()
    {
        return view('auth.register_step1');
    }

    public function registerStep1(Request $request)
    {
        session(['register_step1' => $request->only('name' , 'email' , 'password')]);

        return view('register_step2');
    }

    public function registerStep2(WeightRequest $request)
    {
    $step1 = session('register_step1');

    $user = User::create([
        'name' => $step1['name'],
        'email' => $step1['email'],
        'password' => Hash::make($step1['password']),
    ]);

    WeightTarget::create([
        'user_id' => $user->id,
        'weight_target' => $request->input('weight_target'),
    ]);

    WeightLog::create([
        'user_id' => $user->id,
        'weight' => $request->input('weight'),
    ]);

    session()->forget('register_step1');

    return redirect()->route('login');
    }

    public function admin(WeightRequest $request)
    {
        $weight_logs = Weight_log::all()->paginate(8);
        return view('admin', compact('weight_logs'));
    }

    public function search(Request $request)
    {
    if ($request->has('reset')) {
        return redirect('/admin')->withInput();
    }

    $query = WeightLog::query();

    $query = $this->getSearchQuery($request, $query);

    if ($request->filled('start_date') && $request->filled('end_date')) {
        try {
            $startDate = (new \DateTime($request->input('start_date')))->format('Y-m-d 00:00:00');
            $endDate = (new \DateTime($request->input('end_date')))->format('Y-m-d 23:59:59');

            $query->whereBetween('logged_at', [$startDate, $endDate]);
        } catch (\Exception $e) {
        }
    }

    $weights = $query->paginate(8);

    return view('admin', compact('weights'));
    }

    public function show($weightLogId){
        $weight = WeightLog::findOrFail($weightLogId);
        return view('detail', compact('weight'));
    }

    public function update(WeightRequest $request){
        $weight = $request->all();
            unset($weight['_token']);
            WeightLog::find($request->id)->update($weight);
            return redirect('/admin');
    }

    public function destroy($weightLogId)
    {
    $delete = WeightLog::findOrFail($weightLogId);
    $delete->delete();

    return redirect()->back();
    }

    public function store(WeightRequest $request)
    {
        if ($request->has('back')) {
            return redirect('/admin')->withInput();
        }

        WeightLog::create(
            $request->only([
                'target_weight',
            ])
        );
    }
}
