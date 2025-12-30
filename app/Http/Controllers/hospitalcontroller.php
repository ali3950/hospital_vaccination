<?php

namespace App\Http\Controllers;

use App\Models\bookedvaccine;
use App\Models\hospitalmodel;
use App\Models\childmodel;
use App\Models\vaccinemodel;
use App\Models\vaccinebookmodel;
use Illuminate\Http\Request;

class hospitalcontroller extends Controller
{
    
    public function hospital_register(){
        return view("hospital.hospitalregister");
    }
    public function hospital_login(){
        return view("hospital.hospitallogin");
    }
    public function hospital_store(Request $req){
        $hospitalmodel = new hospitalmodel();

  if(!$req->name || !$req->email || !$req->number || !$req->city || !$req->address || !$req->password || !$req->confirm_password){             
         
    return redirect()->back()->with("required","All fields are required");
    }
     $isemailexists = hospitalmodel::where("email",$req->email)->first();
        if($isemailexists){
            return redirect()->back()->with("emailerror","Email already exists");
        }
        $isnumberexists = hospitalmodel::where("number",$req->number)->first();
        if($isnumberexists){
            return redirect()->back()->with("numbererror","Number already exists");
        }
        if($req->password != $req->confirm_password){
            return redirect()->back()->with("passworderror","Password and Confirm Password do not match");
        }
        $hospitalmodel->name = $req->name;
        $hospitalmodel->email = $req->email;
        $hospitalmodel->number = $req->number;
        $hospitalmodel->city = $req->city;
        $hospitalmodel->address = $req->address;
        $hospitalmodel->password =  $req->password;
        $hospitalmodel->confirm_password =  $req->confirm_password;
        $hospitalmodel->save();
        return redirect("/hospital/login");
}
   public function match_hospital_login(Request $req){
            
    $hospitalmodel = hospitalmodel::where("email",$req->email)->first();
 
    if(!$hospitalmodel){
        return redirect()->back()->with("emailerror","Email not found");
    }
     if($hospitalmodel->password != $req->password){
        return redirect()->back()->with("passworderror","Incorrect password");
     }
     if($hospitalmodel->status != "approved"){
        return redirect()->back()->with("pendingerror","Your account is still pending approval");
     }
        session()->put("id",$hospitalmodel->hospital_id);
        session()->put("name",$hospitalmodel->name);
        session()->put("email",$hospitalmodel->email);
        session()->put("number",$hospitalmodel->number);
        session()->put("city",$hospitalmodel->city);
        session()->put("address",$hospitalmodel->address); 
     return redirect("/hospital/home");
   }

    public function hospital_home(){
        return view("hospital.hospitalhome");
    }
    public function hospital_profile(){
        
        return view("hospital.hospitalprofile");
    }
    public function edit_hospital($id){
        $hospitalmodel = hospitalmodel::find($id);

        return view("hospital.edithospitaldata",compact("hospitalmodel"));
    }
    public function hospital_update($id,Request $req){
           $hospitalmodel = hospitalmodel::find($id);

           $hospitalmodel->name = $req->name;
           $hospitalmodel->number = $req->number;
           $hospitalmodel->city = $req->city;
           $hospitalmodel->address = $req->address;
           session()->put("id",$hospitalmodel->hospital_id);
           session()->put("name",$hospitalmodel->name);
           session()->put("number",$hospitalmodel->number);
           session()->put("city",$hospitalmodel->city);
           session()->put("address",$hospitalmodel->address);
           $hospitalmodel->save();
        return redirect("/hospital/profile");
    }
    public function update_hospital_password($id){
        return view("hospital.hospitalchangepassword");
    }
    public function hospital_update_password($id,Request $req){
        $hospitalmodel = hospitalmodel::find($id);
        if(!$req->password || !$req->confirm_password){
            return redirect()->back()->with("required","all field required");
        }
        if($req->password != $req->confirm_password){
            return redirect()->back()->with("same","password and confirm password must be same");
        }
        $hospitalmodel->password = $req->password;
        $hospitalmodel->confirm_password = $req->confirm_password;
        $hospitalmodel->save();
        return redirect("/hospital/profile");
    }
    public function hospital_child_list(){
        $name = session()->get("name");
        $childmodel = bookedvaccine::where("name",$name)->get();
        return view("hospital.hospitalchildlist",compact("childmodel"));
    }
    public function complete_child($id){
      
        $childmodel = bookedvaccine::find($id);

        if($childmodel){
           $childmodel->status="complete"; 
           $childmodel->save();
     };
     return redirect()->back();
    }
    public function hospital_vac_shedule(){
        $vaccinebook = vaccinebookmodel::all();
        return view("hospital.hospitalvaccinationshedule",compact("vaccinebook"));
    }
    public function add_vaccine(){
        return view("hospital.addvacine");
    }
    public function store_vaccine(Request $req){
        $vaccinemodel = new vaccinemodel();
        $vaccinemodel->hospital_id = session()->get("id");
        $vaccinemodel->name = $req->name;
        $vaccinemodel->desc = $req->desc;
        $vaccinemodel->status = $req->status;
        $vaccinemodel->save();
        return redirect("/hospital/manage/vaccine");
        
    }
    public function hospital_manage_vaccine(){
        $hospital_id = session()->get("id"); // hospital ka ID session me stored hai
    $vaccinemodel = vaccinemodel::where("hospital_id", $hospital_id)->get(); // get() lagana zaruri
    return view("hospital.managehospitalvac", compact("vaccinemodel"));
    }
    public function delete_vaccine($id){
           $vaccinemodel = vaccinemodel::find($id);

           if($vaccinemodel){
            $vaccinemodel->delete();
           }
           return redirect()->back();
    }

  
}