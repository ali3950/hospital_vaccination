<?php

namespace App\Http\Controllers;

use App\Models\bookedvaccine;
use App\Models\parentmodel;
use App\Models\childmodel;
use App\Models\vaccinebookmodel;
use App\Models\hospitalmodel;
use Illuminate\Http\Request;

use function Ramsey\Uuid\v1;

class parentcontroller extends Controller
{
    public function parent_register(){
        return view("parentviews.parentregister");
    }
    public function parent_login(){
        return view("parentviews.parentlogin");
    }
    public function parent_store(Request $req){ 
        $parentmodel = new parentmodel();
        if(!$req->name || !$req->email || !$req->number || !$req->dob || !$req->gender || !$req->location || !$req->address || !$req->password || !$req->confirm_password){
        return redirect()->back()->with("required","All Field Are Required");
        }
        $isemailexists = parentmodel::where("email",$req->email)->first();  
        if($isemailexists){
            return redirect()->back()->with("emailerror","email already exists");
        }
              $isnumberexists = parentmodel::where("number",$req->number)->first();
        if($isnumberexists){
            return redirect()->back()->with("numbererror","number already exists");
        }
        if($req->password != $req->confirm_password){
            return redirect()->back()->with("passerror","Password Is Not Same");
        }
        $parentmodel->name = $req->name;
        $parentmodel->email = $req->email;
        $parentmodel->number = $req->number;
        $parentmodel->dob = $req->dob;
        $parentmodel->gender = $req->gender;
        $parentmodel->location = $req->location;
        $parentmodel->address = $req->address;
        $parentmodel->password = $req->password;
        $parentmodel->confirm_password = $req->confirm_password;
        $parentmodel->save();
        return redirect("/parent/login");
    }

    public function match_parent_login(Request $req){
        if(!$req->email || !$req->password){
            return redirect()->back()->with("required","all field are required");
        }
        $matchemail = parentmodel::where("email",$req->email)->first();
        if(!$matchemail){
            return redirect()->back()->with("emailerror","email doesnt exists");
        }
        if($matchemail->password != $req->password){
             return redirect()->back()->with("passworderror","wrong password");
        }
        session()->put("id",$matchemail->parent_id);
        session()->put("name",$matchemail->name);
        session()->put("email",$matchemail->email);
        session()->put("number",$matchemail->number);
        session()->put("address",$matchemail->address);
        return redirect("/parent/home");
    }

    public function parent_home(){
        $id = session()->get("id");
        $child = childmodel::where("parent_id",$id)->count();
        return view("parentviews.parentpages.parenthome",compact("child",));
    }
    public function parent_child_list(){
        $id = session()->get("id");
        $childmodel = childmodel::where("parent_id",$id)->get   ();
        return view("parentviews.parentpages.parentchildlist",compact("childmodel"));
    }
    public function parent_vaccination_date(){
          $id =session()->get("id");
          $bookvaccine = vaccinebookmodel::where("hospital_id",$id)->get();
        return view("parentviews.parentpages.parentvaccinationdates",compact("bookvaccine"));
    }
    public function parent_book_hospital(){

        $hospitalmodel = hospitalmodel::where("status","approved")->get();
        return view("parentviews.parentpages.parentbookhospital",compact("hospitalmodel"));
    }
    public function paretn_vaccination_report(){
        $id =session()->get("id");
          $bookvaccine = vaccinebookmodel::where("hospital_id",$id)->get();
        return view("parentviews.parentpages.parentvaccinationreport",compact("bookvaccine"));
    }
    public function parent_request_hospital(){
        return view("parentviews.parentpages.parentrequesthospital");
    }
    public function parent_child_add(){
        return view("parentviews.parentpages.parentaddchildform");
    }
    public function parent_child_store(Request $req){
         
        $childmodel = new childmodel();
        $childmodel->parent_id = session()->get("id");
        $childmodel->parent_name = session()->get("name");
        $childmodel->name = $req->name;
        $childmodel->dob = $req->dob;
        $childmodel->gender = $req->gender;
        $childmodel->bloodgroup = $req->bloodgroup;
        $childmodel->notes = $req->notes;
        $childmodel->save();
    }
    public function delete_child($id){
            
        $childmodel = childmodel::find($id);
        if($childmodel){

            $childmodel->delete();
        }
        return redirect()->back();
    }
    public function booked_vaccine(Request $req){
        $bookvaccine = new vaccinebookmodel();
        if(!$req->name || !$req->hospital || !$req->vaccine || !$req->booking_date && !$req->notes){
           return redirect()->back();
        };
        $bookvaccine->hospital_id = session()->get("id");
        $bookvaccine->name = $req->name;
        $bookvaccine->hospital = $req->hospital;
        $bookvaccine->vaccine = $req->vaccine;
        $bookvaccine->booking_date = $req->booking_date;
        $bookvaccine->notes = $req->notes;

        $bookvaccine->save();
        return redirect("/parent/vaccination/dates");
    }
     
    public function parent_profile(){
          
        return view("parentviews.parentpages.parentprofle");
    }
    public function edit_parent($id){
        $parentmodel = parentmodel::find($id);
        return view("parentviews.parentpages.editparent",compact("parentmodel"));
    }
    public function parent_update(Request $req, $id){
        $parentmodel = parentmodel::find($id);
         
        $parentmodel->name = $req->name;
        $parentmodel->number = $req->number;
        $parentmodel->location = $req->city;
        $parentmodel->address = $req->address;
        $parentmodel->save();
        session()->put("name",$parentmodel->name);
        session()->put("number",$parentmodel->number);
        session()->put("city",$parentmodel->location);
        session()->put("address",$parentmodel->address);
        return redirect("/parent/profile");
}
        public function update_parent($id){
        $parentmodel = parentmodel::find($id);
        return view("parentviews.parentpages.editparentpass",compact("parentmodel"));
 }
      public function parent_update_password(Request $req, $id){
              
        $parentmodel = parentmodel::find($id);  

        if(!$req->password || !$req->confirm_password){
            return redirect()->back()->with("required","all field are required");
        }
        if($req->password != $req->confirm_password){
            return redirect()->back()->with("same","password is not same");
        }
         $parentmodel->confirm_password = $req->confirm_password;
        $parentmodel->password = $req->password;
        $parentmodel->save();
        return redirect("/parent/profile");
      }
      public function parent_vaccine_book_form($id){
        $hospitalmodel = hospitalmodel::find($id);
        return view("parentviews.parentpages.parentbookhospitalpage",compact("hospitalmodel"));
      }

      public function parent_book_confirm(Request $req)
      {
        if(!$req->name || !$req->child || !$req->vaccine || !$req->booking_date){
            return redirect()->back()->with("required","all field are required");
        }
        $bookvaccine = new bookedvaccine();
        $bookvaccine->parent = session()->get("name");
        $bookvaccine->name = $req->name;
        $bookvaccine->child = $req->child;
        $bookvaccine->vaccine = $req->vaccine;
        $bookvaccine->booking_date = $req->booking_date;
        $bookvaccine->notes = $req->notes;
        $bookvaccine->save();
        return redirect("/parent/vaccination/dates");


        }
      }
    