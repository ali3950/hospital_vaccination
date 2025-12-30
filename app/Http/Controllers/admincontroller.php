<?php

namespace App\Http\Controllers;

use App\Models\adminmodel;
use App\Models\bookedvaccine;
use App\Models\hospitalmodel;
use App\Models\parentmodel;
use App\Models\vaccinebookmodel;
use App\Models\vaccinemodel;
use Illuminate\Http\Request;

class admincontroller extends Controller
{
    public function admin_login(){
        return view("adminviews.adminlogin");
    }
    public function match_admin_login(Request $req){
           
        if(!$req->email || !$req->password){
            return redirect()->back()->with("required","all field are required");
        }
        $matchemail = adminmodel::where("email",$req->email)->first();
        if(!$matchemail){
            return redirect()->back()->with("emailerror","wrong email");
        }
        if($matchemail->password != $req->password){
            return redirect()->back()->with("passerror","wrong password");
        }
        session()->put("role","admin");
        $user = [
            "email"=>$req->email,
            "id"=>$matchemail->admin_id,
            "role"=>"admin",
        ];
        session()->put("user",$user);
        return redirect("/admin/home");
    }
    public function admin_home(){
        $parentmodel  = parentmodel::count();
        $hospitalmodel  = hospitalmodel::where("status", '!=', "pending")->count();
        $bookedvaccine = bookedvaccine::count();
        return view("adminviews.adminhome",compact('parentmodel','hospitalmodel','bookedvaccine'));
    }

    public function admin_parentlist(){
        $parentdata = parentmodel::all();
        $parentcount = parentmodel::count();
        $maleparent = parentmodel::where("gender","male")->count();
        $femaleparent = parentmodel::where("gender","female")->count();
        return view("adminviews.adminparentlist", compact("parentdata","parentcount","maleparent","femaleparent"));
        
    }
public function filter_parentlist(Request $req){
      
    $query = parentmodel::query();

    if($req->name){
      $query->where("name","LIKE","{$req->name}%");   
    }
    if($req->gender){
        $query->where("gender",$req->gender);
    }

    $parentdata = $query->get();
     $parentcount = parentmodel::count();     
     $maleparent = parentmodel::where("gender","male")->count();     
     $femaleparent = parentmodel::where("gender","female")->count();     
    return view("adminviews.adminparentlist", compact("parentdata","parentcount","maleparent","femaleparent"));
}

   public function admin_hospitallist(){
    $hospitalmodel = hospitalmodel::all();
    $totalhospitals = hospitalmodel::count();
    $approvedhospitals = hospitalmodel::where("status","approved")->count();
    $pendinghospitals = hospitalmodel::where("status","pending")->count();
    $rejectedhospitals = hospitalmodel::where("status","rejected")->count();
    return view("adminviews.adminhospitallist",compact("hospitalmodel","totalhospitals","approvedhospitals","pendinghospitals","rejectedhospitals"));
   }

   public function approve_hospital($id){

    $hospitalmodel = hospitalmodel::find($id);
    if($hospitalmodel){
        $hospitalmodel->Status="approved";
        $hospitalmodel->save();
    }
    return redirect()->back();

   }
   public function reject_hospital($id){
    $hospitalmodel = hospitalmodel::find($id);
    if($hospitalmodel){
        $hospitalmodel->Status="rejected";
        $hospitalmodel->save();
        return redirect()->back();
    }
    return redirect()->back();
   }
   public function filter_hospitallist(Request $req){
      
    $query = hospitalmodel::query();

    if($req->name){
     $query->where("name", "LIKE", "%{$req->name}%");
    }
    if($req->status){
        $query->where("status",$req->status);
    }
    $hospitalmodel = $query->get();
    $totalhospitals = hospitalmodel::count();
$approvedhospitals = hospitalmodel::where("status","approved")->count();
    $pendinghospitals = hospitalmodel::where("status","pending")->count();
    $rejectedhospitals = hospitalmodel::where("status","rejected")->count();
    return view("adminviews.adminhospitallist",compact("hospitalmodel","totalhospitals","approvedhospitals","pendinghospitals","rejectedhospitals"));

   }
  public function vaccine_page(){

    $vaccinemodel = vaccinemodel::all();
    return view("adminviews.vaccinepage",compact("vaccinemodel"));
  }
  public function admin_bookings(){
    $vaccinemodel = bookedvaccine::all();
    return view("adminviews.adminbooking",compact("vaccinemodel")); 
  }
  public function delete_admin_vaccine($id){
    $vaccinemodel = vaccinemodel::find($id);
    if($vaccinemodel){
        $vaccinemodel->delete();
    }
    return redirect()->back();
  }
}
