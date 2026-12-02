<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Service,Category};
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index(){ $services=Service::with('category')->latest()->paginate(15); return view('admin.services.index',compact('services')); }
    public function create(){ return view('admin.services.form',['service'=>null,'categories'=>Category::where('is_active',true)->get()]); }
    public function store(Request $request){ $data=$request->validate(['category_id'=>'nullable|exists:categories,id','name'=>'required|string|max:255','short_description'=>'nullable|string','description'=>'nullable|string','price'=>'required|numeric|min:0','duration'=>'nullable|string','revision_count'=>'required|integer|min:0','features'=>'nullable|string','thumbnail'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048','is_featured'=>'nullable','is_active'=>'nullable']); $data['slug']=Str::slug($data['name']); $data['features']=array_filter(array_map('trim',explode("\n",$data['features']??''))); $data['is_featured']=$request->boolean('is_featured'); $data['is_active']=$request->boolean('is_active',true); if($request->hasFile('thumbnail')) $data['thumbnail']=$request->file('thumbnail')->store('services','public'); Service::create($data); return redirect()->route('admin.services.index')->with('success','Layanan berhasil ditambahkan.'); }
    public function edit(Service $service){ return view('admin.services.form',['service'=>$service,'categories'=>Category::where('is_active',true)->get()]); }
    public function update(Request $request,Service $service){ $data=$request->validate(['category_id'=>'nullable|exists:categories,id','name'=>'required|string|max:255','short_description'=>'nullable|string','description'=>'nullable|string','price'=>'required|numeric|min:0','duration'=>'nullable|string','revision_count'=>'required|integer|min:0','features'=>'nullable|string','thumbnail'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048','is_featured'=>'nullable','is_active'=>'nullable']); $data['slug']=Str::slug($data['name']); $data['features']=array_filter(array_map('trim',explode("\n",$data['features']??''))); $data['is_featured']=$request->boolean('is_featured'); $data['is_active']=$request->boolean('is_active'); if($request->hasFile('thumbnail')) $data['thumbnail']=$request->file('thumbnail')->store('services','public'); $service->update($data); return redirect()->route('admin.services.index')->with('success','Layanan berhasil diperbarui.'); }
    public function destroy(Service $service){ $service->delete(); return back()->with('success','Layanan berhasil dihapus.'); }
}
