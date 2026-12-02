<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Service,Category,Portfolio,Testimonial};

class CatalogController extends Controller
{
    public function home(){
        return view('home', [
            'categories'=>Category::where('is_active',true)->get(),
            'services'=>Service::where('is_active',true)->where('is_featured',true)->take(6)->get(),
            'portfolios'=>Portfolio::orderBy('title')->get(),
            'testimonials'=>Testimonial::where('is_active',true)->take(6)->get(),
        ]);
    }
    public function index(Request $request){
        $services=Service::with('category')->where('is_active',true)
            ->when($request->category,fn($q,$v)=>$q->whereHas('category',fn($q)=>$q->where('slug',$v)))
            ->when($request->search,fn($q,$v)=>$q->where(fn($q)=>$q->where('name','like',"%$v%")->orWhere('description','like',"%$v%")))
            ->paginate(9)->withQueryString();
        return view('catalog.index',['services'=>$services,'categories'=>Category::where('is_active',true)->get()]);
    }
    public function show(Service $service){ return view('catalog.show',['service'=>$service->load('images','category')]); }
}
